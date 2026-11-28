<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Http\Requests;

// Mengimpor model User untuk data autentikasi dan profil.
use App\Models\User;
// Mengimpor tipe aturan validasi field permintaan.
use Illuminate\Contracts\Validation\ValidationRule;
// Mengimpor FormRequest sebagai dasar validasi permintaan.
use Illuminate\Foundation\Http\FormRequest;
// Mengimpor Rule sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Validation\Rule;

// Mendefinisikan class ProfileUpdateRequest beserta tanggung jawabnya.
class ProfileUpdateRequest extends FormRequest
{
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
            // Memasukkan nilai untuk opsi atau field name.
            'name' => ['required', 'string', 'max:255'],
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => [
                'required',
                'string',
                'lowercase',
                // Memvalidasi alamat email profil yang unik dan aktif.
                'email',
                'max:255',
                // Memastikan alamat email belum digunakan oleh pengguna lain.
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
    }
}
