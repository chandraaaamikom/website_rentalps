<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LandingPage;
use App\Models\LandingFacility;
use App\Models\LandingGame;
use App\Models\LandingRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LandingPageController extends Controller
{
    public function edit()
    {
        // Ambil data settings utama
        $landing = LandingPage::firstOrCreate([], ['hero_title' => 'Selamat Datang']);

        // Ambil data komponen lainnya
        $facilities = LandingFacility::all();
        $games = LandingGame::all();
        $rooms = LandingRoom::all();

        return view('admin.landing.edit', compact('landing', 'facilities', 'games', 'rooms'));
    }

    public function update(Request $request)
    {
        // 1. VALIDASI DATA UTAMA
        $request->validate([
            'hero_title' => 'nullable|string',
            // Ubah max:2048 menjadi max:5120 (5MB)
            'hero_image' => 'nullable|image|max:20480',
            'maps_iframe' => 'nullable|string',

            // Validasi untuk array input (fasilitas, games, rooms)
            // Ubah semua max:2048 di bawah ini juga
            'facilities.*.image' => 'nullable|image|max:5120',
            'games.*.image' => 'nullable|image|max:5120',
            'rooms.*.image' => 'nullable|image|max:5120',
        ]);

        // 2. UPDATE SETTINGS UTAMA (Hero, Maps, Footer)
        $landing = LandingPage::first();
        $data = $request->only([
            'hero_title',
            'hero_subtitle',
            'cta_text',
            'cta_link',
            'maps_iframe',
            'footer_address',
            'footer_phone',
            'footer_email',
            'footer_hours_weekday',
            'footer_hours_weekend'
        ]);

        // Upload Hero Image jika ada
        if ($request->hasFile('hero_image')) {
            if ($landing->hero_image)
                Storage::disk('public')->delete($landing->hero_image);
            $data['hero_image'] = $request->file('hero_image')->store('landing/hero', 'public');
        }
        $landing->update($data);

        // 3. FUNGSI HELPER UNTUK UPDATE KOMPONEN BERULANG
        $this->updateComponents($request, 'facilities', LandingFacility::class, 'landing/facilities');
        $this->updateComponents($request, 'games', LandingGame::class, 'landing/games');
        $this->updateComponents($request, 'rooms', LandingRoom::class, 'landing/rooms');

        return redirect()->back()->with('success', 'Semua data halaman welcome berhasil diperbarui!');
    }

    // Fungsi bantuan untuk menangani update data berulang (Fasilitas, Game, Room)
    private function updateComponents(Request $request, $inputName, $modelClass, $storagePath)
    {
        $items = $request->input($inputName, []); // Ambil data array dari form
        $existingIds = [];

        foreach ($items as $id => $itemData) {
            // Cek apakah ini data baru (ID nya string 'new_...') atau data lama (ID nya angka)
            if (str_starts_with($id, 'new_')) {
                // INI DATA BARU, Create
                $newItem = new $modelClass();
                $newItem->title = $itemData['title'] ?? '';
                if ($request->hasFile("{$inputName}.{$id}.image")) {
                    $newItem->image_path = $request->file("{$inputName}.{$id}.image")->store($storagePath, 'public');
                }
                $newItem->save();
                $existingIds[] = $newItem->id;
            } else {
                // INI DATA LAMA, Update
                $item = $modelClass::find($id);
                if ($item) {
                    $item->title = $itemData['title'] ?? $item->title;
                    // Cek jika ada file gambar baru diupload untuk item ini
                    if ($request->hasFile("{$inputName}.{$id}.image")) {
                        if ($item->image_path)
                            Storage::disk('public')->delete($item->image_path);
                        $item->image_path = $request->file("{$inputName}.{$id}.image")->store($storagePath, 'public');
                    }
                    $item->save();
                    $existingIds[] = $item->id;
                }
            }
        }

        // Hapus item yang tidak ada di form request (artinya dihapus oleh user di form)
        // Jika di form kosong, jangan hapus semua, kecuali memang diniatkan.
        // Logika ini tricky, untuk keamanan sementara kita disable delete otomatis via sync.
        // User hanya bisa edit title/gambar atau tambah baru.
        // $modelClass::whereNotIn('id', $existingIds)->delete();
    }
}