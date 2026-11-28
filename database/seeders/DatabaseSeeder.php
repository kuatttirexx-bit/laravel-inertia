<?php
// Menentukan namespace tempat kelas atau fungsi file ini berada.

namespace Database\Seeders;

// Mengimpor model User untuk data autentikasi dan profil.
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
// Mengimpor Seeder sebagai dasar pengisi data awal.
use Illuminate\Database\Seeder;

// Mendefinisikan class DatabaseSeeder beserta tanggung jawabnya.
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    // Menjalankan proses seeding data aplikasi.
    public function run(): void
    {
        // User::factory(10)->create();

        // Membuat akun pengguna contoh beserta atribut default untuk pengujian.
        User::factory()->create([
            // Memasukkan nilai untuk opsi atau field name.
            'name' => 'Test User',
            // Memvalidasi email sebagai kredensial login wajib.
            'email' => 'test@example.com',
        ]);
    }
}
