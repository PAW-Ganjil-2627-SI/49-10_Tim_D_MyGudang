
@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    <div class="welcome-section">
        <h4>Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!</h4>
        <p>Berikut ringkasan Sistem Informasi Inventaris Gudang.</p>
    </div>

    <!-- RINGKASAN DATA -->
    <div class="row g-3 mb-4">

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="summary-label">Barang</div>
                <h3>{{ $totalBarang }}</h3>
                <small>Total Barang</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="summary-label">Vendor</div>
                <h3>{{ $totalVendor }}</h3>
                <small>Total Vendor</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="summary-label">Lokasi</div>
                <h3>{{ $totalRak }}</h3>
                <small>Total Rak</small>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="summary-card">
                <div class="summary-label">Armada</div>
                <h3>{{ $totalArmada }}</h3>
                <small>Total Armada</small>
            </div>
        </div>

    </div>

    <!-- BARANG TERBARU -->
    <div class="content-card mb-4">
        <div class="card-heading">
            <h6>Data Barang Terbaru</h6>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($barangTerbaru as $barang)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $barang->kode_barang }}</td>
                            <td>{{ $barang->nama_barang }}</td>
                            <td>{{ $barang->kategori }}</td>
                            <td>{{ $barang->stok }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer-link">
            <a href="{{ route('barang.index') }}">Lihat Semua Barang →</a>
        </div>
    </div>

    <!-- AKTIVITAS TERBARU -->
    <div class="content-card">
        <div class="card-heading">
            <h6>Aktivitas Terbaru</h6>
        </div>

        <div class="table-responsive">
            <table class="table dashboard-table mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Waktu</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($aktivitas as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item['nama'] }}</td>
                            <td>{{ $item['modul'] }}</td>
                            <td>{{ $item['waktu'] }}</td>
                            <td>
                                <span class="status-success">
                                    {{ $item['status'] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada aktivitas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
