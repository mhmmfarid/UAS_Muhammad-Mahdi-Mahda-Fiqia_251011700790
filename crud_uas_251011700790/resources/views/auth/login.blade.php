<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Maison Dessert</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app-custom.css') }}" rel="stylesheet">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="p-4 p-sm-5">
            <div class="text-center mb-4">
                <div class="brand-mark mx-auto mb-3" style="width: 52px; height: 52px; font-size: 1.5rem;">
                    <i class="bi bi-cake2-fill"></i>
                </div>
                <h1 class="h4 fw-bold mb-1" style="color: #1f2937;">Login Admin</h1>
                <p class="text-muted small mb-0">Masuk untuk mengelola Data Menu Dessert</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2 small border-0 mb-3" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 small border-0 mb-3" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-1"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold text-secondary">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-person"></i>
                        </span>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            class="form-control border-start-0 @error('username') is-invalid @enderror"
                            placeholder="Masukkan username"
                            autofocus
                            required
                        >
                        @error('username')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required
                        >
                        <button class="btn btn-light border border-start-0 text-muted" type="button" id="togglePassword" aria-label="Tampilkan password">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label small text-secondary" for="remember">
                        Ingat sesi saya
                    </label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold rounded-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </form>

            <div class="text-center mt-4 pt-3 border-top">
                <a href="{{ route('public.index') }}" class="text-decoration-none small fw-semibold text-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Publik
                </a>
                <div class="text-muted mt-2" style="font-size: 0.75rem;">
                    Rekayasa Web | SI UNPAM
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            if (btn && input && icon) {
                btn.addEventListener('click', function () {
                    const isPass = input.type === 'password';
                    input.type = isPass ? 'text' : 'password';
                    icon.className = isPass ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }
        })();
    </script>
</body>
</html>
