
@extends('layouts.app')

@section('title', 'Edit Supplier')
@section('page-title', 'Edit Supplier')

@section('content')

<div class="supplier-form-card">
    <div class="supplier-form-header">
        <h4>Edit Data Supplier</h4>
        <p>Perbarui informasi {{ $supplier->nama_perusahaan }}.</p>
    </div>

    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PROFIL PERUSAHAAN -->
        <div class="supplier-section">
            <h6 class="supplier-section-title">1. Profil & Alamat Kantor</h6>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Supplier *</label>
                    <input type="text" name="kode_supplier"
                           class="form-control"
                           value="{{ old('kode_supplier', $supplier->kode_supplier) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nama Perusahaan *</label>
                    <input type="text" name="nama_perusahaan"
                           class="form-control"
                           value="{{ old('nama_perusahaan', $supplier->nama_perusahaan) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kategori Usaha</label>
                    <input type="text" name="kategori_usaha"
                           class="form-control"
                           value="{{ old('kategori_usaha', $supplier->kategori_usaha) }}">
                </div>

                <div class="col-md-8">
                    <label class="form-label">Alamat Kantor *</label>
                    <textarea name="alamat_kantor"
                              class="form-control"
                              rows="3" required>{{ old('alamat_kantor', $supplier->alamat_kantor) }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="kota"
                           class="form-control"
                           value="{{ old('kota', $supplier->kota) }}"
                           required>
                </div>
            </div>
        </div>

        <!-- LEGALITAS -->
        <div class="supplier-section">
            <h6 class="supplier-section-title">2. Legalitas Perusahaan</h6>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">NPWP</label>
                    <input type="text" name="npwp"
                           class="form-control"
                           value="{{ old('npwp', $supplier->npwp) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">NIB</label>
                    <input type="text" name="nib"
                           class="form-control"
                           value="{{ old('nib', $supplier->nib) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nomor SIUP</label>
                    <input type="text" name="nomor_siup"
                           class="form-control"
                           value="{{ old('nomor_siup', $supplier->nomor_siup) }}">
                </div>
            </div>
        </div>

        <!-- KONTAK PIC -->
        <div class="supplier-section">
            <h6 class="supplier-section-title">3. Kontak PIC Vendor</h6>

            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Nama PIC *</label>
                    <input type="text" name="nama_pic"
                           class="form-control"
                           value="{{ old('nama_pic', $supplier->nama_pic) }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jabatan PIC</label>
                    <input type="text" name="jabatan_pic"
                           class="form-control"
                           value="{{ old('jabatan_pic', $supplier->jabatan_pic) }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">No. HP / WA PIC *</label>
                    <input type="text" name="no_hp_pic"
                           class="form-control"
                           value="{{ old('no_hp_pic', $supplier->no_hp_pic) }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Email PIC</label>
                    <input type="email" name="email_pic"
                           class="form-control"
                           value="{{ old('email_pic', $supplier->email_pic) }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif" {{ old('status', $supplier->status) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Nonaktif" {{ old('status', $supplier->status) == 'Nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>
            </div>
        </div>

        <div class="supplier-form-actions">
            <a href="{{ route('suppliers.index') }}" class="btn-back">
                Kembali
            </a>

            <button type="submit" class="btn-update">
                Update Data
            </button>
        </div>
    </form>
</div>

@endsection
