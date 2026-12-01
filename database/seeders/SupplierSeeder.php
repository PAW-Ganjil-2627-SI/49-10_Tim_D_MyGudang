<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            [
                'kode_supplier' => 'SUP-001',
                'nama_perusahaan' => 'PT Sumber Makmur',
                'kategori_usaha' => 'Distributor Elektronik',
                'alamat_kantor' => 'Jl. Asia Afrika No. 10',
                'kota' => 'Bandung',
                'npwp' => '01.234.567.8-901.000',
                'nib' => '1234567890123',
                'nomor_siup' => 'SIUP-001/2026',
                'nama_pic' => 'Andi Saputra',
                'jabatan_pic' => 'Sales Manager',
                'no_hp_pic' => '081234567801',
                'email_pic' => 'andi@sumbermakmur.test',
                'status' => 'Aktif',
            ],
            [
                'kode_supplier' => 'SUP-002',
                'nama_perusahaan' => 'PT Mitra Teknologi',
                'kategori_usaha' => 'Supplier Komputer',
                'alamat_kantor' => 'Jl. Soekarno Hatta No. 25',
                'kota' => 'Bandung',
                'npwp' => '02.345.678.9-012.000',
                'nib' => '2345678901234',
                'nomor_siup' => 'SIUP-002/2026',
                'nama_pic' => 'Budi Santoso',
                'jabatan_pic' => 'Marketing',
                'no_hp_pic' => '081234567802',
                'email_pic' => 'budi@mitrateknologi.test',
                'status' => 'Aktif',
            ],
            [
                'kode_supplier' => 'SUP-003',
                'nama_perusahaan' => 'CV Berkah Logistik',
                'kategori_usaha' => 'Peralatan Gudang',
                'alamat_kantor' => 'Jl. Ahmad Yani No. 18',
                'kota' => 'Cimahi',
                'npwp' => '03.456.789.0-123.000',
                'nib' => '3456789012345',
                'nomor_siup' => 'SIUP-003/2026',
                'nama_pic' => 'Citra Amelia',
                'jabatan_pic' => 'Admin Supplier',
                'no_hp_pic' => '081234567803',
                'email_pic' => 'citra@berkahlogistik.test',
                'status' => 'Aktif',
            ],
            [
                'kode_supplier' => 'SUP-004',
                'nama_perusahaan' => 'PT Global Perkasa',
                'kategori_usaha' => 'Manufaktur',
                'alamat_kantor' => 'Jl. Raya Cibiru No. 45',
                'kota' => 'Bandung',
                'npwp' => '04.567.890.1-234.000',
                'nib' => '4567890123456',
                'nomor_siup' => 'SIUP-004/2026',
                'nama_pic' => 'Dedi Kurniawan',
                'jabatan_pic' => 'Supervisor',
                'no_hp_pic' => '081234567804',
                'email_pic' => 'dedi@globalperkasa.test',
                'status' => 'Nonaktif',
            ],
            [
                'kode_supplier' => 'SUP-005',
                'nama_perusahaan' => 'CV Karya Mandiri',
                'kategori_usaha' => 'Perlengkapan Kantor',
                'alamat_kantor' => 'Jl. Gatot Subroto No. 30',
                'kota' => 'Sumedang',
                'npwp' => null,
                'nib' => '5678901234567',
                'nomor_siup' => null,
                'nama_pic' => 'Eka Firmansyah',
                'jabatan_pic' => 'Pemilik',
                'no_hp_pic' => '081234567805',
                'email_pic' => 'eka@karyamandiri.test',
                'status' => 'Aktif',
            ],
        ];

        foreach ($suppliers as $supplier) {
            DB::table('suppliers')->updateOrInsert(
                ['kode_supplier' => $supplier['kode_supplier']],
                array_merge($supplier, [
                    'updated_at' => now(),
                ])
            );
        }
    }
}
