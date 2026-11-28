<?php
// Mengimpor kontrak dasar kelas migrasi database.

use Illuminate\Database\Migrations\Migration;
// Mengimpor Blueprint untuk mendefinisikan kolom migrasi.
use Illuminate\Database\Schema\Blueprint;
// Mengimpor Schema untuk membuat atau menghapus tabel.
use Illuminate\Support\Facades\Schema;

// Mengembalikan hasil sebagai respons method.
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Membuat atau memperbarui struktur tabel database.
    public function up(): void
    {
        // Membuat tabel utama untuk menyimpan pasangan kunci dan nilai cache.
        Schema::create('cache', function (Blueprint $table) {
            // Menambahkan kolom key bertipe string pada tabel.
            $table->string('key')->primary();
            // Menambahkan kolom value bertipe mediumText pada tabel.
            $table->mediumText('value');
            // Menambahkan kolom expiration bertipe integer pada tabel.
            $table->integer('expiration');
        });

        // Membuat tabel kunci cache atomik untuk penguncian proses sementara.
        Schema::create('cache_locks', function (Blueprint $table) {
            // Menambahkan kolom key bertipe string pada tabel.
            $table->string('key')->primary();
            // Menambahkan kolom owner bertipe string pada tabel.
            $table->string('owner');
            // Menambahkan kolom expiration bertipe integer pada tabel.
            $table->integer('expiration');
        });
    }

    /**
     * Reverse the migrations.
     */
    // Menghapus struktur tabel saat migrasi dibatalkan.
    public function down(): void
    {
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('cache');
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('cache_locks');
    }
};
