@extends('layouts.app')
@section('title', 'Informasi PPDB — SMA N 1 Palembang')

@section('content')

{{-- Hero --}}
<section class="bg-primary pt-36 pb-16 px-8">
    <div class="max-w-7xl mx-auto">
        <span class="inline-block px-4 py-1.5 rounded-full bg-yellow-400 text-primary text-xs font-black mb-4 tracking-wide uppercase">
            Informasi Resmi
        </span>
        <h1 class="font-display text-4xl md:text-5xl font-black text-white mb-4 leading-tight">
            Informasi & Pengumuman
        </h1>
        <p class="text-blue-200 text-base max-w-xl leading-relaxed">
            Pantau terus halaman ini untuk mendapatkan informasi terbaru seputar PPDB SMA Negeri 1 Palembang.
        </p>
    </div>
</section>

{{-- Jadwal PPDB --}}
@php
    $buka       = $settings['ppdb_buka'] ?? null;
    $tutup      = $settings['ppdb_tutup'] ?? null;
    $pengumuman = $settings['pengumuman_tanggal'] ?? null;
    $aktif      = ($settings['ppdb_aktif'] ?? '0') === '1';
    $today      = \Carbon\Carbon::today();

    $fase = 'belum';
    if ($buka && $tutup) {
        if ($today->lt(\Carbon\Carbon::parse($buka))) $fase = 'belum';
        elseif ($today->between(\Carbon\Carbon::parse($buka), \Carbon\Carbon::parse($tutup))) $fase = 'buka';
        elseif ($pengumuman && $today->lt(\Carbon\Carbon::parse($pengumuman))) $fase = 'verifikasi';
        elseif ($pengumuman && $today->gte(\Carbon\Carbon::parse($pengumuman))) $fase = 'pengumuman';
        else $fase = 'tutup';
    }
@endphp

