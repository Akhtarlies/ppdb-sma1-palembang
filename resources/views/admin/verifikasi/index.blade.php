@extends('layouts.admin')
@section('title', 'Verifikasi Berkas')
@section('page-title', 'Verifikasi Berkas')

@section('content')
{{-- Filter --}}
<div class="bg-white rounded-xl border border-gray-200 p-4 mb-6">
    <form method="GET" class="flex flex-wrap gap-3 items-end">
        <div>
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Status</label>
            <select name="status" class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary">
                <option value="">Semua Status</option>
                @foreach(['diajukan','diverifikasi','diterima','ditolak'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-semibold text-gray-500 mb-1 block">Cari</label>
            <input type="text" name="cari" value="{{ request('cari') }}"
                   placeholder="Nama / No. Daftar / NISN"
                   class="rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary w-56">
        </div>
        <button type="submit"
                class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-semibold hover:bg-primary/90">
            Filter
        </button>
        @if(request()->hasAny(['status','cari']))
            <a href="{{ route('admin.verifikasi') }}" class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm font-semibold hover:bg-gray-200">Reset</a>
        @endif
    </form>
</div>

{{-- Tabel --}}
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">No. Daftar</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Nama Lengkap</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Jalur</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Berkas</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Status</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Diajukan</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($pendaftarans as $p)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $p->no_pendaftaran ?? '-' }}</td>
                <td class="px-4 py-3 font-semibold text-gray-800">{{ $p->nama_lengkap }}</td>
                <td class="px-4 py-3 capitalize text-gray-600">{{ $p->jalur }}</td>
                <td class="px-4 py-3">
                    @php
                        $valid   = $p->dokumens->where('status','valid')->count();
                        $total   = $p->dokumens->count();
                        $invalid = $p->dokumens->where('status','invalid')->count();
                    @endphp
                    <span class="text-xs {{ $invalid > 0 ? 'text-red-600' : 'text-gray-600' }}">
                        {{ $valid }}/{{ $total }} valid
                        @if($invalid > 0) · <span class="text-red-500">{{ $invalid }} invalid</span> @endif
                    </span>
                </td>
                <td class="px-4 py-3">
                    @php
                        $badge = [
                            'diajukan'    => 'bg-yellow-100 text-yellow-700',
                            'diverifikasi'=> 'bg-blue-100 text-blue-700',
                            'diterima'    => 'bg-green-100 text-green-700',
                            'ditolak'     => 'bg-red-100 text-red-600',
                        ][$p->status] ?? 'bg-gray-100 text-gray-600';
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $badge }}">{{ ucfirst($p->status) }}</span>
                </td>
                <td class="px-4 py-3 text-xs text-gray-400">
                    {{ $p->diajukan_at ? $p->diajukan_at->format('d/m/Y H:i') : '-' }}
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('admin.verifikasi.show', $p) }}"
                       class="text-primary hover:underline text-xs font-semibold">Detail →</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-4 py-10 text-center text-gray-400 text-sm">Tidak ada data pendaftaran.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">
        {{ $pendaftarans->links() }}
    </div>
</div>
@endsection