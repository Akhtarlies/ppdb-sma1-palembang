@extends('layouts.app')

@section('title', 'PPDB SMA Negeri 1 Palembang 2024/2025')

@section('content')

{{-- UBAH BAGIAN INI --}}
<section class="relative min-h-[600px] lg:min-h-[650px] flex items-center overflow-hidden bg-[#1e293b] pt-32 pb-20">
    
    {{-- Background Image dengan Dark Overlay --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero-bg.jpg') }}"
             alt="Gedung SMA Negeri 1 Palembang"
             class="w-full h-full object-cover opacity-30 mix-blend-overlay">
        {{-- Tambahan overlay biru gelap agar teks lebih terbaca --}}
        <div class="absolute inset-0 bg-[#0f172a]/70"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-8 w-full">
        {{-- Pembatas lebar agar teks tidak memanjang full layar --}}
        <div class="max-w-3xl"> 
            
            {{-- Badge --}}
            <span class="inline-block px-5 py-1.5 rounded-full bg-yellow-400 text-slate-900 text-xs font-bold mb-6 tracking-wide">
                PPDB 2024/2025
            </span>
            
            {{-- Headline --}}
            <h1 class="font-display text-4xl md:text-5xl font-bold text-white mb-6 leading-tight tracking-tight">
                Penerimaan Peserta Didik Baru 
                <span class="text-yellow-400">SMA 1</span> 
                Tahun Pelajaran 2024/2025
            </h1>
            
            {{-- Subheadline --}}
            <p class="text-base text-blue-100 mb-10 max-w-2xl leading-relaxed opacity-90">
                Wujudkan Masa Depan Gemilang Bersama Institusi Pendidikan Terdepan
                yang Berkomitmen pada Integritas dan Keunggulan Akademik.
            </p>
            
            {{-- Buttons --}}
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('register') }}"
                   class="bg-yellow-400 text-slate-900 px-8 py-3 rounded text-sm font-bold hover:bg-yellow-500 transition-all shadow-lg">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}"
                   class="bg-white/10 backdrop-blur-md border border-white/20 text-white px-8 py-3 rounded text-sm font-bold hover:bg-white/20 transition-all">
                    Masuk
                </a>
            </div>
            
        </div>
    </div>
</section>

{{-- ===== KEUNGGULAN ===== --}}
<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <h2 class="font-display text-4xl font-black text-primary mb-4">Mengapa Memilih Kami?</h2>
            <div class="h-1.5 w-24 bg-yellow-400 mx-auto"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach ([
                ['icon' => 'verified', 'title' => 'Akreditasi A', 'desc' => 'Standardisasi pendidikan nasional tertinggi yang menjamin kualitas kurikulum dan proses belajar mengajar.'],
                ['icon' => 'domain', 'title' => 'Fasilitas Modern', 'desc' => 'Laboratorium tercanggih, perpustakaan digital, dan ruang kelas interaktif berbasis teknologi masa kini.'],
                ['icon' => 'trophy', 'title' => 'Prestasi Nasional', 'desc' => 'Rekam jejak konsisten dalam kompetisi sains, olahraga, dan seni di tingkat regional maupun nasional.'],
            ] as $item)
            <div class="p-8 bg-white border border-gray-200 hover:border-primary transition-colors group rounded-lg">
                <div class="w-16 h-16 bg-gray-100 flex items-center justify-center rounded-lg mb-6 group-hover:bg-primary transition-colors">
                    <span class="material-symbols-outlined text-primary group-hover:text-white text-4xl">{{ $item['icon'] }}</span>
                </div>
                <h3 class="font-display text-xl font-bold text-primary mb-4">{{ $item['title'] }}</h3>
                <p class="text-gray-600 text-sm leading-relaxed">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== ALUR PENDAFTARAN ===== --}}
<section class="py-24 bg-gray-50">
    <div class="max-w-7xl mx-auto px-8">
        <div class="text-center mb-16">
            <h2 class="font-display text-4xl font-black text-primary mb-4">Alur Pendaftaran</h2>
            <p class="text-gray-500 text-lg">Langkah mudah untuk bergabung menjadi bagian dari SMA N 1 Palembang</p>
        </div>
        <div class="relative">
            {{-- Connector Line (Desktop) --}}
            <div class="hidden lg:block absolute top-10 left-0 w-full h-0.5 bg-gray-200 z-0"></div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 relative z-10">
                @foreach ([
                    ['step' => '1', 'title' => 'Registrasi Akun', 'desc' => 'Lengkapi data diri dasar untuk mendapatkan akun akses portal pendaftaran.'],
                    ['step' => '2', 'title' => 'Unggah Dokumen', 'desc' => 'Siapkan dan unggah berkas administrasi digital sesuai persyaratan resmi.'],
                    ['step' => '3', 'title' => 'Verifikasi Data', 'desc' => 'Tim panitia akan memvalidasi keaslian dan kelengkapan dokumen pendaftaran.'],
                    ['step' => '4', 'title' => 'Pengumuman', 'desc' => 'Hasil seleksi dapat dilihat melalui dashboard pendaftaran masing-masing calon siswa.'],
                ] as $s)
                <div class="bg-white p-6 border border-gray-200 rounded-lg text-center shadow-sm">
                    <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center mx-auto mb-6 font-bold text-lg">
                        {{ $s['step'] }}
                    </div>
                    <h4 class="font-display font-bold text-primary text-lg mb-2">{{ $s['title'] }}</h4>
                    <p class="text-gray-500 text-xs leading-relaxed">{{ $s['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ===== STATISTIK ===== --}}
<section class="py-24 bg-primary text-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-8 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @foreach ([
                ['angka' => '85+', 'label' => 'Guru Profesional'],
                ['angka' => '12', 'label' => 'Laboratorium'],
                ['angka' => '24+', 'label' => 'Ekstrakurikuler'],
                ['angka' => '15K+', 'label' => 'Alumni Sukses'],
            ] as $stat)
            <div class="space-y-2">
                <div class="text-5xl font-black text-yellow-400 font-display">{{ $stat['angka'] }}</div>
                <div class="text-xs font-bold uppercase tracking-widest text-blue-200">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
    {{-- Decorative --}}
    <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-yellow-400/10 rounded-full blur-3xl"></div>
    <div class="absolute -top-20 -right-20 w-80 h-80 bg-blue-500/10 rounded-full blur-3xl"></div>
</section>

{{-- ===== CTA FINAL ===== --}}
<section class="py-24 bg-white">
    <div class="max-w-5xl mx-auto px-8">
        <div class="bg-gray-100 rounded-2xl overflow-hidden flex flex-col md:flex-row items-stretch">
            <div class="w-full md:w-1/2 p-12">
                <h2 class="font-display text-3xl font-black text-primary mb-4">Siap untuk Berprestasi?</h2>
                <p class="text-gray-500 text-sm mb-8 leading-relaxed">
                    Jangan lewatkan kesempatan untuk bergabung dengan komunitas akademik terbaik.
                    Pendaftaran dibuka hingga <strong class="text-primary">30 Juli 2024</strong>.
                </p>
                <a href="{{ route('register') }}"
                   class="inline-block bg-primary text-white px-8 py-3.5 rounded-lg font-bold text-lg active:scale-95 transition-transform">
                    Daftar Sekarang
                </a>
            </div>
            <div class="w-full md:w-1/2 h-72 md:h-auto relative min-h-[320px]">
                <img src="{{ asset('images/students.jpg') }}"
                     alt="Siswa SMA N 1 Palembang"
                     class="absolute inset-0 w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>

@endsection