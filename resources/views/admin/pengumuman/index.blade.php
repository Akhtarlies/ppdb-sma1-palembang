@extends('layouts.admin')
@section('title', 'Pengumuman')
@section('page-title', 'Pengumuman')

@section('content')
<div class="flex justify-end mb-6">
    <a href="{{ route('admin.pengumuman.create') }}"
       class="flex items-center gap-2 px-4 py-2.5 bg-secondary-container text-primary rounded-lg text-sm font-bold hover:brightness-95">
        <span class="material-symbols-outlined text-base">add</span> Tambah Pengumuman
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Judul</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Jenis</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Status</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Tanggal Publish</th>
                <th class="px-4 py-3 text-left font-semibold text-gray-500">Dibuat</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($pengumumans as $p)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-semibold text-gray-800">{{ $p->judul }}</td>
                <td class="px-4 py-3">
                    @php
                        $jenisBadge = ['info'=>'bg-blue-100 text-blue-700','penting'=>'bg-red-100 text-red-600','hasil'=>'bg-green-100 text-green-700'][$p->jenis];
                    @endphp
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $jenisBadge }}">{{ ucfirst($p->jenis) }}</span>
                </td>
                <td class="px-4 py-3">
                    <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $p->aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $p->aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3 text-xs text-gray-500">
                    {{ $p->tanggal_publish ? $p->tanggal_publish->format('d/m/Y') : '-' }}
                </td>
                <td class="px-4 py-3 text-xs text-gray-400">{{ $p->created_at->format('d/m/Y') }}</td>
                <td class="px-4 py-3 flex items-center gap-3 justify-end">
                    <a href="{{ route('admin.pengumuman.edit', $p) }}" class="text-primary text-xs font-semibold hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}"
                          onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 text-xs font-semibold hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-4 py-10 text-center text-gray-400 text-sm">Belum ada pengumuman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="px-4 py-3 border-t border-gray-100">{{ $pengumumans->links() }}</div>
</div>
@endsection