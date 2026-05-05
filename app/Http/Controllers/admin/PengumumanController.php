<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::with('admin')->latest()->paginate(10);
        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        return view('admin.pengumuman.form', ['pengumuman' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul'            => 'required|string|max:255',
            'isi'              => 'required|string',
            'jenis'            => 'required|in:info,penting,hasil',
            'aktif'            => 'boolean',
            'tanggal_publish'  => 'nullable|date',
        ]);

        Pengumuman::create([
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'jenis'           => $request->jenis,
            'aktif'           => $request->boolean('aktif'),
            'tanggal_publish' => $request->tanggal_publish,
            'user_id'         => auth()->id(),
        ]);

        return redirect()->route('admin.pengumuman')->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.form', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $request->validate([
            'judul'           => 'required|string|max:255',
            'isi'             => 'required|string',
            'jenis'           => 'required|in:info,penting,hasil',
            'aktif'           => 'boolean',
            'tanggal_publish' => 'nullable|date',
        ]);

        $pengumuman->update([
            'judul'           => $request->judul,
            'isi'             => $request->isi,
            'jenis'           => $request->jenis,
            'aktif'           => $request->boolean('aktif'),
            'tanggal_publish' => $request->tanggal_publish,
        ]);

        return redirect()->route('admin.pengumuman')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus.');
    }
}