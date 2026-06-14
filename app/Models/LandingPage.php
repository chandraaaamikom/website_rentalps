<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'cta_text',
        'cta_link',
        // Tambahan baru
        'maps_iframe',
        'footer_address',
        'footer_phone',
        'footer_email',
        'footer_hours_weekday',
        'footer_hours_weekend',
    ];
}