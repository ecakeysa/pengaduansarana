<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk membuat tabel aspirasis.
     */
    public function up(): void
    {
        Schema::create('aspirasis', function (Blueprint $table) {
            // ID otomatis (Primary Key)
            $table->id();

            // Data Siswa
            $table->string('nisn', 20);
            $table->string('nama_siswa', 100);

            // Detail Pengaduan
            $table->enum('kategori', ['Kelistrikan', 'Kebersihan', 'Infrastruktur', 'Lainnya']);
            $table->text('deskripsi');
            $table->string('foto')->nullable(); // nullable berarti boleh dikosongkan

            // Status & Respon Admin
            $table->enum('status', ['Pending', 'Proses', 'Selesai'])->default('Pending');
            $table->text('feedback')->nullable();

            // Kolom created_at (kapan lapor) & updated_at (kapan direspon)
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi (Hapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('aspirasis');
    }
};