<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers;

// Mengimpor ProfileUpdateRequest sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Requests\ProfileUpdateRequest;
// Mengimpor MustVerifyEmail sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Contracts\Auth\MustVerifyEmail;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor fasad Auth untuk autentikasi pengguna.
use Illuminate\Support\Facades\Auth;
// Mengimpor fasad redirect untuk mengarahkan respons pengguna.
use Illuminate\Support\Facades\Redirect;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mendefinisikan tipe respons Inertia dari controller.
use Inertia\Response;

// Mendefinisikan controller pengelolaan profil pengguna.
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    // Mencari entri lalu menampilkan formulir pengeditannya.
    public function edit(Request $request): Response
    {
        // Mengembalikan tampilan Inertia Profile/Edit beserta datanya.
        return Inertia::render('Profile/Edit', [
            // Memasukkan nilai untuk opsi atau field mustVerifyEmail.
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            // Memasukkan nilai untuk opsi atau field status.
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    // Memvalidasi dan memperbarui entri yang dipilih.
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        // Mengisi atribut pengguna dengan data yang sudah divalidasi.
        $request->user()->fill($request->validated());

        // Menjalankan blok berikut jika kondisi ini terpenuhi.
        if ($request->user()->isDirty('email')) {
            // Mengatur ulang status verifikasi setelah email berubah.
            $request->user()->email_verified_at = null;
        }

        // Menyimpan perubahan atribut pengguna ke database.
        $request->user()->save();

        // Mengalihkan pengguna ke route profile.edit setelah aksi selesai.
        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    // Menghapus entri yang dipilih.
    public function destroy(Request $request): RedirectResponse
    {
        // Memvalidasi data form sebelum disimpan atau diperbarui.
        $request->validate([
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => ['required', 'current_password'],
        ]);

        // Menyiapkan instance pengguna untuk pembaruan atau respons.
        $user = $request->user();

        // Mengakhiri sesi autentikasi pengguna saat akun dihapus.
        Auth::logout();

        // Menghapus record post dari database.
        $user->delete();

        // Membatalkan sesi lama setelah akun dihapus.
        $request->session()->invalidate();
        // Memperbarui token CSRF setelah proses autentikasi.
        $request->session()->regenerateToken();

        // Mengembalikan hasil sebagai respons method.
        return Redirect::to('/');
    }
}
