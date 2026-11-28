<?php
// Mengimpor controller untuk mengedit dan menghapus profil.

use App\Http\Controllers\ProfileController;
// Mengimpor controller CRUD untuk mengelola posting.
use App\Http\Controllers\PostController;
// Mengimpor Application untuk konfigurasi framework.
use Illuminate\Foundation\Application;
// Mengimpor fasad Route untuk mendaftarkan endpoint aplikasi.
use Illuminate\Support\Facades\Route;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;

// Mendaftarkan beranda beserta data dukungan Inertia.
Route::get('/', function () {
    // Mengembalikan tampilan Inertia Welcome beserta datanya.
    return Inertia::render('Welcome', [
        // Mengirim status ketersediaan tautan login.
        'canLogin' => Route::has('login'),
        // Mengirim status ketersediaan tautan registrasi.
        'canRegister' => Route::has('register'),
        // Mengirim versi Laravel ke halaman beranda.
        'laravelVersion' => Application::VERSION,
        // Mengirim versi PHP ke halaman beranda.
        'phpVersion' => PHP_VERSION,
    ]);
})->name('welcome');

// Mendaftarkan dasbor untuk pengguna terautentikasi.
Route::get('/dashboard', function () {
    // Mengembalikan tampilan Inertia Dashboard beserta datanya.
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Mengelompokkan rute yang membutuhkan pengguna login.
Route::middleware('auth')->group(function () {
    // Membuka formulir edit profil pengguna.
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    // Memproses pembaruan profil pengguna.
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    // Memproses penghapusan profil pengguna.
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Mendaftarkan rute CRUD posting kecuali tampilan tunggal.
    Route::resource('/posts', PostController::class)->except(['show']);
});

// Memuat berkas route autentikasi ke aplikasi.
require __DIR__.'/auth.php';
