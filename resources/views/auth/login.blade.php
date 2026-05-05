@extends('layouts.app')

@section('title', 'Masuk — PPDB SMA N 1 Palembang')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-md">

        {{-- Header --}}
        <div class="text-center mb-10">
            <a href="{{ route('home') }}" class="inline-block text-2xl font-black text-primary uppercase tracking-wider font-display mb-6">
                SMA N 1 Palembang
            </a>
            <h1 class="text-2xl font-black text-primary font-display">Masuk ke Akun</h1>
            <p class="text-gray-500 text-sm mt-2">Portal PPDB 2024/2025</p>
        </div>

        {{-- Card --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">

            {{-- Error Global --}}
            @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="text-red-600 text-sm font-semibold">{{ $errors->first() }}</p>
            </div>
            @endif

            {{-- Success --}}
            @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <p class="text-green-600 text-sm font-semibold">{{ session('success') }}</p>
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-widest mb-2">
                        Email
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="contoh@email.com"
                        class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary
                               {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-widest">
                            Password
                        </label>
                        <a href="#" class="text-xs text-primary hover:underline">Lupa password?</a>
                    </div>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="w-full px-4 py-3 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary
                                   {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                        <button type="button" onclick="togglePassword('password')"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <span class="material-symbols-outlined text-xl">visibility</span>
                        </button>
                    </div>
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="remember" name="remember"
                           class="w-4 h-4 text-primary border-gray-300 rounded">
                    <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full bg-primary text-white py-3.5 rounded-lg font-bold text-sm uppercase tracking-widest
                           hover:bg-blue-900 active:scale-95 transition-all">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-primary font-bold hover:underline">Daftar Sekarang</a>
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