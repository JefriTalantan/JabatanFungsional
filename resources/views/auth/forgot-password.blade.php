<x-guest-layout>
    <div class="auth-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-circle mb-3"
                style="width: 60px; height: 60px;">
                <i class="bi bi-shield-lock fs-2 text-danger"></i>
            </div>
            <h5 class="fw-bold">Lupa Password?</h5>
            <p class="text-muted small mb-0">
                Masukkan email yang terdaftar. Kami akan mengirimkan link untuk mereset password Anda.
            </p>
        </div>

        @if (session('status'))
            <div class="alert alert-success small mb-4">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-4">
                <div class="input-group">
                    <span class="input-group-text text-muted"><i class="bi bi-envelope-at"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        placeholder="Masukkan Email Anda" value="{{ old('email') }}" required autofocus>
                </div>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-orange rounded-pill">
                    KIRIM LINK RESET
                </button>
                <a href="{{ route('login') }}" class="btn btn-light rounded-pill text-muted">
                    Kembali ke Login
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>
