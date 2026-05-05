@extends('layouts.admin')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    @foreach ([
        ['label' => 'Total Daftar',   'value' => $stats['total'],        'color' => 'blue',   'icon' => 'group'],
        ['label' => 'Draft',          'value' => $stats['draft'],        'color' => 'gray',   'icon' => 'edit_note'],
        ['label' => 'Diajukan',       'value' => $stats['diajukan'],     'color' => 'yellow', 'icon' => 'pending'],
        ['label' => 'Diverifikasi',   'value' => $stats['diverifikasi'], 'color' => 'indigo', 'icon' => 'fact_check'],
        ['label' => 'Diterima',       'value' => $stats['diterima'],     'color' => 'green',  'icon' => 'check_circle'],
        ['label' => 'Ditolak',        'value' => $stats['ditolak'],      'color' => 'red',    'icon' => 'cancel'],
    ] as $card)
    <div class="bg-white border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="material-symbols-outlined text-{{ $card['color'] }}-400 text-2xl">{{ $card['icon'] }}</span>
        </div>
        <p class="font-display text-3xl font-black text-primary">{{ $card['value'] }}</p>
        <p class="text-xs text-gray-500 font-semibold uppercase tracking-widest mt-1">{{ $card['label'] }}</p>
    </div>
    @endforeach
</div>

{{-- Kuota per Jalur --}}
<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-6">
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <h2 class="font-display font-black text-primary text-base mb-5">Kuota & Penerimaan per Jalur</h2>
        <div class="space-y-4">
            @foreach (['zonasi' => 'Zonasi', 'prestasi' => 'Prestasi', 'afirmasi' => 'Afirmasi', 'mutasi' => 'Mutasi'] as $key => $label)
            @php
                $kuotaJalur   = $kuota[$key];
                $terdaftarJalur = $perJalur[$key] ?? 0;
                $persen       = $kuotaJalur > 0 ? min(100, round(($terdaftarJalur / $kuotaJalur) * 100)) : 0;
            @endphp
            <div>
                <div class="flex justify-between text-xs font-bold text-gray-600 mb-1">
                    <span>{{ $label }}</span>
                    <span>{{ $terdaftarJalur }} / {{ $kuotaJalur }}</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full">
                    <div class="h-2 bg-primary rounded-full transition-all" style="width: {{ $persen }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Pendaftar Terbaru --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6">
        <div class="flex items-center justify-between mb-5">
            <h2 class="font-display font-black text-primary text-base">Pendaftar Terbaru</h2>
            <a href="{{ route('admin.peserta') }}" class="text-xs font-bold text-primary hover:underline">Lihat Semua →</a>
        </div>
        <div class="space-y-3">
            @forelse ($terbaru as $p)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-xs font-black">
                        {{ strtoupper(substr($p->nama_lengkap, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800">{{ $p->nama_lengkap }}</p>
                        <p class="text-xs text-gray-400">{{ $p->no_pendaftaran }} · {{ ucfirst($p->jalur) }}</p>
                    </div>
                </div>
                @php $color = $p->statusColor() @endphp
                <span class="text-xs font-bold px-2 py-1 rounded-full
                    {{ $color === 'green' ? 'bg-green-100 text-green-700' :
                      ($color === 'yellow' ? 'bg-yellow-100 text-yellow-700' :
                      ($color === 'blue' ? 'bg-blue-100 text-blue-700' :
                      ($color === 'red' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500'))) }}">
                    {{ $p->statusLabel() }}
                </span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-4">Belum ada pendaftar.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection