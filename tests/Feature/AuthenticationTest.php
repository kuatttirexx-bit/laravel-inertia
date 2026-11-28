<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature;

// Mengimpor AssertableInertia as Assert untuk mendukung pengujian.
use Inertia\Testing\AssertableInertia as Assert;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian AuthenticationTest.
class AuthenticationTest extends TestCase
{
    // Memastikan beranda menampilkan tautan login dan pendaftaran.
    public function test_landing_page_links_to_authentication_pages(): void
    {
        // Mengirim permintaan pengujian ke rute terkait.
        $this->get('/')
            ->assertOk()
            // Memeriksa konfigurasi komponen dan properti halaman Inertia.
            ->assertInertia(fn (Assert $page) => $page
                ->component('Welcome')
                ->where('canLogin', true)
                ->where('canRegister', true));

        // Mengirim permintaan pengujian ke rute terkait.
        $this->get('/login')
            ->assertOk()
            // Memeriksa konfigurasi komponen dan properti halaman Inertia.
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Login'));

        // Mengirim permintaan pengujian ke rute terkait.
        $this->get('/register')
            ->assertOk()
            // Memeriksa konfigurasi komponen dan properti halaman Inertia.
            ->assertInertia(fn (Assert $page) => $page->component('Auth/Register'));
    }

    // Memastikan tamu dialihkan ke login sebelum membuka postingan.
    public function test_guest_cannot_access_posts(): void
    {
        // Mengirim permintaan pengujian ke rute terkait.
        $this->get('/posts')->assertRedirect('/login');
    }
}
