<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokumen;
use App\Models\Pendaftaran;
use App\Models\Pengaturan;
use App\Models\User;
use App\Mail\PendaftaranDiajukan;
use App\Mail\PendaftaranDiterima;
use App\Mail\PendaftaranDitolak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    // ===== DASHBOARD =====
    public function index()
    {
        $stats = [
            'total'        => Pendaftaran::count(),
            'draft'        => Pendaftaran::where('status', 'draft')->count(),
            'diajukan'     => Pendaftaran::where('status', 'diajukan')->count(),
            'diverifikasi' => Pendaftaran::where('status', 'diverifikasi')->count(),
            'diterima'     => Pendaftaran::where('status', 'diterima')->count(),
            'ditolak'      => Pendaftaran::where('status', 'ditolak')->count(),
        ];

        $kuota = [
            'zonasi'   => (int) Pengaturan::get('kuota_zonasi', 120),
            'prestasi' => (int) Pengaturan::get('kuota_prestasi', 40),
            'afirmasi' => (int) Pengaturan::get('kuota_afirmasi', 20),
            'mutasi'   => (int) Pengaturan::get('kuota_mutasi', 10),
        ];

        $terbaru = Pendaftaran::with('user')
            ->latest()
            ->take(5)
            ->get();

        $perJalur = Pendaftaran::selectRaw('jalur, count(*) as total')
            ->groupBy('jalur')
            ->pluck('total', 'jalur');

        return view('admin.dashboard', compact('stats', 'kuota', 'terbaru', 'perJalur'));
    }

    // ===== DATA PESERTA =====
    public function peserta(Request $request)
    {
        $query = Pendaftaran::with('user');

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter jalur
        if ($request->filled('jalur')) {
            $query->where('jalur', $request->jalur);
        }

        // Search nama / no pendaftaran
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('no_pendaftaran', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        $peserta = $query->latest()->paginate(20)->withQueryString();

        return view('admin.peserta.index', compact('peserta'));
    }

    // ===== DETAIL PESERTA =====
    public function showPeserta($id)
    {
        $pendaftaran = Pendaftaran::with(['user', 'dokumens'])->findOrFail($id);
        return view('admin.peserta.show', compact('pendaftaran'));
    }

    // ===== UPDATE STATUS (WITH EMAIL NOTIFICATION) =====
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status'        => ['required', 'in:diverifikasi,diterima,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $pendaftaran = Pendaftaran::with('user')->findOrFail($id);

        $pendaftaran->update([
            'status'        => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        // Kirim email notifikasi
        $email = $pendaftaran->user->email;

        match($request->status) {
            'diterima' => Mail::to($email)->queue(new PendaftaranDiterima($pendaftaran)),
            'ditolak'  => Mail::to($email)->queue(new PendaftaranDitolak($pendaftaran)),
            default    => null,
        };

        return back()->with('success', 'Status diperbarui dan notifikasi email dikirim.');
    }

    // ===== VERIFIKASI DOKUMEN =====
    public function verifikasi(Request $request)
    {
        $pendaftaran = Pendaftaran::with(['user', 'dokumens'])
            ->where('status', 'diajukan')
            ->latest('diajukan_at')
            ->paginate(15);

        return view('admin.verifikasi', compact('pendaftaran'));
    }

    public function updateDokumen(Request $request, $dokumenId)
    {
        $request->validate([
            'status'  => ['required', 'in:valid,invalid'],
            'catatan' => ['nullable', 'string'],
        ]);

        Dokumen::findOrFail($dokumenId)->update([
            'status'  => $request->status,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Status dokumen diperbarui.');
    }

    // ===== LAPORAN & EKSPOR =====
    public function laporan()
    {
        $stats = [
            'total'    => Pendaftaran::count(),
            'diterima' => Pendaftaran::where('status', 'diterima')->count(),
            'ditolak'  => Pendaftaran::where('status', 'ditolak')->count(),
            'pending'  => Pendaftaran::whereIn('status', ['diajukan', 'diverifikasi'])->count(),
        ];

        $perJalur = Pendaftaran::selectRaw('jalur, status, count(*) as total')
            ->groupBy('jalur', 'status')
            ->get()
            ->groupBy('jalur');

        return view('admin.laporan', compact('stats', 'perJalur'));
    }

    public function ekspor(Request $request)
    {
        $query = Pendaftaran::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->get();

        // CSV Export sederhana
        $filename = 'peserta-ppdb-' . now()->format('Ymd') . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $columns = [
            'No. Pendaftaran', 'Nama Lengkap', 'NIK', 'NISN',
            'Jenis Kelamin', 'Asal Sekolah', 'Jalur', 'Nilai',
            'Status', 'Tanggal Daftar',
        ];

        $callback = function () use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($data as $row) {
                fputcsv($file, [
                    $row->no_pendaftaran,
                    $row->nama_lengkap,
                    $row->nik,
                    $row->nisn,
                    $row->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    $row->asal_sekolah,
                    ucfirst($row->jalur),
                    $row->nilai_rata_rata ?? '-',
                    $row->statusLabel(),
                    $row->created_at->format('d/m/Y'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // ===== PENGATURAN =====
    public function pengaturan()
    {
        $settings = Pengaturan::all()->pluck('value', 'key');
        return view('admin.pengaturan', compact('settings'));
    }

    public function updatePengaturan(Request $request)
    {
        $request->validate([
            'ppdb_buka'          => ['required', 'date'],
            'ppdb_tutup'         => ['required', 'date', 'after:ppdb_buka'],
            'kuota_zonasi'       => ['required', 'integer', 'min:0'],
            'kuota_prestasi'     => ['required', 'integer', 'min:0'],
            'kuota_afirmasi'     => ['required', 'integer', 'min:0'],
            'kuota_mutasi'       => ['required', 'integer', 'min:0'],
            'pengumuman_tanggal' => ['required', 'date'],
            'ppdb_aktif'         => ['boolean'],
        ]);

        foreach ($request->except('_token') as $key => $value) {
            Pengaturan::set($key, $value);
        }

        return back()->with('success', 'Pengaturan PPDB berhasil diperbarui.');
    }

    // ===== PENGUMUMAN =====
    public function pengumuman()
    {
        // Untuk sementara me-return view kosong
        // Pastikan file resources/views/admin/pengumuman.blade.php sudah dibuat
        return view('admin.pengumuman'); 
    }
}