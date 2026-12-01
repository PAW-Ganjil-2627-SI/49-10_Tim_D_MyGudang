@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Vendor / Supplier</h5>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary btn-sm">+ Tambah Supplier</a>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Perusahaan</th>
                    <th>Kota</th>
                    <th>Kontak PIC</th>
                    <th>Status</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suppliers as $s)
                <tr>
                    <td>{{ $s->kode_supplier }}</td>
                    <td>
                        <strong>{{ $s->nama_perusahaan }}</strong><br>
                        <small class="text-muted">{{ $s->kategori_usaha ?? '-' }}</small>
                    </td>
                    <td>{{ $s->kota }}</td>
                    <td>
                        {{ $s->nama_pic }}<br>
                        <small class="text-muted">{{ $s->no_hp_pic }}</small>
                    </td>
                    <td>
                        <span class="badge {{ $s->status == 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $s->status }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('suppliers.show', $s->id) }}" class="btn btn-info btn-sm text-white">Detail</a>
                        <a href="{{ route('suppliers.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('suppliers.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data supplier.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection