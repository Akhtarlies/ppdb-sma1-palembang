<?php
// app/Http/Controllers/InformasiController.php

namespace App\Http\Controllers;

use App\Models\Pengumuman;
use App\Models\Pengaturan;
use Carbon\Carbon;

class InformasiController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::where('aktif', true)
            ->where(function ($q) {
                $q->whereNull('tanggal_publish')
                  ->orWhere('tanggal_publish', '<=', Carbon::today());
            })
            ->latest('tanggal_publish')
            ->get();

        $settings = Pengaturan::getMany(['ppdb_buka', 'ppdb_tutup', 'pengumuman_tanggal', 'ppdb_aktif']);

        return view('informasi', compact('pengumumans', 'settings'));
    }
}