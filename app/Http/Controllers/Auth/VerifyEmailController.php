<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mengimpor Verified sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Auth\Events\Verified;
// Mengimpor EmailVerificationRequest sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Foundation\Auth\EmailVerificationRequest;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;

// Mendefinisikan class VerifyEmailController beserta tanggung jawabnya.
class VerifyEmailController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     */
    // Menangani permintaan tunggal melalui controller ini.
    public function __invoke(EmailVerificationRequest $request): RedirectResponse
    {
        // Menjalankan blok berikut jika kondisi ini terpenuhi.
        if ($request->user()->hasVerifiedEmail()) {
            // Mengembalikan hasil sebagai respons method.
            return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
        }

        // Menjalankan blok berikut jika kondisi ini terpenuhi.
        if ($request->user()->markEmailAsVerified()) {
            // Memicu event bahwa alamat email pengguna telah berhasil diverifikasi.
            event(new Verified($request->user()));
        }

        // Mengembalikan hasil sebagai respons method.
        return redirect()->intended(route('dashboard', absolute: false).'?verified=1');
    }
}
