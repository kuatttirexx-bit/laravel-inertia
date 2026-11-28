<?php
// Mengimpor AuthenticatedSessionController sebagai dependensi yang mendukung fungsi file ini.

use App\Http\Controllers\Auth\AuthenticatedSessionController;
// Mengimpor ConfirmablePasswordController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\ConfirmablePasswordController;
// Mengimpor EmailVerificationNotificationController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
// Mengimpor EmailVerificationPromptController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\EmailVerificationPromptController;
// Mengimpor NewPasswordController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\NewPasswordController;
// Mengimpor PasswordController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\PasswordController;
// Mengimpor PasswordResetLinkController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\PasswordResetLinkController;
// Mengimpor RegisteredUserController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\RegisteredUserController;
// Mengimpor VerifyEmailController sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Auth\VerifyEmailController;
// Mengimpor fasad Route untuk mendaftarkan endpoint aplikasi.
use Illuminate\Support\Facades\Route;

// Mengelompokkan rute autentikasi untuk pengunjung.
Route::middleware('guest')->group(function () {
    // Menampilkan formulir registrasi pengguna.
    Route::get('register', [RegisteredUserController::class, 'create'])
        // Menamai route sebagai register agar dapat dirujuk aplikasi.
        ->name('register');

    // Memproses pendaftaran akun baru.
    Route::post('register', [RegisteredUserController::class, 'store']);

    // Menampilkan formulir login pengguna.
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        // Menamai route sebagai login agar dapat dirujuk aplikasi.
        ->name('login');

    // Memproses kredensial login.
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // Menampilkan permintaan tautan reset kata sandi.
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        // Menamai route sebagai password.request agar dapat dirujuk aplikasi.
        ->name('password.request');

    // Mengirim tautan reset kata sandi.
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        // Menamai route sebagai password.email agar dapat dirujuk aplikasi.
        ->name('password.email');

    // Menampilkan reset kata sandi dengan token.
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        // Menamai route sebagai password.reset agar dapat dirujuk aplikasi.
        ->name('password.reset');

    // Menyimpan kata sandi baru.
    Route::post('reset-password', [NewPasswordController::class, 'store'])
        // Menamai route sebagai password.store agar dapat dirujuk aplikasi.
        ->name('password.store');
});

// Mengelompokkan rute yang membutuhkan pengguna login.
Route::middleware('auth')->group(function () {
    // Menangani tampilan atau proses verifikasi email.
    Route::get('verify-email', EmailVerificationPromptController::class)
        // Menamai route sebagai verification.notice agar dapat dirujuk aplikasi.
        ->name('verification.notice');

    // Menangani tampilan atau proses verifikasi email.
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        // Menerapkan pembatasan atau autentikasi tambahan pada route.
        ->middleware(['signed', 'throttle:6,1'])
        // Menamai route sebagai verification.verify agar dapat dirujuk aplikasi.
        ->name('verification.verify');

    // Mengirim ulang email verifikasi.
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        // Menerapkan pembatasan atau autentikasi tambahan pada route.
        ->middleware('throttle:6,1')
        // Menamai route sebagai verification.send agar dapat dirujuk aplikasi.
        ->name('verification.send');

    // Menampilkan konfirmasi kata sandi.
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        // Menamai route sebagai password.confirm agar dapat dirujuk aplikasi.
        ->name('password.confirm');

    // Memvalidasi konfirmasi kata sandi.
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    // Memproses pembaruan kata sandi pengguna.
    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    // Mengakhiri sesi pengguna.
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        // Menamai route sebagai logout agar dapat dirujuk aplikasi.
        ->name('logout');
});
