<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
{
    // ... kode sebelumnya (Schema::table landing_pages) ...

    // 2. Tabel Fasilitas (Facilities)
    Schema::create('landing_facilities', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable(); // Bolehkan title kosong (opsional)
        $table->string('image_path')->nullable(); // <--- TAMBAHKAN nullable() DISINI
        $table->timestamps();
    });

    // 3. Tabel Game Favorit (Games)
    Schema::create('landing_games', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable();
        $table->string('image_path')->nullable(); // <--- TAMBAHKAN nullable() DISINI
        $table->timestamps();
    });

    // 4. Tabel Preview Ruangan (Room Previews)
    Schema::create('landing_rooms', function (Blueprint $table) {
        $table->id();
        $table->string('title')->nullable();
        $table->string('image_path')->nullable(); // <--- TAMBAHKAN nullable() DISINI
        $table->timestamps();
    });
}
    public function down()
    {
        Schema::dropIfExists('landing_rooms');
        Schema::dropIfExists('landing_games');
        Schema::dropIfExists('landing_facilities');
        
        Schema::table('landing_pages', function (Blueprint $table) {
            $table->dropColumn([
                'maps_iframe', 
                'footer_address', 
                'footer_phone', 
                'footer_email', 
                'footer_hours_weekday', 
                'footer_hours_weekend'
            ]);
        });
    }
};