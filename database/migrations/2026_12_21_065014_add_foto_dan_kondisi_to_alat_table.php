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
        Schema::table('alat', function (Blueprint $table) {
            $table->string('foto', 255)->nullable()->after('lokasi');
            $table->integer('jumlah_baik')->default(0)->after('jumlah_total');
            $table->integer('jumlah_rusak_ringan')->default(0)->after('jumlah_baik');
            $table->integer('jumlah_rusak_berat')->default(0)->after('jumlah_rusak_ringan');
        });
    }

    public function down(): void
    {
        Schema::table('alat', function (Blueprint $table) {
            $table->dropColumn(['foto', 'jumlah_baik', 'jumlah_rusak_ringan', 'jumlah_rusak_berat']);
        });
    }
};
