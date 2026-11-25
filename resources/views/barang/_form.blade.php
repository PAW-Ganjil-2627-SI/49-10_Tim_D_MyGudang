@php
    $barang = $barang ?? new \App\Models\Barang();
@endphp

<div class="mb-3">
    <label for="kode_barang" class="form-label">Kode Barang</label>
    <input type="text" name="kode_barang" id="kode_barang"
        value="{{ old('kode_barang', $barang->kode_barang) }}"
        class="form-control @error('kode_barang') is-invalid @enderror" placeholder="Contoh: BRG001">
    @error('kode_barang')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama_barang" class="form-label">Nama Barang</label>
    <input type="text" name="nama_barang" id="nama_barang"
        value="{{ old('nama_barang', $barang->nama_barang) }}"
        class="form-control @error('nama_barang') is-invalid @enderror" placeholder="Masukkan nama barang">
    @error('nama_barang')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        @foreach (\App\Models\Barang::KATEGORI as $pilihan)
            <option value="{{ $pilihan }}" @selected(old('kategori', $barang->kategori) == $pilihan)>{{ $pilihan }}</option>
        @endforeach
    </select>
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="spesifikasi" class="form-label">Spesifikasi Teknis</label>
    <textarea name="spesifikasi" id="spesifikasi" rows="3"
        class="form-control @error('spesifikasi') is-invalid @enderror"
        placeholder="Masukkan spesifikasi barang">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
    @error('spesifikasi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="satuan" class="form-label">Satuan</label>
    <select name="satuan" id="satuan" class="form-select @error('satuan') is-invalid @enderror">
        <option value="">-- Pilih Satuan --</option>
        @foreach (\App\Models\Barang::SATUAN as $pilihan)
            <option value="{{ $pilihan }}" @selected(old('satuan', $barang->satuan) == $pilihan)>{{ $pilihan }}</option>
        @endforeach
    </select>
    @error('satuan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="stok" class="form-label">Stok</label>
    <input type="number" name="stok" id="stok" value="{{ old('stok', $barang->stok ?? 0) }}"
        class="form-control @error('stok') is-invalid @enderror">
    @error('stok')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2 mt-4">
    <button type="submit" class="btn btn-save">{{ $tombol }}</button>
    <a href="{{ route('barang.index') }}" class="btn btn-back">Kembali</a>
</div>
