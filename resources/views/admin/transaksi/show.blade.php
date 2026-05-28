@extends('layouts.admin')

@section('title', 'Detail Transaksi #' . $transaksi->id_transaksi)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('admin.transaksi.index') }}">Transaksi</a></li>
        <li class="breadcrumb-item active" aria-current="page">Detail #{{ $transaksi->id_transaksi }}</li>
    </ol>
</nav>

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

{{-- Status Alert --}}
@if ($transaksi->status == 'pending')
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-clock-history fs-5"></i>
        <span>Transaksi ini masih menunggu pembayaran. Batas akhir: <strong>{{ $transaksi->payment_deadline->format('d M Y H:i') }}</strong></span>
    </div>
@elseif ($transaksi->status == 'paid')
    <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <span>Transaksi ini telah dibayar dan diverifikasi.</span>
    </div>
@elseif ($transaksi->status == 'failed')
    <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-x-circle-fill fs-5"></i>
        <span>Transaksi ini gagal. User telah diblokir.</span>
    </div>
@endif

<div class="row g-4">
    {{-- Informasi Transaksi --}}
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-receipt me-2"></i>Informasi Transaksi
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width: 180px;">ID Transaksi</td>
                        <td class="fw-semibold">#{{ $transaksi->id_transaksi }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pemenang</td>
                        <td class="fw-semibold">{{ $transaksi->user->nama_lengkap ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Username</td>
                        <td>{{ $transaksi->user->username ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Email</td>
                        <td>{{ $transaksi->user->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Nama Barang</td>
                        <td class="fw-semibold">{{ $transaksi->lelang->barang->nama_barang ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Total Pembayaran</td>
                        <td class="fw-bold fs-5">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            @if ($transaksi->status == 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif ($transaksi->status == 'paid')
                                <span class="badge bg-success">Paid</span>
                            @elseif ($transaksi->status == 'failed')
                                <span class="badge bg-danger">Failed</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="text-muted">Batas Pembayaran</td>
                        <td>{{ $transaksi->payment_deadline ? $transaksi->payment_deadline->format('d M Y H:i') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Metode Pembayaran</td>
                        <td>{{ $transaksi->payment_method ?? '-' }}</td>
                    </tr>
                    @if ($transaksi->paid_at)
                    <tr>
                        <td class="text-muted">Waktu Pembayaran</td>
                        <td>{{ $transaksi->paid_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endif
                    @if ($transaksi->snap_token)
                    <tr>
                        <td class="text-muted">Snap Token</td>
                        <td><code>{{ $transaksi->snap_token }}</code></td>
                    </tr>
                    @endif
                    @if ($transaksi->order_id)
                    <tr>
                        <td class="text-muted">Order ID</td>
                        <td><code>{{ $transaksi->order_id }}</code></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    {{-- Informasi Lelang & Bukti --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-hammer me-2"></i>Informasi Lelang
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <td class="text-muted">ID Lelang</td>
                        <td>#{{ $transaksi->lelang->id_lelang ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Tanggal Lelang</td>
                        <td>{{ $transaksi->lelang->tgl_lelang ? \Carbon\Carbon::parse($transaksi->lelang->tgl_lelang)->format('d/m/Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Harga Akhir</td>
                        <td class="fw-semibold">Rp {{ number_format($transaksi->lelang->harga_akhir, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status Lelang</td>
                        <td>
                            @if ($transaksi->lelang->status == 'dibuka')
                                <span class="badge bg-success">Dibuka</span>
                            @else
                                <span class="badge bg-secondary">Ditutup</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Aksi --}}
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        @if ($transaksi->status == 'pending')
            <p class="text-muted mb-0">Menunggu pembayaran dari pemenang melalui Midtrans.</p>
        @elseif ($transaksi->status == 'paid')
            <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Transaksi telah selesai.</span>
        @elseif ($transaksi->status == 'failed')
            <span class="text-danger fw-semibold"><i class="bi bi-x-circle-fill me-1"></i>Transaksi gagal.</span>
            @if ($transaksi->user && $transaksi->user->isBlocked())
                <form action="{{ route('admin.transaksi.unblock', $transaksi->id_transaksi) }}" method="POST" class="d-inline mt-2">
                    @csrf
                    <button type="submit" class="btn btn-info" onclick="return confirm('Unblock user ini?')">
                        <i class="bi bi-unlock me-1"></i>Unblock User
                    </button>
                </form>
            @endif
        @else
            <span class="text-muted">Tidak ada aksi yang tersedia.</span>
        @endif
    </div>
</div>
@endsection
