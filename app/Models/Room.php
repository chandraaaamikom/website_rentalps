<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_name',
        'type_id',
        'status',
    ];

    // Relasi ke RoomType
    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'type_id');
    }

    // Relasi ke Reserves
    public function reserves()
    {
        return $this->hasMany(Reserve::class);
    }

    // Check ketersediaan
    public function isAvailable($tanggal, $waktu_mulai, $waktu_selesai)
    {
        return !$this->reserves()
            ->where('tanggal', $tanggal)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($waktu_mulai, $waktu_selesai) {
                $query->whereBetween('waktu_mulai', [$waktu_mulai, $waktu_selesai])
                    ->orWhereBetween('waktu_selesai', [$waktu_mulai, $waktu_selesai])
                    ->orWhere(function ($q) use ($waktu_mulai, $waktu_selesai) {
                        $q->where('waktu_mulai', '<=', $waktu_mulai)
                          ->where('waktu_selesai', '>=', $waktu_selesai);
                    });
            })
            ->exists();
    }
}