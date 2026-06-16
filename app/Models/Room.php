<?php

namespace App\Models;
use App\Models\Package;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'room_name',
        'type_id',
        'status',
    ];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class, 'type_id');
    }

    public function reserves()
    {
        return $this->hasMany(Reserve::class);
    }

    public function isAvailable($tanggal, $waktu_mulai, $waktu_selesai)
    {
        if ($this->status !== 'available') {
            return false;
        }

        return !$this->reserves()
            ->where('tanggal', $tanggal)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($query) use ($waktu_mulai, $waktu_selesai) {
                $query->where('waktu_mulai', '<', $waktu_selesai)
                    ->where('waktu_selesai', '>', $waktu_mulai);
            })
            ->exists();
    }

    public function packages()
    {
    return $this->hasMany(Package::class, 'room_type_id');
    }
}