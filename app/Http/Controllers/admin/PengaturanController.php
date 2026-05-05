<?php
// app/Http/Controllers/Admin/PengaturanController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    protected array $keys = [
        'ppdb_buka',
        'ppdb_tutup',
        'pengumuman_tanggal',
        'ppdb_aktif',
        'kuota_zonasi',
        'kuota_prestasi',
        'kuota_afirmasi',
        'kuota_mutasi',
    ];

    public function index()
    {
        $settings = Pengaturan::getMany($this->keys);

        $pendaftarPerJalur = Pendaftaran::selectRaw('jalur, count(*) as total')
            ->whereIn('status', ['diajukan', 'diverifikasi', 'diterima'])
            ->groupBy('jalur')
            ->pluck('total', 'jalur');

        return view('admin.pengaturan', compact('settings', 'pendaftarPerJalur'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'ppdb_buka'          => 'required|date',
            'ppdb_tutup'         => 'required|date|after_or_equal:ppdb_buka',
            'pengumuman_tanggal' => 'required|date|after_or_equal:ppdb_tutup',
            'kuota_zonasi'       => 'required|integer|min:0',
            'kuota_prestasi'     => 'required|integer|min:0',
            'kuota_afirmasi'     => 'required|integer|min:0',
            'kuota_mutasi'       => 'required|integer|min:0',
        ]);

        foreach ($this->keys as $key) {
            $value = $key === 'ppdb_aktif'
                ? ($request->boolean('ppdb_aktif') ? '1' : '0')
                : $request->input($key, '0');

            Pengaturan::set($key, $value);
        }

        return back()->with('success', 'Pengaturan PPDB berhasil disimpan.');
    }
}