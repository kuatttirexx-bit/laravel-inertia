<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace Database\Factories;

// Mengimpor Factory sebagai pembuat data model uji.
use Illuminate\Database\Eloquent\Factories\Factory;
// Mengimpor Hash untuk mengenkripsi kata sandi.
use Illuminate\Support\Facades\Hash;
// Mengimpor helper string untuk membentuk kunci pembatasan.
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
// Mendefinisikan class UserFactory beserta tanggung jawabnya.
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    // Mendefinisikan data yang dimiliki oleh kelas ini.
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    // Mendefinisikan data sampel default untuk model pengguna.
    public function definition(): array
    {
        // Mengembalikan kumpulan aturan atau data hasil pemrosesan.
        return [
            // Memasukkan nilai untuk opsi atau field name.
            'name' => fake()->name(),
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => fake()->unique()->safeEmail(),
            // Memasukkan nilai untuk opsi atau field email_verified_at.
            'email_verified_at' => now(),
            // Memvalidasi kata sandi sebagai kredensial login wajib.
            'password' => static::$password ??= Hash::make('password'),
            // Memasukkan nilai untuk opsi atau field remember_token.
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    // Menandai pengguna hasil factory sebagai belum terverifikasi.
    public function unverified(): static
    {
        // Mengembalikan hasil sebagai respons method.
        return $this->state(fn (array $attributes) => [
            // Memasukkan nilai untuk opsi atau field email_verified_at.
            'email_verified_at' => null,
        ]);
    }
}
