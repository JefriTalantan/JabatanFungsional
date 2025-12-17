<x-app-layout>
    <div class="d-flex justify-content-between mb-4">
        <h4>Verifikasi Berkas: {{ $pengajuan->user->name }}</h4>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white text-orange fw-bold">
                    Kelengkapan Dokumen
                </div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Kategori</th>
                                <th>Nama Dokumen</th>
                                <th>File</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengajuan->dokumens as $doc)
                                <tr>
                                    <td><span class="badge bg-info text-dark">{{ ucfirst($doc->kategori) }}</span></td>
                                    <td>{{ $doc->nama_dokumen }}</td>
                                    <td>
                                        <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                            class="btn btn-sm btn-outline-dark">
                                            <i class="bi bi-file-earmark-pdf"></i> Lihat PDF
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-primary text-white">
                    Keputusan Penilai
                </div>
                <div class="card-body">
                    <h5 class="card-title">Target: {{ $pengajuan->jabatan_tujuan }}</h5>
                    <p class="card-text text-muted small">
                        Pastikan seluruh dokumen valid dan dapat dibaca sebelum memberikan keputusan.
                    </p>

                    <hr>

                    <form action="{{ route('admin.update', $pengajuan->id) }}" method="POST">
                        @csrf

                        <div class="d-grid gap-2">
                            <button type="submit" name="action" value="terima" class="btn btn-success"
                                onclick="return confirm('Yakin MENYETUJUI pengajuan ini?')">
                                <i class="bi bi-check-lg"></i> Setujui Pengajuan
                            </button>

                            <button type="submit" name="action" value="tolak" class="btn btn-danger"
                                onclick="return confirm('Yakin MENOLAK pengajuan ini?')">
                                <i class="bi bi-x-lg"></i> Tolak Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
