@extends('layouts.app')
@section('page-title', 'Zonasi & Rak Gudang')

@section('content')
    <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="brand-title">Modul Zonasi & Rak</div>
            <p class="brand-desc">Pengelolaan zona, lorong, kode rak, dan kapasitas penyimpanan gudang.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('raks.create') }}" class="btn btn-add">+ Tambah Rak</a>
        @endif
    </div>

    <div class="inventory-card">

        <div class="card-header-custom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="card-title">Data Rak Gudang</div>
                <div class="card-subtitle">Daftar seluruh rak yang tersimpan di gudang.</div>
            </div>
        </div>

    <table class="tabel-rak">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Zona</th>
                <th>No. Lorong</th>
                <th>Kode Rak</th>
                <th>Kapasitas</th>
                @if (auth()->user()->role === 'admin')
                    <th>Edit</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($raks as $rak)
                <tr class="{{ $loop->iteration % 2 == 0 ? 'kolom-genap' : 'kolom-ganjil' }}">
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $rak->nama_zona }}</td>
                    <td>{{ $rak->no_lorong }}</td>
                    <td>{{ $rak->kode_rak }}</td>
                    <td>{{ $rak->kapasitas_fisik }} Kg</td>

                    @if (auth()->user()->role === 'admin') {{-- ROLE --}}
                        <td>
                            <a href="{{ route('raks.edit', $rak) }}" class="tombol-edit">
                                Edit
                            </a>

                            <form action="{{ route('raks.destroy', $rak) }}" method="POST" class="form-hapus"
                                  onsubmit="return confirm('Yakin ingin menghapus rak ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tombol-hapus">
                                    Delete
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->role === 'admin' ? 6 : 5 }}">Belum ada rak.</td> {{-- ROLE --}}
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
