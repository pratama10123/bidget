@extends('layouts.admin')

@section('title', 'User Terblokir')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">User Terblokir</h4>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="px-3">No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Waktu Blokir</th>
                        <th>Transaksi Expired Terakhir</th>
                        <th class="text-center px-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="px-3">{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                            <td class="fw-semibold">{{ $user->nama_lengkap }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @if ($user->blocked_at)
                                    {{ $user->blocked_at->format('d M Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @php
                                    $lastExpired = $user->transactions->first();
                                @endphp
                                @if ($lastExpired)
                                    #{{ $lastExpired->id_transaksi }} - {{ $lastExpired->updated_at ? $lastExpired->updated_at->format('d M Y H:i') : '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="text-center px-3">
                                <form action="{{ route('admin.users.unblock', $user->id_user) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Buka blokir user {{ $user->nama_lengkap }}?')">
                                        <i class="bi bi-unlock me-1"></i>Buka Blokir
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="bi bi-people fs-3 d-block mb-2"></i>
                                Tidak ada user yang terblokir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($users->hasPages())
        <div class="card-footer bg-white">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
