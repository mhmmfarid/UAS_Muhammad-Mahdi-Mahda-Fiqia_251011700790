<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Katalog Menu Dessert') — Maison Dessert</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app-custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="public-body d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg public-navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('public.index') }}">
                <span class="brand-mark">
                    <i class="bi bi-cake2-fill"></i>
                </span>
                <div>
                    <div class="fw-bold lh-1" style="color: var(--dessert-espresso); font-size: 1.08rem;">Maison Dessert</div>
                    <small class="text-muted" style="font-size: 0.72rem;">Artisan Sweet &amp; Patisserie</small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('public.index') ? 'active' : '' }}" href="{{ route('public.index') }}">
                            Katalog Menu
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route('public.index') }}#daftar-menu">
                            Kategori
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        @auth
                            <a href="{{ route('admin.desserts.index') }}" class="btn btn-caramel rounded-pill px-4 btn-sm py-2">
                                <i class="bi bi-speedometer2 me-1"></i> Panel Admin
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-espresso rounded-pill px-4 btn-sm py-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Admin
                            </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="public-footer py-4 mt-5">
        <div class="container">
            <div class="row align-items-center gy-3">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-cake2-fill text-warning"></i>
                        <span class="fw-bold text-white">Maison Dessert</span>
                    </div>
                    <p class="mb-0 small">
                        Aplikasi Web Katalog &amp; Pengelolaan Data Menu Dessert — UAS Praktikum Rekayasa Web.
                    </p>
                </div>
                <div class="col-md-6 text-md-end small">
                    <div class="text-white fw-semibold">Muhammad Mahdi Mahda Fiqia (251011700790)</div>
                    <div>Program Studi Sistem Informasi S-1 &bull; Universitas Pamulang</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
