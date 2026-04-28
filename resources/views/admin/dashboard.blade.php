@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Dashboard</h4>
</div>

<div class="row g-4">
    {{-- Total Barang --}}
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #667eea, #764ba2);">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-box" style="font-size: 2.5rem;"></i>
                <div>
                    <h6 class="card-title mb-0">Total Barang</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalBarang }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Lelang Aktif --}}
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #43e97b, #38f9d7);">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-hammer" style="font-size: 2.5rem;"></i>
                <div>
                    <h6 class="card-title mb-0">Lelang Aktif</h6>
                    <h3 class="mb-0 fw-bold">{{ $lelangAktif }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Lelang Selesai --}}
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #f093fb, #f5576c);">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-check-circle" style="font-size: 2.5rem;"></i>
                <div>
                    <h6 class="card-title mb-0">Lelang Selesai</h6>
                    <h3 class="mb-0 fw-bold">{{ $lelangSelesai }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Masyarakat --}}
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #4facfe, #00f2fe);">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-people" style="font-size: 2.5rem;"></i>
                <div>
                    <h6 class="card-title mb-0">Total Masyarakat</h6>
                    <h3 class="mb-0 fw-bold">{{ $totalMasyarakat }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
