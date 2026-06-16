<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\RoomType;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = Package::with('roomType')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('package_name', 'like', '%' . $search . '%')
                    ->orWhere('day_type', 'like', '%' . $search . '%')
                    ->orWhereHas('roomType', function ($roomTypeQuery) use ($search) {
                        $roomTypeQuery->where('type_name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' ? 1 : 0);
        }

        if ($request->filled('room_type_id')) {
            $query->where('room_type_id', $request->room_type_id);
        }

        $packages = $query->paginate(10)->withQueryString();
        $roomTypes = RoomType::orderBy('type_name')->get();

        $stats = [
            'total' => Package::count(),
            'active' => Package::where('is_active', 1)->count(),
            'inactive' => Package::where('is_active', 0)->count(),
            'avg_price' => Package::avg('price') ?? 0,
        ];

        return view('admin.packages.index', compact('packages', 'roomTypes', 'stats'));
    }

    public function create()
    {
        $roomTypes = RoomType::orderBy('type_name')->get();

        return view('admin.packages.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'package_name' => 'required|string|max:255',
            'duration_hours' => 'required|integer|min:1|max:24',
            'price' => 'required|numeric|min:0',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'day_type' => 'required|in:all,weekday,weekend',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        Package::create([
            'room_type_id' => $request->room_type_id,
            'package_name' => $request->package_name,
            'duration_hours' => $request->duration_hours,
            'price' => $request->price,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'day_type' => $request->day_type,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket harga berhasil ditambahkan.');
    }

    public function edit(Package $package)
    {
        $roomTypes = RoomType::orderBy('type_name')->get();

        return view('admin.packages.edit', compact('package', 'roomTypes'));
    }

    public function update(Request $request, Package $package)
    {
        $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'package_name' => 'required|string|max:255',
            'duration_hours' => 'required|integer|min:1|max:24',
            'price' => 'required|numeric|min:0',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'day_type' => 'required|in:all,weekday,weekend',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'nullable|boolean',
        ]);

        $package->update([
            'room_type_id' => $request->room_type_id,
            'package_name' => $request->package_name,
            'duration_hours' => $request->duration_hours,
            'price' => $request->price,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'day_type' => $request->day_type,
            'description' => $request->description,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket harga berhasil diperbarui.');
    }

    public function toggle(Package $package)
    {
        $package->update([
            'is_active' => !$package->is_active,
        ]);

        return redirect()->back()
            ->with('success', 'Status paket berhasil diubah.');
    }

    public function destroy(Package $package)
    {
        $package->delete();

        return redirect()->route('admin.packages.index')
            ->with('success', 'Paket harga berhasil dihapus.');
    }
}