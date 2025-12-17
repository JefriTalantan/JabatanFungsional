<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    // 1. Menampilkan Daftar Riwayat Pengajuan
    public function index()
    {
        // Ambil data pengajuan milik user yang sedang login saja
        $pengajuans = Pengajuan::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pengajuan.index', compact('pengajuans'));
    }

    // 2. Menampilkan Form Buat Pengajuan Baru
    public function create()
    {
        return view('pengajuan.create');
    }

    // 3. Menyimpan Data Pengajuan ke Database
    public function store(Request $request)
    {
        $request->validate([
            'jabatan_tujuan' => 'required|string',
        ]);

        Pengajuan::create([
            'user_id' => Auth::id(),
            'jabatan_tujuan' => $request->jabatan_tujuan,
            'tanggal_pengajuan' => now(),
            'status' => 'draft', // Status awal pasti Draft
        ]);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dibuat! Silakan upload dokumen.');
    }

    public function show($id)
    {
        // Ambil pengajuan beserta dokumen-dokumennya
        $pengajuan = Pengajuan::with('dokumens')->where('user_id', Auth::id())->findOrFail($id);

        return view('pengajuan.show', compact('pengajuan'));
    }

    // Tambahkan ini di App/Http/Controllers/PengajuanController.php

    public function submit($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        // Cek apakah user pemilik pengajuan ini (Security)
        if ($pengajuan->user_id != Auth::id()) {
            abort(403);
        }

        // Cek apakah ada dokumen? Minimal 1 dokumen harus ada
        if ($pengajuan->dokumens()->count() == 0) {
            return redirect()->back()->with('error', 'Upload minimal 1 dokumen sebelum mengajukan!');
        }

        // Ubah status
        $pengajuan->update([
            'status' => 'submitted'
        ]);

        return redirect()->route('pengajuan.index')
            ->with('success', 'Pengajuan berhasil dikirim ke Admin! Tunggu verifikasi.');
    }
}
