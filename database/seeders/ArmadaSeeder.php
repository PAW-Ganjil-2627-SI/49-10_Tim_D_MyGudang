<?php

namespace Database\Seeders;

use App\Models\Armada;
use Illuminate\Database\Seeder;

class ArmadaSeeder extends Seeder
{
    public function run(): void
    {
        Armada::updateOrCreate(
            ['nomor_seri' => 'FL-2026-012'],
            [
                'jenis_armada' => 'Forklift',
                'kapasitas' => '3 Ton',
                'status' => 'Tersedia',
                'jadwal_rawat' => '2026-10-15',
            ]
        );

        Armada::updateOrCreate(
            ['nomor_seri' => 'TR-2026-004'],
            [
                'jenis_armada' => 'Troli',
                'kapasitas' => '500 Kg',
                'status' => 'Digunakan',
                'jadwal_rawat' => '2026-11-20',
            ]
        );
    }
}
