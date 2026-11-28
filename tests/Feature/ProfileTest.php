<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature;

// Mengimpor User untuk mendukung pengujian.
use App\Models\User;
// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian ProfileTest.
class ProfileTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan pengguna login dapat membuka halaman profil.
    public function test_profile_page_is_displayed(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        // Memastikan halaman dapat diakses dengan sukses.
        $response->assertOk();
    }

    // Memastikan perubahan nama dan email profil tersimpan.
    public function test_profile_information_can_be_updated(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                // Menyediakan nilai pengujian untuk bidang name.
                'name' => 'Test User',
                // Menyediakan nilai pengujian untuk bidang email.
                'email' => 'test@example.com',
            ]);

        $response
            // Memastikan pembaruan tidak menghasilkan kesalahan validasi.
            ->assertSessionHasNoErrors()
            // Memastikan respons mengalihkan ke halaman yang dituju.
            ->assertRedirect('/profile');

        $user->refresh();

        // Memastikan nilai profil sama dengan nilai yang disimpan.
        $this->assertSame('Test User', $user->name);
        // Memastikan nilai profil sama dengan nilai yang disimpan.
        $this->assertSame('test@example.com', $user->email);
        // Memastikan pengguna atau data hasil sudah tidak ada.
        $this->assertNull($user->email_verified_at);
    }

    // Memastikan email yang tidak berubah mempertahankan status verifikasi.
    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                // Menyediakan nilai pengujian untuk bidang name.
                'name' => 'Test User',
                // Menyediakan nilai pengujian untuk bidang email.
                'email' => $user->email,
            ]);

        $response
            // Memastikan pembaruan tidak menghasilkan kesalahan validasi.
            ->assertSessionHasNoErrors()
            // Memastikan respons mengalihkan ke halaman yang dituju.
            ->assertRedirect('/profile');

        // Memastikan pengguna atau data hasil masih ada.
        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    // Memastikan kata sandi benar menghapus akun pengguna.
    public function test_user_can_delete_their_account(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                // Menyediakan nilai pengujian untuk bidang password.
                'password' => 'password',
            ]);

        $response
            // Memastikan pembaruan tidak menghasilkan kesalahan validasi.
            ->assertSessionHasNoErrors()
            // Memastikan respons mengalihkan ke halaman yang dituju.
            ->assertRedirect('/');

        // Memastikan tidak ada pengguna yang login.
        $this->assertGuest();
        // Memastikan pengguna atau data hasil sudah tidak ada.
        $this->assertNull($user->fresh());
    }

    // Memastikan kata sandi salah menolak penghapusan akun.
    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                // Menyediakan nilai pengujian untuk bidang password.
                'password' => 'wrong-password',
            ]);

        $response
            // Memastikan validasi mengembalikan kesalahan pada bidang password.
            ->assertSessionHasErrors('password')
            // Memastikan respons mengalihkan ke halaman yang dituju.
            ->assertRedirect('/profile');

        // Memastikan pengguna atau data hasil masih ada.
        $this->assertNotNull($user->fresh());
    }
}
