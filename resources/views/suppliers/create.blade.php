
@extends('layouts.app')

@section('title', 'Tambah Supplier')
@section('page-title', 'Tambah Supplier')

@section('content')

<div class="supplier-form-card">
    <div class="supplier-form-header">
        <h4>Tambah Supplier Baru</h4>
        <p>Lengkapi informasi perusahaan dan kontak supplier.</p>
    </div>

    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf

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
                           value="{{ old('kode_supplier') }}"
                           placeholder="SUP-001" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nama Perusahaan *</label>
                    <input type="text" name="nama_perusahaan"
                           class="form-control"
                           value="{{ old('nama_perusahaan') }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kategori Usaha</label>
                    <input type="text" name="kategori_usaha"
                           class="form-control"
                           value="{{ old('kategori_usaha') }}"
                           placeholder="Distributor / Manufaktur">
                </div>

                <div class="col-md-8">
                    <label class="form-label">Alamat Kantor *</label>
                    <textarea name="alamat_kantor"
                              class="form-control"
                              rows="3" required>{{ old('alamat_kantor') }}</textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kota *</label>
                    <input type="text" name="kota"
                           class="form-control"
                           value="{{ old('kota') }}"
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
                           value="{{ old('npwp') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">NIB</label>
                    <input type="text" name="nib"
                           class="form-control"
                           value="{{ old('nib') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nomor SIUP</label>
                    <input type="text" name="nomor_siup"
                           class="form-control"
                           value="{{ old('nomor_siup') }}">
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
                           value="{{ old('nama_pic') }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jabatan PIC</label>
                    <input type="text" name="jabatan_pic"
                           class="form-control"
                           value="{{ old('jabatan_pic') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">No. HP / WA PIC *</label>
                    <input type="text" name="no_hp_pic"
                           class="form-control"
                           value="{{ old('no_hp_pic') }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Email PIC</label>
                    <input type="email" name="email_pic"
                           class="form-control"
                           value="{{ old('email_pic') }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Status *</label>
                    <select name="status" class="form-select" required>
                        <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>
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

            <button type="submit" class="btn-save">
                Simpan Data
            </button>
        </div>
    </form>
</div>

@endsection
