
@extends('layouts.app')

@section('title', 'Detail Supplier')
@section('page-title', 'Detail Supplier')

@section('content')

<div class="supplier-detail-card">

    <div class="supplier-detail-header">
        <div>
            <h4>{{ $supplier->nama_perusahaan }}</h4>
            <p>Informasi lengkap data vendor / supplier.</p>
        </div>

        <a href="{{ route('suppliers.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    <div class="supplier-section">
        <h6 class="supplier-section-title">1. Profil & Alamat Kantor</h6>

        <div class="table-responsive">
            <table class="table supplier-detail-table">
                <tr>
                    <th>Kode Supplier</th>
                    <td>{{ $supplier->kode_supplier }}</td>
                </tr>
                <tr>
                    <th>Nama Perusahaan</th>
                    <td>{{ $supplier->nama_perusahaan }}</td>
                </tr>
                <tr>
                    <th>Kategori Usaha</th>
                    <td>{{ $supplier->kategori_usaha ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat Kantor</th>
                    <td>{{ $supplier->alamat_kantor }}</td>
                </tr>
                <tr>
                    <th>Kota</th>
                    <td>{{ $supplier->kota }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="supplier-section">
        <h6 class="supplier-section-title">2. Legalitas Perusahaan</h6>

        <div class="table-responsive">
            <table class="table supplier-detail-table">
                <tr>
                    <th>NPWP</th>
                    <td>{{ $supplier->npwp ?? '-' }}</td>
                </tr>
                <tr>
                    <th>NIB</th>
                    <td>{{ $supplier->nib ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nomor SIUP</th>
                    <td>{{ $supplier->nomor_siup ?? '-' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="supplier-section">
        <h6 class="supplier-section-title">3. Kontak PIC Vendor</h6>

        <div class="table-responsive">
            <table class="table supplier-detail-table">
                <tr>
                    <th>Nama PIC</th>
                    <td>{{ $supplier->nama_pic }}</td>
                </tr>
                <tr>
                    <th>Jabatan PIC</th>
                    <td>{{ $supplier->jabatan_pic ?? '-' }}</td>
                </tr>
                <tr>
                    <th>No. HP / WA PIC</th>
                    <td>{{ $supplier->no_hp_pic }}</td>
                </tr>
                <tr>
                    <th>Email PIC</th>
                    <td>{{ $supplier->email_pic ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="supplier-status {{ $supplier->status == 'Aktif' ? 'active' : 'inactive' }}">
                            {{ $supplier->status }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <div class="supplier-form-actions">
        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn-edit">
            Edit Supplier
        </a>
    </div>

</div>

@endsection
