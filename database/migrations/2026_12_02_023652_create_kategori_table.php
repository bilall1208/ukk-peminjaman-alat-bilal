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
        Schema::create('kategori', function (Blueprint $table) {
            $table->integer('id_kategori', true);
            $table->string('nama_kategori', 100);
            $table->text('keterangan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};
