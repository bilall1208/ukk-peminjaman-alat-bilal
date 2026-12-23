<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sesuai ikon kunci di ERD
        Schema::table('users', fn (Blueprint $t) => $t->unique('username'));
        Schema::table('alat', fn (Blueprint $t) => $t->unique('kode_alat'));
        Schema::table('peminjaman', fn (Blueprint $t) => $t->unique('kode_peminjaman'));

        // Tambahan kolom
        Schema::table('detail_peminjaman', function (Blueprint $t) {
            $t->enum('kondisi_pinjam', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
        });
        Schema::table('detail_pengembalian', function (Blueprint $t) {
            $t->enum('kondisi_awal', ['baik', 'rusak_ringan', 'rusak_berat'])->default('baik');
        });
        Schema::table('pengembalian', function (Blueprint $t) {
            $t->integer('id_petugas')->nullable()->change(); // diisi petugas saat verifikasi
            $t->integer('denda')->default(0);
        });
    }
};
