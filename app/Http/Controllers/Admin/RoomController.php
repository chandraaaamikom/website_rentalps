<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('roomType')->paginate(10);
        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        $roomTypes = RoomType::all();
        return view('admin.rooms.create', compact('roomTypes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'room_name' => 'required|string|max:255',
            'type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Room::create($request->all());

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        $roomTypes = RoomType::all();
        return view('admin.rooms.edit', compact('room', 'roomTypes'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'room_name' => 'required|string|max:255',
            'type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:available,occupied,maintenance',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $room = Room::findOrFail($id);
        $room->update($request->all());

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room berhasil diupdate!');
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        
        // Cek apakah ada booking aktif
        if ($room->reserves()->whereIn('status', ['pending', 'confirmed'])->exists()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus room yang memiliki booking aktif!');
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('success', 'Room berhasil dihapus!');
    }
}