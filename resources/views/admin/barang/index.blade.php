@extends('layouts.admin')

@section('title', 'Data Barang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Data Barang</h4>
    <a href="{{ route('admin.barang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Barang
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3">No</th>
                        <th>Gambar</th>
                        <th>Nama Barang</th>
                        <th>Tanggal Masuk</th>
                        <th>Harga Awal</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($barang as $item)
                        <tr>
                            <td class="px-3">{{ $loop->iteration + ($barang->currentPage() - 1) * $barang->perPage() }}</td>
                            <td>
                                <img src="{{ $item->gambarUrl() }}" alt="{{ $item->nama_barang }}"
                                    class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                            </td>
                            <td>{{ $item->nama_barang }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tgl)->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($item->harga_awal, 0, ',', '.') }}</td>
                            <td class="text-center px-3">
                                <a href="{{ route('admin.barang.edit', $item->id_barang) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.barang.destroy', $item->id_barang) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($barang->hasPages())
        <div class="card-footer bg-white">
            {{ $barang->links() }}
        </div>
    @endif
</div>
@endsection
