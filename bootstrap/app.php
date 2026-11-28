<?php
// Mengimpor Application untuk konfigurasi framework.

use Illuminate\Foundation\Application;
// Mengimpor konfigurasi penanganan pengecualian.
use Illuminate\Foundation\Configuration\Exceptions;
// Mengimpor konfigurasi middleware Laravel.
use Illuminate\Foundation\Configuration\Middleware;

// Mengembalikan hasil sebagai respons method.
return Application::configure(basePath: dirname(__DIR__))
    // Mendaftarkan berkas route, command, dan health check aplikasi.
    ->withRouting(
        // Menghubungkan route HTTP web ke berkas web.php.
        web: __DIR__.'/../routes/web.php',
        // Menghubungkan route command console ke berkas console.php.
        commands: __DIR__.'/../routes/console.php',
        // Mendaftarkan endpoint pemeriksaan kesehatan aplikasi.
        health: '/up',
    )
    // Menambahkan konfigurasi middleware pada aplikasi.
    ->withMiddleware(function (Middleware $middleware) {
        // Menambahkan middleware pada seluruh permintaan web.
        $middleware->web(append: [
            // Memuat middleware Inertia untuk berbagi data halaman.
            \App\Http\Middleware\HandleInertiaRequests::class,
            // Menambahkan header preload pada aset yang dimuat.
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
        ]);

        // Menambahkan middleware pada seluruh permintaan web.
        $middleware->web(append: [
            // Memuat middleware Inertia untuk berbagi data halaman.
            App\Http\Middleware\HandleInertiaRequests::class,
        ]);
    })
    // Mendaftarkan penanganan exception khusus aplikasi.
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
