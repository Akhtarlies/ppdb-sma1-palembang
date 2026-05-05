<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user        = auth()->user();
        $pendaftaran = $user->pendaftaran;

        // Hitung persentase kelengkapan
        $persentase = 0;
        if ($pendaftaran) {
            $dokumenWajib = ['foto', 'ijazah', 'skhun', 'kartu_keluarga', 'akta_kelahiran'];
            $dokumenAda   = $pendaftaran->dokumens->pluck('jenis')->toArray();
            $dokumenSelesai = count(array_intersect($dokumenWajib, $dokumenAda));

            // Data pribadi = 40%, dokumen = 60%
            $dataPribadi = $pendaftaran->nik ? 40 : 0;
            $dokumenPersen = round(($dokumenSelesai / count($dokumenWajib)) * 60);
            $persentase = $dataPribadi + $dokumenPersen;
        }

        return view('dashboard.index', compact('user', 'pendaftaran', 'persentase'));
    }
}