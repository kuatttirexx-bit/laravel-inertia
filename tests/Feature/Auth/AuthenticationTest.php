<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature\Auth;

// Mengimpor User untuk mendukung pengujian.
use App\Models\User;
// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian AuthenticationTest.
class AuthenticationTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan halaman login dapat ditampilkan.
    public function test_login_screen_can_be_rendered(): void
    {
        // Memanggil rute GET dan menyimpan respons halaman.
        $response = $this->get('/login');

        // Memastikan respons memakai status HTTP yang diharapkan.
        $response->assertStatus(200);
    }

    // Memastikan pengguna dapat login melalui layar login.
    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim data formulir melalui permintaan POST.
        $response = $this->post('/login', [
            // Menyediakan nilai pengujian untuk bidang email.
            'email' => $user->email,
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'password',
        ]);

        // Memastikan pengguna berhasil diautentikasi.
        $this->assertAuthenticated();
        // Memastikan respons mengalihkan ke URL yang diharapkan.
        $response->assertRedirect(route('posts.index', absolute: false));
    }

    // Memastikan kata sandi salah tidak dapat digunakan untuk login.
    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim permintaan pengujian ke rute terkait.
        $this->post('/login', [
            // Menyediakan nilai pengujian untuk bidang email.
            'email' => $user->email,
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'wrong-password',
        ]);

        // Memastikan tidak ada pengguna yang login.
        $this->assertGuest();
    }

    // Memastikan logout mengakhiri sesi pengguna.
    public function test_users_can_logout(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim data formulir melalui permintaan POST.
        $response = $this->actingAs($user)->post('/logout');

        // Memastikan tidak ada pengguna yang login.
        $this->assertGuest();
        // Memastikan respons mengalihkan ke URL yang diharapkan.
        $response->assertRedirect('/');
    }
}
