<x-app-layout>

    <div class="mb-4">
        <h3>Dashboard {{ ucfirst(Auth::user()->role) }}</h3>
    </div>

    @if (Auth::user()->role == 'dosen')
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Jabatan Sekarang</h6>
                        <h4>{{ Auth::user()->jabatan_saat_ini }}</h4>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info border-0 shadow-sm">
            <h4 class="alert-heading"><i class="bi bi-info-circle"></i> Halo, Admin!</h4>
            <p>
                Anda berada di area Administrator. Tugas Anda adalah memverifikasi berkas yang masuk dari para dosen.
            </p>
            <hr>
            <a href="{{ route('admin.index') }}" class="btn btn-primary">
                <i class="bi bi-arrow-right-circle"></i> Buka Halaman Verifikasi
            </a>
        </div>
    @endif

</x-app-layout>
