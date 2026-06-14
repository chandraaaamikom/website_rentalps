<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('landing_pages', function (Blueprint $table) {
        $table->id();
        $table->string('hero_title')->nullable();     // Judul Besar
        $table->text('hero_subtitle')->nullable();    // Sub Judul
        $table->string('hero_image')->nullable();     // Path Gambar Utama
        $table->string('cta_text')->nullable();       // Teks Tombol (misal: Booking Sekarang)
        $table->string('cta_link')->nullable();       // Link Tombol
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('landing_pages');
    }
};
