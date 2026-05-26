@extends('layouts.admin')

@section('title', 'Data Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Data Transaksi</h4>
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

<div class="card border-0 shadow-sm">
    <div class="card-body">
        {{-- Filter Status --}}
        <form method="GET" action="{{ route('admin.transaksi.index') }}" class="row g-3 mb-3">
            <div class="col-auto">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            @if (request('status'))
                <div class="col-auto">
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3">ID</th>
                        <th>Pemenang</th>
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
                            <td>{{ $transaksi->user->nama_lengkap ?? '-' }}</td>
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
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center px-3">
                                <a href="{{ route('admin.transaksi.show', $transaksi->id_transaksi) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data transaksi.</td>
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
@endsection
