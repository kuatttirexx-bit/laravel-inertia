<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor Hash untuk mengenkripsi kata sandi.
use Illuminate\Support\Facades\Hash;
// Mengimpor Password sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Validation\Rules\Password;

// Mendefinisikan class PasswordController beserta tanggung jawabnya.
class PasswordController extends Controller
{
    /**
     * Update the user's password.
     */
    // Memvalidasi dan memperbarui entri yang dipilih.
    public function update(Request $request): RedirectResponse
    {
        // Memvalidasi field permintaan sebelum proses dilanjutkan.
        $validated = $request->validate([
            // Memasukkan nilai untuk opsi atau field current_password.
            'current_password' => ['required', 'current_password'],
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => Hash::make($validated['password']),
        ]);

        // Mengembalikan hasil sebagai respons method.
        return back();
    }
}
