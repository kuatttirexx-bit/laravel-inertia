<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mendefinisikan tipe respons Inertia dari controller.
use Inertia\Response;

// Mendefinisikan class EmailVerificationPromptController beserta tanggung jawabnya.
class EmailVerificationPromptController extends Controller
{
    /**
     * Display the email verification prompt.
     */
    // Menangani permintaan tunggal melalui controller ini.
    public function __invoke(Request $request): RedirectResponse|Response
    {
        // Mengembalikan hasil sebagai respons method.
        return $request->user()->hasVerifiedEmail()
                    ? redirect()->intended(route('dashboard', absolute: false))
                    // Menjalankan operasi terkait pada langkah proses ini.
                    : Inertia::render('Auth/VerifyEmail', ['status' => session('status')]);
    }
}
