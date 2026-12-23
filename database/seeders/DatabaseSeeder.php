<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Admin Test',
                'username' => 'admin',
                'password' => 'admin123', // Otomatis di-hash oleh model User
                'email' => 'admin@mail.com',
                'no_hp' => '08123456789',
                'alamat' => 'Bandung',
                'role' => 'admin',
                'status' => 'aktif',
                'created_at' => now(),
            ],
            [
                'nama' => 'Petugas Test',
                'username' => 'petugas',
                'password' => 'petugas123',
                'email' => 'petugas@mail.com',
                'no_hp' => '08123456780',
                'alamat' => 'Bandung',
                'role' => 'petugas',
                'status' => 'aktif',
                'created_at' => now(),
            ],
            [
                'nama' => 'Peminjam Test',
                'username' => 'peminjam',
                'password' => 'peminjam123',
                'email' => 'peminjam@mail.com',
                'no_hp' => '08123456781',
                'alamat' => 'Bandung',
                'role' => 'peminjam',
                'status' => 'aktif',
                'created_at' => now(),
            ],
            [
                'nama' => 'User Nonaktif',
                'username' => 'nonaktif',
                'password' => 'nonaktif123',
                'email' => 'nonaktif@mail.com',
                'no_hp' => '08123456782',
                'alamat' => 'Bandung',
                'role' => 'peminjam',
                'status' => 'nonaktif',
                'created_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
