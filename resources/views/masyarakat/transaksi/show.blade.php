@extends('layouts.guest')

@section('title', 'Detail Transaksi #' . $transaksi->id_transaksi)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('transaksi.index') }}">Transaksi Saya</a></li>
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
    @if ($transaksi->status == 'pending' && now() > $transaksi->payment_deadline)
        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <span>Pembayaran Anda telah melewati batas waktu. Silakan hubungi administrator.</span>
        </div>
    @elseif ($transaksi->status == 'pending')
        <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-clock-history fs-5"></i>
            <span>Menunggu pembayaran Anda. Batas akhir: <strong>{{ $transaksi->payment_deadline->format('d M Y H:i') }}</strong> (sisa {{ $transaksi->getRemainingHours() }} jam).</span>
        </div>
    @elseif ($transaksi->status == 'paid')
        <div class="alert alert-success d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <span>Pembayaran telah dikonfirmasi pada {{ $transaksi->paid_at ? $transaksi->paid_at->format('d M Y H:i') : '-' }}.</span>
        </div>
    @elseif ($transaksi->status == 'expired')
        <div class="alert alert-danger d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-x-circle-fill fs-5"></i>
            <span>Transaksi ini telah kadaluwarsa.</span>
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
                    </table>
                </div>
            </div>
        </div>

        {{-- Informasi Lelang --}}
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
                        <img src="{{ asset('storage/' . $transaksi->payment_proof) }}" alt="Bukti Pembayaran" class="img-fluid rounded" style="max-height: 200px;">
                    </a>
                    <small class="text-muted mt-2 d-block">Klik untuk memperbesar</small>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Petunjuk Pembayaran & Upload --}}
    @if ($transaksi->status == 'pending' && now() <= $transaksi->payment_deadline)
    <div class="row g-4 mt-2">
        {{-- Petunjuk Pembayaran --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-bank me-2"></i>Petunjuk Pembayaran
                    </h5>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-light rounded mb-3">
                        <h6 class="fw-bold mb-3">Transfer ke Rekening BCA</h6>
                        <table class="table table-borderless mb-0 small">
                            <tr>
                                <td class="text-muted">Bank</td>
                                <td class="fw-semibold">BCA</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Nomor Rekening</td>
                                <td class="fw-bold fs-5" style="letter-spacing: 2px;">1234567890</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Atas Nama</td>
                                <td class="fw-semibold">Sistem Lelang</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Total Pembayaran</td>
                                <td class="fw-bold text-primary">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted">Kode Unik</td>
                                <td class="fw-bold text-danger">#{{ $transaksi->id_transaksi }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="alert alert-info mb-0 py-2 small">
                        <i class="bi bi-info-circle me-1"></i>
                        Cantumkan kode unik <strong>#{{ $transaksi->id_transaksi }}</strong> pada berita transfer agar memudahkan verifikasi.
                    </div>
                </div>
            </div>
        </div>

        {{-- Upload Bukti --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-upload me-2"></i>Upload Bukti Transfer
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('transaksi.upload-proof', $transaksi->id_transaksi) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="payment_proof" class="form-label">Foto / Scan Bukti Transfer</label>
                            <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" id="payment_proof" name="payment_proof" accept=".jpg,.png" required>
                            @error('payment_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Format: JPG/PNG. Maksimal 2MB.</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-upload me-1"></i>Upload Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
