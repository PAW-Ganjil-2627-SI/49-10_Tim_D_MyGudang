<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_supplier',
        'nama_perusahaan',
        'kategori_usaha',
        'alamat_kantor',
        'kota',
        'npwp',
        'nib',
        'nomor_siup',
        'nama_pic',
        'jabatan_pic',
        'no_hp_pic',
        'email_pic',
        'status',
    ];
}