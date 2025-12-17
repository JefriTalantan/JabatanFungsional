<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Riwayat Pengajuan Jafung</h3>
        <a href="{{ route('pengajuan.create') }}" class="btn btn-orange">
            <i class="bi bi-plus-circle"></i> Buat Pengajuan Baru
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Tanggal</th>
                        <th>Jabatan Tujuan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $item)
                        <tr>
                            <td class="ps-4">{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d M Y') }}</td>
                            <td class="fw-bold">{{ $item->jabatan_tujuan }}</td>
                            <td>
                                @if ($item->status == 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($item->status == 'submitted')
                                    <span class="badge bg-primary">Diajukan</span>
                                @elseif($item->status == 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('pengajuan.show', $item->id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-folder2-open"></i> Detail & Arsip
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada pengajuan. Silakan buat baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
