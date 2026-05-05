@extends('layouts.app')

@section('title', 'Dashboard - PPDB SMA Negeri 1 Palembang')

@section('content')

{{-- ===== HEADER ===== --}}
<section class="bg-[#0f172a] pt-28 pb-16 relative overflow-hidden">
    <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-yellow-400/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -top-10 right-0 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-8 relative z-10">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <span class="inline-block px-4 py-1 rounded-full bg-yellow-400/10 border border-yellow-400/30 text-yellow-400 text-xs font-bold tracking-wide mb-3">
                    PPDB 2024/2025
                </span>
                <h1 class="font-display text-3xl md:text-4xl font-bold text-white">
                    Halo, <span class="text-yellow-400">{{ auth()->user()->name }}</span> 👋
                </h1>
                <p class="text-blue-200/70 text-sm mt-2">Pantau status pendaftaran Anda di sini.</p>
            </div>

            @php
                $pendaftaran = auth()->user()->pendaftaran;
                $status = $pendaftaran->status ?? null;
            @endphp

            {{-- Status Badge --}}
            <div class="shrink-0">
                @if (!$pendaftaran)
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-slate-700/60 border border-slate-600 text-slate-300 text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-slate-400"></span>
                        Belum Mendaftar
                    </span>
                @elseif ($status === 'menunggu')
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-yellow-400/10 border border-yellow-400/40 text-yellow-400 text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-yellow-400 animate-pulse"></span>
                        Menunggu Verifikasi
                    </span>
                @elseif ($status === 'diverifikasi')
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-blue-500/10 border border-blue-400/40 text-blue-300 text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-blue-400 animate-pulse"></span>
                        Sedang Diverifikasi
                    </span>
                @elseif ($status === 'diterima')
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-green-500/10 border border-green-400/40 text-green-400 text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                        Diterima ✓
                    </span>
                @elseif ($status === 'ditolak')
                    <span class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-red-500/10 border border-red-400/40 text-red-400 text-sm font-semibold">
                        <span class="w-2 h-2 rounded-full bg-red-400"></span>
                        Tidak Diterima
                    </span>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ===== MAIN ===== --}}
