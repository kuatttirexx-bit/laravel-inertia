<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature\Auth;

// Mengimpor User untuk mendukung pengujian.
use App\Models\User;
// Mengimpor ResetPassword untuk mendukung pengujian.
use Illuminate\Auth\Notifications\ResetPassword;
// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor Notification untuk mendukung pengujian.
use Illuminate\Support\Facades\Notification;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian PasswordResetTest.
class PasswordResetTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan halaman permintaan tautan reset dapat ditampilkan.
    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        // Memanggil rute GET dan menyimpan respons halaman.
        $response = $this->get('/forgot-password');

        // Memastikan respons memakai status HTTP yang diharapkan.
        $response->assertStatus(200);
    }

    // Memastikan permintaan reset mengirim notifikasi kepada pengguna.
    public function test_reset_password_link_can_be_requested(): void
    {
        // Mensimulasikan notifikasi tanpa mengirim ke layanan nyata.
        Notification::fake();

        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim permintaan pengujian ke rute terkait.
        $this->post('/forgot-password', ['email' => $user->email]);

        // Memastikan tautan reset dikirim kepada pengguna yang tepat.
        Notification::assertSentTo($user, ResetPassword::class);
    }

    // Memastikan tautan reset membuka halaman pengaturan kata sandi.
    public function test_reset_password_screen_can_be_rendered(): void
    {
        // Mensimulasikan notifikasi tanpa mengirim ke layanan nyata.
        Notification::fake();

        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim permintaan pengujian ke rute terkait.
        $this->post('/forgot-password', ['email' => $user->email]);

        // Memastikan tautan reset dikirim kepada pengguna yang tepat.
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            // Memanggil rute GET dan menyimpan respons halaman.
            $response = $this->get('/reset-password/'.$notification->token);

            // Memastikan respons memakai status HTTP yang diharapkan.
            $response->assertStatus(200);

            // Menutup pemeriksaan callback dengan hasil valid.
            return true;
        });
    }

    // Memastikan token reset yang valid mengubah kata sandi.
    public function test_password_can_be_reset_with_valid_token(): void
    {
        // Mensimulasikan notifikasi tanpa mengirim ke layanan nyata.
        Notification::fake();

        // Membuat pengguna uji melalui model factory.
        $user = User::factory()->create();

        // Mengirim permintaan pengujian ke rute terkait.
        $this->post('/forgot-password', ['email' => $user->email]);

        // Memastikan tautan reset dikirim kepada pengguna yang tepat.
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            // Mengirim data formulir melalui permintaan POST.
            $response = $this->post('/reset-password', [
                // Menyediakan nilai pengujian untuk bidang token.
                'token' => $notification->token,
                // Menyediakan nilai pengujian untuk bidang email.
                'email' => $user->email,
                // Menyediakan nilai pengujian untuk bidang password.
                'password' => 'password',
                // Menyediakan nilai pengujian untuk bidang password_confirmation.
                'password_confirmation' => 'password',
            ]);

            $response
                // Memastikan pembaruan tidak menghasilkan kesalahan validasi.
                ->assertSessionHasNoErrors()
                // Memastikan respons mengalihkan ke halaman yang dituju.
                ->assertRedirect(route('login'));

            // Menutup pemeriksaan callback dengan hasil valid.
            return true;
        });
    }
}
