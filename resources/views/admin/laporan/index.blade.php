@extends('layouts.admin')

@section('title', 'Laporan Lelang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Laporan Lelang Selesai</h4>
    <button type="button" class="btn btn-success" disabled title="Fitur akan segera tersedia">
        <i class="bi bi-file-earmark-excel me-1"></i>Ekspor CSV
    </button>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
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
                        <th>Nama Barang</th>
                        <th>Tgl Lelang</th>
                        <th>Harga Awal</th>
                        <th>Harga Akhir</th>
                        <th>Pemenang</th>
                        <th>Email Pemenang</th>
                        <th>Petugas Pembuka</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lelang as $item)
                        <tr>
                            <td class="px-3">{{ $loop->iteration + ($lelang->currentPage() - 1) * $lelang->perPage() }}</td>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tgl_lelang)->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($item->barang->harga_awal ?? 0, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($item->harga_akhir, 0, ',', '.') }}</td>
                            <td>{{ $item->pemenang->nama_lengkap ?? '-' }}</td>
                            <td>{{ $item->pemenang->email ?? '-' }}</td>
                            <td>{{ $item->petugas->nama_petugas ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada lelang yang selesai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($lelang->hasPages())
        <div class="card-footer bg-white">
            {{ $lelang->links() }}
        </div>
    @endif
</div>
@endsection
