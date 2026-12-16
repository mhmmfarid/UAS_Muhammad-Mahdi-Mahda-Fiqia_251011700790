@extends('layouts.admin')

@section('title', 'Detail Menu Dessert')
@section('page_title', 'Detail Menu Dessert')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.desserts.index') }}" class="text-decoration-none">Data Menu Dessert</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $dessert->id_dessert }}</li>
@endsection

@section('content')
    <div class="admin-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center border-bottom pb-3 mb-4 gap-2">
            <div>
                <h2 class="h5 fw-bold mb-1">{{ $dessert->nama_dessert }}</h2>
                <span class="badge bg-dark-subtle text-dark me-1">{{ $dessert->id_dessert }}</span>
                <span class="badge bg-primary-subtle text-primary">{{ $dessert->kategori }}</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('public.show', $dessert) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-box-arrow-up-right me-1"></i> Lihat di Publik
                </a>
                <a href="{{ route('admin.desserts.edit', $dessert) }}" class="btn btn-warning btn-sm fw-semibold">
                    <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <form
                    action="{{ route('admin.desserts.destroy', $dessert) }}"
                    method="POST"
                    class="d-inline"
                    onsubmit="return confirm('Hapus menu dessert &quot;{{ addslashes($dessert->nama_dessert) }}&quot;?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>

        <div class="row g-4 align-items-start">
            <div class="col-lg-5">
                <div class="rounded-4 overflow-hidden border bg-light" style="aspect-ratio: 4 / 3;">
                    <img
                        src="{{ $dessert->gambar_url }}"
                        alt="{{ $dessert->nama_dessert }}"
                        class="w-100 h-100"
                        style="object-fit: cover;"
                    >
                </div>
            </div>

            <div class="col-lg-7">
                <table class="table table-bordered align-middle mb-0">
                    <tbody>
                        <tr>
                            <th class="bg-light" style="width: 180px;">ID Dessert</th>
                            <td class="fw-semibold">{{ $dessert->id_dessert }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Nama Dessert</th>
                            <td class="fw-semibold">{{ $dessert->nama_dessert }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Kategori</th>
                            <td>{{ $dessert->kategori }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Harga</th>
                            <td class="fw-bold text-primary fs-5">{{ $dessert->harga_formatted }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Komposisi</th>
                            <td style="line-height: 1.7;">{{ $dessert->komposisi }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Dibuat Pada</th>
                            <td class="small text-muted">{{ $dessert->created_at?->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <th class="bg-light">Terakhir Diubah</th>
                            <td class="small text-muted">{{ $dessert->updated_at?->format('d M Y, H:i') }}</td>
                        </tr>
                    </tbody>
                </table>

                <div class="mt-4">
                    <a href="{{ route('admin.desserts.index') }}" class="btn btn-light border">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Data
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
