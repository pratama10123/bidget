<?php

use Livewire\Component;
use App\Models\Lelang;
use App\Models\HistoryLelang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

new class extends Component
{
    public $lelangId;
    public $lelang;
    public $hargaAkhir;
    public $penawaran = '';
    public $history;
    public $message;

    public function mount($id)
    {
        $this->lelangId = $id;
        $this->loadLelang();

        if (!$this->lelang) {
            return redirect('/')->with('error', 'Lelang tidak ditemukan.');
        }
    }

    public function loadLelang()
    {
        $this->lelang = Lelang::with(['barang', 'pemenang', 'history' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }])->find($this->lelangId);

        if ($this->lelang) {
            $this->hargaAkhir = $this->lelang->harga_akhir;
            $this->history = $this->lelang->history;
        }
    }

    public function bid()
    {
        if (!Auth::guard('web')->check()) {
            return redirect()->route('login');
        }

        $this->validate([
            'penawaran' => 'required|numeric|min:' . ($this->lelang->harga_akhir + 1),
        ]);

        $lelang = DB::transaction(function () {
            $locked = Lelang::where('id_lelang', $this->lelangId)
                ->lockForUpdate()
                ->first();

            if (!$locked || $locked->status !== 'dibuka') {
                throw new \Exception('Lelang sudah ditutup.');
            }

            if ($this->penawaran <= $locked->harga_akhir) {
                throw new \Exception('Penawaran harus lebih besar dari harga akhir saat ini.');
            }

            HistoryLelang::create([
                'id_lelang'       => $this->lelangId,
                'id_barang'       => $locked->id_barang,
                'id_user'         => Auth::guard('web')->id(),
                'penawaran_harga' => $this->penawaran,
            ]);

            $locked->update([
                'harga_akhir' => $this->penawaran,
                'id_user'     => Auth::guard('web')->id(),
            ]);

            return $locked;
        });

        $this->penawaran = '';
        $this->message = 'Penawaran berhasil disimpan.';

        $this->loadLelang();
    }
};
?>

