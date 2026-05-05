<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin — PPDB SMA N 1 Palembang')</title>

    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;600;700;800;900&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: "#00113a",
                        "secondary-container": "#fcd400",
                    },
                    fontFamily: {
                        display: ["Public Sans", "sans-serif"],
                        body:    ["Inter", "sans-serif"],
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined { font-variation-settings: 'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }
        body { font-family: 'Inter', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside id="sidebar"
       class="w-64 bg-primary text-white flex flex-col fixed inset-y-0 left-0 z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300">

    {{-- Logo --}}
    <div class="px-6 py-6 border-b border-white/10 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="font-display font-black text-lg uppercase tracking-wider">
            SMA N 1 Palembang
        </a>
        <p class="text-blue-300 text-xs mt-1 font-semibold uppercase tracking-widest">Panel Admin PPDB</p>
    </div>

    {{-- Nav --}}
    <nav class="flex-1 px-4 py-4 space-y-0.5 min-h-0">
        @php
            $navItems = [
                ['route' => 'admin.dashboard',  'icon' => 'dashboard',  'label' => 'Dashboard'],
                ['route' => 'admin.peserta',    'icon' => 'group',      'label' => 'Data Peserta'],
                ['route' => 'admin.verifikasi', 'icon' => 'fact_check', 'label' => 'Verifikasi Berkas'],
                ['route' => 'admin.pengumuman', 'icon' => 'campaign',   'label' => 'Pengumuman'],
                ['route' => 'admin.laporan',    'icon' => 'bar_chart',  'label' => 'Laporan & Ekspor'],
                ['route' => 'admin.pengaturan', 'icon' => 'settings',   'label' => 'Pengaturan PPDB'],
            ];
        @endphp

        @foreach ($navItems as $item)
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors
                  {{ request()->routeIs($item['route']) ? 'bg-white/15 text-white' : 'text-blue-200 hover:bg-white/10 hover:text-white' }}">
            <span class="material-symbols-outlined text-xl">{{ $item['icon'] }}</span>
            {{ $item['label'] }}
        </a>
        @endforeach
    </nav>

    {{-- User Info --}}
    <div class="px-6 py-5 border-t border-white/10 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-yellow-400 rounded-full flex items-center justify-center font-black text-primary text-sm">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-xs font-bold truncate">{{ auth()->user()->name }}</p>
                <p class="text-blue-300 text-xs">Administrator</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-blue-300 hover:text-white transition-colors">
                    <span class="material-symbols-outlined text-xl">logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>

    {{-- ===== MAIN AREA ===== --}}
    <div class="flex-1 flex flex-col md:ml-64 overflow-hidden">

        {{-- Topbar --}}
        <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between">
            <button onclick="document.getElementById('sidebar').classList.toggle('-translate-x-full')"
                    class="md:hidden text-gray-500 hover:text-primary">
                <span class="material-symbols-outlined">menu</span>
            </button>
            <h1 class="font-display font-black text-primary text-lg">@yield('page-title', 'Dashboard')</h1>
            <div class="flex items-center gap-4">
                <span class="text-xs text-gray-400 font-semibold hidden sm:block">
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
        </header>

        {{-- Content --}}
        <main class="flex-1 overflow-y-auto p-6">

            {{-- Flash Messages --}}
            @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4 text-green-700 text-sm font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">check_circle</span>
                {{ session('success') }}
            </div>
            @endif
            @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 text-red-600 text-sm font-semibold flex items-center gap-2">
                <span class="material-symbols-outlined text-lg">error</span>
                {{ session('error') }}
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>