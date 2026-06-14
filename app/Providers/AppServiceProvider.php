<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // <--- PENTING: Tambahkan baris ini

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Baris ini memaksa Laravel menggunakan gaya Bootstrap 5
        // sehingga tanda panah kembali normal (kecil dan rapi)
        Paginator::useBootstrapFive(); 
    }
}