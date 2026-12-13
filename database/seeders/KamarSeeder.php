<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        if (Kamar::count() > 0) {
            return;
        }

        Kamar::create([
            'nama_kamar' => 'Kamar A', 'tipe' => 'Standard', 'ukuran' => '3 x 3 m',
            'harga' => 800000, 'fasilitas' => 'Kasur, Lemari, Meja', 'gambar' => 'Kamar A.webp',
        ]);
        Kamar::create([
            'nama_kamar' => 'Kamar B', 'tipe' => 'Premium', 'ukuran' => '4 x 4 m',
            'harga' => 1500000, 'fasilitas' => 'Kasur, Lemari, Meja, AC, TV', 'gambar' => 'Kamar B.webp',
        ]);
    }
}
