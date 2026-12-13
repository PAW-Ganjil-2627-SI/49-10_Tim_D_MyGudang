
@extends('layouts.app')

@section('title', 'Data Vendor')
@section('page-title', 'Data Vendor')

@section('content')

<div class="topbar topbar-card d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <div class="brand-title">Daftar Vendor / Supplier</div>
        <p class="brand-desc">Kelola informasi perusahaan dan kontak supplier gudang.</p>
    </div>
    @auth
        @if (auth()->user()->role === 'admin')
            <a href="{{ route('suppliers.create') }}" class="btn-add">
                + Tambah Supplier
            </a>
        @endif
    @endauth
</div>

<div class="inventory-card">
    <div class="card-header-custom">
        <h6 class="card-title">Data Supplier</h6>
        <p class="card-subtitle">Daftar seluruh supplier yang terdaftar.</p>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Perusahaan</th>
                    <th>Kota</th>
                    <th>Kontak PIC</th>
                    <th>Status</th>
                    <th width="190">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($suppliers as $s)
                    <tr>
                        <td>
                            <span class="code-badge">
                                {{ $s->kode_supplier }}
                            </span>
                        </td>

                        <td>
                            <strong>{{ $s->nama_perusahaan }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $s->kategori_usaha ?? '-' }}
                            </small>
                        </td>

                        <td>{{ $s->kota }}</td>

                        <td>
                            {{ $s->nama_pic }}
                            <br>
                            <small class="text-muted">
                                {{ $s->no_hp_pic }}
                            </small>
                        </td>

                        <td>
                            <span class="supplier-status {{ $s->status == 'Aktif' ? 'active' : 'inactive' }}">
                                {{ $s->status }}
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('suppliers.show', $s->id) }}"
                                   class="btn-detail">
                                    Detail
                                </a>
                                @auth
                                    @if (auth()->user()->role === 'admin')
                                    <a href="{{ route('suppliers.edit', $s->id) }}"
                                        class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('suppliers.destroy', $s->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>
                                    </form>
                                    @endif
                                @endauth
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data supplier.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
