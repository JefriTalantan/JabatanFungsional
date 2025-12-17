<x-app-layout>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 text-orange" style="color: #fd7e14;">Mulai Pengajuan Baru</h5>
                </div>
                <div class="card-body p-4">

                    <form action="{{ route('pengajuan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama Dosen</label>
                            <input type="text" class="form-control" value="{{ Auth::user()->name }}" disabled>
                            <div class="form-text">Pengajuan akan diproses atas nama akun ini.</div>
                        </div>

                        <div class="mb-4">
                            <label for="jabatan_tujuan" class="form-label">Pilih Jabatan Tujuan</label>
                            <select name="jabatan_tujuan" id="jabatan_tujuan" class="form-select" required>
                                <option value="" selected disabled>-- Pilih Jabatan --</option>
                                <option value="Asisten Ahli">Asisten Ahli (AA)</option>
                                <option value="Lektor">Lektor (L)</option>
                                <option value="Lektor Kepala">Lektor Kepala (LK)</option>
                                <option value="Guru Besar">Guru Besar (Profesor)</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('pengajuan.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-orange px-4">
                                <i class="bi bi-save me-1"></i> Simpan & Lanjut
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
