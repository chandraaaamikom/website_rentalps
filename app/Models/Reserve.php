<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'total_harga' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}