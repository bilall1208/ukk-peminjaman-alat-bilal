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
        Schema::create('persetujuan', function (Blueprint $table) {
            $table->integer('id_persetujuan', true);
            $table->integer('id_peminjaman');
            $table->integer('id_admin');
            $table->dateTime('tanggal_persetujuan');
            $table->enum('keputusan', ['disetujui', 'ditolak']);
            $table->text('catatan');

            $table->foreign('id_peminjaman')->references('id_peminjaman')->on('peminjaman');
            $table->foreign('id_admin')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('persetujuan');
    }
};
