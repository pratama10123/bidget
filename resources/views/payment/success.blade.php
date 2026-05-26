@extends('layouts.guest')

@section('title', 'Pembayaran Berhasil')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-5">
                        <div class="mb-4">
                            <span class="display-1 text-success">✓</span>
                        </div>

                        <h2 class="fw-bold mb-2">Pembayaran Berhasil!</h2>
                        <p class="text-muted mb-4">Terima kasih, pembayaran Anda telah berhasil diproses.</p>

                        @if (isset($transaksi))
                            <div class="table-responsive mb-4">
                                <table class="table table-bordered text-start">
                                    <tbody>
                                        <tr>
                                            <th class="bg-light" style="width: 40%;">ID Transaksi</th>
                                            <td>#{{ $transaksi->id_transaksi }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Order ID</th>
                                            <td>{{ $transaksi->order_id }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Total Pembayaran</th>
                                            <td><strong>Rp {{ number_format((float) $transaksi->total_harga, 0, ',', '.') }}</strong></td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Waktu Pembayaran</th>
                                            <td>{{ $transaksi->paid_at ? $transaksi->paid_at->format('d M Y H:i') : '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Status</th>
                                            <td><span class="badge bg-success">Paid</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('home') }}" class="btn btn-primary px-4">
                                Kembali ke Beranda
                            </a>
                            @auth('web')
                                <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary px-4">
                                    Lihat Transaksi Saya
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