<div wire:poll.10s class="detail-wrapper">
    {{-- Success Message --}}
    @if ($this->message)
        <div class="alert-gen-z alert-gen-z-success" data-aos="fade-down">
            <div class="alert-gen-z-icon">✅</div>
            <div class="alert-gen-z-body">
                <strong>Berhasil!</strong> {{ $this->message }}
            </div>
            <button type="button" class="alert-gen-z-close" wire:click="$set('message', '')">&times;</button>
        </div>
    @endif

    @if (!$this->lelang)
        <div class="alert-gen-z alert-gen-z-warning" data-aos="fade-down">
            <div class="alert-gen-z-icon">⚠️</div>
            <div class="alert-gen-z-body">Lelang tidak ditemukan.</div>
        </div>
    @else
        {{-- ========== HERO SECTION ========== --}}
        <div class="detail-hero" data-aos="fade-up">
            <div class="row g-4">
                {{-- Image Column --}}
                <div class="col-md-5">
                    <div class="detail-image-wrapper">
                        <img src="{{ $this->lelang->barang->gambarUrl() }}"
                             alt="{{ $this->lelang->barang->nama_barang }}"
                             class="detail-image">
                        <div class="detail-status-badge">
                            @if ($this->lelang->status === 'dibuka')
                                <span class="status-badge status-live">
                                    <span class="status-dot-live"></span> 🔴 LIVE
                                </span>
                            @else
                                <span class="status-badge status-closed">
                                    <span class="status-dot-closed"></span> ⛔ SELESAI
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Info Column --}}
                <div class="col-md-7">
                    <div class="detail-info">
                        <h1 class="detail-title">{{ $this->lelang->barang->nama_barang ?? '-' }}</h1>
                        <p class="detail-desc">{{ $this->lelang->barang->deskripsi_barang ?? 'Tidak ada deskripsi' }}</p>

                        <div class="detail-meta-grid">
                            <div class="meta-item">
                                <div class="meta-icon">📅</div>
                                <div class="meta-content">
                                    <span class="meta-label">Tanggal Lelang</span>
                                    <span class="meta-value">{{ \Carbon\Carbon::parse($this->lelang->tgl_lelang)->format('d M Y') }}</span>
                                </div>
                            </div>
                            <div class="meta-item">
                                <div class="meta-icon">💰</div>
                                <div class="meta-content">
                                    <span class="meta-label">Harga Awal</span>
                                    <span class="meta-value">Rp {{ number_format($this->lelang->barang->harga_awal ?? 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Current Price Highlight --}}
                        <div class="detail-price-box">
                            <span class="detail-price-label">💰 Harga Terkini</span>
                            <span class="detail-price-value" wire:key="price-{{ $hargaAkhir }}">
                                Rp {{ number_format($hargaAkhir, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="detail-bid-count">
                            <i class="bi bi-people-fill"></i>
                            <span>{{ $this->history->count() }} tawaran masuk</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ========== BIDDING SECTION ========== --}}
        @if ($this->lelang->status === 'dibuka')
            <div class="detail-card bid-card" data-aos="fade-up" data-aos-delay="100">
                <div class="bid-card-header">
                    <h2 class="bid-card-title">🚀 Gas Tawar!</h2>
                    <p class="bid-card-subtitle">Masukkan nominal penawaran terbaikmu</p>
                </div>
                <div class="bid-card-body">
                    @if (Auth::guard('web')->check())
                        <form wire:submit="bid" class="bid-form">
                            <div class="bid-input-group">
                                <span class="bid-input-prefix">Rp</span>
                                <input type="number"
                                       wire:model="penawaran"
                                       class="bid-input @error('penawaran') bid-input-error @enderror"
                                       placeholder="Min. Rp {{ number_format($this->lelang->harga_akhir + 1, 0, ',', '.') }}"
                                       min="{{ $this->lelang->harga_akhir + 1 }}"
                                       required>
                                <button type="submit"
                                        class="bid-submit-btn"
                                        wire:loading.attr="disabled"
                                        wire:target="bid">
                                    <span wire:loading.remove wire:target="bid">
                                        🚀 Gas Tawar!
                                    </span>
                                    <span wire:loading wire:target="bid">
                                        <span class="spinner-gen-z"></span> Mengirim...
                                    </span>
                                </button>
                            </div>
                            @error('penawaran')
                                <p class="bid-error-msg">{{ $message }}</p>
                            @enderror
                        </form>
                    @else
                        <div class="bid-login-prompt">
                            <div class="bid-login-icon">👋</div>
                            <div class="bid-login-text">
                                <strong>Hey! Login dulu yuk</strong>
                                <span>biar bisa ikut bidding seru ini</span>
                            </div>
                            <a href="{{ route('login') }}" class="bid-login-btn">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="detail-card closed-banner" data-aos="fade-up" data-aos-delay="100">
                <div class="closed-banner-icon">🔒</div>
                <div class="closed-banner-text">
                    <strong>Lelang Telah Ditutup</strong>
                    <span>Pantengin terus lelang lainnya ya!</span>
                </div>
            </div>
        @endif

        {{-- ========== LEADERBOARD / RIWAYAT ========== --}}
        <div class="detail-card leaderboard-card" data-aos="fade-up" data-aos-delay="200">
            <div class="leaderboard-header">
                <h2 class="leaderboard-title">
                    <i class="bi bi-trophy-fill me-2" style="color: #f59e0b;"></i>Leaderboard Penawaran
                </h2>
                <span class="leaderboard-count">{{ $this->history->count() }} tawaran</span>
            </div>

            <div class="leaderboard-body">
                @forelse ($this->history as $item)
                    <div class="leaderboard-row @if ($loop->first) leaderboard-row-top @endif">
                        <div class="leaderboard-rank">
                            @if ($loop->iteration === 1)
                                <span class="rank-icon">🥇</span>
                            @elseif ($loop->iteration === 2)
                                <span class="rank-icon">🥈</span>
                            @elseif ($loop->iteration === 3)
                                <span class="rank-icon">🥉</span>
                            @else
                                <span class="rank-number">{{ $loop->iteration }}</span>
                            @endif
                        </div>
                        <div class="leaderboard-avatar">
                            <div class="avatar-circle">
                                {{ strtoupper(substr($item->user->nama_lengkap ?? 'A', 0, 1)) }}
                            </div>
                        </div>
                        <div class="leaderboard-info">
                            <span class="leaderboard-name">{{ $item->user->nama_lengkap ?? 'Anonymous' }}</span>
                            <span class="leaderboard-time">{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->diffForHumans() : '-' }}</span>
                        </div>
                        <div class="leaderboard-bid">
                            <span class="leaderboard-bid-value">Rp {{ number_format($item->penawaran_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @empty
                    <div class="leaderboard-empty">
                        <div class="leaderboard-empty-icon">🏁</div>
                        <strong>Belum ada penawaran!</strong>
                        <span>Jadilah yang pertama menawar barang ini 🔥</span>
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    <style>
        /* ========== WRAPPER ========== */
        .detail-wrapper {
            max-width: 900px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        /* ========== ALERT GEN Z ========== */
        .alert-gen-z {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem 1.2rem;
            border-radius: var(--radius-md);
            font-family: var(--font-body);
            font-size: 0.9rem;
            animation: slideDown 0.35s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-gen-z-success {
            background: #f0fdf4;
            border: 1px solid rgba(34, 197, 94, 0.25);
            color: #166534;
        }
        .alert-gen-z-warning {
            background: #fffbeb;
            border: 1px solid rgba(245, 158, 11, 0.25);
            color: #92400e;
        }
        .alert-gen-z-icon { font-size: 1.3rem; }
        .alert-gen-z-body { flex: 1; }
        .alert-gen-z-close {
            background: none;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            color: inherit;
            opacity: 0.5;
            padding: 0 0.3rem;
            transition: opacity 0.2s;
        }
        .alert-gen-z-close:hover { opacity: 1; }

        /* ========== HERO DETAIL ========== */
        .detail-hero {
            background: var(--white);
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            box-shadow: 0 4px 24px rgba(32, 41, 64, 0.06);
            border: 1px solid rgba(154, 134, 120, 0.08);
        }

        @media (min-width: 768px) {
            .detail-hero { padding: 2rem; }
        }

        .detail-image-wrapper {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            background: #EDEBE9;
            aspect-ratio: 4 / 3;
        }

        .detail-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .detail-image-wrapper:hover .detail-image {
            transform: scale(1.03);
        }

        .detail-status-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }

        .status-live {
            background: rgba(239, 68, 68, 0.12);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .status-dot-live {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #ef4444;
            animation: pulse-dot 1.2s infinite;
            box-shadow: 0 0 8px rgba(239, 68, 68, 0.6);
        }

        @keyframes pulse-dot {
            0%,100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.6); opacity: 0.4; }
        }

        .status-closed {
            background: rgba(154, 134, 120, 0.12);
            color: var(--warm-taupe);
            border: 1px solid rgba(154, 134, 120, 0.2);
        }

        .status-dot-closed {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--warm-taupe);
        }

        /* ========== DETAIL INFO ========== */
        .detail-info {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            height: 100%;
        }

        .detail-title {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--deep-navy);
            margin: 0;
            line-height: 1.3;
        }

        @media (min-width: 768px) {
            .detail-title { font-size: 1.8rem; }
        }

        .detail-desc {
            font-family: var(--font-body);
            font-size: 0.9rem;
            color: var(--warm-taupe);
            line-height: 1.6;
            margin: 0;
        }

        .detail-meta-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            background: var(--surface);
            padding: 0.6rem 0.85rem;
            border-radius: var(--radius-sm);
            flex: 1;
            min-width: 140px;
        }

        .meta-icon { font-size: 1.2rem; }

        .meta-content {
            display: flex;
            flex-direction: column;
            gap: 0.1rem;
        }

        .meta-label {
            font-family: var(--font-body);
            font-size: 0.68rem;
            color: var(--warm-taupe);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .meta-value {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--dark-brown);
        }

        /* ========== PRICE BOX ========== */
        .detail-price-box {
            margin-top: 0.4rem;
            background: linear-gradient(135deg, rgba(202, 170, 152, 0.15), rgba(202, 170, 152, 0.05));
            border: 1px solid rgba(202, 170, 152, 0.25);
            border-radius: var(--radius-md);
            padding: 1rem 1.2rem;
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .detail-price-label {
            font-family: var(--font-body);
            font-size: 0.72rem;
            color: var(--dark-brown);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-price-value {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 1.8rem;
            color: var(--deep-navy);
            transition: all 0.3s ease;
        }

        @media (min-width: 768px) {
            .detail-price-value { font-size: 2.2rem; }
        }

        .detail-bid-count {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-family: var(--font-body);
            font-size: 0.85rem;
            color: var(--warm-taupe);
        }

        /* ========== GENERAL CARD ========== */
        .detail-card {
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: 0 4px 24px rgba(32, 41, 64, 0.06);
            border: 1px solid rgba(154, 134, 120, 0.08);
            overflow: hidden;
        }

        /* ========== BID CARD ========== */
        .bid-card-header {
            padding: 1.2rem 1.5rem 0;
        }

        .bid-card-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--deep-navy);
            margin: 0 0 0.3rem;
        }

        .bid-card-subtitle {
            font-family: var(--font-body);
            font-size: 0.82rem;
            color: var(--warm-taupe);
            margin: 0;
        }

        .bid-card-body {
            padding: 1rem 1.5rem 1.5rem;
        }

        .bid-form {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .bid-input-group {
            display: flex;
            align-items: stretch;
            border-radius: 50px;
            overflow: hidden;
            border: 2px solid rgba(154, 134, 120, 0.2);
            transition: border-color 0.25s ease;
            background: var(--surface);
        }

        .bid-input-group:focus-within {
            border-color: var(--dusty-rose);
            box-shadow: 0 0 0 4px rgba(202, 170, 152, 0.12);
        }

        .bid-input-prefix {
            display: flex;
            align-items: center;
            padding: 0 1rem;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--dark-brown);
            background: rgba(202, 170, 152, 0.1);
            white-space: nowrap;
        }

        .bid-input {
            flex: 1;
            border: none;
            background: transparent;
            padding: 0.75rem 1rem;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.95rem;
            color: var(--deep-navy);
            outline: none;
            min-width: 0;
        }

        .bid-input::placeholder {
            color: var(--warm-taupe);
            font-weight: 400;
        }

        .bid-input-error {
            border-color: #ef4444 !important;
        }

        .bid-submit-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.75rem 1.5rem;
            background: var(--dusty-rose);
            border: none;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--deep-navy);
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.25s ease;
        }

        .bid-submit-btn:hover {
            background: #B8927E;
            box-shadow: 0 0 20px rgba(202, 170, 152, 0.4);
        }

        .bid-submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .bid-error-msg {
            font-family: var(--font-body);
            font-size: 0.8rem;
            color: #dc2626;
            margin: 0;
            padding-left: 0.5rem;
        }

        .spinner-gen-z {
            width: 16px; height: 16px;
            border: 2.5px solid var(--deep-navy);
            border-top-color: transparent;
            border-radius: 50%;
            display: inline-block;
            animation: spin 0.6s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ========== LOGIN PROMPT ========== */
        .bid-login-prompt {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 0;
            flex-wrap: wrap;
        }

        .bid-login-icon { font-size: 2rem; }

        .bid-login-text {
            display: flex;
            flex-direction: column;
            font-family: var(--font-body);
            font-size: 0.9rem;
            color: var(--deep-navy);
            flex: 1;
            min-width: 150px;
        }

        .bid-login-text strong { font-family: var(--font-display); font-size: 0.95rem; }
        .bid-login-text span { color: var(--warm-taupe); }

        .bid-login-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.55rem 1.2rem;
            background: var(--deep-navy);
            color: #fff;
            border-radius: 50px;
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.25s ease;
            white-space: nowrap;
        }

        .bid-login-btn:hover {
            background: var(--dark-brown);
            box-shadow: 0 6px 20px rgba(32, 41, 64, 0.25);
            color: #fff;
        }

        /* ========== CLOSED BANNER ========== */
        .closed-banner {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
        }

        .closed-banner-icon { font-size: 2rem; }

        .closed-banner-text {
            display: flex;
            flex-direction: column;
            font-family: var(--font-body);
            color: var(--warm-taupe);
        }

        .closed-banner-text strong {
            font-family: var(--font-display);
            color: var(--dark-brown);
            font-size: 1rem;
        }

        .closed-banner-text span { font-size: 0.85rem; }

        /* ========== LEADERBOARD ========== */
        .leaderboard-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid rgba(154, 134, 120, 0.1);
        }

        .leaderboard-title {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--deep-navy);
            margin: 0;
            display: flex;
            align-items: center;
        }

        .leaderboard-count {
            font-family: var(--font-body);
            font-size: 0.75rem;
            color: var(--warm-taupe);
            background: var(--surface);
            padding: 0.3rem 0.7rem;
            border-radius: 50px;
        }

        .leaderboard-body {
            padding: 0.5rem 0;
            max-height: 420px;
            overflow-y: auto;
        }

        .leaderboard-row {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.7rem 1.5rem;
            transition: background 0.2s ease;
            border-bottom: 1px solid rgba(154, 134, 120, 0.04);
        }

        .leaderboard-row:hover {
            background: rgba(202, 170, 152, 0.05);
        }

        .leaderboard-row-top {
            background: linear-gradient(135deg, rgba(202, 170, 152, 0.08), transparent);
        }

        .leaderboard-rank {
            width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rank-icon { font-size: 1.2rem; }

        .rank-number {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--warm-taupe);
        }

        .avatar-circle {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--dusty-rose), var(--warm-taupe));
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.8rem;
            color: #fff;
        }

        .leaderboard-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .leaderboard-name {
            font-family: var(--font-display);
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--deep-navy);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .leaderboard-time {
            font-family: var(--font-body);
            font-size: 0.7rem;
            color: var(--warm-taupe);
        }

        .leaderboard-bid {
            flex-shrink: 0;
        }

        .leaderboard-bid-value {
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 0.85rem;
            color: var(--dark-brown);
        }

        .leaderboard-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.3rem;
            padding: 2rem 1rem;
            text-align: center;
            font-family: var(--font-body);
            color: var(--warm-taupe);
        }

        .leaderboard-empty-icon { font-size: 2.5rem; }
        .leaderboard-empty strong { font-family: var(--font-display); color: var(--dark-brown); font-size: 0.95rem; }
        .leaderboard-empty span { font-size: 0.82rem; }
    </style>
</div>
