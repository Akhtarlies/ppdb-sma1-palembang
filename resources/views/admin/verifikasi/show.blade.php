@extends('layouts.admin')
@section('title', 'Detail Verifikasi')
@section('page-title', 'Detail Verifikasi — ' . $pendaftaran->nama_lengkap)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info Peserta --}}
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-display font-black text-primary mb-4">Data Pribadi</h2>
            <dl class="grid grid-cols-2 gap-x-6 gap-y-3 text-sm">
                @foreach([
                    'Nama Lengkap'   => $pendaftaran->nama_lengkap,
                    'NISN'           => $pendaftaran->nisn,
                    'NIK'            => $pendaftaran->nik,
                    'Jenis Kelamin'  => $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    'Tempat/Tgl Lahir'=> $pendaftaran->tempat_lahir.', '.date('d/m/Y', strtotime($pendaftaran->tanggal_lahir)),
                    'Agama'          => $pendaftaran->agama,
                    'Asal Sekolah'   => $pendaftaran->asal_sekolah,
                    'Jalur'          => ucfirst($pendaftaran->jalur),
                    'Nilai Rata-rata' => $pendaftaran->nilai_rata_rata ?? '-',
                    'Alamat'         => $pendaftaran->alamat.', '.$pendaftaran->kelurahan.', '.$pendaftaran->kecamatan,
                ] as $label => $value)
                <div>
                    <dt class="text-gray-400 font-semibold">{{ $label }}</dt>
                    <dd class="text-gray-800 mt-0.5">{{ $value }}</dd>
                </div>
                @endforeach
            </dl>
        </div>

        {{-- Dokumen --}}
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-display font-black text-primary mb-4">Berkas Dokumen</h2>
            <div class="space-y-3">
                @foreach($pendaftaran->dokumens as $dok)
                <div class="flex items-center gap-4 p-3 rounded-lg border border-gray-100 bg-gray-50">
                    <span class="material-symbols-outlined text-gray-400">description</span>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-gray-800 capitalize">{{ str_replace('_',' ', $dok->jenis) }}</p>
                        <p class="text-xs text-gray-400">{{ $dok->file_name }} · {{ number_format($dok->file_size/1024, 1) }} KB</p>
                        @if($dok->catatan)
                            <p class="text-xs text-red-500 mt-1">{{ $dok->catatan }}</p>
                        @endif
                    </div>
                    <a href="{{ Storage::url($dok->file_path) }}" target="_blank"
                       class="text-xs text-primary font-semibold hover:underline shrink-0">Lihat</a>

                    {{-- Form update status dokumen --}}
                    <form method="POST" action="{{ route('admin.verifikasi.dokumen.update', $dok) }}" class="flex items-center gap-2 shrink-0">
                        @csrf @method('PATCH')
                        <select name="status" class="rounded border-gray-300 text-xs focus:ring-primary">
                            <option value="pending"  {{ $dok->status==='pending'  ? 'selected':'' }}>Pending</option>
                            <option value="valid"    {{ $dok->status==='valid'    ? 'selected':'' }}>Valid</option>
                            <option value="invalid"  {{ $dok->status==='invalid'  ? 'selected':'' }}>Invalid</option>
                        </select>
                        <input type="text" name="catatan" value="{{ $dok->catatan }}"
                               placeholder="Catatan..." class="rounded border-gray-300 text-xs w-32 focus:ring-primary">
                        <button type="submit" class="px-2 py-1 bg-primary text-white rounded text-xs font-semibold">Simpan</button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Panel Keputusan --}}
    <div class="space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 p-6">
            <h2 class="font-display font-black text-primary mb-4">Keputusan</h2>

            @php
                $badge = [
                    'diajukan'    => 'bg-yellow-100 text-yellow-700',
                    'diverifikasi'=> 'bg-blue-100 text-blue-700',
                    'diterima'    => 'bg-green-100 text-green-700',
                    'ditolak'     => 'bg-red-100 text-red-600',
                ][$pendaftaran->status] ?? 'bg-gray-100 text-gray-600';
            @endphp
            <div class="mb-4">
                <span class="px-3 py-1.5 rounded-full text-sm font-bold {{ $badge }}">
                    {{ ucfirst($pendaftaran->status) }}
                </span>
            </div>

            <form method="POST" action="{{ route('admin.verifikasi.update', $pendaftaran) }}">
                @csrf @method('PATCH')
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Ubah Status</label>
                        <select name="status" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary">
                            <option value="diverifikasi" {{ $pendaftaran->status==='diverifikasi' ? 'selected':'' }}>Diverifikasi</option>
                            <option value="diterima"     {{ $pendaftaran->status==='diterima'     ? 'selected':'' }}>Diterima</option>
                            <option value="ditolak"      {{ $pendaftaran->status==='ditolak'      ? 'selected':'' }}>Ditolak</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 mb-1 block">Catatan Admin</label>
                        <textarea name="catatan_admin" rows="4"
                            class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary"
                            placeholder="Catatan untuk peserta...">{{ $pendaftaran->catatan_admin }}</textarea>
                    </div>
                    <button type="submit"
                            class="w-full py-2.5 bg-primary text-white rounded-lg text-sm font-bold hover:bg-primary/90">
                        Simpan Keputusan
                    </button>
                </div>
            </form>
        </div>

        <a href="{{ route('admin.verifikasi') }}"
           class="flex items-center gap-2 text-sm text-gray-500 hover:text-primary font-semibold">
            <span class="material-symbols-outlined text-base">arrow_back</span> Kembali ke daftar
        </a>
    </div>
</div>
@endsection