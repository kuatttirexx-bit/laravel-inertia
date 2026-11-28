<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature\Auth;

// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian RegistrationTest.
class RegistrationTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan halaman pendaftaran dapat ditampilkan.
    public function test_registration_screen_can_be_rendered(): void
    {
        // Memanggil rute GET dan menyimpan respons halaman.
        $response = $this->get('/register');

        // Memastikan respons memakai status HTTP yang diharapkan.
        $response->assertStatus(200);
    }

    // Memastikan data valid membuat pengguna baru dan login.
    public function test_new_users_can_register(): void
    {
        // Mengirim data formulir melalui permintaan POST.
        $response = $this->post('/register', [
            // Menyediakan nilai pengujian untuk bidang name.
            'name' => 'Test User',
            // Menyediakan nilai pengujian untuk bidang email.
            'email' => 'test@example.com',
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'password',
            // Menyediakan nilai pengujian untuk bidang password_confirmation.
            'password_confirmation' => 'password',
        ]);

        // Memastikan pengguna berhasil diautentikasi.
        $this->assertAuthenticated();
        // Memastikan respons mengalihkan ke URL yang diharapkan.
        $response->assertRedirect(route('posts.index', absolute: false));
    }
}
