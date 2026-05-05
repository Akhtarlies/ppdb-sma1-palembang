<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'ppdb_buka'          => '2024-06-01',
            'ppdb_tutup'         => '2024-07-30',
            'kuota_zonasi'       => '120',
            'kuota_prestasi'     => '40',
            'kuota_afirmasi'     => '20',
            'kuota_mutasi'       => '10',
            'pengumuman_tanggal' => '2024-08-05',
            'ppdb_aktif'         => '1',
        ];

        foreach ($data as $key => $value) {
            Pengaturan::set($key, $value);
        }
    }
}