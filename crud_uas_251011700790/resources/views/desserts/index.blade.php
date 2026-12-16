@extends('layouts.admin')

@section('title', 'Data Menu Dessert')
@section('page_title', 'Data Menu Dessert')

@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">Data Menu Dessert</li>
@endsection

@section('content')
    <!-- Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Total Menu Dessert</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['total_menu'] }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-cake2"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Kategori Aktif</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['total_kategori'] }}</div>
                </div>
                <span class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-tags"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Rata-rata Harga</div>
                    <div class="h5 fw-bold mb-0">Rp {{ number_format($stats['rata_rata_harga'], 0, ',', '.') }}</div>
                </div>
                <span class="stat-icon bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-cash-stack"></i>
                </span>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="small text-muted fw-semibold mb-1">Harga Tertinggi</div>
                    <div class="h5 fw-bold mb-0">Rp {{ number_format($stats['harga_tertinggi'], 0, ',', '.') }}</div>
                </div>
                <span class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-graph-up-arrow"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Main DataTables Card -->
    <div class="admin-card">
        <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h2 class="h6 fw-bold mb-1">Daftar Data Menu Dessert</h2>
                <p class="small text-muted mb-0">Kelola seluruh katalog menu dessert (tambah, lihat, ubah, hapus, dan cetak laporan PDF).</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.desserts.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Data
                </a>
                <a href="{{ route('admin.laporan.pdf') }}" class="btn btn-danger btn-sm px-3 py-2 fw-semibold">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                </a>
            </div>
        </div>

        <div class="p-4">
            <div class="table-responsive">
                <table id="dessertsTable" class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 48px;">No</th>
                            <th>ID Dessert</th>
                            <th style="width: 84px;">Gambar</th>
                            <th>Nama Dessert</th>
                            <th>Komposisi</th>
                            <th>Harga</th>
                            <th>Kategori</th>
                            <th style="width: 170px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($desserts as $index => $dessert)
                            <tr>
                                <td class="text-muted fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <span class="badge bg-dark-subtle text-dark fw-semibold px-2 py-1">
                                        {{ $dessert->id_dessert }}
                                    </span>
                                </td>
                                <td>
                                    <img
                                        src="{{ $dessert->gambar_url }}"
                                        alt="{{ $dessert->nama_dessert }}"
                                        class="table-thumb"
                                    >
                                </td>
                                <td class="fw-semibold text-dark">{{ $dessert->nama_dessert }}</td>
                                <td class="small text-muted" style="max-width: 260px;">
                                    {{ \Illuminate\Support\Str::limit($dessert->komposisi, 75) }}
                                </td>
                                <td class="fw-semibold text-nowrap" data-order="{{ $dessert->harga }}">
                                    {{ $dessert->harga_formatted }}
                                </td>
                                <td>
                                    @php
                                        $badgeClass = match ($dessert->kategori) {
                                            'Cake' => 'bg-primary-subtle text-primary',
                                            'Pudding' => 'bg-warning-subtle text-warning-emphasis',
                                            'Es Krim' => 'bg-info-subtle text-info-emphasis',
                                            'Minuman Dessert' => 'bg-danger-subtle text-danger',
                                            default => 'bg-success-subtle text-success',
                                        };
                                    @endphp
                                    <span class="badge rounded-pill {{ $badgeClass }} px-3 py-2">
                                        {{ $dessert->kategori }}
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('admin.desserts.show', $dessert) }}" class="btn btn-outline-info" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.desserts.edit', $dessert) }}" class="btn btn-outline-warning" title="Edit Data">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <form
                                            action="{{ route('admin.desserts.destroy', $dessert) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu dessert &quot;{{ addslashes($dessert->nama_dessert) }}&quot;?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger rounded-start-0" title="Hapus Data">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#dessertsTable').DataTable({
                pageLength: 10,
                lengthMenu: [5, 10, 25, 50],
                order: [[1, 'asc']],
                columnDefs: [
                    { orderable: false, targets: [2, 7] }
                ],
                language: {
                    search: 'Cari:',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Tidak ada data untuk ditampilkan',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    zeroRecords: 'Data menu dessert tidak ditemukan',
                    paginate: {
                        first: 'Awal',
                        last: 'Akhir',
                        next: 'Berikutnya',
                        previous: 'Sebelumnya'
                    }
                }
            });
        });
    </script>
@endpush
