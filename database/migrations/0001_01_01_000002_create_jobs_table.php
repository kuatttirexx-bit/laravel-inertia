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
        // Membuat tabel antrean untuk menyimpan pekerjaan yang menunggu dieksekusi.
        Schema::create('jobs', function (Blueprint $table) {
            // Menambahkan primary key integer dengan nilai auto increment.
            $table->id();
            // Menambahkan kolom queue bertipe string pada tabel.
            $table->string('queue')->index();
            // Menambahkan kolom payload bertipe longText pada tabel.
            $table->longText('payload');
            // Menambahkan kolom attempts bertipe unsignedTinyInteger pada tabel.
            $table->unsignedTinyInteger('attempts');
            // Menambahkan kolom reserved_at bertipe unsignedInteger pada tabel.
            $table->unsignedInteger('reserved_at')->nullable();
            // Menambahkan kolom available_at bertipe unsignedInteger pada tabel.
            $table->unsignedInteger('available_at');
            // Menambahkan kolom created_at bertipe unsignedInteger pada tabel.
            $table->unsignedInteger('created_at');
        });

        // Membuat tabel batch untuk melacak kumpulan pekerjaan dalam satu proses.
        Schema::create('job_batches', function (Blueprint $table) {
            // Menambahkan kolom id bertipe string pada tabel.
            $table->string('id')->primary();
            // Menambahkan kolom name bertipe string pada tabel.
            $table->string('name');
            // Menambahkan kolom total_jobs bertipe integer pada tabel.
            $table->integer('total_jobs');
            // Menambahkan kolom pending_jobs bertipe integer pada tabel.
            $table->integer('pending_jobs');
            // Menambahkan kolom failed_jobs bertipe integer pada tabel.
            $table->integer('failed_jobs');
            // Menambahkan kolom failed_job_ids bertipe longText pada tabel.
            $table->longText('failed_job_ids');
            // Menambahkan kolom options bertipe mediumText pada tabel.
            $table->mediumText('options')->nullable();
            // Menambahkan kolom cancelled_at bertipe integer pada tabel.
            $table->integer('cancelled_at')->nullable();
            // Menambahkan kolom created_at bertipe integer pada tabel.
            $table->integer('created_at');
            // Menambahkan kolom finished_at bertipe integer pada tabel.
            $table->integer('finished_at')->nullable();
        });

        // Membuat tabel untuk mencatat pekerjaan antrean yang gagal dieksekusi.
        Schema::create('failed_jobs', function (Blueprint $table) {
            // Menambahkan primary key integer dengan nilai auto increment.
            $table->id();
            // Menambahkan kolom uuid bertipe string pada tabel.
            $table->string('uuid')->unique();
            // Menambahkan kolom connection bertipe text pada tabel.
            $table->text('connection');
            // Menambahkan kolom queue bertipe text pada tabel.
            $table->text('queue');
            // Menambahkan kolom payload bertipe longText pada tabel.
            $table->longText('payload');
            // Menambahkan kolom exception bertipe longText pada tabel.
            $table->longText('exception');
            // Menambahkan kolom failed_at bertipe timestamp pada tabel.
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    // Menghapus struktur tabel saat migrasi dibatalkan.
    public function down(): void
    {
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('jobs');
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('job_batches');
        // Menghapus tabel jika ada saat migrasi dibatalkan.
        Schema::dropIfExists('failed_jobs');
    }
};
