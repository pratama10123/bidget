<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Lelang')</title>

    {{-- Google Fonts: Poppins + Inter --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- AOS Animate on Scroll --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">

    @livewireStyles

    <style>
        :root {
            --deep-navy: #202940;
            --dark-brown: #4B4038;
            --warm-taupe: #9A8678;
            --dusty-rose: #CAAA98;
            --surface: #F8F6F4;
            --white: #FFFFFF;
            --shadow-sm: 0 2px 12px rgba(32, 41, 64, 0.06);
            --shadow-md: 0 6px 24px rgba(32, 41, 64, 0.1);
            --shadow-lg: 0 12px 40px rgba(32, 41, 64, 0.15);
            --shadow-glow: 0 0 24px rgba(202, 170, 152, 0.35);
            --radius-sm: 12px;
            --radius-md: 16px;
            --radius-lg: 20px;
            --radius-xl: 24px;
            --font-display: 'Poppins', sans-serif;
            --font-body: 'Inter', sans-serif;
            --transition: 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: var(--font-body);
            background: var(--surface);
            color: var(--deep-navy);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* ========== NAVBAR ========== */
        .navbar-gen-z {
            background: rgba(32, 41, 64, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(202, 170, 152, 0.15);
            position: sticky;
            top: 0;
            z-index: 1030;
            padding: 0.6rem 1.5rem;
            transition: var(--transition);
        }

        .navbar-gen-z .navbar-brand {
            font-family: var(--font-display);
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--white) !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }

        .navbar-gen-z .navbar-brand:hover {
            color: var(--dusty-rose) !important;
        }

        .navbar-gen-z .navbar-brand i {
            font-size: 1.4rem;
            color: var(--dusty-rose);
        }

        .navbar-gen-z .nav-link {
            font-family: var(--font-body);
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8) !important;
            border-radius: 50px;
            padding: 0.45rem 1.1rem;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .navbar-gen-z .nav-link:hover,
        .navbar-gen-z .nav-link:focus {
            background: rgba(202, 170, 152, 0.15);
            color: var(--dusty-rose) !important;
        }

        .navbar-gen-z .nav-link.btn-login {
            background: var(--dusty-rose);
            color: var(--deep-navy) !important;
            font-weight: 600;
            padding: 0.45rem 1.3rem;
        }

        .navbar-gen-z .nav-link.btn-login:hover {
            background: #B8927E;
            box-shadow: var(--shadow-glow);
        }

        .navbar-gen-z .nav-link.btn-register {
            border: 1.5px solid var(--dusty-rose);
            color: var(--dusty-rose) !important;
            font-weight: 600;
            padding: 0.45rem 1.3rem;
        }

        .navbar-gen-z .nav-link.btn-register:hover {
            background: var(--dusty-rose);
            color: var(--deep-navy) !important;
        }

        .navbar-gen-z .dropdown-toggle::after {
            border-top-color: rgba(255,255,255,0.7);
        }

        .navbar-gen-z .dropdown-menu {
            background: var(--deep-navy);
            border: 1px solid rgba(202, 170, 152, 0.2);
            border-radius: var(--radius-sm);
            padding: 0.4rem;
            box-shadow: var(--shadow-lg);
        }

        .navbar-gen-z .dropdown-item {
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .navbar-gen-z .dropdown-item:hover {
            background: rgba(202, 170, 152, 0.15);
            color: var(--dusty-rose);
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            flex: 1;
            padding: 2rem 1rem;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 2.5rem 1.5rem;
            }
        }

        /* ========== FOOTER ========== */
        .footer-gen-z {
            background: var(--deep-navy);
            color: rgba(255, 255, 255, 0.6);
            text-align: center;
            padding: 1.2rem 1rem;
            font-size: 0.8rem;
            font-family: var(--font-body);
            letter-spacing: 0.3px;
            border-top: 1px solid rgba(202, 170, 152, 0.1);
        }

        /* ========== SCROLLBAR ========== */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: var(--surface);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--warm-taupe);
            border-radius: 10px;
        }
    </style>
</head>
<body>

    {{-- Navbar Publik --}}
    <nav class="navbar navbar-expand-md navbar-gen-z">
        <div class="container-fluid">
            <a href="{{ route('home') }}" class="navbar-brand">
                <i class="bi bi-lightning-charge-fill"></i> BidGen
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGuest"
                style="color: var(--dusty-rose);">
                <i class="bi bi-list fs-3"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarGuest">
                <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                    @if (auth('web')->check())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ auth('web')->user()->nama_lengkap }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link btn-login">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('register') }}" class="nav-link btn-register">
                                <i class="bi bi-person-plus me-1"></i>Daftar
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    {{-- Content --}}
    <main class="main-content">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="footer-gen-z">
        &copy; {{ date('Y') }} BidGen — Lelang Gen Z. Made with ☕ & 🔥
    </footer>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init({ duration: 600, once: true, easing: 'ease-out' });
    </script>
    @livewireScripts
</body>
</html>
