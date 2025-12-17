<x-app-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Detail Pengajuan: <span class="text-orange">{{ $pengajuan->jabatan_tujuan }}</span></h3>
            <p class="text-muted mb-0">Tanggal:
                {{ \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d M Y') }} | Status: <span
                    class="badge bg-primary">{{ strtoupper($pengajuan->status) }}</span></p>
        </div>
        <a href="{{ route('pengajuan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="mb-0 text-orange" style="color: #fd7e14;">Upload Dokumen</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('dokumen.store', $pengajuan->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="pendidikan">A. Pendidikan</option>
                                <option value="penelitian">B. Penelitian</option>
                                <option value="pengabdian">C. Pengabdian</option>
                                <option value="penunjang">D. Penunjang</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Dokumen</label>
                            <input type="text" name="nama_dokumen" class="form-control"
                                placeholder="Contoh: SK Mengajar 2024" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">File (PDF Max 2MB)</label>
                            <input type="file" name="file_dokumen" class="form-control" accept=".pdf" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-orange">
                                <i class="bi bi-cloud-upload"></i> Upload Arsip
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <ul class="nav nav-tabs card-header-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="pendidikan-tab" data-bs-toggle="tab"
                                data-bs-target="#pendidikan" type="button">A. Pendidikan</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="penelitian-tab" data-bs-toggle="tab"
                                data-bs-target="#penelitian" type="button">B. Penelitian</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="pengabdian-tab" data-bs-toggle="tab"
                                data-bs-target="#pengabdian" type="button">C. Pengabdian</button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="myTabContent">

                        @foreach (['pendidikan', 'penelitian', 'pengabdian'] as $cat)
                            <div class="tab-pane fade {{ $cat == 'pendidikan' ? 'show active' : '' }}"
                                id="{{ $cat }}" role="tabpanel">

                                <h6 class="mb-3">Arsip Dokumen {{ ucfirst($cat) }}</h6>
                                <table class="table table-bordered table-sm">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama Dokumen</th>
                                            <th width="150">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            // Filter dokumen berdasarkan kategori tab ini
                                            $docs = $pengajuan->dokumens->where('kategori', $cat);
                                        @endphp

                                        @forelse($docs as $doc)
                                            <tr>
                                                <td class="align-middle">{{ $doc->nama_dokumen }}</td>
                                                <td>
                                                    <a href="{{ Storage::url($doc->file_path) }}" target="_blank"
                                                        class="btn btn-xs btn-info text-white btn-sm">
                                                        <i class="bi bi-eye"></i>
                                                    </a>

                                                    <form action="{{ route('dokumen.destroy', $doc->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Yakin hapus?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs btn-danger btn-sm">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="2" class="text-center text-muted small py-3">Belum ada
                                                    dokumen diupload.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>

                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top text-end">
                @if ($pengajuan->status == 'draft')
                    <form action="{{ route('pengajuan.submit', $pengajuan->id) }}" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin data sudah lengkap? Data tidak bisa diubah setelah dikirim.');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-send-check me-2"></i> Ajukan Penilaian Sekarang
                        </button>
                    </form>
                @else
                    <div class="alert alert-info text-center">
                        <i class="bi bi-info-circle"></i> Pengajuan ini statusnya
                        <strong>{{ strtoupper($pengajuan->status) }}</strong>. Anda tidak bisa mengubah dokumen lagi.
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
