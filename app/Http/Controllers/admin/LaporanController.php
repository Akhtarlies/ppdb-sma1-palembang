<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        $stats = [
            'total'       => Pendaftaran::count(),
            'draft'       => Pendaftaran::where('status', 'draft')->count(),
            'diajukan'    => Pendaftaran::where('status', 'diajukan')->count(),
            'diverifikasi'=> Pendaftaran::where('status', 'diverifikasi')->count(),
            'diterima'    => Pendaftaran::where('status', 'diterima')->count(),
            'ditolak'     => Pendaftaran::where('status', 'ditolak')->count(),
        ];

        $perJalur = Pendaftaran::selectRaw('jalur, count(*) as total')
            ->groupBy('jalur')->pluck('total', 'jalur');

        $perJenisKelamin = Pendaftaran::selectRaw('jenis_kelamin, count(*) as total')
            ->groupBy('jenis_kelamin')->pluck('total', 'jenis_kelamin');

        return view('admin.laporan.index', compact('stats', 'perJalur', 'perJenisKelamin'));
    }

    public function exportPdf(Request $request)
    {
        $query = Pendaftaran::with('user')->orderBy('nama_lengkap');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jalur')) {
            $query->where('jalur', $request->jalur);
        }

        $pendaftarans = $query->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('pendaftarans'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-ppdb-' . now()->format('Ymd') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Pendaftaran::with('user')->orderBy('nama_lengkap');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jalur')) {
            $query->where('jalur', $request->jalur);
        }

        $pendaftarans = $query->get();

        $filename = 'laporan-ppdb-' . now()->format('Ymd') . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($pendaftarans) {
            $file = fopen('php://output', 'w');
            // BOM untuk Excel agar UTF-8 terbaca
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, [
                'No', 'No Pendaftaran', 'Nama Lengkap', 'NISN', 'NIK',
                'Jenis Kelamin', 'Asal Sekolah', 'Jalur', 'Nilai Rata-rata',
                'Status', 'Tanggal Daftar'
            ]);

            foreach ($pendaftarans as $i => $p) {
                fputcsv($file, [
                    $i + 1,
                    $p->no_pendaftaran,
                    $p->nama_lengkap,
                    $p->nisn,
                    $p->nik,
                    $p->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    $p->asal_sekolah,
                    ucfirst($p->jalur),
                    $p->nilai_rata_rata,
                    ucfirst($p->status),
                    $p->created_at->format('d/m/Y'),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}