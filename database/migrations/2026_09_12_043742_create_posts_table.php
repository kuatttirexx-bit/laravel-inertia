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
        // Membuat tabel posting beserta judul, isi, dan waktu pencatatannya.
        Schema::create('posts', function (Blueprint $table) {
            // Menambahkan primary key integer dengan nilai auto increment.
            $table->id();
            // Menambahkan kolom title bertipe string pada tabel.
            $table->string('title');
            // Menambahkan kolom content bertipe text pada tabel.
            $table->text('content');
            // Menambahkan kolom created_at dan updated_at pada tabel.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    // Menghapus struktur tabel saat migrasi dibatalkan.
    public function down(): void
    {
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('posts');
    }
};
