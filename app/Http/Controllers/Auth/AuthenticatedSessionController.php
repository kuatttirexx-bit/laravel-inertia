<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mengimpor LoginRequest sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Requests\Auth\LoginRequest;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor fasad Auth untuk autentikasi pengguna.
use Illuminate\Support\Facades\Auth;
// Mengimpor fasad Route untuk mendaftarkan endpoint aplikasi.
use Illuminate\Support\Facades\Route;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mendefinisikan tipe respons Inertia dari controller.
use Inertia\Response;

// Mendefinisikan class AuthenticatedSessionController beserta tanggung jawabnya.
class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    // Menampilkan formulir untuk membuat entri baru.
    public function create(): Response
    {
        // Mengembalikan tampilan Inertia Auth/Login beserta datanya.
        return Inertia::render('Auth/Login', [
            // Memasukkan nilai untuk opsi atau field canResetPassword.
            'canResetPassword' => Route::has('password.request'),
            // Memasukkan nilai untuk opsi atau field status.
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    // Memvalidasi dan menyimpan entri baru ke database.
    public function store(LoginRequest $request): RedirectResponse
    {
        // Memverifikasi kredensial dan memperbarui sesi login.
        $request->authenticate();

        // Memperbarui ID sesi setelah autentikasi berhasil.
        $request->session()->regenerate();

        // Mengembalikan hasil sebagai respons method.
        return redirect()->intended(route('posts.index', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    // Menghapus entri yang dipilih.
    public function destroy(Request $request): RedirectResponse
    {
        // Mengakhiri sesi autentikasi pada guard web.
        Auth::guard('web')->logout();

        // Membatalkan sesi lama setelah akun dihapus.
        $request->session()->invalidate();

        // Memperbarui token CSRF setelah proses autentikasi.
        $request->session()->regenerateToken();

        // Mengembalikan hasil sebagai respons method.
        return redirect('/');
    }
}
