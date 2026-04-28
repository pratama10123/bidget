@extends('layouts.admin')

@section('title', 'Edit Petugas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Edit Petugas</h4>
    <a href="{{ route('admin.petugas.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.petugas.update', $petugas->id_petugas) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_petugas" class="form-label">Nama Petugas</label>
                <input type="text" name="nama_petugas" id="nama_petugas"
                    class="form-control @error('nama_petugas') is-invalid @enderror"
                    value="{{ old('nama_petugas', $petugas->nama_petugas) }}" maxlength="25" required>
                @error('nama_petugas')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" name="username" id="username"
                    class="form-control @error('username') is-invalid @enderror"
                    value="{{ old('username', $petugas->username) }}" maxlength="25" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password <small class="text-muted">(kosongkan jika tidak ingin diubah)</small></label>
                <input type="password" name="password" id="password"
                    class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="id_level" class="form-label">Level</label>
                <select name="id_level" id="id_level"
                    class="form-select @error('id_level') is-invalid @enderror" required>
                    <option value="">-- Pilih Level --</option>
                    @foreach ($levels as $level)
                        <option value="{{ $level->id_level }}" {{ old('id_level', $petugas->id_level) == $level->id_level ? 'selected' : '' }}>
                            {{ $level->level }}
                        </option>
                    @endforeach
                </select>
                @error('id_level')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection
