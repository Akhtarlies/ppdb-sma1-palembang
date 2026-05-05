@extends('layouts.app')
@section('title', 'Dashboard — PPDB SMA N 1 Palembang')

@section('content')
<div class="min-h-screen bg-gray-50 py-10 px-4">
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="font-display text-3xl font-black text-primary">Dashboard</h1>
            <p class="text-gray-500 text-sm mt-1">Selamat datang, <strong>{{ auth()->user()->name }}</strong></p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="text-xs font-bold text-red-500 hover:underline uppercase tracking-widest">Keluar</button>
        </form>
    </div>

    {{-- Alert --}}
    @if (session('success'))
    <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-green-700 text-sm font-semibold">
        ✓ {{ session('success') }}
    </div>
    @endif
    @if (session('error'))
    <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-600 text-sm font-semibold">
        ✗ {{ session('error') }}
    </div>
    @endif

    @if ($pendaftaran)
    @php $sudahPengumuman = ppdb_sudah_pengumuman(); @endphp

    {{-- ===== BLOK HASIL (diterima/ditolak) — hanya muncul jika sudah tanggal pengumuman ===== --}}
    @if (in_array($pendaftaran->status, ['diterima', 'ditolak']))
        @if ($sudahPengumuman)
            @if ($pendaftaran->status === 'diterima')
            <div class="bg-green-50 border-2 border-green-300 rounded-2xl p-8">
                <div class="flex items-center gap-4 mb-3">
                    <span class="material-symbols-outlined text-green-600 text-4xl">check_circle</span>
                    <h2 class="font-display text-2xl font-black text-green-700">Selamat! Anda Diterima</h2>
                </div>
                <p class="text-green-700 text-sm leading-relaxed">
                    Anda dinyatakan <strong>diterima</strong> di SMA Negeri 1 Palembang
                    melalui jalur <strong>{{ ucfirst($pendaftaran->jalur) }}</strong>.
                    Silakan pantau informasi selanjutnya mengenai daftar ulang.
                </p>
                @if ($pendaftaran->catatan_admin)
                <div class="mt-4 pt-4 border-t border-green-200">
                    <p class="text-xs font-bold text-green-600 uppercase tracking-widest mb-1">Catatan Panitia</p>
                    <p class="text-sm text-green-700">{{ $pendaftaran->catatan_admin }}</p>
                </div>
                @endif
            </div>

            @else
            <div class="bg-red-50 border-2 border-red-200 rounded-2xl p-8">
                <div class="flex items-center gap-4 mb-3">
                    <span class="material-symbols-outlined text-red-500 text-4xl">cancel</span>
                    <h2 class="font-display text-2xl font-black text-red-600">Mohon Maaf</h2>
                </div>
                <p class="text-red-600 text-sm leading-relaxed">
                    Anda dinyatakan <strong>tidak diterima</strong> pada seleksi PPDB tahun ini.
                    Terima kasih sudah mendaftar di SMA Negeri 1 Palembang.
                </p>
                @if ($pendaftaran->catatan_admin)
                <div class="mt-4 pt-4 border-t border-red-200">
                    <p class="text-xs font-bold text-red-500 uppercase tracking-widest mb-1">Catatan Panitia</p>
                    <p class="text-sm text-red-600">{{ $pendaftaran->catatan_admin }}</p>
                </div>
                @endif
            </div>
            @endif

        @else
        {{-- Hasil sudah ada di sistem tapi belum waktunya ditampilkan --}}
        @php $tglPengumuman = ppdb_setting('pengumuman_tanggal'); @endphp
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-8">
            <div class="flex items-center gap-4 mb-3">
                <span class="material-symbols-outlined text-yellow-500 text-4xl">schedule</span>
                <h2 class="font-display text-xl font-black text-yellow-700">Hasil Sedang Diproses</h2>
            </div>
            <p class="text-yellow-700 text-sm">
                Pengumuman hasil seleksi akan ditampilkan pada tanggal
                <strong>{{ $tglPengumuman ? \Carbon\Carbon::parse($tglPengumuman)->translatedFormat('d F Y') : '-' }}</strong>.
                Harap bersabar dan pantau terus dashboard ini.
            </p>
        </div>
        @endif
    @endif

    {{-- ===== STATUS CARD ===== --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Nomor Pendaftaran</p>
                <p class="font-display text-2xl font-black text-primary">{{ $pendaftaran->no_pendaftaran }}</p>
                <div class="mt-3 flex items-center gap-2">
                    @php $color = $pendaftaran->statusColor() @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                        {{ $color === 'green'  ? 'bg-green-100 text-green-700'   :
                          ($color === 'yellow' ? 'bg-yellow-100 text-yellow-700' :
                          ($color === 'blue'   ? 'bg-blue-100 text-blue-700'     :
                          ($color === 'red'    ? 'bg-red-100 text-red-700'       : 'bg-gray-100 text-gray-600'))) }}">
                        ●
                        {{-- Sembunyikan label diterima/ditolak sebelum tanggal pengumuman --}}
                        @if (in_array($pendaftaran->status, ['diterima', 'ditolak']) && ! $sudahPengumuman)
                            Dalam Proses
                        @else
                            {{ $pendaftaran->statusLabel() }}
                        @endif
                    </span>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-400 uppercase tracking-widest mb-1">Kelengkapan</p>
                <p class="font-display text-3xl font-black text-primary">{{ $persentase }}%</p>
                <div class="mt-2 w-40 bg-gray-200 rounded-full h-2">
                    <div class="bg-primary h-2 rounded-full transition-all" style="width: {{ $persentase }}%"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== LANGKAH ===== --}}
    {{-- Hanya tampil jika belum diterima/ditolak --}}
    @if (! in_array($pendaftaran->status, ['diterima', 'ditolak']))
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        {{-- Step 1 --}}
        <div class="bg-white border rounded-xl p-6 {{ $pendaftaran->nik ? 'border-green-300' : 'border-gray-200' }}">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black
                    {{ $pendaftaran->nik ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                    {{ $pendaftaran->nik ? '✓' : '1' }}
                </div>
                <h3 class="font-bold text-sm text-primary">Data Pribadi</h3>
            </div>
            <p class="text-xs text-gray-500">Isi formulir data diri lengkap</p>
            @if ($pendaftaran->status === 'draft')
            <a href="{{ route('pendaftaran.edit', $pendaftaran->id) }}"
               class="mt-4 inline-block text-xs font-bold text-primary hover:underline">
                Edit Data →
            </a>
            @endif
        </div>

        {{-- Step 2 --}}
        <div class="bg-white border rounded-xl p-6 {{ $pendaftaran->dokumenLengkap() ? 'border-green-300' : 'border-gray-200' }}">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black
                    {{ $pendaftaran->dokumenLengkap() ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                    {{ $pendaftaran->dokumenLengkap() ? '✓' : '2' }}
                </div>
                <h3 class="font-bold text-sm text-primary">Unggah Dokumen</h3>
            </div>
            <p class="text-xs text-gray-500">
                {{ $pendaftaran->dokumens->count() }} / 5 dokumen wajib diunggah
            </p>
            @if ($pendaftaran->status === 'draft')
            <a href="{{ route('pendaftaran.show', $pendaftaran->id) }}"
               class="mt-4 inline-block text-xs font-bold text-primary hover:underline">
                Unggah Dokumen →
            </a>
            @endif
        </div>

        {{-- Step 3 --}}
        <div class="bg-white border rounded-xl p-6 {{ in_array($pendaftaran->status, ['diajukan','diverifikasi']) ? 'border-green-300' : 'border-gray-200' }}">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black
                    {{ in_array($pendaftaran->status, ['diajukan','diverifikasi']) ? 'bg-green-500 text-white' : 'bg-gray-200 text-gray-600' }}">
                    {{ in_array($pendaftaran->status, ['diajukan','diverifikasi']) ? '✓' : '3' }}
                </div>
                <h3 class="font-bold text-sm text-primary">Ajukan Pendaftaran</h3>
            </div>
            <p class="text-xs text-gray-500">Kirim berkas untuk diverifikasi panitia</p>
            @if ($pendaftaran->status === 'draft' && $pendaftaran->dokumenLengkap())
            <form method="POST" action="{{ route('pendaftaran.ajukan', $pendaftaran->id) }}">
                @csrf
                <button class="mt-4 text-xs font-bold text-white bg-primary px-4 py-2 rounded-lg hover:bg-blue-900 transition-colors">
                    Ajukan Sekarang
                </button>
            </form>
            @endif
        </div>
    </div>
    @endif

    {{-- Catatan Admin — hanya tampil jika bukan hasil yang disembunyikan --}}
    @if ($pendaftaran->catatan_admin && ! in_array($pendaftaran->status, ['diterima', 'ditolak']))
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
        <p class="text-xs font-bold text-yellow-700 uppercase tracking-widest mb-2">Catatan dari Panitia</p>
        <p class="text-sm text-yellow-800">{{ $pendaftaran->catatan_admin }}</p>
    </div>
    @endif

    @else
    {{-- Belum mendaftar --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-12 text-center">
        <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="material-symbols-outlined text-gray-400 text-4xl">assignment</span>
        </div>
        <h2 class="font-display text-2xl font-black text-primary mb-3">Belum Ada Pendaftaran</h2>
        <p class="text-gray-500 text-sm mb-8 max-w-sm mx-auto">
            Mulai proses pendaftaran dengan mengisi formulir data diri Anda.
        </p>
        <a href="{{ route('pendaftaran.create') }}"
           class="inline-block bg-primary text-white px-8 py-3.5 rounded-lg font-bold text-sm uppercase tracking-widest hover:bg-blue-900 transition-colors">
            Mulai Pendaftaran
        </a>
    </div>
    @endif

</div>
</div>
@endsection