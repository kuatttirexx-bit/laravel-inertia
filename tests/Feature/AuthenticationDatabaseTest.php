<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature;

// Mengimpor User untuk mendukung pengujian.
use App\Models\User;
// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor RequiresPhpExtension untuk mendukung pengujian.
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

#[RequiresPhpExtension('pdo_sqlite')]
// Mendefinisikan kumpulan pengujian AuthenticationDatabaseTest.
class AuthenticationDatabaseTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan pendaftaran valid membuat pengguna dan membuka postingan.
    public function test_user_can_register_and_reaches_posts(): void
    {
        // Mengirim data formulir melalui permintaan POST.
        $response = $this->post('/register', [
            // Menyediakan nilai pengujian untuk bidang name.
            'name' => 'Taylor Otwell',
            // Menyediakan nilai pengujian untuk bidang email.
            'email' => 'taylor@example.com',
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'password',
            // Menyediakan nilai pengujian untuk bidang password_confirmation.
            'password_confirmation' => 'password',
        ]);

        // Memastikan respons mengalihkan ke URL yang diharapkan.
        $response->assertRedirect('/posts');
        // Memastikan pengguna berhasil diautentikasi.
        $this->assertAuthenticated();
        // Memastikan rekaman pengguna tersimpan pada database.
        $this->assertDatabaseHas('users', ['email' => 'taylor@example.com']);
    }

    // Memastikan pengguna dapat login, membuka postingan, lalu logout.
    public function test_user_can_log_in_and_log_out(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create([
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'password',
        ]);

        // Mengirim permintaan pengujian ke rute terkait.
        $this->post('/login', [
            // Menyediakan nilai pengujian untuk bidang email.
            'email' => $user->email,
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'password',
        ])->assertRedirect('/posts');

        // Memastikan sesi login sebagai pengguna uji yang benar.
        $this->assertAuthenticatedAs($user);
        // Mengirim permintaan pengujian ke rute terkait.
        $this->get('/posts')->assertOk();

        // Mengirim permintaan pengujian ke rute terkait.
        $this->post('/logout')->assertRedirect('/');
        // Memastikan tidak ada pengguna yang login.
        $this->assertGuest();
    }

    // Memastikan konfirmasi kata sandi yang berbeda ditolak.
    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->from('/register')->post('/register', [
            // Menyediakan nilai pengujian untuk bidang name.
            'name' => 'Taylor Otwell',
            // Menyediakan nilai pengujian untuk bidang email.
            'email' => 'taylor@example.com',
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'password',
            // Menyediakan nilai pengujian untuk bidang password_confirmation.
            'password_confirmation' => 'different-password',
        ])->assertSessionHasErrors('password');
    }
}
