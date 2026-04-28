@extends('layouts.admin')

@section('title', 'Data Lelang')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Data Lelang</h4>
    <a href="{{ route('admin.lelang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Buka Lelang
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">
        {{-- Filter Status --}}
        <form method="GET" action="{{ route('admin.lelang.index') }}" class="row g-3 mb-3">
            <div class="col-auto">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="dibuka" {{ request('status') == 'dibuka' ? 'selected' : '' }}>Dibuka</option>
                    <option value="ditutup" {{ request('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>
            @if (request('status'))
                <div class="col-auto">
                    <a href="{{ route('admin.lelang.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            @endif
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3">No</th>
                        <th>Nama Barang</th>
                        <th>Tgl Lelang</th>
                        <th>Harga Akhir</th>
                        <th>Status</th>
                        <th>Petugas</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lelang as $item)
                        <tr>
                            <td class="px-3">{{ $loop->iteration + ($lelang->currentPage() - 1) * $lelang->perPage() }}</td>
                            <td>{{ $item->barang->nama_barang ?? '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tgl_lelang)->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($item->harga_akhir, 0, ',', '.') }}</td>
                            <td>
                                @if ($item->status == 'dibuka')
                                    <span class="badge bg-success">Dibuka</span>
                                @else
                                    <span class="badge bg-secondary">Ditutup</span>
                                @endif
                            </td>
                            <td>{{ $item->petugas->nama_petugas ?? '-' }}</td>
                            <td class="text-center px-3">
                                @if ($item->status == 'dibuka')
                                    <form action="{{ route('admin.lelang.tutup', $item->id_lelang) }}" method="POST" class="d-inline form-tutup-lelang">
                                        @csrf
                                        <button type="button" class="btn btn-sm btn-danger btn-tutup-lelang">
                                            <i class="bi bi-x-circle me-1"></i>Tutup
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data lelang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($lelang->hasPages())
        <div class="card-footer bg-white">
            {{ $lelang->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-tutup-lelang').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            const form = this.closest('form');
            Swal.fire({
                title: 'Tutup Lelang?',
                text: 'Lelang yang sudah ditutup tidak dapat dibuka kembali.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, tutup',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
