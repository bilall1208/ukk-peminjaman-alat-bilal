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
        Schema::create('alat', function (Blueprint $table) {
            $table->integer('id_alat', true);
            $table->integer('id_kategori');
            $table->string('kode_alat', 30);
            $table->string('nama_alat', 100);
            $table->string('merk', 100);
            $table->text('spesifikasi');
            $table->integer('jumlah_total');
            $table->integer('stok_tersedia');
            $table->enum('kondisi', ['baik', 'rusak_ringan', 'rusak_berat']);
            $table->string('lokasi', 100);

            $table->foreign('id_kategori')->references('id_kategori')->on('kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat');
    }
};
