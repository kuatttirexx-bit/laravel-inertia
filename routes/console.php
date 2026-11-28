<?php
// Mengimpor Inspiring sebagai dependensi yang mendukung fungsi file ini.

use Illuminate\Foundation\Inspiring;
// Mengimpor Artisan sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Support\Facades\Artisan;

// Mendaftarkan perintah Artisan untuk menampilkan kutipan inspiratif.
Artisan::command('inspire', function () {
    // Menulis kutipan inspiratif ke terminal pemanggil perintah.
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
