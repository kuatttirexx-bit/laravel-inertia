<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Requests\Auth;

// Mengimpor event yang dipicu saat percobaan login berlebihan.
use Illuminate\Auth\Events\Lockout;
// Mengimpor tipe aturan validasi field permintaan.
use Illuminate\Contracts\Validation\ValidationRule;
// Mengimpor FormRequest sebagai dasar validasi permintaan.
use Illuminate\Foundation\Http\FormRequest;
// Mengimpor fasad Auth untuk autentikasi pengguna.
use Illuminate\Support\Facades\Auth;
// Mengimpor pembatas percobaan autentikasi.
use Illuminate\Support\Facades\RateLimiter;
// Mengimpor helper string untuk membentuk kunci pembatasan.
use Illuminate\Support\Str;
// Mengimpor pengecualian untuk mengirim kesalahan validasi.
use Illuminate\Validation\ValidationException;

// Mendefinisikan validasi dan pembatasan permintaan login.
class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    // Menentukan apakah permintaan ini diizinkan.
    public function authorize(): bool
    {
        // Menetapkan bahwa permintaan saat ini diizinkan.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    // Menetapkan aturan validasi untuk input permintaan.
    public function rules(): array
    {
        // Mengembalikan kumpulan aturan atau data hasil pemrosesan.
        return [
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => ['required', 'string', 'email'],
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    // Memverifikasi kredensial dan membatasi percobaan login.
    public function authenticate(): void
    {
        // Memeriksa apakah percobaan login masih dalam batas.
        $this->ensureIsNotRateLimited();

        // Memproses autentikasi berdasarkan kredensial dan opsi remember.
        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            // Menambah penghitung percobaan login yang gagal.
            RateLimiter::hit($this->throttleKey());

            // Mengirim pesan kegagalan sebagai kesalahan validasi.
            throw ValidationException::withMessages([
                // Memvalidasi email sebagai kredensial login wajib.
                'email' => trans('auth.failed'),
            ]);
        }

        // Mereset penghitung setelah autentikasi berhasil.
        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    // Menghentikan login saat batas percobaan terlampaui.
    public function ensureIsNotRateLimited(): void
    {
        // Memeriksa apakah percobaan login telah melebihi batas.
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            // Menjalankan operasi terkait pada langkah proses ini.
            return;
        }

        // Memicu event lockout atas percobaan login berlebihan.
        event(new Lockout($this));

        // Mengambil durasi tunggu sebelum percobaan login diizinkan lagi.
        $seconds = RateLimiter::availableIn($this->throttleKey());

        // Mengirim pesan kegagalan sebagai kesalahan validasi.
        throw ValidationException::withMessages([
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => trans('auth.throttle', [
                // Menentukan durasi tunggu pembatasan dalam detik.
                'seconds' => $seconds,
                // Mengubah durasi tunggu pembatasan menjadi menit.
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    // Membentuk kunci pembatasan dari email dan alamat IP.
    public function throttleKey(): string
    {
        // Mengembalikan kunci pembatasan login yang unik.
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
