@extends('layouts.app')
@section('title', 'Bukti Pendaftaran — ' . $pendaftaran->no_pendaftaran)

@section('content')
<div class="min-h-screen flex items-center justify-center py-16 px-4" style="background:#f5f5f3;">
<div class="w-full max-w-md">

    {{-- Card --}}
    <div class="rounded-2xl overflow-hidden" style="background:#fff; border:0.5px solid #e5e5e5;">

        {{-- Header navy --}}
        <div class="px-8 py-6 text-center" style="background:#00113a;">
            <div class="w-14 h-14 rounded-xl flex items-center justify-center mx-auto mb-4" style="background:#fcd400;">
                <span class="material-symbols-outlined" style="font-size:28px; color:#00113a;">description</span>
            </div>
            <h1 class="font-display font-black text-white text-lg">Bukti Pendaftaran</h1>
            <p class="text-xs mt-1" style="color:#b3c5ff;">PPDB SMA Negeri 1 Palembang 2024/2025</p>
        </div>

        {{-- Info --}}
        <div class="px-8 py-6 space-y-4">

            {{-- Status Banner --}}
            @php
                $sc = match($pendaftaran->status) {
                    'diajukan'     => ['bg' => '#faeeda', 'border' => '#fac775', 'color' => '#633806', 'icon' => 'pending',      'label' => 'Menunggu Verifikasi'],
                    'diverifikasi' => ['bg' => '#e6f1fb', 'border' => '#b5d4f4', 'color' => '#0c447c', 'icon' => 'fact_check',   'label' => 'Sedang Diverifikasi'],
                    'diterima'     => ['bg' => '#eaf3de', 'border' => '#c0dd97', 'color' => '#085041', 'icon' => 'check_circle',  'label' => 'Diterima'],
                    'ditolak'      => ['bg' => '#fcebeb', 'border' => '#f7c1c1', 'color' => '#791f1f', 'icon' => 'cancel',        'label' => 'Tidak Diterima'],
                    default        => ['bg' => '#f1efe8', 'border' => '#d3d1c7', 'color' => '#444',    'icon' => 'info',          'label' => $pendaftaran->statusLabel()],
                };
            @endphp
            <div class="flex items-center gap-3 px-4 py-3 rounded-xl"
                 style="background:{{ $sc['bg'] }}; border:0.5px solid {{ $sc['border'] }};">
                <span class="material-symbols-outlined" style="font-size:18px; color:{{ $sc['color'] }};">{{ $sc['icon'] }}</span>
                <span class="text-xs font-black uppercase tracking-wide" style="color:{{ $sc['color'] }};">{{ $sc['label'] }}</span>
            </div>

            {{-- Detail --}}
            <div class="space-y-3">
                @foreach ([
                    ['icon' => 'badge',       'label' => 'No. Pendaftaran', 'value' => $pendaftaran->no_pendaftaran,          'mono' => true],
                    ['icon' => 'person',      'label' => 'Nama Lengkap',    'value' => $pendaftaran->nama_lengkap,            'mono' => false],
                    ['icon' => 'school',      'label' => 'Asal Sekolah',    'value' => $pendaftaran->asal_sekolah,            'mono' => false],
                    ['icon' => 'route',       'label' => 'Jalur',           'value' => ucfirst($pendaftaran->jalur),          'mono' => false],
                    ['icon' => 'schedule',    'label' => 'Waktu Diajukan',  'value' => $pendaftaran->diajukan_at?->format('d M Y, H:i') . ' WIB', 'mono' => false],
                ] as $row)
                <div class="flex items-start gap-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0" style="background:#f0f0f0;">
                        <span class="material-symbols-outlined" style="font-size:15px; color:#888;">{{ $row['icon'] }}</span>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest" style="color:#aaa; font-size:10px; letter-spacing:0.08em;">{{ $row['label'] }}</p>
                        <p class="text-sm font-bold mt-0.5 {{ $row['mono'] ? 'font-mono tracking-wider' : '' }}"
                           style="color:{{ $row['mono'] ? '#185fa5' : '#1a1a1a' }};">
                            {{ $row['value'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Divider --}}
            <div style="border-top:0.5px solid #f0f0f0; margin: 4px 0;"></div>

            {{-- Tombol Download --}}
            <a href="{{ route('pendaftaran.cetak', $pendaftaran->id) }}"
               class="flex items-center justify-center gap-2 w-full py-3.5 rounded-xl text-sm font-black uppercase tracking-wide transition-all hover:opacity-90"
               style="background:#00113a; color:#fff;">
                <span class="material-symbols-outlined" style="font-size:18px;">download</span>
                {{ $pendaftaran->status === 'diterima' ? 'Unduh Surat Penerimaan (PDF)' : 'Unduh Bukti Pendaftaran (PDF)' }}
            </a>

            {{-- Back to dashboard --}}
            <a href="{{ route('dashboard') }}"
               class="flex items-center justify-center gap-1.5 w-full py-3 rounded-xl text-sm font-semibold transition-all hover:opacity-70"
               style="border:0.5px solid #e5e5e5; color:#666; background:transparent;">
                <span class="material-symbols-outlined" style="font-size:15px;">arrow_back</span>
                Kembali ke Dashboard
            </a>

            <p class="text-center text-xs" style="color:#ccc;">
                File PDF akan terunduh otomatis ke perangkat Anda
            </p>
        </div>
    </div>

</div>
</div>
@endsection