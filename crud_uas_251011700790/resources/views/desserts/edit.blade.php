@extends('layouts.admin')

@section('title', 'Edit Menu Dessert')
@section('page_title', 'Edit Menu Dessert')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.desserts.index') }}" class="text-decoration-none">Data Menu Dessert</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit {{ $dessert->id_dessert }}</li>
@endsection

@section('content')
    <div class="admin-card p-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <div>
                <h2 class="h6 fw-bold mb-1">Edit Menu Dessert: {{ $dessert->nama_dessert }}</h2>
                <p class="small text-muted mb-0">Perbarui informasi menu dessert lalu klik Simpan Perubahan.</p>
            </div>
            <a href="{{ route('admin.desserts.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.desserts.update', $dessert) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="id_dessert" class="form-label fw-semibold small">
                                ID Dessert <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="id_dessert"
                                name="id_dessert"
                                maxlength="10"
                                value="{{ old('id_dessert', $dessert->id_dessert) }}"
                                class="form-control @error('id_dessert') is-invalid @enderror"
                                required
                            >
                            @error('id_dessert')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-8">
                            <label for="nama_dessert" class="form-label fw-semibold small">
                                Nama Dessert <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                id="nama_dessert"
                                name="nama_dessert"
                                maxlength="100"
                                value="{{ old('nama_dessert', $dessert->nama_dessert) }}"
                                class="form-control @error('nama_dessert') is-invalid @enderror"
                                required
                            >
                            @error('nama_dessert')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="kategori" class="form-label fw-semibold small">
                                Kategori <span class="text-danger">*</span>
                            </label>
                            <select
                                id="kategori"
                                name="kategori"
                                class="form-select @error('kategori') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $kategori)
                                    <option value="{{ $kategori }}" {{ old('kategori', $dessert->kategori) === $kategori ? 'selected' : '' }}>
                                        {{ $kategori }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="harga" class="form-label fw-semibold small">
                                Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input
                                    type="number"
                                    id="harga"
                                    name="harga"
                                    min="0"
                                    step="500"
                                    value="{{ old('harga', $dessert->harga) }}"
                                    class="form-control @error('harga') is-invalid @enderror"
                                    required
                                >
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="komposisi" class="form-label fw-semibold small">
                                Komposisi <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="komposisi"
                                name="komposisi"
                                rows="4"
                                class="form-control @error('komposisi') is-invalid @enderror"
                                required
                            >{{ old('komposisi', $dessert->komposisi) }}</textarea>
                            @error('komposisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <label for="gambar" class="form-label fw-semibold small">
                        Gambar Dessert <span class="text-muted fw-normal">(Opsional)</span>
                    </label>
                    <div class="image-preview-box mb-3">
                        <img
                            id="previewImage"
                            src="{{ $dessert->gambar_url }}"
                            alt="{{ $dessert->nama_dessert }}"
                        >
                    </div>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        class="form-control @error('gambar') is-invalid @enderror"
                    >
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Kosongkan jika tidak ingin mengganti gambar. JPG/JPEG/PNG maks. 2 MB.</div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.desserts.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const input = document.getElementById('gambar');
            const img = document.getElementById('previewImage');

            if (input && img) {
                input.addEventListener('change', function (e) {
                    const file = e.target.files && e.target.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        img.src = ev.target.result;
                    };
                    reader.readAsDataURL(file);
                });
            }
        })();
    </script>
@endpush
