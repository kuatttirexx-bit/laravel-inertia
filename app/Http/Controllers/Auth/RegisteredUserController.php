<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Controllers\Auth;

// Mengimpor Controller sebagai dependensi yang mendukung fungsi file ini.
use App\Http\Controllers\Controller;
// Mengimpor model User untuk data autentikasi dan profil.
use App\Models\User;
// Mengimpor Registered sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Auth\Events\Registered;
// Mendefinisikan tipe respons pengalihan controller.
use Illuminate\Http\RedirectResponse;
// Mengimpor tipe permintaan HTTP untuk membaca data form.
use Illuminate\Http\Request;
// Mengimpor fasad Auth untuk autentikasi pengguna.
use Illuminate\Support\Facades\Auth;
// Mengimpor Hash untuk mengenkripsi kata sandi.
use Illuminate\Support\Facades\Hash;
// Mengimpor Rules sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Validation\Rules;
// Mengimpor pengecualian untuk mengirim kesalahan validasi.
use Illuminate\Validation\ValidationException;
// Mengimpor Inertia untuk merender halaman Vue dari Laravel.
use Inertia\Inertia;
// Mendefinisikan tipe respons Inertia dari controller.
use Inertia\Response;

// Mendefinisikan class RegisteredUserController beserta tanggung jawabnya.
class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    // Menampilkan formulir untuk membuat entri baru.
    public function create(): Response
    {
        // Mengembalikan tampilan Inertia Auth/Register beserta datanya.
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    // Memvalidasi dan menyimpan entri baru ke database.
    public function store(Request $request): RedirectResponse
    {
        // Memvalidasi data form sebelum disimpan atau diperbarui.
        $request->validate([
            // Memasukkan nilai untuk opsi atau field name.
            'name' => 'required|string|max:255',
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Menyiapkan instance pengguna untuk pembaruan atau respons.
        $user = User::create([
            // Memasukkan nilai untuk opsi atau field name.
            'name' => $request->name,
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => $request->email,
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => Hash::make($request->password),
        ]);

        // Memicu event bahwa pengguna baru telah berhasil didaftarkan.
        event(new Registered($user));

        // Menjalankan operasi terkait pada langkah proses ini.
        Auth::login($user);

        // Mengembalikan hasil sebagai respons method.
        return redirect(route('posts.index', absolute: false));
    }
}
