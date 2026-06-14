<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = [
        'type_name',
        'price_per_hour',
        'description',
    ];

    // Relasi
    public function rooms()
    {
        return $this->hasMany(Room::class, 'type_id');
    }
}