@extends('layouts.app')

@section('page-title', 'Katalog Barang')

@section('content')

    {{-- <div style="margin-bottom: 18px;">
        @if(auth()->user()->role === 'admin')
            <span style="
                display: inline-block;
                background: #e8eef8;
                color: #315b91;
                padding: 8px 14px;
                border-radius: 6px;
                font-size: 13px;
                font-weight: bold;
            ">
                KAMU LOGIN SEBAGAI ADMIN
            </span>
        @else
            <span style="
                display: inline-block;
                background: #e8eef8;
                color: #315b91;
                padding: 8px 14px;
                border-radius: 6px;
                font-size: 13px;
                font-weight: bold;
            ">
                KAMU LOGIN SEBAGAI USER
            </span>
        @endif
    </div> --}}

    <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <div>
            <div class="brand-title">Modul Katalog Barang</div>
            <p class="brand-desc">Pengelolaan data barang, kategori, spesifikasi, satuan, dan stok gudang.</p>
        </div>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('barang.create') }}" class="btn btn-add">+ Tambah Barang</a>
        @endif
    </div>

    <div class="inventory-card">

        <div class="card-header-custom d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="card-title">Data Barang Gudang</div>
                <div class="card-subtitle">Daftar seluruh barang yang tersimpan dalam sistem inventaris.</div>
            </div>

            {{-- <form action="{{ route('barang.index') }}" method="GET" class="search-form d-flex gap-2">
                <input type="text" name="search" value="{{ $search }}" class="form-control"
                    placeholder="Cari kode atau nama barang">
                <button type="submit" class="btn btn-save">Cari</button>
                @if ($search)
                    <a href="{{ route('barang.index') }}" class="btn btn-back">Reset</a>
                @endif
            </form> --}}
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Spesifikasi</th>
                        <th>Satuan</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($barang as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="code-badge">{{ $item->kode_barang }}</span></td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ $item->kategori }}</td>
                            <td>{{ Str::limit($item->spesifikasi, 50) }}</td>
                            <td>{{ $item->satuan }}</td>
                            <td class="stock">{{ $item->stok }}</td>
                            <td class="text-nowrap">
                            @if(auth()->user()->role === 'admin')
                                <a href="{{ route('barang.edit', $item) }}" class="btn btn-action btn-edit">Edit</a>

                                <form action="{{ route('barang.destroy', $item) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action btn-delete">Hapus</button>
                                </form>
                            @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                @if ($search)
                                    Tidak ada barang yang cocok dengan "{{ $search }}".
                                @else
                                    Belum ada data barang. Klik "+ Tambah Barang" untuk memulai.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button
            type="submit"
            style=" background:#20252b; color:white;
                    padding:10px 15px; border:0; border-radius:6px;
                    cursor:pointer;">
            Logout
        </button>
    </form> --}}

@endsection
