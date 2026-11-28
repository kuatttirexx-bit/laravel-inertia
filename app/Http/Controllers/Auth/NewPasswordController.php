<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mengimpor PasswordReset sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Auth\Events\PasswordReset;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor Hash untuk mengenkripsi kata sandi.
use Illuminate\Support\Facades\Hash;
// Mengimpor Password sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Support\Facades\Password;
// Mengimpor helper string untuk membentuk kunci pembatasan.
use Illuminate\Support\Str;
// Mengimpor Rules sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Validation\Rules;
// Mengimpor pengecualian untuk mengirim kesalahan validasi.
use Illuminate\Validation\ValidationException;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mendefinisikan tipe respons Inertia dari controller.
use Inertia\Response;

// Mendefinisikan class NewPasswordController beserta tanggung jawabnya.
class NewPasswordController extends Controller
{
    /**
     * Display the password reset view.
     */
    // Menampilkan formulir untuk membuat entri baru.
    public function create(Request $request): Response
    {
        // Mengembalikan tampilan Inertia Auth/ResetPassword beserta datanya.
        return Inertia::render('Auth/ResetPassword', [
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => $request->email,
            // Memasukkan nilai untuk opsi atau field token.
            'token' => $request->route('token'),
        ]);
    }

    /**
     * Handle an incoming new password request.
     *
     * @throws ValidationException
     */
    // Memvalidasi dan menyimpan entri baru ke database.
    public function store(Request $request): RedirectResponse
    {
        // Memvalidasi data form sebelum disimpan atau diperbarui.
        $request->validate([
            // Memasukkan nilai untuk opsi atau field token.
            'token' => 'required',
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => 'required|email',
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        // Memperbarui kata sandi pengguna dengan kata sandi baru.
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            // Menyimpan kata sandi baru pada pengguna yang sedang mereset akun.
            function ($user) use ($request) {
                $user->forceFill([
                    // Memvalidasi kata sandi sebagai kredensial login wajib.
                    'password' => Hash::make($request->password),
                    // Memasukkan nilai untuk opsi atau field remember_token.
                    'remember_token' => Str::random(60),
                // Menyimpan perubahan atribut pengguna ke database.
                ])->save();

                // Memicu event bahwa kata sandi pengguna berhasil diperbarui.
                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        // Menjalankan blok berikut jika kondisi ini terpenuhi.
        if ($status == Password::PASSWORD_RESET) {
            // Mengembalikan hasil sebagai respons method.
            return redirect()->route('login')->with('status', __($status));
        }

        // Mengirim pesan kegagalan sebagai kesalahan validasi.
        throw ValidationException::withMessages([
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => [trans($status)],
        ]);
    }
}
