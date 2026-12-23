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
        Schema::create('detail_pengembalian', function (Blueprint $table) {
            $table->integer('id_detail_pengembalian', true);
            $table->integer('id_pengembalian');
            $table->integer('id_alat');
            $table->integer('jumlah_dikembalikan');
            $table->enum('kondisi_alat', ['baik', 'rusak_ringan', 'rusak_berat', 'hilang']);
            $table->text('keterangan');

            $table->foreign('id_pengembalian')->references('id_pengembalian')->on('pengembalian');
            $table->foreign('id_alat')->references('id_alat')->on('alat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pengembalian');
    }
};
