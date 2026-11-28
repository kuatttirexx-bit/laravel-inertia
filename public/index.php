<?php

// Mengimpor tipe aplikasi Laravel untuk anotasi variabel.
use Illuminate\Foundation\Application;
// Mengimpor objek permintaan HTTP yang masuk.
use Illuminate\Http\Request;

// Mencatat waktu mulai untuk pengukuran kinerja Laravel.
define('LARAVEL_START', microtime(true));

// Memeriksa dan menjalankan halaman pemeliharaan jika sedang aktif.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Memuat autoloader Composer agar kelas aplikasi tersedia.
require __DIR__.'/../vendor/autoload.php';

// Membuat aplikasi Laravel dari konfigurasi bootstrap.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

// Menangkap permintaan saat ini lalu meneruskannya ke aplikasi.
$app->handleRequest(Request::capture());
