<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data setiap modul
        $totalBarang = Schema::hasTable('barang')
            ? DB::table('barang')->count()
            : 0;

        $totalVendor = Schema::hasTable('data_vendor')
            ? DB::table('data_vendor')->count()
            : 0;

        $totalRak = Schema::hasTable('raks')
            ? DB::table('raks')->count()
            : 0;

        $totalArmada = Schema::hasTable('armadas')
            ? DB::table('armadas')->count()
            : 0;


        // Data barang terbaru
        $barangTerbaru = Schema::hasTable('barang')
            ? DB::table('barang')
                ->orderByDesc('created_at')
                ->take(5)
                ->get()
            : collect();


        // Dummy aktivitas terbaru
        $aktivitas = [
            [
                'nama' => 'Penambahan barang Laptop',
                'modul' => 'Katalog Barang',
                'waktu' => '01 Desember 2026',
                'status' => 'Berhasil',
            ],
            [
                'nama' => 'Pembaruan data vendor',
                'modul' => 'Data Vendor',
                'waktu' => '01 Desember 2026',
                'status' => 'Berhasil',
            ],
            [
                'nama' => 'Penambahan rak R-001',
                'modul' => 'Zonasi & Rak',
                'waktu' => '30 November 2026',
                'status' => 'Berhasil',
            ],
            [
                'nama' => 'Pembaruan data armada',
                'modul' => 'Armada Gudang',
                'waktu' => '30 November 2026',
                'status' => 'Berhasil',
            ],
        ];

        return view('dashboard.index', compact(
            'totalBarang',
            'totalVendor',
            'totalRak',
            'totalArmada',
            'barangTerbaru',
            'aktivitas'
        ));
    }
}
