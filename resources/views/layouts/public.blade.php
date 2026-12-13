<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistem Manajemen Kos & Properti - Informasi tipe kamar, fasilitas, dan harga sewa kos.">
    <title>@yield('title', 'Kos Manager') - Sistem Manajemen Kos</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --brand: #0f766e;
            --brand-dark: #0b5f59;
            --brand-soft: #ccfbf1;
            --ink: #0f172a;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg: #f6f8fa;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: .65rem;
            font-weight: 700;
            font-size: 1.1rem;
            color: var(--ink);
            text-decoration: none;
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--brand);
            color: #fff;
            display: grid;
            place-items: center;
        }
        .nav-pill-link {
            color: var(--muted);
            font-weight: 600;
            font-size: .92rem;
            text-decoration: none;
            padding: .45rem .85rem;
            border-radius: 9px;
            transition: all .15s ease;
        }
        .nav-pill-link:hover,
        .nav-pill-link.active {
            color: var(--brand);
            background: var(--brand-soft);
        }
        .card-clean {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
        }
        .btn-brand {
            background: var(--brand);
            color: #fff;
            border: 0;
            border-radius: 10px;
            padding: .55rem 1.15rem;
            font-weight: 600;
            transition: all .15s ease;
        }
        .btn-brand:hover {
            background: var(--brand-dark);
            color: #fff;
        }
        .hero-banner {
            background: linear-gradient(135deg, #0f172a 0%, #134e4a 60%, #0f766e 100%);
            border-radius: 20px;
            color: #fff;
            padding: 3rem 2.5rem;
            margin-bottom: 2.5rem;
            position: relative;
            overflow: hidden;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: rgba(255, 255, 255, .14);
            color: #ccfbf1;
            padding: .35rem .85rem;
            border-radius: 999px;
            font-size: .8rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .table > :not(caption) > * > * {
            padding: .9rem 1rem;
            border-color: var(--line);
        }
        .table thead th {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--muted);
            background: #fafbfc;
            font-weight: 600;
        }
        .pill {
            padding: .25rem .7rem;
            border-radius: 999px;
            font-size: .75rem;
            font-weight: 600;
            white-space: nowrap;
            background: var(--brand-soft);
            color: var(--brand);
        }
        .room-card-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 16px 16px 0 0;
        }
        .room-img {
            width: 100%;
            height: 100%;
            min-height: 200px;
            object-fit: cover;
            border-radius: 16px 0 0 16px;
        }
        @media (max-width: 768px) {
            .room-img {
                border-radius: 16px 16px 0 0;
                min-height: 180px;
            }
            .hero-banner {
                padding: 2rem 1.5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container py-1">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon"><i class="bi bi-house-door-fill"></i></span>
                <span>Kos Manager</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbar">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 ms-lg-4 my-2 my-lg-0">
                    <a href="{{ route('home') }}"
                       class="nav-pill-link {{ request()->routeIs('home', 'kamar.index') ? 'active' : '' }}">
                        <i class="bi bi-house me-1"></i> Beranda
                    </a>
                    <a href="{{ route('kamar.detail') }}"
                       class="nav-pill-link {{ request()->routeIs('kamar.detail') ? 'active' : '' }}">
                        <i class="bi bi-card-list me-1"></i> Detail Kamar
                    </a>
                </div>

                <div class="d-flex align-items-center gap-2 ms-lg-auto mt-2 mt-lg-0">
                    @auth
                        <a href="{{ route('inventaris.index') }}" class="btn btn-brand btn-sm">
                            <i class="bi bi-speedometer2 me-1"></i> Dashboard Manajemen
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 10px; font-weight: 600;">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-brand btn-sm">
                            <i class="bi bi-person-plus me-1"></i> Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-5">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small text-secondary">
            <span>&copy; {{ date('Y') }} Sistem Manajemen Kos &amp; Properti &mdash; Tim 7</span>
            <span>Laravel &bull; Bootstrap 5</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
