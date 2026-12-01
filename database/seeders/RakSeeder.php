<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RakSeeder extends Seeder
{
    public function run(): void
    {
        $raks = [
            [
                'nama_zona' => 'Zona A - Elektronik',
                'no_lorong' => 'L-01',
                'kode_rak' => 'RAK-A001',
                'kapasitas_fisik' => 100,
            ],
            [
                'nama_zona' => 'Zona A - Elektronik',
                'no_lorong' => 'L-01',
                'kode_rak' => 'RAK-A002',
                'kapasitas_fisik' => 150,
            ],
            [
                'nama_zona' => 'Zona A - Elektronik',
                'no_lorong' => 'L-02',
                'kode_rak' => 'RAK-A003',
                'kapasitas_fisik' => 120,
            ],
            [
                'nama_zona' => 'Zona B - Peralatan',
                'no_lorong' => 'L-03',
                'kode_rak' => 'RAK-B001',
                'kapasitas_fisik' => 200,
            ],
            [
                'nama_zona' => 'Zona B - Peralatan',
                'no_lorong' => 'L-03',
                'kode_rak' => 'RAK-B002',
                'kapasitas_fisik' => 180,
            ],
            [
                'nama_zona' => 'Zona B - Peralatan',
                'no_lorong' => 'L-04',
                'kode_rak' => 'RAK-B003',
                'kapasitas_fisik' => 150,
            ],
            [
                'nama_zona' => 'Zona C - Umum',
                'no_lorong' => 'L-05',
                'kode_rak' => 'RAK-C001',
                'kapasitas_fisik' => 100,
            ],
            [
                'nama_zona' => 'Zona C - Umum',
                'no_lorong' => 'L-05',
                'kode_rak' => 'RAK-C002',
                'kapasitas_fisik' => 120,
            ],
            [
                'nama_zona' => 'Zona C - Umum',
                'no_lorong' => 'L-06',
                'kode_rak' => 'RAK-C003',
                'kapasitas_fisik' => 160,
            ],
            [
                'nama_zona' => 'Zona C - Umum',
                'no_lorong' => 'L-06',
                'kode_rak' => 'RAK-C004',
                'kapasitas_fisik' => 140,
            ],
        ];

        foreach ($raks as $rak) {
            DB::table('raks')->updateOrInsert(
                ['kode_rak' => $rak['kode_rak']],
                array_merge($rak, [
                    'updated_at' => now(),
                ])
            );
        }
    }
}
