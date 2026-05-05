@extends('layouts.guest')

@section('title', 'Detail Lelang — BidGen')

@section('content')
<div class="lelang-show-wrapper">
    <div class="container">
        {{-- Back button --}}
        <div class="back-row mb-3" data-aos="fade-right">
            <a href="{{ route('lelang.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Lelang
            </a>
        </div>

        {{-- Livewire detail --}}
        <livewire:lelang-detail :id="$id" />
    </div>
</div>

<style>
    .lelang-show-wrapper {
        max-width: 960px;
        margin: 0 auto;
        padding: 0 0 2rem;
    }

    .back-row {
        display: flex;
        align-items: center;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        font-family: var(--font-body);
        font-weight: 500;
        font-size: 0.85rem;
        color: var(--warm-taupe);
        background: transparent;
        border: 1.5px solid rgba(154, 134, 120, 0.25);
        padding: 0.45rem 1rem;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.25s ease;
    }

    .btn-back:hover {
        background: var(--dusty-rose);
        border-color: var(--dusty-rose);
        color: var(--deep-navy);
    }
</style>
@endsection
