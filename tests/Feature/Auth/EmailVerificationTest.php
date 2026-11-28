<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature\Auth;

// Mengimpor User untuk mendukung pengujian.
use App\Models\User;
// Mengimpor Verified untuk mendukung pengujian.
use Illuminate\Auth\Events\Verified;
// Mengimpor RefreshDatabase untuk mendukung pengujian.
use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor Event untuk mendukung pengujian.
use Illuminate\Support\Facades\Event;
// Mengimpor URL untuk mendukung pengujian.
use Illuminate\Support\Facades\URL;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian EmailVerificationTest.
class EmailVerificationTest extends TestCase
{
    // Mengosongkan dan memuat ulang database sebelum pengujian.
    use RefreshDatabase;

    // Memastikan halaman verifikasi email dapat ditampilkan.
    public function test_email_verification_screen_can_be_rendered(): void
    {
        // Membuat pengguna uji yang belum memverifikasi email.
        $user = User::factory()->unverified()->create();

        // Memanggil rute GET dan menyimpan respons halaman.
        $response = $this->actingAs($user)->get('/verify-email');

        // Memastikan respons memakai status HTTP yang diharapkan.
        $response->assertStatus(200);
    }

    // Memastikan tautan valid dapat memverifikasi email pengguna.
    public function test_email_can_be_verified(): void
    {
        // Membuat pengguna uji yang belum memverifikasi email.
        $user = User::factory()->unverified()->create();

        // Menangkap event aplikasi untuk diperiksa oleh pengujian.
        Event::fake();

        // Membentuk tautan verifikasi bertanda tangan yang berlaku sementara.
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // Memanggil rute GET dan menyimpan respons halaman.
        $response = $this->actingAs($user)->get($verificationUrl);

        // Memastikan event verifikasi email telah dikirim.
        Event::assertDispatched(Verified::class);
        // Memastikan email pengguna sekarang ditandai sudah terverifikasi.
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        // Memastikan respons mengalihkan ke URL yang diharapkan.
        $response->assertRedirect(route('dashboard', absolute: false).'?verified=1');
    }

    // Memastikan hash email yang salah tidak memverifikasi akun.
    public function test_email_is_not_verified_with_invalid_hash(): void
    {
        // Membuat pengguna uji yang belum memverifikasi email.
        $user = User::factory()->unverified()->create();

        // Membentuk tautan verifikasi bertanda tangan yang berlaku sementara.
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1('wrong-email')]
        );

        $this->actingAs($user)->get($verificationUrl);

        // Memastikan status verifikasi email tetap salah.
        $this->assertFalse($user->fresh()->hasVerifiedEmail());
    }
}