@if($buka || $tutup || $pengumuman)
<section class="py-12 bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-8">
        <h2 class="font-display font-black text-primary text-2xl mb-8">Jadwal PPDB {{ now()->year }}/{{ now()->year + 1 }}</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Pendaftaran --}}
            @php
                $aktifBuka = $fase === 'buka';
                $lewatBuka = in_array($fase, ['verifikasi','pengumuman','tutup']);
            @endphp
            <div class="rounded-xl border-2 p-6 {{ $aktifBuka ? 'border-green-400 bg-green-50' : ($lewatBuka ? 'border-gray-200 bg-gray-50' : 'border-primary/20 bg-white') }}">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center
                        {{ $aktifBuka ? 'bg-green-500' : ($lewatBuka ? 'bg-gray-300' : 'bg-primary/10') }}">
                        <span class="material-symbols-outlined text-sm {{ $aktifBuka ? 'text-white' : ($lewatBuka ? 'text-white' : 'text-primary') }}">
                            {{ $lewatBuka ? 'check' : 'edit_calendar' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest {{ $aktifBuka ? 'text-green-600' : 'text-gray-400' }}">
                            {{ $aktifBuka ? '● Sedang Berlangsung' : ($lewatBuka ? 'Selesai' : 'Akan Datang') }}
                        </p>
                        <h3 class="font-display font-black text-primary">Pendaftaran</h3>
                    </div>
                </div>
                @if($buka && $tutup)
                <p class="text-sm text-gray-600">
                    {{ \Carbon\Carbon::parse($buka)->translatedFormat('d F Y') }}
                    <span class="text-gray-400 mx-1">—</span>
                    {{ \Carbon\Carbon::parse($tutup)->translatedFormat('d F Y') }}
                </p>
                @endif
            </div>

            {{-- Verifikasi --}}
            @php $aktifVerif = $fase === 'verifikasi'; $lewatVerif = in_array($fase, ['pengumuman']); @endphp
            <div class="rounded-xl border-2 p-6 {{ $aktifVerif ? 'border-blue-400 bg-blue-50' : ($lewatVerif ? 'border-gray-200 bg-gray-50' : 'border-primary/20 bg-white') }}">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center
                        {{ $aktifVerif ? 'bg-blue-500' : ($lewatVerif ? 'bg-gray-300' : 'bg-primary/10') }}">
                        <span class="material-symbols-outlined text-sm {{ $aktifVerif ? 'text-white' : ($lewatVerif ? 'text-white' : 'text-primary') }}">
                            {{ $lewatVerif ? 'check' : 'fact_check' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest {{ $aktifVerif ? 'text-blue-600' : 'text-gray-400' }}">
                            {{ $aktifVerif ? '● Sedang Berlangsung' : ($lewatVerif ? 'Selesai' : 'Akan Datang') }}
                        </p>
                        <h3 class="font-display font-black text-primary">Verifikasi Berkas</h3>
                    </div>
                </div>
                @if($tutup && $pengumuman)
                <p class="text-sm text-gray-600">
                    {{ \Carbon\Carbon::parse($tutup)->addDay()->translatedFormat('d F Y') }}
                    <span class="text-gray-400 mx-1">—</span>
                    {{ \Carbon\Carbon::parse($pengumuman)->subDay()->translatedFormat('d F Y') }}
                </p>
                @endif
            </div>

            {{-- Pengumuman --}}
            @php $aktifPengumuman = $fase === 'pengumuman'; @endphp
            <div class="rounded-xl border-2 p-6 {{ $aktifPengumuman ? 'border-yellow-400 bg-yellow-50' : 'border-primary/20 bg-white' }}">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center
                        {{ $aktifPengumuman ? 'bg-yellow-400' : 'bg-primary/10' }}">
                        <span class="material-symbols-outlined text-sm {{ $aktifPengumuman ? 'text-primary' : 'text-primary' }}">campaign</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-widest {{ $aktifPengumuman ? 'text-yellow-600' : 'text-gray-400' }}">
                            {{ $aktifPengumuman ? '● Sudah Diumumkan' : 'Akan Datang' }}
                        </p>
                        <h3 class="font-display font-black text-primary">Pengumuman Hasil</h3>
                    </div>
                </div>
                @if($pengumuman)
                <p class="text-sm text-gray-600">
                    {{ \Carbon\Carbon::parse($pengumuman)->translatedFormat('d F Y') }}
                </p>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

{{-- Daftar Pengumuman --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-8">
        <h2 class="font-display font-black text-primary text-2xl mb-8">Pengumuman Terbaru</h2>

        @forelse($pengumumans as $p)
        @php
            $jenisBadge = [
                'info'    => ['bg' => 'bg-blue-100',  'text' => 'text-blue-700',  'icon' => 'info'],
                'penting' => ['bg' => 'bg-red-100',   'text' => 'text-red-600',   'icon' => 'priority_high'],
                'hasil'   => ['bg' => 'bg-green-100', 'text' => 'text-green-700', 'icon' => 'emoji_events'],
            ][$p->jenis] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-600', 'icon' => 'info'];
        @endphp
        <div class="bg-white rounded-xl border border-gray-200 p-6 mb-4 hover:border-primary/30 hover:shadow-sm transition-all">
            <div class="flex items-start gap-4">
                <div class="w-10 h-10 rounded-lg {{ $jenisBadge['bg'] }} flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-base {{ $jenisBadge['text'] }}">{{ $jenisBadge['icon'] }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-2">
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $jenisBadge['bg'] }} {{ $jenisBadge['text'] }}">
                            {{ ucfirst($p->jenis) }}
                        </span>
                        <span class="text-xs text-gray-400">
                            {{ $p->tanggal_publish
                                ? \Carbon\Carbon::parse($p->tanggal_publish)->translatedFormat('d F Y')
                                : $p->created_at->translatedFormat('d F Y') }}
                        </span>
                    </div>
                    <h3 class="font-display font-bold text-primary text-lg mb-2">{{ $p->judul }}</h3>
                    <div class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $p->isi }}</div>
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl border border-gray-200 p-16 text-center">
            <span class="material-symbols-outlined text-gray-300 text-5xl mb-4 block">campaign</span>
            <p class="text-gray-400 font-semibold">Belum ada pengumuman saat ini.</p>
            <p class="text-gray-400 text-sm mt-1">Pantau terus halaman ini untuk informasi terbaru.</p>
        </div>
        @endforelse
    </div>
</section>

@endsection