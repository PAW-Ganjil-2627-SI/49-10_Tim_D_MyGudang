@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Tambah Supplier Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            <h6 class="text-primary border-bottom pb-1">1. Profil & Alamat Kantor</h6>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Supplier *</label>
                    <input type="text" name="kode_supplier" class="form-control" placeholder="SUP-001" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Perusahaan *</label>
                    <input type="text" name="nama_perusahaan" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Usaha</label>
                    <input type="text" name="kategori_usaha" class="form-control" placeholder="Distributor / Manufaktur">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label">Alamat Kantor *</label>
                    <textarea name="alamat_kantor" class="form-control" rows="2" required></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="kota" class="form-control" required>
                </div>
            </div>

            <h6 class="text-primary border-bottom pb-1 mt-4">2. Legalitas Perusahaan</h6>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">NPWP</label>
                    <input type="text" name="npwp" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">NIB</label>
                    <input type="text" name="nib" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nomor SIUP</label>
                    <input type="text" name="nomor_siup" class="form-control">
                </div>
            </div>

            <h6 class="text-primary border-bottom pb-1 mt-4">3. Kontak PIC Vendor</h6>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Nama PIC *</label>
                    <input type="text" name="nama_pic" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jabatan PIC</label>
                    <input type="text" name="jabatan_pic" class="form-control">
                </div>
                <div class="col-md-3">
                    <label class="form-label">No. HP / WA PIC *</label>
                    <input type="text" name="no_hp_pic" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email PIC</label>
                    <input type="email" name="email_pic" class="form-control">
                </div>
            </div>

            <div class="mb-3 col-md-3">
                <label class="form-label">Status *</label>
                <select name="status" class="form-select">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Simpan Data</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection