<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Middleware;

// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor konfigurasi middleware Laravel.
use Inertia\Middleware;

// Mendefinisikan class HandleInertiaRequests beserta tanggung jawabnya.
class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    // Mendefinisikan data yang dimiliki oleh kelas ini.
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    // Mengembalikan versi aset untuk pembaruan cache.
    public function version(Request $request): ?string
    {
        // Mengembalikan hasil sebagai respons method.
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    // Berbagi data pengguna dan konfigurasi ke halaman Inertia.
    public function share(Request $request): array
    {
        // Mengembalikan kumpulan aturan atau data hasil pemrosesan.
        return [
            // Meneruskan argumen sisanya ke pemanggilan berikutnya.
            ...parent::share($request),
            // Memasukkan nilai untuk opsi atau field auth.
            'auth' => [
                // Memasukkan nilai untuk opsi atau field user.
                'user' => $request->user(),
            ],
        ];
    }
}
