<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
// Mengimpor HasFactory sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Database\Eloquent\Factories\HasFactory;
// Mengimpor User as Authenticatable sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Foundation\Auth\User as Authenticatable;
// Mengimpor Notifiable sebagai dependensi yang mendukung fungsi file ini.
use Illuminate\Notifications\Notifiable;

// Mendefinisikan model Eloquent dan atribut data pengguna.
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    // Mendefinisikan data yang dimiliki oleh kelas ini.
    protected $fillable = [
        // Memastikan nama pengguna tersedia saat profil diperbarui.
        'name',
        // Memvalidasi alamat email profil yang unik dan aktif.
        'email',
        // Menjadikan kata sandi field yang dapat diisi atau disembunyikan.
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    // Mendefinisikan data yang dimiliki oleh kelas ini.
    protected $hidden = [
        // Menjadikan kata sandi field yang dapat diisi atau disembunyikan.
        'password',
        // Menetapkan token sesi sebagai atribut yang disembunyikan.
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    // Menentukan tipe cast otomatis untuk atribut model.
    protected function casts(): array
    {
        // Mengembalikan kumpulan aturan atau data hasil pemrosesan.
        return [
            // Memasukkan nilai untuk opsi atau field email_verified_at.
            'email_verified_at' => 'datetime',
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => 'hashed',
        ];
    }
}
