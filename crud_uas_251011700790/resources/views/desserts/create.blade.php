@extends('layouts.admin')

@section('title', 'Tambah Menu Dessert')
@section('page_title', 'Tambah Menu Dessert')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.desserts.index') }}" class="text-decoration-none">Data Menu Dessert</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
    <div class="admin-card p-4">
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <div>
                <h2 class="h6 fw-bold mb-1">Form Tambah Data Menu Dessert</h2>
                <p class="small text-muted mb-0">Isi seluruh kolom wajib berikut dengan benar.</p>
            </div>
            <a href="{{ route('admin.desserts.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>

        <form action="{{ route('admin.desserts.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf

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
                                value="{{ old('id_dessert', $suggestedId) }}"
                                class="form-control @error('id_dessert') is-invalid @enderror"
                                placeholder="Contoh: DS007"
                                required
                            >
                            @error('id_dessert')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Unik, maks. 10 karakter (contoh: DS007).</div>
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
                                value="{{ old('nama_dessert') }}"
                                class="form-control @error('nama_dessert') is-invalid @enderror"
                                placeholder="Contoh: Choco Lava Cake"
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
                                    <option value="{{ $kategori }}" {{ old('kategori') === $kategori ? 'selected' : '' }}>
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
                                    value="{{ old('harga') }}"
                                    class="form-control @error('harga') is-invalid @enderror"
                                    placeholder="35000"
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
                                placeholder="Tuliskan bahan-bahan utama dipisahkan dengan koma..."
                                required
                            >{{ old('komposisi') }}</textarea>
                            @error('komposisi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <label for="gambar" class="form-label fw-semibold small">
                        Gambar Dessert <span class="text-danger">*</span>
                    </label>
                    <div class="image-preview-box mb-3" id="previewBox">
                        <div class="text-center text-muted p-3" id="previewPlaceholder">
                            <i class="bi bi-image fs-1 d-block mb-2"></i>
                            <div class="small fw-semibold">Pratinjau Gambar</div>
                            <div style="font-size: 0.75rem;">JPG, JPEG, atau PNG (maks. 2 MB)</div>
                        </div>
                        <img id="previewImage" src="" alt="Pratinjau gambar dessert" class="d-none">
                    </div>

                    <input
                        type="file"
                        id="gambar"
                        name="gambar"
                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        class="form-control @error('gambar') is-invalid @enderror"
                        required
                    >
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Format JPG/JPEG/PNG, ukuran maksimal 2 MB.</div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.desserts.index') }}" class="btn btn-light border px-4">Batal</a>
                <button type="submit" class="btn btn-primary px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Data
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
            const placeholder = document.getElementById('previewPlaceholder');

            if (input && img && placeholder) {
                input.addEventListener('change', function (e) {
                    const file = e.target.files && e.target.files[0];
                    if (!file) {
                        img.classList.add('d-none');
                        placeholder.classList.remove('d-none');
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        img.src = ev.target.result;
                        img.classList.remove('d-none');
                        placeholder.classList.add('d-none');
                    };
                    reader.readAsDataURL(file);
                });
            }
        })();
    </script>
@endpush
