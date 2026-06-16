<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'reserve_id',
        'invoice_number',
        'method',
        'amount',
        'status',
        'proof_image',
        'admin_note',
        'paid_at',
        'expired_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    public function reserve()
    {
        return $this->belongsTo(Reserve::class);
    }
}