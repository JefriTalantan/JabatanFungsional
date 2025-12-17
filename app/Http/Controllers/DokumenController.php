<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenController extends Controller
{
    public function store(Request $request, $pengajuanId)
    {
        // 1. Validasi Input
        $request->validate([
            'kategori' => 'required',
            'nama_dokumen' => 'required|string|max:255',
            'file_dokumen' => 'required|mimes:pdf|max:2048', // Wajib PDF, Max 2MB
        ]);

        // 2. Proses Upload File
        $file = $request->file('file_dokumen');
        // File disimpan di folder: storage/app/public/dokumen_jafung
        $path = $file->storeAs(
            'public/dokumen_jafung',
            time() . '_' . $file->getClientOriginalName()
        );

        // 3. Simpan ke Database
        Dokumen::create([
            'pengajuan_id' => $pengajuanId,
            'kategori' => $request->kategori,
            'nama_dokumen' => $request->nama_dokumen,
            'file_path' => $path, // Simpan path-nya
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->back()->with('success', 'Dokumen berhasil diunggah!');
    }

    public function destroy($id)
    {
        $dokumen = Dokumen::findOrFail($id);

        // Hapus file fisik
        Storage::delete($dokumen->file_path);

        // Hapus data di database
        $dokumen->delete();

        return redirect()->back()->with('success', 'Dokumen dihapus.');
    }
    
    public function index()
    {
        // Ambil semua dokumen dimana 'pengajuan' milik user yang sedang login
        $dokumens = Dokumen::whereHas('pengajuan', function ($query) {
            $query->where('user_id', Auth::id());
        })->with('pengajuan')->latest()->get();

        return view('dokumen.index', compact('dokumens'));
    }
}
