<?php

use Livewire\Component;
use App\Models\Lelang;

new class extends Component
{
    public $lelangs;

    public function mount()
    {
        $this->loadLelangs();
    }

    public function loadLelangs()
    {
        $this->lelangs = Lelang::where('status', 'dibuka')
            ->with(['barang', 'pemenang'])
            ->withCount('history')
            ->latest()
            ->get();
    }
};
?>

<div wire:poll.10s class="lelang-grid-wrapper">
    <div class="row g-4">
        @forelse ($lelangs as $index => $lelang)
            <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ $index * 80 }}">
                <a href="{{ url('/lelang/' . $lelang->id_lelang) }}" class="lelang-card-link">
                    <div class="lelang-card">
                        {{-- Image Section --}}
                        <div class="lelang-card-img">
                            <img src="{{ $lelang->barang->gambarUrl() }}"
                                 alt="{{ $lelang->barang->nama_barang }}"
                                 loading="lazy">
                            <div class="lelang-card-overlay"></div>

                            {{-- Badges --}}
                            <div class="lelang-card-badges">
                                @if ($lelang->history_count > 10)
                                    <span class="badge badge-hot">🔥 HOT</span>
                                @elseif ($lelang->created_at >= now()->subHours(24))
                                    <span class="badge badge-new">🆕 BARU</span>
                                @endif
                            </div>

                            {{-- Bid Count on image --}}
                            <div class="lelang-card-bidcount">
                                <i class="bi bi-people-fill"></i> {{ $lelang->history_count }}
                            </div>
                        </div>

                        {{-- Info Section --}}
                        <div class="lelang-card-body">
                            <h3 class="lelang-card-title">{{ $lelang->barang->nama_barang ?? 'Barang' }}</h3>

                            <p class="lelang-card-desc">
                                {{ \Illuminate\Support\Str::limit($lelang->barang->deskripsi_barang ?? 'Tidak ada deskripsi', 55) }}
                            </p>

                            <div class="lelang-card-price">
                                <span class="lelang-card-price-label">Mulai dari</span>
                                <span class="lelang-card-price-value">
                                    Rp {{ number_format($lelang->harga_akhir, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="lelang-card-action">
                                <span class="btn-bid">
                                    👀 Intip Yuk!
                                    <i class="bi bi-arrow-right ms-2"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12" data-aos="fade-up">
                <div class="empty-state">
                    <div class="empty-state-icon">📦</div>
                    <h3 class="empty-state-title">Wah, belum ada lelang nih!</h3>
                    <p class="empty-state-subtitle">Pantengin terus ya, barang keren bakal muncul di sini 😎</p>
                </div>
            </div>
        @endforelse
    </div>

    <style>
        /* ========== GRID WRAPPER ========== */
        .lelang-grid-wrapper {
            --card-radius: 18px;
        }

        /* ========== CARD LINK ========== */
        .lelang-card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .lelang-card-link:hover .lelang-card {
            transform: translateY(-6px);
            box-shadow: 0 16px 40px rgba(32, 41, 64, 0.15);
        }

        .lelang-card-link:hover .lelang-card-img img {
            transform: scale(1.06);
        }

        .lelang-card-link:hover .btn-bid {
            background: var(--dusty-rose);
            color: var(--deep-navy);
            gap: 0.6rem;
        }

        /* ========== CARD ========== */
        .lelang-card {
            background: var(--white);
            border-radius: var(--card-radius);
            overflow: hidden;
            border: 1px solid rgba(154, 134, 120, 0.1);
            box-shadow: 0 4px 20px rgba(32, 41, 64, 0.06);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        /* ========== IMAGE ========== */
        .lelang-card-img {
            position: relative;
            width: 100%;
            padding-top: 75%; /* 4:3 */
            overflow: hidden;
            background: #EDEBE9;
        }

        .lelang-card-img img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .lelang-card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 50%;
            background: linear-gradient(to top, rgba(32, 41, 64, 0.6), transparent);
            pointer-events: none;
            z-index: 1;
        }

        /* ========== BADGES ========== */
        .lelang-card-badges {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 2;
            display: flex;
            flex-direction: column;
            gap: 4px;
            align-items: flex-end;
        }

        .badge-hot {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.68rem;
            padding: 0.3rem 0.65rem;
            border-radius: 8px;
            animation: pulse-badge 2s infinite;
        }

        @keyframes pulse-badge {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.06); }
        }

        .badge-new {
            background: var(--deep-navy);
            color: #fff;
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.68rem;
            padding: 0.3rem 0.65rem;
            border-radius: 8px;
        }

        /* ========== BID COUNT ========== */
        .lelang-card-bidcount {
            position: absolute;
            bottom: 10px;
            left: 10px;
            z-index: 2;
            background: rgba(0,0,0,0.55);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            color: #fff;
            font-family: var(--font-body);
            font-weight: 500;
            font-size: 0.72rem;
            padding: 0.25rem 0.6rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        /* ========== BODY ========== */
        .lelang-card-body {
            padding: 1rem 1.1rem 1.1rem;
            display: flex;
            flex-direction: column;
            flex: 1;
            gap: 0.45rem;
        }

        .lelang-card-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1rem;
            color: var(--deep-navy);
            margin: 0;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .lelang-card-desc {
            font-family: var(--font-body);
            font-size: 0.78rem;
            color: var(--warm-taupe);
            margin: 0;
            line-height: 1.5;
        }

        /* ========== PRICE ========== */
        .lelang-card-price {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .lelang-card-price-label {
            font-family: var(--font-body);
            font-size: 0.7rem;
            color: var(--warm-taupe);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .lelang-card-price-value {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--dark-brown);
        }

        /* ========== ACTION BUTTON ========== */
        .lelang-card-action {
            margin-top: 0.7rem;
        }

        .btn-bid {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            width: 100%;
            padding: 0.6rem 1rem;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.85rem;
            border-radius: 50px;
            background: var(--deep-navy);
            color: var(--white);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: none;
        }

        /* ========== EMPTY STATE ========== */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            background: var(--white);
            border-radius: var(--radius-xl);
            border: 1.5px dashed rgba(154, 134, 120, 0.25);
        }

        .empty-state-icon {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .empty-state-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.3rem;
            color: var(--deep-navy);
            margin-bottom: 0.5rem;
        }

        .empty-state-subtitle {
            font-family: var(--font-body);
            font-size: 0.9rem;
            color: var(--warm-taupe);
            margin: 0;
        }
    </style>
</div>
