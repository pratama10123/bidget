@extends('layouts.admin')

@section('title', 'Edit Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Barang</h4>
    <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.barang.update', $barang->id_barang) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" id="nama_barang"
                       class="form-control @error('nama_barang') is-invalid @enderror"
                       value="{{ old('nama_barang', $barang->nama_barang) }}" maxlength="25" required>
                @error('nama_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="tgl" class="form-label">Tanggal Masuk</label>
                <input type="date" name="tgl" id="tgl"
                       class="form-control @error('tgl') is-invalid @enderror"
                       value="{{ old('tgl', $barang->tgl) }}" required>
                @error('tgl')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="harga_awal" class="form-label">Harga Awal</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga_awal" id="harga_awal"
                           class="form-control @error('harga_awal') is-invalid @enderror"
                           value="{{ old('harga_awal', $barang->harga_awal) }}" required>
                    @error('harga_awal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi_barang" class="form-label">Deskripsi Barang</label>
                <textarea name="deskripsi_barang" id="deskripsi_barang" rows="4"
                          class="form-control @error('deskripsi_barang') is-invalid @enderror"
                          placeholder="Opsional">{{ old('deskripsi_barang', $barang->deskripsi_barang) }}</textarea>
                @error('deskripsi_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Barang</label>
                <input type="file" name="gambar" id="gambar"
                    class="form-control @error('gambar') is-invalid @enderror"
                    accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                <div class="form-text">Format: jpeg, png, jpg, gif, webp. Maksimal 2 MB. Opsional.</div>
                @error('gambar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if ($barang->gambar)
                    <div class="mt-2">
                        <img src="{{ $barang->gambarUrl() }}" alt="Pratinjau {{ $barang->nama_barang }}"
                            class="img-thumbnail" style="max-height: 150px;">
                    </div>
                @endif
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
