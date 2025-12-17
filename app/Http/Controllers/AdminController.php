<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. Halaman Dashboard Admin (Lihat semua pengajuan masuk)
    public function index()
    {
        $pengajuans = Pengajuan::with('user') // Ambil data user pemiliknya juga
            ->where('status', '!=', 'draft') // Hanya yang sudah disubmit
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.index', compact('pengajuans'));
    }

    // 2. Halaman Detail untuk Verifikasi
    public function show($id)
    {
        $pengajuan = Pengajuan::with(['user', 'dokumens'])->findOrFail($id);
        return view('admin.show', compact('pengajuan'));
    }

    // 3. Logika Approve / Reject
    public function updateStatus(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        // Validasi input tombol (terima/tolak)
        $action = $request->input('action'); // terima atau tolak

        if ($action == 'terima') {
            $pengajuan->status = 'approved';
            $pesan = 'Pengajuan disetujui!';
        } else {
            $pengajuan->status = 'rejected';
            $pesan = 'Pengajuan ditolak.';
        }

        $pengajuan->save();

        return redirect()->route('admin.index')->with('success', $pesan);
    }
}
