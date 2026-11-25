@extends('layouts.app')

@section('title', 'Edit Barang')

@section('content')
    <div class="form-wrapper">

        <div class="mb-4">
            <div class="page-title">Edit Data Barang</div>
            <div class="page-desc">Perbarui informasi barang yang tersimpan dalam sistem inventaris.</div>
        </div>

        <div class="form-card">
            <div class="section-title">Informasi Barang</div>
            <div class="section-desc">Ubah data yang diperlukan, kemudian simpan perubahan.</div>

            <form action="{{ route('barang.update', $barang) }}" method="POST">
                @csrf
                @method('PUT')
                @include('barang._form', ['tombol' => 'Update'])
            </form>
        </div>

    </div>
@endsection
