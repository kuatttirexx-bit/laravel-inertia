<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;

// Mendefinisikan class EmailVerificationNotificationController beserta tanggung jawabnya.
class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    // Memvalidasi dan menyimpan entri baru ke database.
    public function store(Request $request): RedirectResponse
    {
        // Menjalankan blok berikut jika kondisi ini terpenuhi.
        if ($request->user()->hasVerifiedEmail()) {
            // Mengembalikan hasil sebagai respons method.
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // Menjalankan operasi terkait pada langkah proses ini.
        $request->user()->sendEmailVerificationNotification();

        // Mengembalikan hasil sebagai respons method.
        return back()->with('status', 'verification-link-sent');
    }
}
