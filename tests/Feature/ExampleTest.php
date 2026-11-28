<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
// Mengimpor TestCase untuk mendukung pengujian.
use Tests\TestCase;

// Mendefinisikan kumpulan pengujian ExampleTest.
class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    // Memastikan beranda aplikasi merespons dengan status berhasil.
    public function test_the_application_returns_a_successful_response(): void
    {
        // Memanggil rute GET dan menyimpan respons halaman.
        $response = $this->get('/');

        // Memastikan respons memakai status HTTP yang diharapkan.
        $response->assertStatus(200);
    }
}
