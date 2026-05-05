<nav class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">
    <div class="flex justify-between items-center h-20 px-8 max-w-7xl mx-auto w-full">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="text-2xl font-black text-blue-900 uppercase tracking-wider font-display">
            SMA N 1 Palembang
        </a>

        {{-- Nav Links (Desktop) --}}
        <div class="hidden md:flex items-center space-x-8">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'text-blue-900 font-bold border-b-2 border-blue-900' : 'text-slate-600 hover:text-blue-800' }} pb-1 text-sm font-semibold tracking-widest uppercase transition-colors">
                Home
            </a>
            <a href="{{ route('informasi') }}"
               class="{{ request()->routeIs('informasi') ? 'text-blue-900 font-bold border-b-2 border-blue-900' : 'text-slate-600 hover:text-blue-800' }} pb-1 text-sm font-semibold tracking-widest uppercase transition-colors">
                Informasi
            </a>
        </div>

        {{-- CTA Button --}}
        <div class="flex items-center gap-4">
            @auth
                <a href="{{ route('dashboard') }}"
                   class="text-sm font-semibold text-blue-900 hover:underline">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="text-sm font-semibold text-slate-600 hover:text-blue-900 transition-colors">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="bg-primary text-white px-6 py-2.5 rounded-lg text-sm font-bold tracking-wide active:scale-95 transition-transform">
                    Daftar Sekarang
                </a>
            @endauth

            {{-- Mobile Menu Button --}}
            <button class="md:hidden" onclick="toggleMenu()">
                <span class="material-symbols-outlined text-blue-900">menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div id="mobile-menu" class="hidden md:hidden bg-white border-t border-gray-100 px-8 py-4 space-y-4">
        <a href="{{ route('home') }}" class="block text-sm font-semibold text-slate-700 uppercase tracking-widest">Home</a>
        <a href="{{ route('informasi') }}" class="block text-sm font-semibold text-slate-700 uppercase tracking-widest">Informasi</a>
        <a href="{{ route('alur-pendaftaran') }}" class="block text-sm font-semibold text-slate-700 uppercase tracking-widest">Alur Pendaftaran</a>
        <a href="{{ route('kontak') }}" class="block text-sm font-semibold text-slate-700 uppercase tracking-widest">Kontak</a>
        <a href="{{ route('register') }}" class="inline-block bg-primary text-white px-6 py-2.5 rounded-lg text-sm font-bold">Daftar Sekarang</a>
    </div>
</nav>

<script>
    function toggleMenu() {
        const menu = document.getElementById('mobile-menu');
        menu.classList.toggle('hidden');
    }
</script>