@extends('layouts.app')

@section('title', 'Edit Armada')
@section('page-title', 'Edit Armada')

@section('content')
    <div class="form-wrapper">
        <div class="mb-4">
            <div class="page-title">Edit Data Armada</div>
            <div class="page-desc">Perbarui informasi unit armada operasional gudang.</div>
        </div>

        <div class="form-card">
            <div class="section-title">Informasi Armada</div>
            <div class="section-desc">Ubah data armada sesuai kondisi operasional terbaru.</div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('armada.update', $armada->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Jenis Armada</label>
                    <input type="text" name="jenis_armada" class="form-control" value="{{ old('jenis_armada', $armada->jenis_armada) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Seri</label>
                    <input type="text" name="nomor_seri" class="form-control" value="{{ old('nomor_seri', $armada->nomor_seri) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas', $armada->kapasitas) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Tersedia" {{ old('status', $armada->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Digunakan" {{ old('status', $armada->status) == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="Perawatan" {{ old('status', $armada->status) == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jadwal Rawat</label>
                    <input type="date" name="jadwal_rawat" class="form-control" value="{{ old('jadwal_rawat', $armada->jadwal_rawat) }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('armada.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
