<?php

// Menetapkan ruang nama kelas pengujian.
namespace Tests\Unit;

// Mengimpor TestCase untuk mendukung pengujian.
use PHPUnit\Framework\TestCase;

// Mendefinisikan kumpulan pengujian ExampleTest.
class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    // Memastikan PHPUnit mengonfirmasi kondisi benar dasar.
    public function test_that_true_is_true(): void
    {
        // Memastikan kondisi dasar PHPUnit bernilai benar.
        $this->assertTrue(true);
    }
}
