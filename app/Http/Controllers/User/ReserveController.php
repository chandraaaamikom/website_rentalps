<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Reserve;
use App\Models\Room;
use App\Models\RoomType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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

    public function getPackagesByType($typeId)
    {
        $packages = Package::where('room_type_id', $typeId)
            ->where('is_active', 1)
            ->orderBy('duration_hours', 'asc')
            ->get();

        return response()->json($packages);
    }

    public function checkAvailability(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'     => 'required|exists:rooms,id',
            'tanggal'     => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required',
            'durasi_jam'  => 'nullable|integer|min:1|max:12',
            'package_id'  => 'nullable|exists:packages,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'available' => false,
                'message'   => $validator->errors()->first(),
            ]);
        }

        $room = Room::findOrFail($request->room_id);

        $durasiJam = (int) ($request->durasi_jam ?? 0);

        if ($request->filled('package_id')) {
            $package = Package::findOrFail($request->package_id);

            if ((int) $package->room_type_id !== (int) $room->type_id) {
                return response()->json([
                    'available' => false,
                    'message' => 'Paket tidak sesuai dengan tipe ruangan.',
                ]);
            }

            $durasiJam = (int) $package->duration_hours;
        }

        if ($durasiJam < 1) {
            return response()->json([
                'available' => false,
                'message' => 'Durasi booking tidak valid.',
            ]);
        }

        $waktuMulai = Carbon::parse($request->tanggal . ' ' . $request->waktu_mulai);
        $waktuSelesai = $waktuMulai->copy()->addHours($durasiJam);

        $isAvailable = $room->isAvailable(
            $request->tanggal,
            $waktuMulai->format('H:i:s'),
            $waktuSelesai->format('H:i:s')
        );

        return response()->json([
            'available' => $isAvailable,
            'message'   => $isAvailable ? 'Ruangan tersedia' : 'Ruangan sudah dibooking pada jam tersebut.',
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_id'     => 'required|exists:rooms,id',
            'tanggal'     => 'required|date|after_or_equal:today',
            'waktu_mulai' => 'required',
            'durasi_jam'  => 'nullable|integer|min:1|max:12',
            'package_id'  => 'nullable|exists:packages,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Validasi gagal!');
        }

        try {
            DB::beginTransaction();

            $room = Room::with('roomType')->findOrFail($request->room_id);

            $package = null;
            $durasiJam = (int) ($request->durasi_jam ?? 0);

            if ($request->filled('package_id')) {
                $package = Package::findOrFail($request->package_id);

                if ((int) $package->room_type_id !== (int) $room->type_id) {
                    DB::rollBack();

                    return redirect()->back()
                        ->with('error', 'Paket tidak sesuai dengan tipe ruangan yang dipilih.')
                        ->withInput();
                }

                if (!$package->is_active) {
                    DB::rollBack();

                    return redirect()->back()
                        ->with('error', 'Paket sudah tidak aktif.')
                        ->withInput();
                }

                $durasiJam = (int) $package->duration_hours;
            }

            if ($durasiJam < 1 || $durasiJam > 12) {
                DB::rollBack();

                return redirect()->back()
                    ->with('error', 'Durasi booking tidak valid.')
                    ->withInput();
            }

            $tanggalBooking = Carbon::parse($request->tanggal);

            $requestStart = Carbon::parse($request->tanggal . ' ' . $request->waktu_mulai);
            $requestEnd = $requestStart->copy()->addHours($durasiJam);

            if (!$tanggalBooking->isWeekend()) {
                $startLimit = Carbon::parse($request->tanggal . ' 10:00:00');
                $endLimit = Carbon::parse($request->tanggal . ' 23:00:00');

                if ($requestStart->lt($startLimit) || $requestEnd->gt($endLimit)) {
                    DB::rollBack();

                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Maaf, Jam Operasional Senin-Jumat adalah 10:00 - 23:00. Silakan pilih waktu yang sesuai.');
                }
            }

            if (!$room->isAvailable(
                $request->tanggal,
                $requestStart->format('H:i:s'),
                $requestEnd->format('H:i:s')
            )) {
                DB::rollBack();

                return redirect()->back()
                    ->with('error', 'Ruangan sudah dibooking pada jam tersebut!')
                    ->withInput();
            }

            $totalHarga = $package
                ? $package->price
                : ($room->roomType->price_per_hour * $durasiJam);

            $reserve = Reserve::create([
                'user_id'       => auth()->id(),
                'room_id'       => $room->id,
                'tanggal'       => $request->tanggal,
                'waktu_mulai'   => $requestStart->format('H:i:s'),
                'waktu_selesai' => $requestEnd->format('H:i:s'),
                'durasi_jam'    => $durasiJam,
                'total_harga'   => $totalHarga,
                'status'        => 'pending',
            ]);

            Payment::create([
                'reserve_id'     => $reserve->id,
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad($reserve->id, 5, '0', STR_PAD_LEFT),
                'method'         => 'qris',
                'amount'         => $totalHarga,
                'status'         => 'waiting',
                'expired_at'     => now()->addMinutes(30),
            ]);

            DB::commit();

            return redirect()->route('user.reserve.qr', ['id' => $reserve->id])
                ->with('success', 'Booking berhasil! Silakan lakukan pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function showPayment($id)
    {
        $reserve = Reserve::with(['room.roomType', 'user', 'payment'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($reserve->status === 'confirmed' || $reserve->status === 'finished') {
            return redirect()->route('user.history')
                ->with('success', 'Pembayaran sudah dikonfirmasi.');
        }

        if ($reserve->status === 'canceled') {
            return redirect()->route('user.history')
                ->with('error', 'Booking telah dibatalkan.');
        }

        if (!$reserve->payment) {
            $payment = Payment::create([
                'reserve_id'     => $reserve->id,
                'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . str_pad($reserve->id, 5, '0', STR_PAD_LEFT),
                'method'         => 'qris',
                'amount'         => $reserve->total_harga,
                'status'         => 'waiting',
                'expired_at'     => $reserve->created_at->copy()->addMinutes(30),
            ]);

            $reserve->setRelation('payment', $payment);
        }

        $payment = $reserve->payment;
        $batasWaktu = $payment->expired_at ?? $reserve->created_at->copy()->addMinutes(30);

        if (
            $reserve->status === 'pending' &&
            in_array($payment->status, ['waiting', 'rejected']) &&
            Carbon::now()->greaterThan($batasWaktu)
        ) {
            $payment->update([
                'status' => 'expired',
            ]);

            $reserve->update([
                'status' => 'canceled',
            ]);

            return redirect()->route('user.history')
                ->with('error', 'Waktu pembayaran telah habis. Booking otomatis dibatalkan.');
        }

        $sisaWaktu = Carbon::now()->diffInSeconds($batasWaktu, false);

        return view('user.payment', compact('reserve', 'sisaWaktu'));
    }

    public function checkStatus($id)
    {
        $reserve = Reserve::with('payment')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($reserve->status === 'pending' && $reserve->payment) {
            $payment = $reserve->payment;
            $batasWaktu = $payment->expired_at ?? $reserve->created_at->copy()->addMinutes(30);

            if (
                in_array($payment->status, ['waiting', 'rejected']) &&
                Carbon::now()->greaterThan($batasWaktu)
            ) {
                $payment->update([
                    'status' => 'expired',
                ]);

                $reserve->update([
                    'status' => 'canceled',
                ]);

                return response()->json([
                    'status' => 'canceled',
                    'payment_status' => 'expired',
                ]);
            }
        }

        return response()->json([
            'status' => $reserve->status,
            'payment_status' => optional($reserve->payment)->status,
        ]);
    }
}