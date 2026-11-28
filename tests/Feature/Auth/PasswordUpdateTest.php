<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature\Auth;

// Mengimpor User untuk mendukung pengujian.
use App\Models\User;
// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor Hash untuk mendukung pengujian.
use Illuminate\Support\Facades\Hash;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian PasswordUpdateTest.
class PasswordUpdateTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan kata sandi lama yang benar dapat diperbarui.
    public function test_password_can_be_updated(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                // Menyediakan nilai pengujian untuk bidang current_password.
                'current_password' => 'password',
                // Menyediakan nilai pengujian untuk bidang password.
                'password' => 'new-password',
                // Menyediakan nilai pengujian untuk bidang password_confirmation.
                'password_confirmation' => 'new-password',
            ]);

        $response
            // Memastikan pembaruan tidak menghasilkan kesalahan validasi.
            ->assertSessionHasNoErrors()
            // Memastikan respons mengalihkan ke halaman yang dituju.
            ->assertRedirect('/profile');

        // Memastikan kata sandi baru cocok dengan hash yang tersimpan.
        $this->assertTrue(Hash::check('new-password', $user->refresh()->password));
    }

    // Memastikan kata sandi lama yang salah ditolak.
    public function test_correct_password_must_be_provided_to_update_password(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                // Menyediakan nilai pengujian untuk bidang current_password.
                'current_password' => 'wrong-password',
                // Menyediakan nilai pengujian untuk bidang password.
                'password' => 'new-password',
                // Menyediakan nilai pengujian untuk bidang password_confirmation.
                'password_confirmation' => 'new-password',
            ]);

        $response
            // Memastikan validasi mengembalikan kesalahan pada bidang current_password.
            ->assertSessionHasErrors('current_password')
            // Memastikan respons mengalihkan ke halaman yang dituju.
            ->assertRedirect('/profile');
    }
}
