<?php

use Livewire\Component;
use App\Models\Lelang;

new class extends Component
{
    public $winners;

    public function mount()
    {
        $this->loadWinners();
    }

    public function loadWinners()
    {
        $this->winners = Lelang::where('status', 'ditutup')
            ->whereNotNull('id_user')
            ->with(['barang:id_barang,nama_barang,deskripsi_barang,harga_awal,gambar', 'pemenang:id_user,nama_lengkap'])
            ->select('id_lelang', 'id_barang', 'id_user', 'harga_akhir', 'tgl_lelang')
            ->latest('tgl_lelang')
            ->take(12)
            ->get();
    }
};
?>

<div wire:poll.60s class="winner-grid-wrapper">
    <div class="row g-4">
        @forelse ($winners as $item)
            <div class="col-sm-6 col-lg-4 col-xl-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}">
                <div class="winner-card">
                    {{-- Image --}}
                    <div class="winner-card-img">
                        <img src="{{ $item->barang->gambarUrl() }}"
                             alt="{{ $item->barang->nama_barang }}"
                             loading="lazy">
                        <div class="winner-card-overlay">
                            <span class="winner-badge-sold">🏆 TERJUAL</span>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="winner-card-body">
                        <h3 class="winner-item-name">{{ $item->barang->nama_barang ?? 'Barang' }}</h3>

                        <div class="winner-info-row">
                            <div class="winner-pemenang">
                                <div class="avatar-circle-sm">
                                    {{ strtoupper(substr($item->pemenang->nama_lengkap ?? 'A', 0, 1)) }}
                                </div>
                                <span class="winner-pemenang-name">{{ $item->pemenang->nama_lengkap ?? 'Unknown' }}</span>
                            </div>
                        </div>

                        <div class="winner-price-row">
                            <span class="winner-price-label">Harga Akhir</span>
                            <span class="winner-price-value">Rp {{ number_format($item->harga_akhir, 0, ',', '.') }}</span>
                        </div>

                        <div class="winner-date">
                            <i class="bi bi-calendar-check me-1"></i>
                            {{ \Carbon\Carbon::parse($item->tgl_lelang)->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12" data-aos="fade-up">
                <div class="winner-empty-state">
                    <div class="winner-empty-icon">🎉</div>
                    <h3 class="winner-empty-title">Belum ada pemenang nih!</h3>
                    <p class="winner-empty-subtitle">Siapa tau kamu yang pertama jadi pemenang di sini 😉</p>
                </div>
            </div>
        @endforelse
    </div>

    <style>
        /* ========== WRAPPER ========== */
        .winner-grid-wrapper {
            --card-radius: 18px;
        }

        /* ========== WINNER CARD ========== */
        .winner-card {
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

        .winner-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(32, 41, 64, 0.12);
        }

        .winner-card:hover .winner-card-img img {
            transform: scale(1.04);
        }

        /* ========== IMAGE ========== */
        .winner-card-img {
            position: relative;
            width: 100%;
            padding-top: 70%;
            overflow: hidden;
            background: #EDEBE9;
        }

        .winner-card-img img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .winner-card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 0.6rem;
            background: linear-gradient(to top, rgba(32, 41, 64, 0.7), transparent);
            pointer-events: none;
            z-index: 1;
            display: flex;
            justify-content: flex-start;
        }

        .winner-badge-sold {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.68rem;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            letter-spacing: 0.4px;
        }

        /* ========== BODY ========== */
        .winner-card-body {
            padding: 1rem 1.1rem 1.1rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
            flex: 1;
        }

        .winner-item-name {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.95rem;
            color: var(--deep-navy);
            margin: 0;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .winner-info-row {
            display: flex;
            align-items: center;
        }

        .winner-pemenang {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .avatar-circle-sm {
            width: 28px; height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--dusty-rose), var(--warm-taupe));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.65rem;
            color: #fff;
            flex-shrink: 0;
        }

        .winner-pemenang-name {
            font-family: var(--font-body);
            font-weight: 500;
            font-size: 0.8rem;
            color: var(--dark-brown);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .winner-price-row {
            margin-top: auto;
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
            background: linear-gradient(135deg, rgba(34, 197, 94, 0.06), rgba(34, 197, 94, 0.02));
            border-radius: 10px;
            padding: 0.5rem 0.7rem;
            border: 1px solid rgba(34, 197, 94, 0.12);
        }

        .winner-price-label {
            font-family: var(--font-body);
            font-size: 0.65rem;
            color: var(--warm-taupe);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .winner-price-value {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.95rem;
            color: #16a34a;
        }

        .winner-date {
            font-family: var(--font-body);
            font-size: 0.7rem;
            color: var(--warm-taupe);
            display: flex;
            align-items: center;
        }

        /* ========== EMPTY STATE ========== */
        .winner-empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            background: var(--white);
            border-radius: var(--radius-xl);
            border: 1.5px dashed rgba(154, 134, 120, 0.2);
        }

        .winner-empty-icon {
            font-size: 3rem;
            margin-bottom: 0.8rem;
        }

        .winner-empty-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--deep-navy);
            margin-bottom: 0.4rem;
        }

        .winner-empty-subtitle {
            font-family: var(--font-body);
            font-size: 0.85rem;
            color: var(--warm-taupe);
            margin: 0;
        }
    </style>
</div>