<section class="bg-[#0f172a] min-h-screen pb-24">
    <div class="max-w-7xl mx-auto px-8 pt-8">

        {{-- ===== PROGRESS TRACKER ===== --}}
        <div class="bg-[#1e293b] border border-slate-700/60 rounded-2xl p-8 mb-6">
            <h2 class="font-display text-lg font-bold text-white mb-8">Tahapan Pendaftaran</h2>

            @php
                $steps = [
                    ['label' => 'Registrasi Akun',   'icon' => 'person_add'],
                    ['label' => 'Isi Formulir',       'icon' => 'edit_document'],
                    ['label' => 'Unggah Dokumen',     'icon' => 'upload_file'],
                    ['label' => 'Verifikasi Panitia', 'icon' => 'verified_user'],
                    ['label' => 'Pengumuman',         'icon' => 'campaign'],
                ];
                if (!$pendaftaran)                              $currentStep = 1;
                elseif ($status === 'menunggu')                $currentStep = 3;
                elseif ($status === 'diverifikasi')            $currentStep = 4;
                elseif (in_array($status,['diterima','ditolak'])) $currentStep = 5;
                else                                           $currentStep = 2;
            @endphp

            <div class="relative flex items-start justify-between">
                {{-- Connector line --}}
                <div class="absolute top-6 left-0 right-0 h-0.5 bg-slate-700 z-0">
                    <div class="h-full bg-yellow-400 transition-all duration-700"
                         style="width: {{ (($currentStep - 1) / (count($steps) - 1)) * 100 }}%"></div>
                </div>

                @foreach ($steps as $i => $step)
                @php
                    $num      = $i + 1;
                    $isDone   = $num < $currentStep;
                    $isActive = $num === $currentStep;
                @endphp
                <div class="relative z-10 flex flex-col items-center text-center w-1/5 px-1">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-3 transition-all
                        {{ $isDone   ? 'bg-yellow-400 text-slate-900' : '' }}
                        {{ $isActive ? 'bg-yellow-400 text-slate-900 ring-4 ring-yellow-400/30' : '' }}
                        {{ !$isDone && !$isActive ? 'bg-slate-700 text-slate-500' : '' }}">
                        @if ($isDone)
                            <span class="material-symbols-outlined text-xl">check</span>
                        @else
                            <span class="material-symbols-outlined text-xl">{{ $step['icon'] }}</span>
                        @endif
                    </div>
                    <span class="text-xs font-semibold leading-tight
                        {{ $isActive ? 'text-yellow-400' : ($isDone ? 'text-slate-300' : 'text-slate-500') }}">
                        {{ $step['label'] }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ===== GRID ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- ===== PROFIL SINGKAT ===== --}}
            <div class="bg-[#1e293b] border border-slate-700/60 rounded-2xl p-8">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-full bg-yellow-400 flex items-center justify-center shrink-0">
                        <span class="font-display font-black text-slate-900 text-xl">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                    </div>
                    <div>
                        <p class="font-bold text-white text-base leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-slate-400 text-xs">{{ auth()->user()->email }}</p>
                    </div>
                </div>

                <div class="space-y-3 border-t border-slate-700 pt-6">
                    <div class="flex justify-between">
                        <span class="text-slate-400 text-xs">No. HP</span>
                        <span class="text-white text-xs font-medium">{{ auth()->user()->no_hp ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 text-xs">Asal Sekolah</span>
                        <span class="text-white text-xs font-medium">{{ auth()->user()->asal_sekolah ?? '-' }}</span>
                    </div>
                    @if ($pendaftaran)
                    <div class="flex justify-between">
                        <span class="text-slate-400 text-xs">No. Pendaftaran</span>
                        <span class="text-yellow-400 text-xs font-bold font-mono">{{ $pendaftaran->no_pendaftaran ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-400 text-xs">Jalur</span>
                        <span class="text-white text-xs font-medium capitalize">{{ $pendaftaran->jalur_masuk ?? '-' }}</span>
                    </div>
                    @endif
                </div>

                <a href="{{ route('profile.edit') }}"
                   class="mt-6 flex items-center justify-center gap-2 w-full py-2.5 rounded-lg border border-slate-600 text-slate-300 text-xs font-semibold hover:border-yellow-400/60 hover:text-yellow-400 transition-all">
                    <span class="material-symbols-outlined text-sm">edit</span>
                    Edit Profil
                </a>
            </div>

            {{-- ===== PANEL AKSI ===== --}}
            <div class="lg:col-span-2 flex flex-col gap-6">

                @if (!$pendaftaran)
                {{-- CTA mulai daftar --}}
                <div class="bg-gradient-to-br from-yellow-400/10 to-yellow-400/5 border border-yellow-400/30 rounded-2xl p-8">
                    <div class="flex items-start gap-5">
                        <div class="w-14 h-14 bg-yellow-400/10 border border-yellow-400/30 rounded-xl flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-yellow-400 text-3xl">assignment</span>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-white text-xl mb-2">Mulai Pendaftaran</h3>
                            <p class="text-slate-400 text-sm leading-relaxed mb-6">
                                Anda belum melengkapi formulir pendaftaran. Siapkan dokumen dan mulai sekarang.
                            </p>
                            <a href="{{ route('pendaftaran.create') }}"
                               class="inline-flex items-center gap-2 bg-yellow-400 text-slate-900 px-7 py-3 rounded-lg font-bold text-sm hover:bg-yellow-300 active:scale-95 transition-all shadow-lg shadow-yellow-400/20">
                                <span class="material-symbols-outlined text-base">arrow_forward</span>
                                Isi Formulir Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Checklist dokumen --}}
                <div class="bg-[#1e293b] border border-slate-700/60 rounded-2xl p-8">
                    <h3 class="font-display font-bold text-white mb-5 flex items-center gap-2">
                        <span class="material-symbols-outlined text-yellow-400 text-xl">checklist</span>
                        Dokumen yang Perlu Disiapkan
                    </h3>
                    <ul class="space-y-3">
                        @foreach ([
                            'Ijazah / SKL SMP (scan)',
                            'Kartu Keluarga',
                            'Akta Kelahiran',
                            'Pas Foto 3×4 (format JPG/PNG)',
                            'Raport SMP (semester 1–5)',
                            'Sertifikat prestasi (jika ada)',
                        ] as $dok)
                        <li class="flex items-center gap-3 text-slate-300 text-sm">
                            <span class="w-5 h-5 rounded border border-slate-600 bg-slate-700/40 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-slate-500 text-xs">check</span>
                            </span>
                            {{ $dok }}
                        </li>
                        @endforeach
                    </ul>
                </div>

                @else
                {{-- Info cards --}}
                <div class="bg-[#1e293b] border border-slate-700/60 rounded-2xl p-8">
                    <h3 class="font-display font-bold text-white mb-6">Status Pendaftaran</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-800/50 rounded-xl p-5 border border-slate-700/40">
                            <span class="material-symbols-outlined text-yellow-400 text-2xl mb-2 block">calendar_today</span>
                            <p class="text-slate-400 text-xs mb-1">Tanggal Daftar</p>
                            <p class="text-white font-bold">{{ $pendaftaran->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="bg-slate-800/50 rounded-xl p-5 border border-slate-700/40">
                            <span class="material-symbols-outlined text-yellow-400 text-2xl mb-2 block">badge</span>
                            <p class="text-slate-400 text-xs mb-1">No. Pendaftaran</p>
                            <p class="text-yellow-400 font-bold font-mono text-lg">{{ $pendaftaran->no_pendaftaran ?? 'Proses...' }}</p>
                        </div>
                        <div class="bg-slate-800/50 rounded-xl p-5 border border-slate-700/40">
                            <span class="material-symbols-outlined text-yellow-400 text-2xl mb-2 block">route</span>
                            <p class="text-slate-400 text-xs mb-1">Jalur Masuk</p>
                            <p class="text-white font-bold capitalize">{{ $pendaftaran->jalur_masuk ?? '-' }}</p>
                        </div>
                        <div class="bg-slate-800/50 rounded-xl p-5 border border-slate-700/40">
                            <span class="material-symbols-outlined text-yellow-400 text-2xl mb-2 block">info</span>
                            <p class="text-slate-400 text-xs mb-1">Status</p>
                            @if ($status === 'menunggu')       <p class="text-yellow-400 font-bold">Menunggu Verifikasi</p>
                            @elseif ($status === 'diverifikasi') <p class="text-blue-300 font-bold">Sedang Diverifikasi</p>
                            @elseif ($status === 'diterima')   <p class="text-green-400 font-bold">Diterima ✓</p>
                            @elseif ($status === 'ditolak')    <p class="text-red-400 font-bold">Tidak Diterima</p>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Quick actions --}}
                <div class="bg-[#1e293b] border border-slate-700/60 rounded-2xl p-8">
                    <h3 class="font-display font-bold text-white mb-5">Aksi Cepat</h3>
                    <div class="grid grid-cols-3 gap-3">
                        <a href="{{ route('pendaftaran.show', $pendaftaran->id) }}"
                           class="flex items-center gap-3 p-4 rounded-xl bg-slate-800/50 border border-slate-700/40 hover:border-yellow-400/50 hover:bg-yellow-400/5 group transition-all">
                            <span class="material-symbols-outlined text-yellow-400 text-xl">receipt_long</span>
                            <span class="text-sm text-slate-300 group-hover:text-white font-medium">Bukti Daftar</span>
                        </a>
                        <a href="{{ route('pendaftaran.dokumen', $pendaftaran->id) }}"
                           class="flex items-center gap-3 p-4 rounded-xl bg-slate-800/50 border border-slate-700/40 hover:border-yellow-400/50 hover:bg-yellow-400/5 group transition-all">
                            <span class="material-symbols-outlined text-yellow-400 text-xl">folder_open</span>
                            <span class="text-sm text-slate-300 group-hover:text-white font-medium">Dokumen Saya</span>
                        </a>
                        <a href="{{ route('pendaftaran.edit', $pendaftaran->id) }}"
                           class="flex items-center gap-3 p-4 rounded-xl bg-slate-800/50 border border-slate-700/40 hover:border-yellow-400/50 hover:bg-yellow-400/5 group transition-all
                           {{ in_array($status, ['diverifikasi','diterima','ditolak']) ? 'opacity-40 pointer-events-none' : '' }}">
                            <span class="material-symbols-outlined text-yellow-400 text-xl">edit_note</span>
                            <span class="text-sm text-slate-300 group-hover:text-white font-medium">Edit Formulir</span>
                        </a>
                    </div>
                </div>

                {{-- Banner diterima --}}
                @if ($status === 'diterima')
                <div class="bg-gradient-to-r from-green-500/10 to-emerald-500/5 border border-green-500/30 rounded-2xl p-8 flex items-center gap-6">
                    <div class="w-16 h-16 bg-green-500/10 border border-green-400/30 rounded-full flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-green-400 text-3xl">celebration</span>
                    </div>
                    <div>
                        <h3 class="font-display font-bold text-green-400 text-xl mb-1">Selamat! Anda Diterima 🎉</h3>
                        <p class="text-slate-400 text-sm mb-4">Unduh surat penerimaan dan ikuti petunjuk daftar ulang.</p>
                        <a href="{{ route('pendaftaran.surat', $pendaftaran->id) }}"
                           class="inline-flex items-center gap-2 bg-green-500 text-white px-6 py-2.5 rounded-lg font-bold text-sm hover:bg-green-400 transition-all">
                            <span class="material-symbols-outlined text-base">download</span>
                            Unduh Surat Penerimaan
                        </a>
                    </div>
                </div>
                @endif

                @endif
            </div>
        </div>

        {{-- ===== INFO BAR ===== --}}
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ([
                ['icon' => 'schedule',        'label' => 'Jadwal Pendaftaran', 'value' => '1 Juni – 30 Juli 2024'],
                ['icon' => 'event_available', 'label' => 'Pengumuman Hasil',   'value' => '10 Agustus 2024'],
                ['icon' => 'phone_in_talk',   'label' => 'Hotline Panitia',    'value' => '(0711) 123-4567'],
            ] as $info)
            <div class="bg-[#1e293b] border border-slate-700/60 rounded-xl p-5 flex items-center gap-4">
                <span class="material-symbols-outlined text-yellow-400 text-2xl">{{ $info['icon'] }}</span>
                <div>
                    <p class="text-slate-400 text-xs">{{ $info['label'] }}</p>
                    <p class="text-white font-semibold text-sm">{{ $info['value'] }}</p>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</section>

@endsection