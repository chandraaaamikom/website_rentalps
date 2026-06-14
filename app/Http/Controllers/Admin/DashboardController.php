<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reserve;
use App\Models\Room;
use App\Models\User;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik
        $totalUsers = User::where('role', 'user')->count();
        $totalRooms = Room::count();
        $totalBookings = Reserve::count();
        $pendingBookings = Reserve::where('status', 'pending')->count();
        
        // Booking hari ini
        $todayBookings = Reserve::with(['user', 'room.roomType'])
            ->whereDate('tanggal', Carbon::today())
            ->orderBy('waktu_mulai')
            ->get();

        // Booking terbaru
        $recentBookings = Reserve::with(['user', 'room.roomType'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Revenue bulan ini
        $monthlyRevenue = Reserve::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->whereIn('status', ['confirmed', 'finished'])
            ->sum('total_harga');

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalRooms',
            'totalBookings',
            'pendingBookings',
            'todayBookings',
            'recentBookings',
            'monthlyRevenue'
        ));
    }
}