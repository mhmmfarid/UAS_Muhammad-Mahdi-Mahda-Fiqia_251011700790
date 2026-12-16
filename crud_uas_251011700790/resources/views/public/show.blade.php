@extends('layouts.public')

@section('title', $dessert->nama_dessert)

@section('content')
    <section class="py-4 py-lg-5">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item">
                        <a href="{{ route('public.index') }}" class="text-decoration-none" style="color: var(--dessert-caramel-dark);">
                            <i class="bi bi-house-door me-1"></i>Katalog Menu
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('public.index', ['kategori' => $dessert->kategori]) }}" class="text-decoration-none" style="color: var(--dessert-caramel-dark);">
                            {{ $dessert->kategori }}
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $dessert->nama_dessert }}</li>
                </ol>
            </nav>

            <div class="bg-white rounded-4 border p-4 p-lg-5 shadow-sm">
                <div class="row g-4 g-lg-5 align-items-center">
                    <div class="col-lg-6">
                        <div class="rounded-4 overflow-hidden shadow-sm" style="aspect-ratio: 4 / 3; background: var(--dessert-sand);">
                            <img
                                src="{{ $dessert->gambar_url }}"
                                alt="{{ $dessert->nama_dessert }}"
                                class="w-100 h-100"
                                style="object-fit: cover;"
                            >
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="badge rounded-pill px-3 py-2" style="background-color: var(--dessert-espresso);">
                                {{ $dessert->id_dessert }}
                            </span>
                            <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(196, 109, 59, 0.16); color: var(--dessert-caramel-dark);">
                                <i class="bi bi-tag-fill me-1"></i>{{ $dessert->kategori }}
                            </span>
                        </div>

                        <h1 class="display-6 font-display fw-bold mb-3" style="color: var(--dessert-espresso);">
                            {{ $dessert->nama_dessert }}
                        </h1>

                        <div class="mb-4">
                            <div class="small text-muted mb-1">Harga Sajian</div>
                            <div class="fs-2 fw-extrabold" style="color: var(--dessert-caramel); font-weight: 800;">
                                {{ $dessert->harga_formatted }}
                            </div>
                        </div>

                        <div class="p-4 rounded-4 mb-4" style="background-color: var(--dessert-cream); border: 1px solid rgba(47, 28, 18, 0.08);">
                            <h2 class="h6 fw-bold text-uppercase mb-2" style="letter-spacing: 0.05em; color: var(--dessert-cocoa);">
                                <i class="bi bi-list-check me-1"></i> Komposisi Bahan
                            </h2>
                            <p class="mb-3 small" style="color: var(--dessert-muted); line-height: 1.7;">
                                {{ $dessert->komposisi }}
                            </p>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach (array_filter(array_map('trim', explode(',', $dessert->komposisi))) as $bahan)
                                    <span class="ingredient-chip">{{ $bahan }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('public.index') }}" class="btn btn-caramel rounded-pill px-4 py-2">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                            </a>
                            <a href="{{ route('public.index', ['kategori' => $dessert->kategori]) }}" class="btn btn-outline-espresso rounded-pill px-4 py-2">
                                Lihat Kategori {{ $dessert->kategori }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if ($relatedDesserts->isNotEmpty())
                <div class="mt-5">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h4 font-display fw-bold mb-0" style="color: var(--dessert-espresso);">
                            Menu Dessert Lainnya
                        </h2>
                        <a href="{{ route('public.index') }}" class="small fw-semibold text-decoration-none" style="color: var(--dessert-caramel-dark);">
                            Lihat Semua <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>

                    <div class="row g-4">
                        @foreach ($relatedDesserts as $item)
                            <div class="col-12 col-md-4">
                                <article class="dessert-card h-100 d-flex flex-column">
                                    <a href="{{ route('public.show', $item) }}" class="dessert-card-img-wrap d-block">
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_dessert }}" loading="lazy">
                                        <span class="dessert-cat-badge">{{ $item->kategori }}</span>
                                        <span class="dessert-code-badge">{{ $item->id_dessert }}</span>
                                    </a>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <h3 class="h6 fw-bold mb-1">
                                            <a href="{{ route('public.show', $item) }}" class="text-decoration-none" style="color: var(--dessert-espresso);">
                                                {{ $item->nama_dessert }}
                                            </a>
                                        </h3>
                                        <div class="dessert-price mt-auto pt-2" style="font-size: 1rem;">{{ $item->harga_formatted }}</div>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
