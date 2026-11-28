<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Providers;

// Mengimpor Vite sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Support\Facades\Vite;
// Mengimpor ServiceProvider sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Support\ServiceProvider;

// Mendefinisikan class AppServiceProvider beserta tanggung jawabnya.
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    // Mendaftarkan layanan aplikasi saat container boot.
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    // Menjalankan konfigurasi awal saat aplikasi siap.
    public function boot(): void
    {
        // Memuat ulang aset Vite lebih awal untuk mengurangi jeda.
        Vite::prefetch(concurrency: 3);
    }
}
