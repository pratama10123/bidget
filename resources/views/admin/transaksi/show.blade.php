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
@elseif ($transaksi->status == 'expired')
    <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-x-circle-fill fs-5"></i>
        <span>Transaksi ini telah kadaluwarsa dan user telah diblokir.</span>
    </div>
@elseif ($transaksi->status == 'cancelled')
    <div class="alert alert-secondary d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-x-circle fs-5"></i>
        <span>Transaksi ini telah dibatalkan.</span>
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
                            @elseif ($transaksi->status == 'expired')
                                <span class="badge bg-danger">Expired</span>
                            @elseif ($transaksi->status == 'cancelled')
                                <span class="badge bg-secondary">Cancelled</span>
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
                    @if ($transaksi->verificator)
                    <tr>
                        <td class="text-muted">Diverifikasi Oleh</td>
                        <td>{{ $transaksi->verificator->nama_petugas ?? '-' }}</td>
                    </tr>
                    @endif
                    @if ($transaksi->verified_at)
                    <tr>
                        <td class="text-muted">Waktu Verifikasi</td>
                        <td>{{ $transaksi->verified_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endif
                    @if ($transaksi->payment_link)
                    <tr>
                        <td class="text-muted">Payment Link</td>
                        <td><a href="{{ $transaksi->payment_link }}" target="_blank">{{ $transaksi->payment_link }}</a></td>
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

        {{-- Bukti Pembayaran --}}
        @if ($transaksi->payment_proof)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-image me-2"></i>Bukti Pembayaran
                </h5>
            </div>
            <div class="card-body text-center">
                <a href="{{ asset('storage/' . $transaksi->payment_proof) }}" target="_blank" class="d-block">
                    <img src="{{ asset('storage/' . $transaksi->payment_proof) }}" alt="Bukti Pembayaran" class="img-fluid rounded mb-2" style="max-height: 250px;">
                </a>
                <small class="text-muted d-block">Klik gambar untuk memperbesar</small>
            </div>
        </div>
        @else
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body text-center text-muted py-4">
                <i class="bi bi-image fs-2 d-block mb-2"></i>
                Belum ada bukti pembayaran
            </div>
        </div>
        @endif
    </div>
</div>

{{-- Aksi --}}
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body">
        @if ($transaksi->status == 'pending')
            @if ($transaksi->payment_proof)
                <form action="{{ route('admin.transaksi.verify', $transaksi->id_transaksi) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-success" onclick="return confirm('Verifikasi pembayaran ini?')">
                        <i class="bi bi-check-circle me-1"></i>Verifikasi Pembayaran
                    </button>
                </form>
                <form action="{{ route('admin.transaksi.reject', $transaksi->id_transaksi) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning" onclick="return confirm('Tolak bukti pembayaran ini?')">
                        <i class="bi bi-x-circle me-1"></i>Tolak Bukti
                    </button>
                </form>
            @else
                <p class="text-muted mb-0">Menunggu upload bukti pembayaran dari user.</p>
            @endif
        @elseif ($transaksi->status == 'expired')
            @if ($transaksi->user->isBlocked())
                <form action="{{ route('admin.transaksi.unblock', $transaksi->id_transaksi) }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-info" onclick="return confirm('Unblock user ini?')">
                        <i class="bi bi-unlock me-1"></i>Unblock User
                    </button>
                </form>
            @else
                <span class="text-muted">User tidak dalam status blokir.</span>
            @endif
        @elseif ($transaksi->status == 'paid')
            <span class="text-success fw-semibold"><i class="bi bi-check-circle-fill me-1"></i>Transaksi telah selesai.</span>
        @else
            <span class="text-muted">Tidak ada aksi yang tersedia.</span>
        @endif
    </div>
</div>
@endsection
