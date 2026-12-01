<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            
            // Profil Supplier
            $table->string('kode_supplier')->unique();
            $table->string('nama_perusahaan');
            $table->string('kategori_usaha')->nullable();
            
            // Alamat Kantor
            $table->text('alamat_kantor');
            $table->string('kota');
            
            // Legalitas Perusahaan
            $table->string('npwp')->nullable();
            $table->string('nib')->nullable();
            $table->string('nomor_siup')->nullable();
            
            // Kontak PIC Vendor
            $table->string('nama_pic');
            $table->string('jabatan_pic')->nullable();
            $table->string('no_hp_pic');
            $table->string('email_pic')->nullable();
            
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};