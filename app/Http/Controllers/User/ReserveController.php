<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reserve;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ReserveController extends Controller
{
    public function create()
    {
        $roomTypes = RoomType::all();
        return view('user.reserve', compact('roomTypes'));
    }

    public function getRoomsByType($typeId)
    {
        $rooms = Room::where('type_id', $typeId)
            ->where('status', 'available')
            ->get();

        return response()->json($rooms);
    }

    public function checkAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'     => 'required|exists:rooms,id',
            'tanggal'     => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required',
            'durasi_jam'  => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'available' => false,
                'message'   => $validator->errors()->first()
            ]);
        }

        $room = Room::findOrFail($request->room_id);
        $waktuMulai = Carbon::parse($request->waktu_mulai);
        $waktuSelesai = $waktuMulai->copy()->addHours((int) $request->durasi_jam);

        $isAvailable = $room->isAvailable(
            $request->tanggal,
            $waktuMulai->format('H:i:s'),
            $waktuSelesai->format('H:i:s')
        );

        return response()->json([
            'available' => $isAvailable,
            'message'   => $isAvailable ? 'Ruangan tersedia' : 'Ruangan sudah dibooking'
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'     => 'required|exists:rooms,id',
            'tanggal'     => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required',
            'durasi_jam'  => 'required|integer|min:1|max:12',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput()->with('error', 'Validasi gagal!');
        }

        // === MULAI VALIDASI JAM OPERASIONAL ===
        $tanggalBooking = Carbon::parse($request->tanggal);
        
        // Cek jika HARI KERJA (Senin - Jumat)
        // isWeekend() mengembalikan true jika Sabtu/Minggu
        if (!$tanggalBooking->isWeekend()) {
            
            // Buat instance waktu lengkap berdasarkan tanggal booking untuk perbandingan akurat
            $startLimit = Carbon::parse($request->tanggal . ' 10:00:00');
            $endLimit   = Carbon::parse($request->tanggal . ' 23:00:00');

            $requestStart = Carbon::parse($request->tanggal . ' ' . $request->waktu_mulai);
            $requestEnd   = $requestStart->copy()->addHours((int) $request->durasi_jam);

            // Cek apakah Jam Mulai KURANG DARI 10:00 atau Jam Selesai LEBIH DARI 23:00
            if ($requestStart->lt($startLimit) || $requestEnd->gt($endLimit)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Maaf, Jam Operasional Senin-Jumat adalah 10:00 - 23:00. Silakan pilih waktu yang sesuai.');
            }
        }
        // === SELESAI VALIDASI JAM OPERASIONAL ===

        try {
            DB::beginTransaction();

            $room = Room::with('roomType')->findOrFail($request->room_id);
            $waktuMulai = Carbon::parse($request->waktu_mulai);
            $waktuSelesai = $waktuMulai->copy()->addHours((int) $request->durasi_jam);

            if (!$room->isAvailable($request->tanggal, $waktuMulai->format('H:i:s'), $waktuSelesai->format('H:i:s'))) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Ruangan sudah dibooking!')->withInput();
            }

            $totalHarga = $room->roomType->price_per_hour * $request->durasi_jam;

            $reserve = Reserve::create([
                'user_id'        => auth()->id(),
                'room_id'        => $room->id,
                'tanggal'        => $request->tanggal,
                'waktu_mulai'    => $waktuMulai->format('H:i:s'),
                'waktu_selesai'  => $waktuSelesai->format('H:i:s'),
                'durasi_jam'     => $request->durasi_jam,
                'total_harga'    => $totalHarga,
                'status'         => 'pending',
            ]);

            DB::commit();

            // Arahkan ke fungsi showPayment
            return redirect()->route('user.reserve.qr', ['id' => $reserve->id])
                             ->with('success', 'Booking berhasil! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function showPayment($id)
    {
        $reserve = Reserve::with(['room.roomType', 'user'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // 1. Cek jika status sudah selesai/batal, langsung lempar ke history
        if ($reserve->status == 'confirmed' || $reserve->status == 'finished') {
            return redirect()->route('user.history')->with('success', 'Pembayaran sudah dikonfirmasi.');
        }
        if ($reserve->status == 'canceled') {
            return redirect()->route('user.history')->with('error', 'Booking telah dibatalkan.');
        }

        // 2. LOGIKA HITUNG MUNDUR SERVER-SIDE
        // Batas waktu bayar: 1 menit dari waktu booking dibuat (created_at)
        $batasWaktu = Carbon::parse($reserve->created_at)->addMinute(); 
        
        // Cek apakah waktu sekarang sudah melewati batas?
        if (Carbon::now()->greaterThan($batasWaktu)) {
            // Jika ya, otomatis batalkan booking dan lempar ke history
            $reserve->update(['status' => 'canceled']);
            return redirect()->route('user.history')->with('error', 'Waktu pembayaran telah habis. Booking otomatis dibatalkan.');
        }

        // Hitung sisa detik untuk dikirim ke Javascript
        $sisaWaktu = Carbon::now()->diffInSeconds($batasWaktu, false); // false agar bisa negatif

        return view('user.payment', compact('reserve', 'sisaWaktu'));
    }

    // Fungsi untuk AJAX Check Status Real-time
    public function checkStatus($id)
    {
        $reserve = Reserve::find($id);
        
        // Cek juga apakah waktu habis saat pengecekan background
        if ($reserve->status == 'pending') {
            $batasWaktu = Carbon::parse($reserve->created_at)->addMinute();
            if (Carbon::now()->greaterThan($batasWaktu)) {
                $reserve->update(['status' => 'canceled']);
                return response()->json(['status' => 'canceled']);
            }
        }

        return response()->json(['status' => $reserve->status]);
    }
}