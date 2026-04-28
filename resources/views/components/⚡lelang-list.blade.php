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

<div wire:poll.10s>
    <div class="row g-4 justify-content-center">
        @forelse ($lelangs as $lelang)
            <div class="col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column">
                        {{-- Placeholder gambar --}}
                        <div class="bg-secondary bg-opacity-10 rounded d-flex align-items-center justify-content-center mb-3" style="height: 140px;">
                            <i class="bi bi-image text-secondary" style="font-size: 3rem;"></i>
                        </div>

                        <h6 class="card-title fw-semibold mb-1">{{ $lelang->barang->nama_barang ?? 'Barang' }}</h6>

                        <p class="text-muted small mb-2">
                            <i class="bi bi-people me-1"></i>{{ $lelang->history_count }} tawaran
                        </p>

                        <div class="mt-auto">
                            <p class="mb-2">
                                <strong>Harga Akhir:</strong><br>
                                <span class="text-primary fs-5 fw-bold">Rp {{ number_format($lelang->harga_akhir, 0, ',', '.') }}</span>
                            </p>

                            <a href="{{ url('/lelang/' . $lelang->id_lelang) }}" class="btn btn-primary w-100 btn-sm">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-inbox text-secondary" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3 mb-0">Belum ada lelang yang dibuka saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
