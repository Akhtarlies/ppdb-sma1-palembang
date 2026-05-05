<footer class="bg-blue-900 w-full border-t border-blue-800">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 py-16 px-8 max-w-7xl mx-auto">

        {{-- Brand --}}
        <div class="md:col-span-4">
            <div class="text-xl font-black text-white font-display mb-6 uppercase">SMA N 1 Palembang</div>
            <p class="text-blue-100/70 text-sm leading-relaxed">
                Institusi pendidikan menengah atas yang berfokus pada pembentukan karakter unggul,
                penguasaan teknologi, dan prestasi akademik berkelanjutan.
            </p>
            <div class="mt-6 flex space-x-4">
                <span class="material-symbols-outlined text-white cursor-pointer hover:text-yellow-400 transition-colors">social_leaderboard</span>
                <span class="material-symbols-outlined text-white cursor-pointer hover:text-yellow-400 transition-colors">share</span>
                <a href="mailto:info@sman1palembang.sch.id">
                    <span class="material-symbols-outlined text-white cursor-pointer hover:text-yellow-400 transition-colors">mail</span>
                </a>
            </div>
        </div>

        {{-- Sekolah --}}
        <div class="md:col-span-2">
            <h5 class="text-white font-bold text-base mb-6">Sekolah</h5>
            <ul class="space-y-4">
                <li><a href="#" class="text-blue-100/80 hover:text-white text-xs transition-colors hover:underline decoration-yellow-400 underline-offset-4">Visi & Misi</a></li>
                <li><a href="#" class="text-blue-100/80 hover:text-white text-xs transition-colors hover:underline decoration-yellow-400 underline-offset-4">Kurikulum</a></li>
                <li><a href="#" class="text-blue-100/80 hover:text-white text-xs transition-colors hover:underline decoration-yellow-400 underline-offset-4">Fasilitas</a></li>
            </ul>
        </div>

        {{-- Dukungan --}}
        <div class="md:col-span-3">
            <h5 class="text-white font-bold text-base mb-6">Dukungan</h5>
            <ul class="space-y-4">
                <li><a href="#" class="text-blue-100/80 hover:text-white text-xs transition-colors hover:underline decoration-yellow-400 underline-offset-4">Pusat Bantuan</a></li>
                <li><a href="#" class="text-blue-100/80 hover:text-white text-xs transition-colors hover:underline decoration-yellow-400 underline-offset-4">Kebijakan Privasi</a></li>
                <li class="flex items-center gap-2 text-yellow-400 font-semibold text-xs">
                    <span class="material-symbols-outlined text-sm">call</span>
                    (0711) 1234-5678
                </li>
            </ul>
        </div>

        {{-- Lokasi --}}
        <div class="md:col-span-3">
            <h5 class="text-white font-bold text-base mb-6">Lokasi</h5>
            <div class="rounded-lg overflow-hidden h-32 w-full">
                <iframe
                    src="https://maps.google.com/maps?q=SMA+Negeri+1+Palembang&output=embed"
                    width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy">
                </iframe>
            </div>
            <p class="text-blue-100/60 text-xs mt-4">Jl. Srijaya Negara, Bukit Besar, Palembang, Sumatera Selatan.</p>
        </div>
    </div>

    {{-- Bottom Bar --}}
    <div class="max-w-7xl mx-auto px-8 py-6 border-t border-blue-800/50 flex flex-col md:flex-row justify-between items-center gap-4">
        <p class="text-blue-100/80 text-xs">
            © {{ date('Y') }} SMA Negeri 1 Palembang. All Rights Reserved.
        </p>
        <div class="flex gap-6">
            <a href="#" class="text-blue-100/60 text-xs hover:text-white transition-colors">Term of Use</a>
            <a href="#" class="text-blue-100/60 text-xs hover:text-white transition-colors">Kebijakan Privasi</a>
        </div>
    </div>
</footer>