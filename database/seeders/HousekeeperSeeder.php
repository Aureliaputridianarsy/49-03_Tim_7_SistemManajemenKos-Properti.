<?php

namespace Database\Seeders;

use App\Models\Housekeeper;
use Illuminate\Database\Seeder;

class HousekeeperSeeder extends Seeder
{
    public function run(): void
    {
        if (Housekeeper::count() > 0) {
            return;
        }

        $now = now();

        Housekeeper::insert([
            [
                'nama'            => 'Siti Aminah',
                'no_hp'           => '081234567890',
                'alamat'          => 'Jl. Telekomunikasi No. 12, Bandung',
                'shift'           => 'pagi',
                'tugas_harian'    => 'Menyapu, mengepel koridor lantai 1, dan membersihkan area dapur bersama.',
                'area_penanganan' => 'Lantai 1 & Dapur',
                'status'          => 'aktif',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nama'            => 'Budi Hartono',
                'no_hp'           => '082345678901',
                'alamat'          => 'Jl. Sukabirus No. 45, Bandung',
                'shift'           => 'siang',
                'tugas_harian'    => 'Membersihkan koridor lantai 2, kamar mandi umum, dan merapikan area parkir.',
                'area_penanganan' => 'Lantai 2 & Parkiran',
                'status'          => 'aktif',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'nama'            => 'Dedi Kurniawan',
                'no_hp'           => '085678901234',
                'alamat'          => 'Jl. Bojongsoang No. 8, Bandung',
                'shift'           => 'malam',
                'tugas_harian'    => 'Mengangkut sampah ke TPS dan menjaga kebersihan ruang santai serta halaman depan.',
                'area_penanganan' => 'Halaman & Ruang Santai',
                'status'          => 'nonaktif',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ]);
    }
}
