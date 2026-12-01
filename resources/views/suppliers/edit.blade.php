@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Edit Supplier: {{ $supplier->nama_perusahaan }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
            @csrf
            @method('PUT')
            <h6 class="text-primary border-bottom pb-1">1. Profil & Alamat Kantor</h6>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Supplier *</label>
                    <input type="text" name="kode_supplier" class="form-control" value="{{ $supplier->kode_supplier }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Perusahaan *</label>
                    <input type="text" name="nama_perusahaan" class="form-control" value="{{ $supplier->nama_perusahaan }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori Usaha</label>
                    <input type="text" name="kategori_usaha" class="form-control" value="{{ $supplier->kategori_usaha }}">
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-8">
                    <label class="form-label">Alamat Kantor *</label>
                    <textarea name="alamat_kantor" class="form-control" rows="2" required>{{ $supplier->alamat_kantor }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="kota" class="form-control" value="{{ $supplier->kota }}" required>
                </div>
            </div>

            <h6 class="text-primary border-bottom pb-1 mt-4">2. Legalitas Perusahaan</h6>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label">NPWP</label>
                    <input type="text" name="npwp" class="form-control" value="{{ $supplier->npwp }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">NIB</label>
                    <input type="text" name="nib" class="form-control" value="{{ $supplier->nib }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nomor SIUP</label>
                    <input type="text" name="nomor_siup" class="form-control" value="{{ $supplier->nomor_siup }}">
                </div>
            </div>

            <h6 class="text-primary border-bottom pb-1 mt-4">3. Kontak PIC Vendor</h6>
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Nama PIC *</label>
                    <input type="text" name="nama_pic" class="form-control" value="{{ $supplier->nama_pic }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Jabatan PIC</label>
                    <input type="text" name="jabatan_pic" class="form-control" value="{{ $supplier->jabatan_pic }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">No. HP / WA PIC *</label>
                    <input type="text" name="no_hp_pic" class="form-control" value="{{ $supplier->no_hp_pic }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Email PIC</label>
                    <input type="email" name="email_pic" class="form-control" value="{{ $supplier->email_pic }}">
                </div>
            </div>

            <div class="mb-3 col-md-3">
                <label class="form-label">Status *</label>
                <select name="status" class="form-select">
                    <option value="Aktif" {{ $supplier->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $supplier->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">Update Data</button>
                <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection