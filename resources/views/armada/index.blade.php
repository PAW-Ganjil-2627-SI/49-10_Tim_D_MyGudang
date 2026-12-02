@extends('layouts.app')

@section('title', 'Armada Operasional')
@section('page-title', 'Armada Operasional')

@section('content')
    <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="brand-title">Modul Armada Operasional</div>
            <p class="brand-desc">Pengelolaan unit armada gudang, nomor seri, kapasitas angkut, status, dan jadwal perawatan.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('armada.create') }}" class="btn btn-add">+ Tambah Armada</a>
        @endif
    </div>

    <div class="inventory-card">
        <div class="card-header-custom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="card-title">Daftar Armada Gudang</div>
                <div class="card-subtitle">Daftar seluruh unit armada operasional yang terdaftar di gudang.</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Jenis Armada</th>
                        <th>Nomor Seri</th>
                        <th>Kapasitas</th>
                        <th>Status</th>
                        <th>Jadwal Rawat</th>
                        @if(auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($armada as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->jenis_armada }}</td>
                            <td><span class="code-badge">{{ $item->nomor_seri }}</span></td>
                            <td>{{ $item->kapasitas }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ date('d-m-Y', strtotime($item->jadwal_rawat)) }}</td>
                            @if(auth()->user()->role === 'admin')
                                <td class="text-nowrap">
                                    <a href="{{ route('armada.edit', $item->id) }}" class="btn btn-action btn-edit">Edit</a>
                                    <form action="{{ route('armada.destroy', $item->id) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data armada ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-action btn-delete">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                Belum ada data armada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
