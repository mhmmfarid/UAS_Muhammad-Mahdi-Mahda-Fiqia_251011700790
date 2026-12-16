<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin') — Maison Dessert</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/app-custom.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="admin-body">
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="admin-sidebar" id="adminSidebar">
            <a href="{{ route('admin.desserts.index') }}" class="sidebar-brand">
                <span class="brand-mark" style="width: 34px; height: 34px; font-size: 1rem;">
                    <i class="bi bi-cake2-fill"></i>
                </span>
                <div>
                    <div class="fw-bold lh-1" style="font-size: 0.96rem;">MAISON DESSERT</div>
                    <small style="font-size: 0.68rem; color: #8c98b8;">SI UNPAM &bull; ADMIN</small>
                </div>
            </a>

            <div class="sidebar-label">Menu Utama</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.desserts.index', 'admin.desserts.show', 'admin.desserts.edit') ? 'active' : '' }}" href="{{ route('admin.desserts.index') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Data Menu Dessert</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.desserts.create') ? 'active' : '' }}" href="{{ route('admin.desserts.create') }}">
                    <i class="bi bi-plus-circle-fill"></i>
                    <span>Tambah Dessert</span>
                </a>
                <a class="nav-link" href="{{ route('admin.laporan.pdf') }}">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                    <span>Export Laporan PDF</span>
                </a>
            </nav>

            <div class="sidebar-label">Halaman Publik</div>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('public.index') }}" target="_blank">
                    <i class="bi bi-globe2"></i>
                    <span>Lihat Katalog Publik</span>
                </a>
            </nav>

            <div class="mt-auto p-3 border-top border-secondary border-opacity-25">
                <div class="small text-white-50 mb-1">Mahasiswa</div>
                <div class="small fw-semibold text-white">Muhammad Mahdi Mahda Fiqia</div>
                <div class="small" style="color: #8c98b8;">NIM: 251011700790</div>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="admin-main">
            <header class="admin-topbar">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-light border d-lg-none" id="sidebarToggle" aria-label="Buka menu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h6 mb-0 fw-bold text-uppercase" style="letter-spacing: 0.04em;">
                            @yield('page_title', 'Dashboard')
                        </h1>
                        <nav aria-label="breadcrumb" class="d-none d-sm-block">
                            <ol class="breadcrumb mb-0" style="font-size: 0.75rem;">
                                <li class="breadcrumb-item"><a href="{{ route('admin.desserts.index') }}" class="text-decoration-none">Admin</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="d-none sm-flex d-sm-flex align-items-center gap-2 bg-light px-3 py-1 rounded-pill border">
                        <i class="bi bi-person-circle text-primary"></i>
                        <span class="small fw-semibold">{{ auth()->user()->username }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali input Anda:</div>
                        <ul class="mb-0 ps-4 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="admin-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <div>2026 &copy; Prodi Sistem Informasi &mdash; UAS Rekayasa Web</div>
                <div>Universitas Pamulang &bull; NIM 251011700790</div>
            </footer>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        (function () {
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggle && sidebar && backdrop) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                    backdrop.classList.toggle('show');
                });
                backdrop.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
