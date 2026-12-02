<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    // kolom yang boleh diisi
    protected $fillable = ['jenis_armada', 'nomor_seri', 'kapasitas', 'status', 'jadwal_rawat'];
}
