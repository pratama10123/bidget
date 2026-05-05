@extends('layouts.guest')

@section('title', '🔨 BidGen — Lelang Online')

@section('content')
<div class="lelang-index-wrapper">
    {{-- ========== HERO SECTION ========== --}}
    <section class="hero-section" data-aos="fade-down">
        <div class="hero-bg-glow"></div>
        <div class="container">
            <div class="hero-content text-center">
                <div class="hero-badge" data-aos="zoom-in" data-aos-delay="200">
                    <span class="live-dot"></span> LIVE AUCTION
                </div>
                <h1 class="hero-title" data-aos="fade-up" data-aos-delay="300">
                    Cari Barang Impianmu<br>
                    <span class="hero-highlight">Dan Menangkan!</span>
                </h1>
                <p class="hero-subtitle" data-aos="fade-up" data-aos-delay="400">
                    🔥 Lelang kekinian buat kamu Gen Z! Dapetin barang incaran
                    dengan harga terbaik. Siapa cepat dia dapat!
                </p>
                <div class="hero-stats" data-aos="fade-up" data-aos-delay="500">
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">500+</span>
                        <span class="hero-stat-label">Barang Dilelang</span>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">1.2K</span>
                        <span class="hero-stat-label">Bidder Aktif</span>
                    </div>
                    <div class="hero-stat-divider"></div>
                    <div class="hero-stat-item">
                        <span class="hero-stat-number">24/7</span>
                        <span class="hero-stat-label">Lelang Online</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========== LIVE AUCTIONS ========== --}}
    <section class="auctions-section" data-aos="fade-up" data-aos-delay="200">
        <div class="container">
            <div class="section-header">
                <div class="section-header-left">
                    <h2 class="section-title">🔥 Lelang Sedang Berlangsung</h2>
                    <p class="section-subtitle">Jangan sampe kehabisan! Gas tawar sekarang juga.</p>
                </div>
                <div class="section-header-right">
                    <div class="live-indicator">
                        <span class="live-pulse"></span> Live
                    </div>
                </div>
            </div>

            {{-- Livewire lelang list --}}
            <livewire:lelang-list />
        </div>
    </section>

    {{-- ========== PEMENANG LELANG ========== --}}
    <section class="winners-section" data-aos="fade-up" data-aos-delay="300">
        <div class="container">
            <div class="section-header">
                <div class="section-header-left">
                    <h2 class="section-title">🏆 Daftar Pemenang</h2>
                    <p class="section-subtitle">Selamat buat para pemenang! Siapa tau kamu selanjutnya 😉</p>
                </div>
            </div>

            <livewire:lelang-winner-list />
        </div>
    </section>
</div>

<style>
    /* ========== HERO SECTION ========== */
    .hero-section {
        position: relative;
        padding: 3rem 0 2rem;
        overflow: hidden;
    }

    .hero-bg-glow {
        position: absolute;
        top: -100px;
        left: 50%;
        transform: translateX(-50%);
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(202, 170, 152, 0.18) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
        z-index: 0;
    }

    .hero-content {
        position: relative;
        z-index: 1;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(202, 170, 152, 0.12);
        border: 1px solid rgba(202, 170, 152, 0.3);
        color: var(--dusty-rose);
        font-family: var(--font-body);
        font-weight: 600;
        font-size: 0.78rem;
        letter-spacing: 1.5px;
        padding: 0.35rem 1rem;
        border-radius: 50px;
        margin-bottom: 1.5rem;
        text-transform: uppercase;
    }

    .live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        display: inline-block;
        animation: pulse-dot 1.6s infinite;
        box-shadow: 0 0 8px rgba(34, 197, 94, 0.6);
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(1.5); }
    }

    .hero-title {
        font-family: var(--font-display);
        font-weight: 800;
        font-size: 2.2rem;
        line-height: 1.2;
        color: var(--deep-navy);
        margin-bottom: 1rem;
    }

    @media (min-width: 576px) {
        .hero-title { font-size: 2.8rem; }
    }

    @media (min-width: 768px) {
        .hero-title { font-size: 3.2rem; }
    }

    .hero-highlight {
        background: linear-gradient(135deg, var(--dusty-rose), #B8927E);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero-subtitle {
        font-family: var(--font-body);
        font-size: 1rem;
        color: var(--warm-taupe);
        max-width: 550px;
        margin: 0 auto 2rem;
        line-height: 1.6;
    }

    @media (min-width: 768px) {
        .hero-subtitle { font-size: 1.1rem; }
    }

    .hero-stats {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 1.5rem;
        flex-wrap: wrap;
    }

    .hero-stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.15rem;
    }

    .hero-stat-number {
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 1.4rem;
        color: var(--deep-navy);
    }

    .hero-stat-label {
        font-family: var(--font-body);
        font-size: 0.75rem;
        color: var(--warm-taupe);
    }

    .hero-stat-divider {
        width: 1px;
        height: 32px;
        background: rgba(154, 134, 120, 0.25);
    }

    /* ========== AUCTIONS SECTION ========== */
    .auctions-section {
        padding: 1rem 0 3rem;
    }

    .section-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.8rem;
    }

    .section-title {
        font-family: var(--font-display);
        font-weight: 700;
        font-size: 1.4rem;
        color: var(--deep-navy);
        margin-bottom: 0.2rem;
    }

    @media (min-width: 768px) {
        .section-title { font-size: 1.7rem; }
    }

    .section-subtitle {
        font-family: var(--font-body);
        font-size: 0.85rem;
        color: var(--warm-taupe);
        margin: 0;
    }

    .live-indicator {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        background: rgba(34, 197, 94, 0.08);
        border: 1px solid rgba(34, 197, 94, 0.2);
        color: #16a34a;
        font-family: var(--font-body);
        font-weight: 600;
        font-size: 0.78rem;
        padding: 0.35rem 0.9rem;
        border-radius: 50px;
    }

    .live-pulse {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #22c55e;
        display: inline-block;
        animation: pulse-dot 1.6s infinite;
        box-shadow: 0 0 6px rgba(34, 197, 94, 0.5);
    }
</style>
@endsection
