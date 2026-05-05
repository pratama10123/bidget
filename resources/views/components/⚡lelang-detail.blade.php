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

        // Lock-based transaction to prevent race condition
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

            // Insert history
            HistoryLelang::create([
                'id_lelang'       => $this->lelangId,
                'id_barang'       => $locked->id_barang,
                'id_user'         => Auth::guard('web')->id(),
                'penawaran_harga' => $this->penawaran,
            ]);

            // Update lelang harga akhir & pemenang sementara
            $locked->update([
                'harga_akhir' => $this->penawaran,
                'id_user'     => Auth::guard('web')->id(),
            ]);

            return $locked;
        });

        $this->penawaran = '';
        $this->message = 'Penawaran berhasil disimpan.';

        // Refresh data
        $this->loadLelang();
    }
};
?>

<div wire:poll.10s>
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- Pesan --}}
            @if ($this->message)
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ $this->message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (!$this->lelang)
                <div class="alert alert-warning">Lelang tidak ditemukan.</div>
            @else
                {{-- Detail Barang --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-5">
                                {{-- Gambar barang --}}
                                <img src="{{ $this->lelang->barang->gambarUrl() }}"
                                     alt="{{ $this->lelang->barang->nama_barang }}"
                                     class="rounded w-100"
                                     style="height: 220px; object-fit: cover;">
                            </div>
                            <div class="col-md-7">
                                <h4 class="mb-2">{{ $this->lelang->barang->nama_barang ?? '-' }}</h4>
                                <p class="text-muted mb-1">
                                    <small>{{ $this->lelang->barang->deskripsi_barang ?? 'Tidak ada deskripsi' }}</small>
                                </p>
                                <hr>
                                <div class="mb-1">
                                    <strong>Tanggal Lelang:</strong>
                                    {{ \Carbon\Carbon::parse($this->lelang->tgl_lelang)->format('d/m/Y') }}
                                </div>
                                <div class="mb-1">
                                    <strong>Harga Awal:</strong>
                                    Rp {{ number_format($this->lelang->barang->harga_awal ?? 0, 0, ',', '.') }}
                                </div>
                                <div class="mb-1">
                                    <strong>Harga Saat Ini:</strong>
                                    <span class="text-success fw-bold fs-5">
                                        Rp {{ number_format($this->hargaAkhir, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div>
                                    <strong>Jumlah Penawaran:</strong>
                                    {{ $this->history->count() }} tawaran
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form Bidding --}}
                @if ($this->lelang->status === 'dibuka')
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="mb-3">Ajukan Penawaran</h5>

                            @if (Auth::guard('web')->check())
                                <form wire:submit="bid">
                                    <div class="input-group mb-3">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number"
                                               wire:model="penawaran"
                                               class="form-control @error('penawaran') is-invalid @enderror"
                                               placeholder="Masukkan nominal penawaran"
                                               min="{{ $this->lelang->harga_akhir + 1 }}"
                                               required>
                                        @error('penawaran')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <button type="submit"
                                            class="btn btn-primary w-100"
                                            wire:loading.attr="disabled"
                                            wire:target="bid">
                                        <span wire:loading.remove wire:target="bid">
                                            <i class="bi bi-hammer me-1"></i>Tawar
                                        </span>
                                        <span wire:loading wire:target="bid">
                                            <span class="spinner-border spinner-border-sm me-1"></span>Memproses...
                                        </span>
                                    </button>
                                </form>
                            @else
                                <div class="alert alert-info mb-0">
                                    <a href="{{ route('login') }}" class="alert-link">Login</a> terlebih dahulu untuk mengajukan penawaran.
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-secondary mb-4">
                        <i class="bi bi-lock me-1"></i> Lelang telah ditutup.
                    </div>
                @endif

                {{-- Riwayat Penawaran --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white fw-semibold">
                        <i class="bi bi-clock-history me-1"></i>Riwayat Penawaran
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="px-3">No</th>
                                        <th>Penawar</th>
                                        <th>Penawaran</th>
                                        <th class="px-3">Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($this->history as $index => $item)
                                        <tr>
                                            <td class="px-3">{{ $loop->iteration }}</td>
                                            <td>{{ $item->user->nama_lengkap ?? 'Anonymous' }}</td>
                                            <td>Rp {{ number_format($item->penawaran_harga, 0, ',', '.') }}</td>
                                            <td class="px-3">{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('d/m/Y H:i') : '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Belum ada penawaran.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
