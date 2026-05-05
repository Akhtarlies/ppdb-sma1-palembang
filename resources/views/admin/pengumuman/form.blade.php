@extends('layouts.admin')
@section('title', $pengumuman ? 'Edit Pengumuman' : 'Tambah Pengumuman')
@section('page-title', $pengumuman ? 'Edit Pengumuman' : 'Tambah Pengumuman')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl border border-gray-200 p-6">
        <form method="POST"
              action="{{ $pengumuman ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}">
            @csrf
            @if($pengumuman) @method('PATCH') @endif

            <div class="space-y-5">
                <div>
                    <label class="text-sm font-semibold text-gray-700 mb-1 block">Judul <span class="text-red-500">*</span></label>
                    <input type="text" name="judul" value="{{ old('judul', $pengumuman?->judul) }}"
                           class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary focus:border-primary"
                           placeholder="Judul pengumuman...">
                    @error('judul')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-semibold text-gray-700 mb-1 block">Jenis <span class="text-red-500">*</span></label>
                        <select name="jenis" class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary">
                            @foreach(['info'=>'Info','penting'=>'Penting','hasil'=>'Hasil'] as $val => $label)
                                <option value="{{ $val }}" {{ old('jenis', $pengumuman?->jenis) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-sm font-semibold text-gray-700 mb-1 block">Tanggal Publish</label>
                        <input type="date" name="tanggal_publish"
                               value="{{ old('tanggal_publish', $pengumuman?->tanggal_publish?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary">
                    </div>
                </div>

                <div>
                    <label class="text-sm font-semibold text-gray-700 mb-1 block">Isi <span class="text-red-500">*</span></label>
                    <textarea name="isi" rows="8"
                              class="w-full rounded-lg border-gray-300 text-sm focus:ring-primary"
                              placeholder="Isi pengumuman...">{{ old('isi', $pengumuman?->isi) }}</textarea>
                    @error('isi')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="aktif" id="aktif" value="1"
                           {{ old('aktif', $pengumuman?->aktif ?? true) ? 'checked' : '' }}
                           class="rounded border-gray-300 text-primary focus:ring-primary">
                    <label for="aktif" class="text-sm font-semibold text-gray-700">Aktifkan pengumuman</label>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit"
                            class="px-6 py-2.5 bg-primary text-white rounded-lg text-sm font-bold hover:bg-primary/90">
                        {{ $pengumuman ? 'Perbarui' : 'Simpan' }}
                    </button>
                    <a href="{{ route('admin.pengumuman') }}"
                       class="px-6 py-2.5 bg-gray-100 text-gray-600 rounded-lg text-sm font-semibold hover:bg-gray-200">
                        Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection