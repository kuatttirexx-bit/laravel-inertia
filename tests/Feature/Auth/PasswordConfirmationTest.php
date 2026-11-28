<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature\Auth;

// Mengimpor User untuk mendukung pengujian.
use App\Models\User;
// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian PasswordConfirmationTest.
class PasswordConfirmationTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan halaman konfirmasi kata sandi dapat ditampilkan.
    public function test_confirm_password_screen_can_be_rendered(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Memanggil rute GET dan menyimpan respons halaman.
        $response = $this->actingAs($user)->get('/confirm-password');

        // Memastikan respons memakai status HTTP yang diharapkan.
        $response->assertStatus(200);
    }

    // Memastikan kata sandi benar lolos konfirmasi.
    public function test_password_can_be_confirmed(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim data formulir melalui permintaan POST.
        $response = $this->actingAs($user)->post('/confirm-password', [
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'password',
        ]);

        // Memastikan respons mengalihkan ke URL yang diharapkan.
        $response->assertRedirect();
        // Memastikan validasi tidak menemukan kesalahan.
        $response->assertSessionHasNoErrors();
    }

    // Memastikan kata sandi salah tidak lolos konfirmasi.
    public function test_password_is_not_confirmed_with_invalid_password(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim data formulir melalui permintaan POST.
        $response = $this->actingAs($user)->post('/confirm-password', [
            // Menyediakan nilai pengujian untuk bidang password.
            'password' => 'wrong-password',
        ]);

        // Memastikan validasi menolak data yang diberikan.
        $response->assertSessionHasErrors();
    }
}
