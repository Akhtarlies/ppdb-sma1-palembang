@extends('layouts.admin')
@section('title', 'Data Peserta')
@section('page-title', 'Data Peserta')

@section('content')

{{-- Filter & Search --}}
<div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
    <form method="GET" action="{{ route('admin.peserta') }}" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama / No. Pendaftaran / NISN"
                   class="border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary w-64">
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Status</label>
            <select name="status" class="border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua</option>
                @foreach (['draft' => 'Draft', 'diajukan' => 'Diajukan', 'diverifikasi' => 'Diverifikasi', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $val => $label)
                <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1">Jalur</label>
            <select name="jalur" class="border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                <option value="">Semua</option>
                @foreach (['zonasi', 'prestasi', 'afirmasi', 'mutasi'] as $j)
                <option value="{{ $j }}" {{ request('jalur') === $j ? 'selected' : '' }}>{{ ucfirst($j) }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit"
                class="bg-primary text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-blue-900 transition-colors">
            Filter
        </button>
        <a href="{{ route('admin.peserta') }}" class="px-5 py-2.5 border border-gray-200 rounded-lg text-sm font-bold text-gray-600 hover:bg-gray-50 transition-colors">
            Reset
        </a>
        <a href="{{ route('admin.laporan.ekspor', request()->query()) }}"
           class="ml-auto flex items-center gap-2 bg-green-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-green-700 transition-colors">
            <span class="material-symbols-outlined text-base">download</span> Ekspor CSV
        </a>
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="bg-gray-50 border-b border-gray-200">
                <th class="text-left px-5 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">No. Pendaftaran</th>
                <th class="text-left px-5 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">Nama</th>
                <th class="text-left px-5 py-4 text-xs font-black text-gray-500 uppercase tracking-widest hidden md:table-cell">Jalur</th>
                <th class="text-left px-5 py-4 text-xs font-black text-gray-500 uppercase tracking-widest hidden lg:table-cell">Asal Sekolah</th>
                <th class="text-left px-5 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">Status</th>
                <th class="text-right px-5 py-4 text-xs font-black text-gray-500 uppercase tracking-widest">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($peserta as $p)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-4 font-mono text-xs text-gray-600 font-bold">{{ $p->no_pendaftaran }}</td>
                <td class="px-5 py-4">
                    <p class="font-bold text-gray-800">{{ $p->nama_lengkap }}</p>
                    <p class="text-xs text-gray-400">NISN: {{ $p->nisn }}</p>
                </td>
                <td class="px-5 py-4 hidden md:table-cell">
                    <span class="px-2.5 py-1 bg-blue-50 text-blue-700 text-xs font-bold rounded-full capitalize">
                        {{ $p->jalur }}
                    </span>
                </td>
                <td class="px-5 py-4 text-xs text-gray-500 hidden lg:table-cell max-w-[180px] truncate">
                    {{ $p->asal_sekolah }}
                </td>
                <td class="px-5 py-4">
                    @php $color = $p->statusColor() @endphp
                    <span class="px-2.5 py-1 rounded-full text-xs font-black
                        {{ $color === 'green' ? 'bg-green-100 text-green-700' :
                          ($color === 'yellow' ? 'bg-yellow-100 text-yellow-700' :
                          ($color === 'blue' ? 'bg-blue-100 text-blue-700' :
                          ($color === 'red' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500'))) }}">
                        {{ $p->statusLabel() }}
                    </span>
                </td>
                <td class="px-5 py-4 text-right">
                    <a href="{{ route('admin.peserta.show', $p->id) }}"
                       class="text-xs font-bold text-primary hover:underline">
                        Detail →
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400 text-sm">
                    Tidak ada data pendaftar.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    @if ($peserta->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $peserta->links() }}
    </div>
    @endif
</div>

@endsection