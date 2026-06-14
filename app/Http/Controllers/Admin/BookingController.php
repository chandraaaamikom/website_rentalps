<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reserve;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Reserve::with(['user', 'room.roomType']);

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->has('tanggal') && $request->tanggal != '') {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // Search by user name
        if ($request->has('search') && $request->search != '') {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%');
            });
        }

        $reserves = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.bookings.index', compact('reserves'));
    }

    public function show($id)
    {
        $reserve = Reserve::with(['user', 'room.roomType'])->findOrFail($id);
        return view('admin.bookings.show', compact('reserve'));
    }

    public function updateStatus(Request $request, $id)
    {
        $reserve = Reserve::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,confirmed,canceled,finished,no-show',
        ]);

        $oldStatus = $reserve->status;
        $newStatus = $request->status;

        // Business rules untuk update status
        if ($oldStatus == 'finished' || $oldStatus == 'canceled') {
            return redirect()->back()
                ->with('error', 'Tidak dapat mengubah status booking yang sudah selesai atau dibatalkan!');
        }

        // Set confirmed_at jika status berubah ke confirmed
        if ($newStatus == 'confirmed' && $oldStatus != 'confirmed') {
            $reserve->confirmed_at = Carbon::now();
        }

        // Set kehadiran
        if ($newStatus == 'finished') {
            $reserve->kehadiran = 'hadir';
        } elseif ($newStatus == 'no-show') {
            $reserve->kehadiran = 'tidak hadir';
        }

        $reserve->status = $newStatus;
        $reserve->save();

        return redirect()->back()
            ->with('success', 'Status booking berhasil diupdate!');
    }

    public function confirm($id)
    {
        $reserve = Reserve::findOrFail($id);

        if ($reserve->status != 'pending') {
            return redirect()->back()
                ->with('error', 'Hanya booking dengan status pending yang dapat dikonfirmasi!');
        }

        $reserve->update([
            'status' => 'confirmed',
            'confirmed_at' => Carbon::now(),
        ]);

        return redirect()->back()
            ->with('success', 'Booking berhasil dikonfirmasi!');
    }

    public function cancel($id)
    {
        $reserve = Reserve::findOrFail($id);

        if ($reserve->status == 'finished') {
            return redirect()->back()
                ->with('error', 'Tidak dapat membatalkan booking yang sudah selesai!');
        }

        $reserve->update(['status' => 'canceled']);

        return redirect()->back()
            ->with('success', 'Booking berhasil dibatalkan!');
    }

    public function destroy($id)
    {
        $reserve = Reserve::findOrFail($id);
        
        // Hanya bisa hapus jika status canceled atau no-show
        if (!in_array($reserve->status, ['canceled', 'no-show'])) {
            return redirect()->back()
                ->with('error', 'Hanya booking dengan status canceled atau no-show yang dapat dihapus!');
        }

        $reserve->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil dihapus!');
    }
}