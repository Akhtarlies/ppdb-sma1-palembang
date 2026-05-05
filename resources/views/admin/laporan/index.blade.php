@extends('layouts.admin')
@section('title', 'Laporan & Ekspor')
@section('page-title', 'Laporan & Ekspor')

@section('content')

{{-- Statistik Cards --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    @foreach([
        ['label'=>'Total','value'=>$stats['total'],'color'=>'bg-primary','text'=>'text-white'],
        ['label'=>'Draft','value'=>$stats['draft'],'color'=>'bg-gray-100','text'=>'text-gray-700'],
        ['label'=>'Diajukan','value'=>$stats['diajukan'],'color'=>'bg-yellow-100','text'=>'text-yellow-700'],
        ['label'=>'Diverifikasi','value'=>$stats['diverifikasi'],'color'=>'bg-blue-100','text'=>'text-blue-700'],
        ['label'=>'Diterima','value'=>$stats['diterima'],'color'=>'bg-green-100','text'=>'text-green-700'],
        ['label'=>'Ditolak','value'=>$stats['ditolak'],'color'=>'bg-red-100','text'=>'text-red-600'],
    ] as $card)
    <div class="rounded-xl p-4 {{ $card['color'] }}">
        <p class="text-2xl font-black {{ $card['text'] }}">{{ $card['value'] }}</p>
        <p class="text-xs font-semibold {{ $card['text'] }} opacity-70 mt-1">{{ $card['label'] }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

    {{-- Grafik Per Jalur --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-display font-black text-primary mb-4">Pendaftar per Jalur</h3>
        @php $totalJalur = $perJalur->sum(); @endphp
        <div class="space-y-3">
            @foreach(['zonasi','prestasi','afirmasi','mutasi'] as $jalur)
            @php $val = $perJalur[$jalur] ?? 0; $pct = $totalJalur > 0 ? round($val/$totalJalur*100) : 0; @endphp
            <div>
                <div class="flex justify-between text-xs font-semibold mb-1">
                    <span class="capitalize text-gray-700">{{ $jalur }}</span>
                    <span class="text-gray-500">{{ $val }} ({{ $pct }}%)</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-primary rounded-full transition-all" style="width: {{ $pct }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Grafik Jenis Kelamin --}}
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <h3 class="font-display font-black text-primary mb-4">Pendaftar per Jenis Kelamin</h3>
        @php
            $totalJK = $perJenisKelamin->sum();
            $laki = $perJenisKelamin['L'] ?? 0;
            $perempuan = $perJenisKelamin['P'] ?? 0;
            $pctL = $totalJK > 0 ? round($laki/$totalJK*100) : 0;
            $pctP = $totalJK > 0 ? round($perempuan/$totalJK*100) : 0;
        @endphp
        <div class="space-y-3">
            <div>
                <div class="flex justify-between text-xs font-semibold mb-1">
                    <span class="text-gray-700">Laki-laki</span>
                    <span class="text-gray-500">{{ $laki }} ({{ $pctL }}%)</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-500 rounded-full" style="width: {{ $pctL }}%"></div>
                </div>
            </div>
            <div>
                <div class="flex justify-between text-xs font-semibold mb-1">
                    <span class="text-gray-700">Perempuan</span>
                    <span class="text-gray-500">{{ $perempuan }} ({{ $pctP }}%)</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-pink-500 rounded-full" style="width: {{ $pctP }}%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Ekspor --}}
<div class="bg-white rounded-xl border border-gray-200 p-6">
    <h3 class="font-display font-black text-primary mb-4">Ekspor Data</h3>
    <form method="GET" id="filterEkspor" class="flex flex-wrap gap-3 items-end mb-5">
        <div>
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Filter Status</label>
            <select name="status" class="rounded-lg border-gray-300 text-sm focus:ring-primary">
                <option value="">Semua Status</option>
                @foreach(['diajukan','diverifikasi','diterima','ditolak'] as $s)
                    <option value="{{ $s }}">{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Filter Jalur</label>
            <select name="jalur" class="rounded-lg border-gray-300 text-sm focus:ring-primary">
                <option value="">Semua Jalur</option>
                @foreach(['zonasi','prestasi','afirmasi','mutasi'] as $j)
                    <option value="{{ $j }}">{{ ucfirst($j) }}</option>
                @endforeach
            </select>
        </div>
    </form>

    <div class="flex flex-wrap gap-3">
        <button onclick="ekspor('excel')"
                class="flex items-center gap-2 px-5 py-2.5 bg-green-600 text-white rounded-lg text-sm font-bold hover:bg-green-700">
            <span class="material-symbols-outlined text-base">table_view</span> Ekspor Excel (.csv)
        </button>
        <button onclick="ekspor('pdf')"
                class="flex items-center gap-2 px-5 py-2.5 bg-red-600 text-white rounded-lg text-sm font-bold hover:bg-red-700">
            <span class="material-symbols-outlined text-base">picture_as_pdf</span> Ekspor PDF
        </button>
        <button onclick="window.print()"
                class="flex items-center gap-2 px-5 py-2.5 bg-gray-700 text-white rounded-lg text-sm font-bold hover:bg-gray-800">
            <span class="material-symbols-outlined text-base">print</span> Cetak Halaman
        </button>
    </div>
</div>

@endsection

@push('scripts')
<script>
function ekspor(type) {
    const form = document.getElementById('filterEkspor');
    const params = new URLSearchParams(new FormData(form));
    const url = type === 'excel'
        ? '{{ route("admin.laporan.excel") }}'
        : '{{ route("admin.laporan.pdf") }}';
    window.location.href = url + '?' + params.toString();
}
</script>
@endpush