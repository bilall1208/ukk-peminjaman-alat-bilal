<?php

namespace Database\Factories;

use App\Models\Kategori;
use App\Models\Alat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Alat>
 */
class AlatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Hitung jumlah kondisi agar totalnya sinkron
        $baik = fake()->numberBetween(5, 20);
        $rusakRingan = fake()->numberBetween(0, 3);
        $rusakBerat = fake()->numberBetween(0, 2);
        $total = $baik + $rusakRingan + $rusakBerat;

        return [
            // Mengambil id_kategori acak yang sudah ada di database (fallback ke 1 jika kosong)
            'id_kategori'         => Kategori::inRandomOrder()->value('id_kategori') ?? 1,
            'kode_alat'           => fake()->unique()->bothify('ALT-####'),
            'nama_alat'           => fake()->unique()->randomElement([
                'Proyektor LCD', 'Laptop Praktik', 'Kamera DSLR', 
                'Bor Listrik', 'Multimeter Digital', 'Mikroskop Binokuler',
                'Speaker Aktif', 'Tripod Kamera', 'Oscilloscope', 'Router Mikrotik'
            ]),
            'merk'                => fake()->randomElement(['Epson', 'Asus', 'Canon', 'Bosch', 'Fluke', 'Sony', 'Mikrotik']),
            'spesifikasi'         => fake()->sentence(12),
            'jumlah_total'        => $total,
            'jumlah_baik'         => $baik,
            'jumlah_rusak_ringan' => $rusakRingan,
            'jumlah_rusak_berat'  => $rusakBerat,
            'stok_tersedia'       => fake()->numberBetween(1, $baik), // Stok tersedia tidak melebihi jumlah baik
            'kondisi'             => fake()->randomElement(['baik', 'rusak_ringan', 'rusak_berat']),
            'lokasi'              => fake()->randomElement(['Lab Komputer 1', 'Gudang Utama', 'Ruang Sarpras', 'Bengkel Teknik']),
            'foto'                => 'alat/default.jfif', // Bisa diganti null jika kolom foto boleh kosong (nullable)
        ];
    }
}
