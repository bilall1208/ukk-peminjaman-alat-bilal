<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->integer('id_user', true);
            $table->string('nama', 100);
            $table->string('username', 50);
            $table->string('password', 255);
            $table->string('email', 100);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->enum('role', ['admin', 'petugas', 'peminjam']);
            $table->enum('status', ['aktif', 'nonaktif']);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};