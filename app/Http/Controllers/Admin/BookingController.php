<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reserve;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Reserve::with(['user', 'room.roomType', 'payment'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                })
                ->orWhereHas('room', function ($roomQuery) use ($search) {
                    $roomQuery->where('room_name', 'like', '%' . $search . '%');
                })
                ->orWhereHas('room.roomType', function ($typeQuery) use ($search) {
                    $typeQuery->where('type_name', 'like', '%' . $search . '%');
                })
                ->orWhere('status', 'like', '%' . $search . '%')
                ->orWhere('tanggal', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reserves = $query->paginate(10)->withQueryString();
        $bookings = $reserves;

        $stats = [
            'total_booking' => Reserve::count(),
            'pending' => Reserve::where('status', 'pending')->count(),
            'confirmed' => Reserve::where('status', 'confirmed')->count(),
            'finished' => Reserve::where('status', 'finished')->count(),
            'canceled' => Reserve::where('status', 'canceled')->count(),
            'no_show' => Reserve::where('status', 'no-show')->count(),

            'payment_waiting' => Payment::where('status', 'waiting')->count(),
            'payment_uploaded' => Payment::where('status', 'uploaded')->count(),
            'payment_approved' => Payment::where('status', 'approved')->count(),
            'payment_rejected' => Payment::where('status', 'rejected')->count(),
            'payment_expired' => Payment::where('status', 'expired')->count(),

            'total_tagihan' => Reserve::sum('total_harga'),
            'omzet_berhasil' => Reserve::whereIn('status', ['confirmed', 'finished'])->sum('total_harga'),
            'nominal_bukti_masuk' => Payment::where('status', 'uploaded')->sum('amount'),
            'nominal_payment_approved' => Payment::where('status', 'approved')->sum('amount'),
        ];

        return view('admin.bookings.index', compact('reserves', 'bookings', 'stats'));
    }

    public function show($id)
    {
        $reserve = Reserve::with(['user', 'room.roomType', 'payment'])
            ->findOrFail($id);

        return view('admin.bookings.show', compact('reserve'));
    }

    public function showProof($id)
    {
        $reserve = Reserve::with('payment')->findOrFail($id);

        if (!$reserve->payment || !$reserve->payment->proof_image) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        $path = $reserve->payment->proof_image;

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File bukti pembayaran tidak ditemukan di storage.');
        }

        return response()->file(storage_path('app/public/' . $path));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,canceled,finished,no-show',
        ]);

        $reserve = Reserve::with(['room', 'payment'])->findOrFail($id);

        DB::beginTransaction();

        try {
            $reserve->update([
                'status' => $request->status,
                'confirmed_at' => $request->status === 'confirmed'
                    ? Carbon::now()
                    : $reserve->confirmed_at,
            ]);

            if ($request->status === 'confirmed' && $reserve->payment) {
                $reserve->payment->update([
                    'status' => 'approved',
                    'paid_at' => Carbon::now(),
                    'admin_note' => null,
                ]);
            }

            if ($request->status === 'canceled' && $reserve->payment) {
                if (in_array($reserve->payment->status, ['waiting', 'uploaded', 'rejected'])) {
                    $reserve->payment->update([
                        'status' => 'expired',
                    ]);
                }
            }

            if ($reserve->room) {
                if ($request->status === 'confirmed') {
                    $reserve->room->update([
                        'status' => 'occupied',
                    ]);
                }

                if (in_array($request->status, ['canceled', 'finished', 'no-show'])) {
                    $reserve->room->update([
                        'status' => 'available',
                    ]);
                }
            }

            DB::commit();

            return redirect()->back()
                ->with('success', 'Status booking berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal update status booking: ' . $e->getMessage());
        }
    }

    public function confirm($id)
    {
        $reserve = Reserve::with(['room', 'payment'])->findOrFail($id);

        DB::beginTransaction();

        try {
            $reserve->update([
                'status' => 'confirmed',
                'confirmed_at' => Carbon::now(),
            ]);

            if ($reserve->payment) {
                $reserve->payment->update([
                    'status' => 'approved',
                    'paid_at' => Carbon::now(),
                    'admin_note' => null,
                ]);
            }

            if ($reserve->room) {
                $reserve->room->update([
                    'status' => 'occupied',
                ]);
            }

            DB::commit();

            return redirect()->back()
                ->with('success', 'Booking berhasil dikonfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal konfirmasi booking: ' . $e->getMessage());
        }
    }

    public function cancel($id)
    {
        $reserve = Reserve::with(['room', 'payment'])->findOrFail($id);

        DB::beginTransaction();

        try {
            $reserve->update([
                'status' => 'canceled',
            ]);

            if ($reserve->payment && in_array($reserve->payment->status, ['waiting', 'uploaded', 'rejected'])) {
                $reserve->payment->update([
                    'status' => 'expired',
                ]);
            }

            if ($reserve->room) {
                $reserve->room->update([
                    'status' => 'available',
                ]);
            }

            DB::commit();

            return redirect()->back()
                ->with('success', 'Booking berhasil dibatalkan.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal membatalkan booking: ' . $e->getMessage());
        }
    }

    public function approvePayment($id)
    {
        $reserve = Reserve::with(['payment', 'room'])->findOrFail($id);

        if (!$reserve->payment) {
            return redirect()->back()
                ->with('error', 'Data pembayaran belum tersedia.');
        }

        if ($reserve->payment->status !== 'uploaded') {
            return redirect()->back()
                ->with('error', 'Bukti pembayaran belum diupload atau sudah diproses.');
        }

        DB::beginTransaction();

        try {
            $reserve->payment->update([
                'status' => 'approved',
                'paid_at' => Carbon::now(),
                'admin_note' => null,
            ]);

            $reserve->update([
                'status' => 'confirmed',
                'confirmed_at' => Carbon::now(),
            ]);

            if ($reserve->room) {
                $reserve->room->update([
                    'status' => 'occupied',
                ]);
            }

            DB::commit();

            return redirect()->back()
                ->with('success', 'Pembayaran disetujui dan booking berhasil dikonfirmasi.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal approve pembayaran: ' . $e->getMessage());
        }
    }

    public function rejectPayment(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'nullable|string|max:500',
        ]);

        $reserve = Reserve::with('payment')->findOrFail($id);

        if (!$reserve->payment) {
            return redirect()->back()
                ->with('error', 'Data pembayaran belum tersedia.');
        }

        if ($reserve->payment->status !== 'uploaded') {
            return redirect()->back()
                ->with('error', 'Pembayaran tidak bisa ditolak karena belum diupload atau sudah diproses.');
        }

        $reserve->payment->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note ?? 'Bukti pembayaran tidak valid.',
        ]);

        return redirect()->back()
            ->with('success', 'Pembayaran ditolak. User dapat upload ulang bukti pembayaran.');
    }

    public function destroy($id)
    {
        $reserve = Reserve::with('room')->findOrFail($id);

        DB::beginTransaction();

        try {
            if ($reserve->room && in_array($reserve->status, ['pending', 'confirmed'])) {
                $reserve->room->update([
                    'status' => 'available',
                ]);
            }

            $reserve->delete();

            DB::commit();

            return redirect()->route('admin.bookings.index')
                ->with('success', 'Data booking berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->with('error', 'Gagal menghapus booking: ' . $e->getMessage());
        }
    }
}