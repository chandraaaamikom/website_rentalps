<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reserve;
use Illuminate\Http\Request;
use Carbon\Carbon; // Tambahan: Import library waktu

class HistoryController extends Controller
{
    public function index()
    {
        // === TAMBAHAN BARU: UPDATE STATUS OTOMATIS ===
        $now = Carbon::now();

        // Cari booking status 'confirmed' yang waktunya sudah lewat, lalu ubah jadi 'finished'
        Reserve::where('status', 'confirmed')
            ->where(function ($query) use ($now) {
                // Kondisi 1: Tanggal sudah lewat (kemarin, lusa lalu, dst)
                $query->where('tanggal', '<', $now->toDateString())
                // Kondisi 2: Tanggal HARI INI, tapi JAM selesai sudah lewat
                      ->orWhere(function ($subQuery) use ($now) {
                          $subQuery->where('tanggal', $now->toDateString())
                                   ->where('waktu_selesai', '<=', $now->format('H:i:s'));
                      });
            })
            ->update(['status' => 'finished']);
        // === BATAS AKHIR TAMBAHAN ===


        // === KODE ASLI ANDA (TIDAK BERUBAH) ===
        $reserves = Reserve::with(['room.roomType'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.history', compact('reserves'));
    }

    public function cancel($id)
    {
        $reserve = Reserve::where('user_id', auth()->id())
            ->where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();

        $reserve->update(['status' => 'canceled']);

        return redirect()->back()->with('success', 'Booking berhasil dibatalkan');
    }
}