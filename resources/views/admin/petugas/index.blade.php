@extends('layouts.admin')

@section('title', 'Data Petugas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">Data Petugas</h4>
    <a href="{{ route('admin.petugas.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Petugas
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
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3">No</th>
                        <th>Nama Petugas</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($petugas as $item)
                        <tr>
                            <td class="px-3">{{ $loop->iteration + ($petugas->currentPage() - 1) * $petugas->perPage() }}</td>
                            <td>{{ $item->nama_petugas }}</td>
                            <td>{{ $item->username }}</td>
                            <td>{{ $item->level->level ?? '-' }}</td>
                            <td class="text-center px-3">
                                <a href="{{ route('admin.petugas.edit', $item->id_petugas) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.petugas.destroy', $item->id_petugas) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus petugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data petugas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($petugas->hasPages())
        <div class="card-footer bg-white">
            {{ $petugas->links() }}
        </div>
    @endif
</div>
@endsection
