@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Detail Supplier: {{ $supplier->nama_perusahaan }}</h5>
        <a href="{{ route('suppliers.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr><th width="250">Kode Supplier</th><td>{{ $supplier->kode_supplier }}</td></tr>
            <tr><th>Nama Perusahaan</th><td>{{ $supplier->nama_perusahaan }}</td></tr>
            <tr><th>Kategori Usaha</th><td>{{ $supplier->kategori_usaha ?? '-' }}</td></tr>
            <tr><th>Alamat Kantor</th><td>{{ $supplier->alamat_kantor }}, {{ $supplier->kota }}</td></tr>
            <tr><th>NPWP</th><td>{{ $supplier->npwp ?? '-' }}</td></tr>
            <tr><th>NIB</th><td>{{ $supplier->nib ?? '-' }}</td></tr>
            <tr><th>Nomor SIUP</th><td>{{ $supplier->nomor_siup ?? '-' }}</td></tr>
            <tr><th>Nama PIC</th><td>{{ $supplier->nama_pic }} ({{ $supplier->jabatan_pic ?? '-' }})</td></tr>
            <tr><th>Kontak PIC</th><td>{{ $supplier->no_hp_pic }} / {{ $supplier->email_pic ?? '-' }}</td></tr>
            <tr><th>Status</th><td>{{ $supplier->status }}</td></tr>
        </table>
    </div>
</div>
@endsection