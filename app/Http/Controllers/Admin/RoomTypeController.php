<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RoomTypeController extends Controller
{
    public function index()
    {
        $roomTypes = RoomType::withCount('rooms')->paginate(10);
        return view('admin.room-types.index', compact('roomTypes'));
    }

    public function create()
    {
        return view('admin.room-types.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'type_name' => 'required|string|max:255|unique:room_types',
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        RoomType::create($request->all());

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe room berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $roomType = RoomType::findOrFail($id);
        return view('admin.room-types.edit', compact('roomType'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'type_name' => 'required|string|max:255|unique:room_types,type_name,'.$id,
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $roomType = RoomType::findOrFail($id);
        $roomType->update($request->all());

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe room berhasil diupdate!');
    }

    public function destroy($id)
    {
        $roomType = RoomType::findOrFail($id);
        
        // Cek apakah ada room yang menggunakan tipe ini
        if ($roomType->rooms()->exists()) {
            return redirect()->back()
                ->with('error', 'Tidak dapat menghapus tipe room yang masih digunakan!');
        }

        $roomType->delete();

        return redirect()->route('admin.room-types.index')
            ->with('success', 'Tipe room berhasil dihapus!');
    }
}