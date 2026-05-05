<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\Dokumen;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Pendaftaran::with(['user', 'dokumens'])
            ->whereIn('status', ['diajukan', 'diverifikasi', 'diterima', 'ditolak']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->cari . '%')
                  ->orWhere('no_pendaftaran', 'like', '%' . $request->cari . '%')
                  ->orWhere('nisn', 'like', '%' . $request->cari . '%');
            });
        }

        $pendaftarans = $query->latest('diajukan_at')->paginate(15)->withQueryString();

        return view('admin.verifikasi.index', compact('pendaftarans'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load(['user', 'dokumens']);
        return view('admin.verifikasi.show', compact('pendaftaran'));
    }

    public function updateDokumen(Request $request, Dokumen $dokumen)
    {
        $request->validate([
            'status'  => 'required|in:valid,invalid',
            'catatan' => 'nullable|string|max:500',
        ]);

        $dokumen->update([
            'status'  => $request->status,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Status dokumen berhasil diperbarui.');
    }

    public function updatePendaftaran(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'status'         => 'required|in:diverifikasi,diterima,ditolak',
            'catatan_admin'  => 'nullable|string|max:1000',
        ]);

        $pendaftaran->update([
            'status'        => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.verifikasi')->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}