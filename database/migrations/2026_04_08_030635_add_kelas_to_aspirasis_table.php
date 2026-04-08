<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('aspirasis', function (Blueprint $table) {
        $table->string('kelas')->after('nama_siswa'); // Menambah kolom kelas
    });
}
};
