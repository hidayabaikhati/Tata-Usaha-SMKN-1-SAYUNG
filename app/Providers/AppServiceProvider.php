<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // Tambahkan baris ini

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
        // Gunakan Bootstrap 5 untuk tampilan pagination
        Paginator::useBootstrapFive();
        
        // Catatan: Jika template Anda menggunakan Bootstrap 4,
        // ubah kode di atas menjadi: Paginator::useBootstrap();
    }
}