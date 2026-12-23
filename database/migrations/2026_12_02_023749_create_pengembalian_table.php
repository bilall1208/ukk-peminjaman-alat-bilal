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
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->integer('id_pengembalian', true);
            $table->integer('id_peminjaman');
            $table->date('tanggal_kembali');
            $table->integer('id_petugas');
            $table->text('catatan');
            $table->enum('status', ['proses', 'selesai']);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('id_peminjaman')->references('id_peminjaman')->on('peminjaman');
            $table->foreign('id_petugas')->references('id_user')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
