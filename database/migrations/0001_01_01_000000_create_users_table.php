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
        // Membuat tabel pengguna beserta data autentikasi dan identitas dasarnya.
        Schema::create('users', function (Blueprint $table) {
            // Menambahkan primary key integer dengan nilai auto increment.
            $table->id();
            // Menambahkan kolom name bertipe string pada tabel.
            $table->string('name');
            // Menambahkan kolom email bertipe string pada tabel.
            $table->string('email')->unique();
            // Menambahkan kolom email_verified_at bertipe timestamp pada tabel.
            $table->timestamp('email_verified_at')->nullable();
            // Menambahkan kolom password bertipe string pada tabel.
            $table->string('password');
            // Menambahkan kolom penyimpanan token sesi pengguna.
            $table->rememberToken();
            // Menambahkan kolom created_at dan updated_at pada tabel.
            $table->timestamps();
        });

        // Membuat tabel penyimpanan token reset kata sandi berdasarkan alamat email.
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            // Menambahkan kolom email bertipe string pada tabel.
            $table->string('email')->primary();
            // Menambahkan kolom token bertipe string pada tabel.
            $table->string('token');
            // Menambahkan kolom created_at bertipe timestamp pada tabel.
            $table->timestamp('created_at')->nullable();  
        });

        // Membuat tabel sesi untuk menyimpan riwayat sesi pengguna aktif.
        Schema::create('sessions', function (Blueprint $table) {
            // Menambahkan kolom id bertipe string pada tabel.
            $table->string('id')->primary();
            // Menambahkan foreign key yang terhubung ke tabel lain.
            $table->foreignId('user_id')->nullable()->index();
            // Menambahkan kolom ip_address bertipe string pada tabel.
            $table->string('ip_address', 45)->nullable();
            // Menambahkan kolom user_agent bertipe text pada tabel.
            $table->text('user_agent')->nullable();
            // Menambahkan kolom payload bertipe longText pada tabel.
            $table->longText('payload');
            // Menambahkan kolom last_activity bertipe integer pada tabel.
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    // Menghapus struktur tabel saat migrasi dibatalkan.
    public function down(): void
    {
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('users');
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('password_reset_tokens');
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('sessions');
    }
};
