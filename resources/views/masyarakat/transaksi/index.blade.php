@extends('layouts.guest')

@section('title', 'Transaksi Saya')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 fw-bold">Transaksi Saya</h4>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-3">ID</th>
                            <th>Barang</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Batas Pembayaran</th>
                            <th class="text-center px-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksis as $transaksi)
                            <tr>
                                <td class="px-3 fw-semibold">#{{ $transaksi->id_transaksi }}</td>
                                <td>{{ $transaksi->lelang->barang->nama_barang ?? '-' }}</td>
                                <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    @if ($transaksi->status == 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($transaksi->status == 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif ($transaksi->status == 'expired')
                                        <span class="badge bg-danger">Expired</span>
                                    @elseif ($transaksi->status == 'cancelled')
                                        <span class="badge bg-secondary">Cancelled</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($transaksi->payment_deadline)
                                        {{ $transaksi->payment_deadline->format('d M Y H:i') }}
                                        @if ($transaksi->status == 'pending')
                                            <br>
                                            @if (now() > $transaksi->payment_deadline)
                                                <span class="badge bg-danger mt-1">Terlewat</span>
                                            @else
                                                <small class="text-muted">({{ $transaksi->getRemainingHours() }} jam lagi)</small>
                                            @endif
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-center px-3">
                                    <a href="{{ route('transaksi.show', $transaksi->id_transaksi) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($transaksis->hasPages())
            <div class="card-footer bg-white">
                {{ $transaksis->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
