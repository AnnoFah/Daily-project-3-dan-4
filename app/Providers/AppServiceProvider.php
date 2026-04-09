<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // Import ini ditambahkan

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
        /**
         * Mengatur Laravel agar menggunakan styling Tailwind CSS
         * untuk komponen pagination (nomor halaman).
         * Ini akan memperbaiki tombol "Previous" dan "Next" yang biasanya muncul terlalu besar.
         */
        Paginator::useTailwind();
    }
}
