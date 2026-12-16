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
        Schema::create('pegawais', function (Blueprint $table) {
        $table->id();
        $table->string('nip', 30)->unique();
        $table->string('nama_lengkap', 120);
        $table->string('email', 120)->unique();
        $table->string('no_telepon', 20);
        $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
        $table->string('departemen', 60)->index();
        $table->string('jabatan', 80);
        $table->enum('status_pegawai', ['Tetap', 'Kontrak', 'Magang'])->default('Kontrak')->index();
        $table->date('tanggal_masuk');
        $table->enum('status_aktif', ['Aktif', 'Nonaktif'])->default('Aktif')->index();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawais');
    }
};
