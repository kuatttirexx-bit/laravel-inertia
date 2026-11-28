<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor Password sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Support\Facades\Password;
// Mengimpor pengecualian untuk mengirim kesalahan validasi.
use Illuminate\Validation\ValidationException;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mendefinisikan tipe respons Inertia dari controller.
use Inertia\Response;

// Mendefinisikan class PasswordResetLinkController beserta tanggung jawabnya.
class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    // Menampilkan formulir untuk membuat entri baru.
    public function create(): Response
    {
        // Mengembalikan tampilan Inertia Auth/ForgotPassword beserta datanya.
        return Inertia::render('Auth/ForgotPassword', [
            // Memasukkan nilai untuk opsi atau field status.
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    // Memvalidasi dan menyimpan entri baru ke database.
    public function store(Request $request): RedirectResponse
    {
        // Memvalidasi data form sebelum disimpan atau diperbarui.
        $request->validate([
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => 'required|email',
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        // Memperbarui kata sandi pengguna dengan kata sandi baru.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        // Menjalankan blok berikut jika kondisi ini terpenuhi.
        if ($status == Password::RESET_LINK_SENT) {
            // Mengembalikan hasil sebagai respons method.
            return back()->with('status', __($status));
        }

        // Mengirim pesan kegagalan sebagai kesalahan validasi.
        throw ValidationException::withMessages([
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => [trans($status)],
        ]);
    }
}
