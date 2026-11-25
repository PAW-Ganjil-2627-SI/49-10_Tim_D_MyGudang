<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'spesifikasi',
        'satuan',
        'stok',
    ];

    public const KATEGORI = ['Elektronik', 'Aksesoris', 'Peralatan', 'ATK', 'Logistik'];
    public const SATUAN   = ['Unit', 'Pcs', 'Meter', 'Box', 'Rim'];
}
