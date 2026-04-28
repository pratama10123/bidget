@extends('layouts.admin')

@section('title', 'Buka Lelang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Buka Lelang Baru</h4>
    <a href="{{ route('admin.lelang.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form action="{{ route('admin.lelang.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="id_barang" class="form-label">Pilih Barang</label>
                <select name="id_barang" id="id_barang"
                        class="form-select @error('id_barang') is-invalid @enderror" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($barang as $item)
                        <option value="{{ $item->id_barang }}"
                                data-harga="{{ $item->harga_awal }}"
                                {{ old('id_barang') == $item->id_barang ? 'selected' : '' }}>
                            {{ $item->nama_barang }}
                        </option>
                    @endforeach
                </select>
                @error('id_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Informasi barang yang dipilih (diisi via JS) --}}
            <div id="info-barang" class="alert alert-info d-none">
                <strong>Harga Awal:</strong> Rp <span id="harga-awal">0</span>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-hammer me-1"></i>Buka Lelang
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const select = document.getElementById('id_barang');
        const infoBox = document.getElementById('info-barang');
        const hargaSpan = document.getElementById('harga-awal');

        select.addEventListener('change', function () {
            const selected = select.options[select.selectedIndex];
            const harga = selected.dataset.harga;

            if (harga) {
                hargaSpan.textContent = new Intl.NumberFormat('id-ID').format(harga);
                infoBox.classList.remove('d-none');
            } else {
                infoBox.classList.add('d-none');
            }
        });
    });
</script>
@endpush
