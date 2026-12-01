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
        Schema::create('laporan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan')->unique();
            $table->string('nama_barang');
            $table->text('deskripsi');
            $table->string('lokasi_temuan');
            $table->date('tanggal_temuan');
            $table->string('path_foto_barang');
            $table->string('nama_pelapor');
            $table->string('nomor_wa');
            $table->string('pin_laporan');
            $table->string('status')->default('belum dikembalikan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan');
    }
};
