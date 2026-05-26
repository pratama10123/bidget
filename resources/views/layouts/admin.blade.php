<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Sistem Lelang')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="d-flex" style="min-height: 100vh;">
        {{-- Sidebar --}}
        <div class="bg-dark text-white" style="width: 250px; flex-shrink: 0;">
            <div class="p-3 border-bottom border-secondary">
                <h5 class="mb-0">Sistem Lelang</h5>
            </div>
            @php
                $userLevel = auth('petugas')->user()->level->level ?? '';
            @endphp
            <ul class="nav nav-pills flex-column p-3">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.barang.index') }}" class="nav-link text-white {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
                        <i class="bi bi-box me-2"></i>Barang
                    </a>
                </li>
                @if ($userLevel === 'administrator')
                <li class="nav-item">
                    <a href="{{ route('admin.petugas.index') }}" class="nav-link text-white {{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                        <i class="bi bi-people me-2"></i>Petugas
                    </a>
                </li>
                @endif
                @if ($userLevel === 'petugas')
                <li class="nav-item">
                    <a href="{{ route('admin.lelang.index') }}" class="nav-link text-white {{ request()->routeIs('admin.lelang.*') ? 'active' : '' }}">
                        <i class="bi bi-hammer me-2"></i>Lelang
                    </a>
                </li>
                @endif
                <li class="nav-item">
                    <a href="{{ route('admin.transaksi.index') }}" class="nav-link text-white {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                        <i class="bi bi-arrow-left-right me-2"></i>Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.laporan.index') }}" class="nav-link text-white {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text me-2"></i>Laporan
                    </a>
                </li>
                @if ($userLevel === 'administrator')
                <li class="nav-item">
                    <a href="{{ route('admin.users.blocked') }}" class="nav-link text-white {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="bi bi-person-lock me-2"></i>User Terblokir
                    </a>
                </li>
                @endif
            </ul>
        </div>

        {{-- Main Content --}}
        <div class="d-flex flex-column flex-grow-1">
            {{-- Navbar Atas --}}
            <nav class="navbar navbar-expand navbar-light bg-white shadow-sm px-4">
                <div class="container-fluid justify-content-end">
                    <div class="d-flex align-items-center gap-3">
                        <span class="fw-semibold">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ auth('petugas')->user()->nama_petugas ?? 'Petugas' }}
                        </span>
                        <form action="{{ route('petugas.logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>

            {{-- Content Area --}}
            <div class="p-4 bg-light flex-grow-1">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
