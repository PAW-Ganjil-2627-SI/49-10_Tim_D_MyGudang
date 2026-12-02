@extends('layouts.app')

@section('title', 'Tambah Armada')
@section('page-title', 'Tambah Armada')

@section('content')
    <div class="form-wrapper">
        <div class="mb-4">
            <div class="page-title">Tambah Data Armada</div>
            <div class="page-desc">Tambahkan unit armada operasional baru ke dalam sistem gudang.</div>
        </div>

        <div class="form-card">
            <div class="section-title">Informasi Armada</div>
            <div class="section-desc">Lengkapi detail kendaraan atau alat angkut gudang di bawah ini.</div>

            @if (->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach (->all() as Cannot find path 'C:\49-10_Tim_D_MyGudang\.env.example' because it does not exist. Cannot find path 'C:\49-10_Tim_D_MyGudang' because it does not exist. File C:\Users\mlvma\AppData\Local\Programs\Microsoft VS Code\661626d0e7\resources\app\out\vs\workbench\contrib\terminal\common\scripts\shellIntegration.ps1 cannot be loaded because running scripts is disabled on this system. For more information, see about_Execution_Policies at https:/go.microsoft.com/fwlink/?LinkID=135170.)
                            <li>{{ Cannot find path 'C:\49-10_Tim_D_MyGudang\.env.example' because it does not exist. Cannot find path 'C:\49-10_Tim_D_MyGudang' because it does not exist. File C:\Users\mlvma\AppData\Local\Programs\Microsoft VS Code\661626d0e7\resources\app\out\vs\workbench\contrib\terminal\common\scripts\shellIntegration.ps1 cannot be loaded because running scripts is disabled on this system. For more information, see about_Execution_Policies at https:/go.microsoft.com/fwlink/?LinkID=135170. }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('armada.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Jenis Armada</label>
                    <input type="text" name="jenis_armada" class="form-control" value="{{ old('jenis_armada') }}" placeholder="Contoh: Forklift, Troli, Truk Box">
                </div>
                <div class="mb-3">
                    <label class="form-label">Nomor Seri</label>
                    <input type="text" name="nomor_seri" class="form-control" value="{{ old('nomor_seri') }}" placeholder="Contoh: FL-2026-012">
                </div>
                <div class="mb-3">
                    <label class="form-label">Kapasitas</label>
                    <input type="text" name="kapasitas" class="form-control" value="{{ old('kapasitas') }}" placeholder="Contoh: 3 Ton">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">-- Pilih Status --</option>
                        <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="Digunakan" {{ old('status') == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                        <option value="Perawatan" {{ old('status') == 'Perawatan' ? 'selected' : '' }}>Perawatan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jadwal Rawat</label>
                    <input type="date" name="jadwal_rawat" class="form-control" value="{{ old('jadwal_rawat') }}">
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('armada.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
