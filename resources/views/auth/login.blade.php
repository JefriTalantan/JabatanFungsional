<x-guest-layout>
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-orange bg-opacity-10 rounded-circle mb-3"
                style="width: 70px; height: 70px;">
                <i class="bi bi-mortarboard-fill fs-1 text-orange"></i>
            </div>
            <h4 class="fw-bold text-dark">Sistem Jabatan Fungsional</h4>
            <p class="text-muted small">Silakan login untuk melanjutkan</p>
        </div>

        @if (session('status'))
            <div class="alert alert-success text-center small mb-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label small text-muted fw-bold">EMAIL KAMPUS</label>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@kampus.ac.id" value="{{ old('email') }}" required autofocus>
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <div class="d-flex justify-content-between">
                    <label class="form-label small text-muted fw-bold">PASSWORD</label>
                </div>
                <div class="input-group">
                    <span class="input-group-text text-muted"><i class="bi bi-key"></i></span>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password" required>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label small text-muted" for="remember_me">
                        Ingat Saya
                    </label>
                </div>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="small text-orange text-decoration-none fw-bold">
                        Lupa Password?
                    </a>
                @endif
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-orange rounded-pill">
                    MASUK SEKARANG <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>
