@extends('layouts.public')

@section('title', 'Katalog Menu Dessert')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section py-5">
        <div class="container py-lg-3">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background-color: rgba(196, 109, 59, 0.14); color: var(--dessert-caramel-dark);">
                        <i class="bi bi-stars me-1"></i> {{ $totalDesserts }} Sajian Manis Pilihan &bull; {{ count($categories) }} Kategori
                    </span>
                    <h1 class="display-5 font-display fw-bold mb-3" style="color: var(--dessert-espresso);">
                        Katalog Menu Dessert Pilihan
                    </h1>
                    <p class="lead mb-4" style="color: var(--dessert-muted); font-size: 1.05rem;">
                        Temukan beragam sajian penutup spesial mulai dari cake klasik, pudding lembut, gelato artisan, minuman dessert segar, hingga jajanan tradisional khas Nusantara.
                    </p>

                    <form action="{{ route('public.index') }}#daftar-menu" method="GET" class="hero-search-box d-flex align-items-center mx-auto" style="max-width: 580px;">
                        @if ($selectedKategori !== '')
                            <input type="hidden" name="kategori" value="{{ $selectedKategori }}">
                        @endif
                        <span class="ps-3 text-muted"><i class="bi bi-search"></i></span>
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            class="form-control px-3"
                            placeholder="Cari nama dessert, komposisi, atau ID (mis. Tiramisu, Matcha)..."
                            aria-label="Cari menu dessert"
                        >
                        @if ($search !== '')
                            <a href="{{ route('public.index', $selectedKategori !== '' ? ['kategori' => $selectedKategori] : []) }}#daftar-menu" class="btn btn-sm btn-link text-muted text-decoration-none px-2" title="Hapus pencarian">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-caramel rounded-pill px-4 py-2">
                            Cari
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Catalog Section -->
    <section id="daftar-menu" class="py-5">
        <div class="container">
            <!-- Category Filter Pills -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                <a
                    href="{{ route('public.index', $search !== '' ? ['q' => $search] : []) }}#daftar-menu"
                    class="category-pill {{ $selectedKategori === '' ? 'active' : '' }}"
                >
                    <span>Semua Menu</span>
                    <span class="pill-count">{{ $totalDesserts }}</span>
                </a>

                @foreach ($categories as $kategori)
                    <a
                        href="{{ route('public.index', array_filter(['kategori' => $kategori, 'q' => $search])) }}#daftar-menu"
                        class="category-pill {{ $selectedKategori === $kategori ? 'active' : '' }}"
                    >
                        <span>{{ $kategori }}</span>
                        <span class="pill-count">{{ $categoryCounts[$kategori] ?? 0 }}</span>
                    </a>
                @endforeach
            </div>

            <!-- Active Filter Info -->
            @if ($search !== '' || $selectedKategori !== '')
                <div class="d-flex flex-wrap justify-content-between align-items-center bg-white rounded-4 border px-4 py-3 mb-4 gap-2">
                    <div class="small text-muted">
                        Menampilkan <strong class="text-dark">{{ $desserts->count() }}</strong> menu
                        @if ($selectedKategori !== '')
                            pada kategori <strong class="text-dark">{{ $selectedKategori }}</strong>
                        @endif
                        @if ($search !== '')
                            untuk kata kunci <strong class="text-dark">"{{ $search }}"</strong>
                        @endif
                    </div>
                    <a href="{{ route('public.index') }}#daftar-menu" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                    </a>
                </div>
            @endif

            <!-- Dessert Grid -->
            @if ($desserts->isEmpty())
                <div class="text-center py-5 bg-white rounded-4 border">
                    <i class="bi bi-emoji-frown display-4 text-muted mb-3 d-block"></i>
                    <h2 class="h5 fw-bold mb-2">Menu dessert tidak ditemukan</h2>
                    <p class="text-muted mb-4">Coba gunakan kata kunci lain atau tampilkan semua kategori menu.</p>
                    <a href="{{ route('public.index') }}" class="btn btn-caramel rounded-pill px-4">
                        Tampilkan Semua Menu
                    </a>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($desserts as $dessert)
                        <div class="col-12 col-md-6 col-lg-4">
                            <article class="dessert-card h-100 d-flex flex-column">
                                <a href="{{ route('public.show', $dessert) }}" class="dessert-card-img-wrap d-block text-decoration-none">
                                    <img
                                        src="{{ $dessert->gambar_url }}"
                                        alt="{{ $dessert->nama_dessert }}"
                                        loading="lazy"
                                    >
                                    <span class="dessert-cat-badge">{{ $dessert->kategori }}</span>
                                    <span class="dessert-code-badge">{{ $dessert->id_dessert }}</span>
                                </a>

                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <h2 class="h5 fw-bold mb-2">
                                        <a href="{{ route('public.show', $dessert) }}" class="text-decoration-none" style="color: var(--dessert-espresso);">
                                            {{ $dessert->nama_dessert }}
                                        </a>
                                    </h2>

                                    <p class="small mb-4 flex-grow-1" style="color: var(--dessert-muted); line-height: 1.6;">
                                        {{ \Illuminate\Support\Str::limit($dessert->komposisi, 95) }}
                                    </p>

                                    <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                                        <div>
                                            <div class="text-muted" style="font-size: 0.72rem;">Harga</div>
                                            <div class="dessert-price">{{ $dessert->harga_formatted }}</div>
                                        </div>
                                        <a href="{{ route('public.show', $dessert) }}" class="btn btn-outline-espresso btn-sm rounded-pill px-3 py-2">
                                            Detail <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
