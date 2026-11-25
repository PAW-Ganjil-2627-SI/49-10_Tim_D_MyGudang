@extends('layouts.app')

@section('title', 'Tambah Barang')

@section('content')
    <div class="form-wrapper">

        <div class="mb-4">
            <div class="page-title">Tambah Data Barang</div>
            <div class="page-desc">Tambahkan informasi barang baru ke dalam sistem inventaris gudang.</div>
        </div>

        <div class="form-card">
            <div class="section-title">Informasi Barang</div>
            <div class="section-desc">Isi informasi yang diperlukan untuk menyimpan data barang.</div>

            <form action="{{ route('barang.store') }}" method="POST">
                @csrf
                @include('barang._form', ['tombol' => 'Simpan'])
            </form>
        </div>

    </div>
@endsection
