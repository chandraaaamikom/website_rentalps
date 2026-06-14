<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Reserve extends Model
{
    protected $fillable = [
        'user_id',
        'room_id',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'durasi_jam',
        'total_harga',
        'status',
        'kehadiran',
        'confirmed_at',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'confirmed_at' => 'datetime',
    ];

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    // Hitung waktu selesai
    public function calculateEndTime()
    {
        $start = Carbon::parse($this->waktu_mulai);
        $this->waktu_selesai = $start->addHours($this->durasi_jam)->format('H:i:s');
    }

    // Hitung total harga
    public function calculateTotalPrice()
    {
        $pricePerHour = $this->room->roomType->price_per_hour;
        $this->total_harga = $pricePerHour * $this->durasi_jam;
    }
}