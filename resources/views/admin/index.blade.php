<x-app-layout>
    <div class="mb-4">
        <h3>Admin Dashboard <span class="badge bg-warning text-dark fs-6">Verifikator</span></h3>
        <p class="text-muted">Daftar pengajuan masuk yang perlu diverifikasi.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="ps-4">Nama Dosen</th>
                        <th>NIDN</th>
                        <th>Jabatan Tujuan</th>
                        <th>Tgl Pengajuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $item)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $item->user->name }}</td>
                            <td>{{ $item->user->nidn ?? '-' }}</td>
                            <td>{{ $item->jabatan_tujuan }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d M Y') }}</td>
                            <td>
                                @if ($item->status == 'submitted')
                                    <span class="badge bg-warning text-dark">Butuh Review</span>
                                @elseif($item->status == 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.show', $item->id) }}" class="btn btn-sm btn-primary">
                                    <i class="bi bi-check-circle"></i> Verifikasi
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Tidak ada pengajuan baru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
