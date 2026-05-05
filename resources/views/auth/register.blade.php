@extends('layouts.app')

@section('title', 'Daftar Akun — PPDB SMA N 1 Palembang')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-lg">

        {{-- Header --}}
        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="inline-block text-2xl font-black text-primary uppercase tracking-wider font-display mb-6">
                SMA N 1 Palembang
            </a>
            <h1 class="text-2xl font-black text-primary font-display">Buat Akun Pendaftaran</h1>
            <p class="text-gray-500 text-sm mt-2">Langkah 1 dari 4 — Registrasi Akun</p>

            {{-- Progress Bar --}}
            <div class="mt-4 w-full bg-gray-200 rounded-full h-1.5">
                <div class="bg-primary h-1.5 rounded-full" style="width: 25%"></div>
            </div>
        </div>

        {{-- Card --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">

            @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <ul class="space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="text-red-600 text-sm">• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf

                {{-- Nama Lengkap --}}
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">
                        Nama Lengkap
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required
                           placeholder="Sesuai ijazah/akta kelahiran"
                           class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary
                                  {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">
                        Email Aktif
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           placeholder="contoh@email.com"
                           class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary
                                  {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- No HP --}}
                <div>
                    <label for="no_hp" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">
                        Nomor HP / WhatsApp
                    </label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required
                           placeholder="08xxxxxxxxxx"
                           class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary
                                  {{ $errors->has('no_hp') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @error('no_hp')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Asal Sekolah --}}
                <div>
                    <label for="asal_sekolah" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">
                        Asal Sekolah (SMP/MTs)
                    </label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah') }}" required
                           placeholder="SMP Negeri 1 Palembang"
                           class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary
                                  {{ $errors->has('asal_sekolah') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @error('asal_sekolah')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               placeholder="Minimal 8 karakter"
                               class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary
                                      {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                        <button type="button" onclick="togglePassword('password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <span class="material-symbols-outlined text-xl">visibility</span>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">
                        Konfirmasi Password
                    </label>
                    <div class="relative">
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               placeholder="Ulangi password"
                               class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary border-gray-200">
                        <button type="button" onclick="togglePassword('password_confirmation')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <span class="material-symbols-outlined text-xl">visibility</span>
                        </button>
                    </div>
                </div>

                {{-- Syarat & Ketentuan --}}
                <div class="flex items-start gap-3">
                    <input type="checkbox" id="agree" name="agree" required
                           class="w-4 h-4 mt-0.5 text-primary border-gray-300 rounded">
                    <label for="agree" class="text-xs text-gray-600 leading-relaxed">
                        Saya menyetujui
                        <a href="#" class="text-primary font-bold hover:underline">Syarat & Ketentuan</a>
                        serta
                        <a href="#" class="text-primary font-bold hover:underline">Kebijakan Privasi</a>
                        PPDB SMA Negeri 1 Palembang.
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full bg-primary text-white py-3.5 rounded-lg font-bold text-sm uppercase tracking-widest
                           hover:bg-blue-900 active:scale-95 transition-all">
                    Buat Akun & Lanjutkan
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-primary font-bold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endpush

@endsection