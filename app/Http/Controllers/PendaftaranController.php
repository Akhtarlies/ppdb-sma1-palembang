<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Pendaftaran;
use App\Mail\PendaftaranDiajukan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = auth()->user()->pendaftaran;
        return view('pendaftaran.index', compact('pendaftaran'));
    }

    public function create()
    {
        // Cek jika sudah ada pendaftaran
        if (auth()->user()->pendaftaran) {
            return redirect()->route('pendaftaran.index');
        }
        return view('pendaftaran.create');
    }

    // ===== STEP 1: Simpan Data Pribadi =====
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik'            => ['required', 'digits:16', 'unique:pendaftarans,nik'],
            'nisn'           => ['required', 'digits:10', 'unique:pendaftarans,nisn'],
            'nama_lengkap'   => ['required', 'string', 'max:255'],
            'jenis_kelamin'  => ['required', 'in:L,P'],
            'tempat_lahir'   => ['required', 'string'],
            'tanggal_lahir'  => ['required', 'date', 'before:-13 years'],
            'agama'          => ['required', 'string'],
            'alamat'         => ['required', 'string'],
            'kelurahan'      => ['required', 'string'],
            'kecamatan'      => ['required', 'string'],
            'kode_pos'       => ['nullable', 'string', 'max:10'],
            'nama_ayah'      => ['required', 'string'],
            'pekerjaan_ayah' => ['required', 'string'],
            'nama_ibu'       => ['required', 'string'],
            'pekerjaan_ibu'  => ['required', 'string'],
            'no_hp_ortu'     => ['required', 'string', 'max:15'],
            'asal_sekolah'   => ['required', 'string'],
            'npsn_sekolah'   => ['nullable', 'string', 'max:10'],
            'nilai_rata_rata'=> ['nullable', 'numeric', 'min:0', 'max:100'],
            'jalur'          => ['required', 'in:zonasi,prestasi,afirmasi,mutasi'],
        ], [
            'nik.digits'          => 'NIK harus 16 digit.',
            'nisn.digits'         => 'NISN harus 10 digit.',
            'tanggal_lahir.before'=> 'Usia minimal 13 tahun.',
        ]);

        $pendaftaran = Pendaftaran::create([
            ...$validated,
            'user_id'          => auth()->id(),
            'no_pendaftaran'   => Pendaftaran::generateNoPendaftaran(),
            'kota'             => 'Palembang',
            'provinsi'         => 'Sumatera Selatan',
        ]);

        return redirect()->route('pendaftaran.show', $pendaftaran->id)
            ->with('success', 'Data pribadi berhasil disimpan. Silakan unggah dokumen.');
    }

    // ===== STEP 2: Upload Dokumen =====
    public function uploadDokumen(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'jenis' => ['required', 'in:foto,ijazah,skhun,kartu_keluarga,akta_kelahiran,raport,sertifikat_prestasi'],
            'file'  => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'file.max'   => 'Ukuran file maksimal 2MB.',
            'file.mimes' => 'Format file: JPG, PNG, atau PDF.',
        ]);

        // Hapus dokumen lama jika ada
        $existing = $pendaftaran->dokumens()->where('jenis', $request->jenis)->first();
        if ($existing) {
            Storage::disk('public')->delete($existing->file_path);
            $existing->delete();
        }

        // Simpan file
        $file = $request->file('file');
        $path = $file->store("dokumen/{$pendaftaran->id}", 'public');

        Dokumen::create([
            'pendaftaran_id' => $pendaftaran->id,
            'jenis'          => $request->jenis,
            'file_path'      => $path,
            'file_name'      => $file->getClientOriginalName(),
            'file_size'      => $file->getSize(),
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

public function ajukan($id)
{
    $pendaftaran = Pendaftaran::where('user_id', auth()->id())->findOrFail($id);

    if (!$pendaftaran->dokumenLengkap()) {
        return back()->with('error', 'Lengkapi semua dokumen wajib terlebih dahulu.');
    }

    if ($pendaftaran->status !== 'draft') {
        return back()->with('error', 'Pendaftaran sudah diajukan.');
    }

    $pendaftaran->update([
        'status'      => 'diajukan',
        'diajukan_at' => now(),
    ]);

    Mail::to(auth()->user()->email)->queue(new PendaftaranDiajukan($pendaftaran));

    // Redirect ke halaman bukti (bukan langsung PDF)
    return redirect()->route('pendaftaran.bukti', $pendaftaran->id);
}
    

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with('dokumens')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('pendaftaran.show', compact('pendaftaran'));
    }

    public function edit($id)
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())
            ->where('status', 'draft')
            ->findOrFail($id);

        return view('pendaftaran.edit', compact('pendaftaran'));
    }

    public function update(Request $request, $id)
    {
        $pendaftaran = Pendaftaran::where('user_id', auth()->id())
            ->where('status', 'draft')
            ->findOrFail($id);

        // Validasi sama seperti store tapi skip unique untuk data sendiri
        $validated = $request->validate([
            'nik'            => ['required', 'digits:16', "unique:pendaftarans,nik,{$id}"],
            'nisn'           => ['required', 'digits:10', "unique:pendaftarans,nisn,{$id}"],
            'nama_lengkap'   => ['required', 'string'],
            'jenis_kelamin'  => ['required', 'in:L,P'],
            'tempat_lahir'   => ['required', 'string'],
            'tanggal_lahir'  => ['required', 'date'],
            'agama'          => ['required', 'string'],
            'alamat'         => ['required', 'string'],
            'kelurahan'      => ['required', 'string'],
            'kecamatan'      => ['required', 'string'],
            'nama_ayah'      => ['required', 'string'],
            'pekerjaan_ayah' => ['required', 'string'],
            'nama_ibu'       => ['required', 'string'],
            'pekerjaan_ibu'  => ['required', 'string'],
            'no_hp_ortu'     => ['required', 'string'],
            'asal_sekolah'   => ['required', 'string'],
            'nilai_rata_rata'=> ['nullable', 'numeric'],
            'jalur'          => ['required', 'in:zonasi,prestasi,afirmasi,mutasi'],
        ]);

        $pendaftaran->update($validated);

        return redirect()->route('pendaftaran.show', $pendaftaran->id)
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    public function cetak($id)
    {
        $pendaftaran = Pendaftaran::with(['user', 'dokumens'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        // Hanya boleh cetak jika sudah diajukan
        if ($pendaftaran->status === 'draft') {
            return back()->with('error', 'Ajukan pendaftaran terlebih dahulu sebelum mencetak bukti.');
        }

        $pdf = Pdf::loadView('pendaftaran.cetak', compact('pendaftaran'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'  => 'sans-serif',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,
            ]);

        return $pdf->download("bukti-pendaftaran-{$pendaftaran->no_pendaftaran}.pdf");
    }
    // Halaman antara — menampilkan tombol download
public function bukti($id)
{
    $pendaftaran = Pendaftaran::with(['user', 'dokumens'])
        ->where('user_id', auth()->id())
        ->findOrFail($id);

    if ($pendaftaran->status === 'draft') {
        return redirect()->route('dashboard')
            ->with('error', 'Ajukan pendaftaran terlebih dahulu.');
    }

    return view('pendaftaran.bukti', compact('pendaftaran'));
}
}