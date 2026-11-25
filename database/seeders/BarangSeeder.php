<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['kode_barang' => 'BRG001', 'nama_barang' => 'Laptop',    'kategori' => 'Elektronik', 'spesifikasi' => 'Intel i5, 8GB RAM, 512GB SSD',  'satuan' => 'Unit', 'stok' => 10],
            ['kode_barang' => 'BRG002', 'nama_barang' => 'Mouse',     'kategori' => 'Aksesoris',  'spesifikasi' => 'Wireless, 2.4GHz, 1600 DPI',    'satuan' => 'Unit', 'stok' => 25],
            ['kode_barang' => 'BRG003', 'nama_barang' => 'Keyboard',  'kategori' => 'Aksesoris',  'spesifikasi' => 'Mechanical, RGB, USB',          'satuan' => 'Unit', 'stok' => 15],
            ['kode_barang' => 'BRG004', 'nama_barang' => 'Printer',   'kategori' => 'Elektronik', 'spesifikasi' => 'Print Scan Copy, A4, Wifi',     'satuan' => 'Unit', 'stok' => 3],
            ['kode_barang' => 'BRG005', 'nama_barang' => 'Kertas A4', 'kategori' => 'ATK',        'spesifikasi' => '70 gsm, 500 lembar',            'satuan' => 'Rim',  'stok' => 40],
        ];

        foreach ($data as $item) {
            Barang::updateOrCreate(['kode_barang' => $item['kode_barang']], $item);
        }
    }
}
