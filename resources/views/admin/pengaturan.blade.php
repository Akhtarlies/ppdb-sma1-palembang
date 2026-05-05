@extends('layouts.admin')
@section('title', 'Pengaturan PPDB')
@section('page-title', 'Pengaturan PPDB')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white border border-gray-200 rounded-2xl p-8">
        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Tanggal Buka PPDB</label>
                    <input type="date" name="ppdb_buka" value="{{ $settings['ppdb_buka'] ?? '' }}"
                           class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Tanggal Tutup PPDB</label>
                    <input type="date" name="ppdb_tutup" value="{{ $settings['ppdb_tutup'] ?? '' }}"
                           class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Tanggal Pengumuman</label>
                    <input type="date" name="pengumuman_tanggal" value="{{ $settings['pengumuman_tanggal'] ?? '' }}"
                           class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex items-center gap-3 pt-6">
                    <input type="hidden" name="ppdb_aktif" value="0">
                    <input type="checkbox" id="ppdb_aktif" name="ppdb_aktif" value="1"
                           {{ ($settings['ppdb_aktif'] ?? '0') === '1' ? 'checked' : '' }}
                           class="w-5 h-5 text-primary border-gray-300 rounded">
                    <label for="ppdb_aktif" class="text-sm font-bold text-gray-700">PPDB Aktif (pendaftaran dibuka)</label>
                </div>
            </div>

            <hr class="border-gray-100">
            <h3 class="font-display font-black text-primary text-sm uppercase tracking-widest">Kuota per Jalur</h3>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach (['zonasi' => 'Zonasi', 'prestasi' => 'Prestasi', 'afirmasi' => 'Afirmasi', 'mutasi' => 'Mutasi'] as $key => $label)
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">{{ $label }}</label>
                    <input type="number" name="kuota_{{ $key }}" value="{{ $settings['kuota_' . $key] ?? 0 }}"
                           min="0" class="w-full border border-gray-200 rounded-lg px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
                @endforeach
            </div>

            <button type="submit"
                    class="bg-primary text-white px-8 py-3 rounded-lg text-sm font-black uppercase tracking-widest hover:bg-blue-900 transition-colors">
                Simpan Pengaturan
            </button>
        </form>
    </div>
</div>
@endsection