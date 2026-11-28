<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor fasad Auth untuk autentikasi pengguna.
use Illuminate\Support\Facades\Auth;
// Mengimpor pengecualian untuk mengirim kesalahan validasi.
use Illuminate\Validation\ValidationException;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mendefinisikan tipe respons Inertia dari controller.
use Inertia\Response;

// Mendefinisikan class ConfirmablePasswordController beserta tanggung jawabnya.
class ConfirmablePasswordController extends Controller
{
    /**
     * Show the confirm password view.
     */
    // Menampilkan formulir atau detail permintaan.
    public function show(): Response
    {
        // Mengembalikan tampilan Inertia Auth/ConfirmPassword beserta datanya.
        return Inertia::render('Auth/ConfirmPassword');
    }

    /**
     * Confirm the user's password.
     */
    // Memvalidasi dan menyimpan entri baru ke database.
    public function store(Request $request): RedirectResponse
    {
        // Menjalankan blok berikut jika kondisi ini terpenuhi.
        if (! Auth::guard('web')->validate([
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => $request->user()->email,
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => $request->password,
        ])) {
            // Mengirim pesan kegagalan sebagai kesalahan validasi.
            throw ValidationException::withMessages([
                // Memvalidasi kata sandi sebagai kredensial login wajib.
                'password' => __('auth.password'),
            ]);
        }

        // Menjalankan operasi terkait pada langkah proses ini.
        $request->session()->put('auth.password_confirmed_at', time());

        // Mengembalikan hasil sebagai respons method.
        return redirect()->intended(route('dashboard', absolute: false));
    }
}
