<x-app-layout>
    <div class="mb-4">
        <h3><i class="bi bi-archive text-orange me-2"></i>Arsip Pribadi</h3>
        <p class="text-muted">Kumpulan seluruh dokumen digital yang pernah Anda unggah.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="mb-3">
                <input type="text" id="searchDoc" class="form-control" placeholder="Cari nama dokumen...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Dokumen</th>
                            <th>Kategori</th>
                            <th>Untuk Pengajuan</th>
                            <th>Tanggal Upload</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="docTable">
                        @forelse($dokumens as $doc)
                            <tr>
                                <td class="fw-bold">{{ $doc->nama_dokumen }}</td>
                                <td>
                                    @if ($doc->kategori == 'pendidikan')
                                        <span class="badge bg-primary">Pendidikan</span>
                                    @elseif($doc->kategori == 'penelitian')
                                        <span class="badge bg-danger">Penelitian</span>
                                    @elseif($doc->kategori == 'pengabdian')
                                        <span class="badge bg-warning text-dark">Pengabdian</span>
                                    @else
                                        <span class="badge bg-secondary">Penunjang</span>
                                    @endif
                                </td>
                                <td>{{ $doc->pengajuan->jabatan_tujuan }}</td>
                                <td>{{ $doc->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                        class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-download"></i> Unduh
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada dokumen yang
                                    diarsipkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('searchDoc').addEventListener('keyup', function() {
            let value = this.value.toLowerCase();
            let rows = document.querySelectorAll('#docTable tr');

            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                row.style.display = text.includes(value) ? '' : 'none';
            });
        });
    </script>
</x-app-layout>
