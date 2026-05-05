@extends('layouts.app')
@section('title', 'Detail Pendaftaran')

@section('content')
<div class="min-h-screen py-10 px-4" style="background:#f5f5f3;">
<div class="max-w-3xl mx-auto space-y-4">

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-widest transition-colors hover:opacity-70"
               style="color:#185fa5; letter-spacing:0.1em;">
                <span class="material-symbols-outlined" style="font-size:13px;">arrow_back</span>
                Dashboard
            </a>
            <h1 class="font-display text-2xl font-black mt-2" style="color:#1a1a1a;">Detail Pendaftaran</h1>
        </div>

        {{-- Status Badge --}}
        @php
            $sc = match($pendaftaran->statusColor()) {
                'green'  => ['bg' => '#eaf3de', 'color' => '#085041', 'border' => '#c0dd97'],
                'yellow' => ['bg' => '#faeeda', 'color' => '#412402', 'border' => '#fac775'],
                'blue'   => ['bg' => '#e6f1fb', 'color' => '#042c53', 'border' => '#b5d4f4'],
                'red'    => ['bg' => '#fcebeb', 'color' => '#501313', 'border' => '#f7c1c1'],
                default  => ['bg' => '#f1efe8', 'color' => '#2c2c2a', 'border' => '#d3d1c7'],
            };
        @endphp
        <span class="mt-1 px-3 py-1.5 rounded-full text-xs font-black uppercase tracking-wide"
              style="background:{{ $sc['bg'] }}; color:{{ $sc['color'] }}; border:0.5px solid {{ $sc['border'] }};">
            {{ $pendaftaran->statusLabel() }}
        </span>
    </div>

    {{-- Alert --}}
    @if (session('success'))
    <div class="flex items-center gap-3 rounded-xl px-5 py-3.5 text-sm font-semibold"
         style="background:#eaf3de; border:0.5px solid #c0dd97; color:#27500a;">
        <span class="material-symbols-outlined" style="font-size:16px; color:#3b6d11;">check_circle</span>
        {{ session('success') }}
    </div>
    @endif

    {{-- ===== BANNER UNDUH — tampil di semua status kecuali draft ===== --}}
    @if ($pendaftaran->status !== 'draft')
    @php
        $bannerConfig = match($pendaftaran->status) {
            'diajukan'     => ['bg' => '#faeeda', 'border' => '#fac775', 'iconBg' => '#ba7517', 'color' => '#412402', 'sub' => '#633806', 'title' => 'Menunggu Verifikasi Panitia',       'desc' => 'Pendaftaran Anda telah berhasil diajukan dan sedang menunggu verifikasi dari panitia PPDB.',        'btnBg' => '#ba7517', 'btnColor' => '#faeeda'],
            'diverifikasi' => ['bg' => '#e6f1fb', 'border' => '#b5d4f4', 'iconBg' => '#185fa5', 'color' => '#042c53', 'sub' => '#0c447c', 'title' => 'Berkas Sedang Diverifikasi',        'desc' => 'Panitia sedang memeriksa kelengkapan dan keaslian dokumen yang Anda unggah. Harap menunggu.',        'btnBg' => '#185fa5', 'btnColor' => '#e6f1fb'],
            'diterima'     => ['bg' => '#eaf3de', 'border' => '#c0dd97', 'iconBg' => '#1d9e75', 'color' => '#085041', 'sub' => '#0f6e56', 'title' => 'Selamat! Anda Diterima',           'desc' => 'Anda resmi diterima sebagai peserta didik baru SMA N 1 Palembang Tahun Pelajaran 2024/2025.',       'btnBg' => '#085041', 'btnColor' => '#eaf3de'],
            'ditolak'      => ['bg' => '#fcebeb', 'border' => '#f7c1c1', 'iconBg' => '#a32d2d', 'color' => '#501313', 'sub' => '#791f1f', 'title' => 'Maaf, Pendaftaran Tidak Diterima', 'desc' => $pendaftaran->catatan_admin ?? 'Terima kasih atas partisipasi Anda dalam PPDB SMA N 1 Palembang 2024/2025.', 'btnBg' => '#a32d2d', 'btnColor' => '#fcebeb'],
            default        => null,
        };
        $bannerIcon = match($pendaftaran->status) {
            'diajukan'     => 'pending',
            'diverifikasi' => 'fact_check',
            'diterima'     => 'check_circle',
            'ditolak'      => 'cancel',
            default        => 'info',
        };
    @endphp
    @if ($bannerConfig)
    <div class="rounded-2xl p-5" style="background:{{ $bannerConfig['bg'] }}; border:0.5px solid {{ $bannerConfig['border'] }};">
        <div class="flex flex-col sm:flex-row items-start gap-4">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0"
                 style="background:{{ $bannerConfig['iconBg'] }};">
                <span class="material-symbols-outlined text-white" style="font-size:20px;">{{ $bannerIcon }}</span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="font-black text-sm" style="color:{{ $bannerConfig['color'] }};">{{ $bannerConfig['title'] }}</p>
                <p class="text-xs mt-1" style="color:{{ $bannerConfig['sub'] }}; line-height:1.6;">{{ $bannerConfig['desc'] }}</p>
            </div>
            {{-- Tombol Unduh — semua status kecuali ditolak tetap bisa unduh --}}
            <a href="{{ route('pendaftaran.cetak', $pendaftaran->id) }}"
               class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-black uppercase tracking-wide transition-all hover:opacity-90"
               style="background:{{ $bannerConfig['btnBg'] }}; color:{{ $bannerConfig['btnColor'] }};">
                <span class="material-symbols-outlined" style="font-size:14px;">download</span>
                {{ $pendaftaran->status === 'diterima' ? 'Surat Penerimaan' : 'Unduh Bukti' }}
            </a>
        </div>
    </div>
    @endif
    @endif

    {{-- ===== INFO RINGKAS ===== --}}
    <div class="rounded-2xl overflow-hidden" style="background:#fff; border:0.5px solid #e5e5e5;">
        <div class="px-5 py-4 flex items-center gap-2" style="border-bottom:0.5px solid #f0f0f0;">
            <span class="material-symbols-outlined" style="font-size:16px; color:#185fa5;">person</span>
            <h2 class="text-xs font-black uppercase tracking-widest" style="color:#185fa5; letter-spacing:0.1em;">Informasi Pendaftar</h2>
        </div>
        <div class="p-5 grid grid-cols-2 md:grid-cols-3 gap-x-5 gap-y-4">
            @foreach ([
                'No. Pendaftaran' => $pendaftaran->no_pendaftaran,
                'Nama Lengkap'    => $pendaftaran->nama_lengkap,
                'Jalur'           => ucfirst($pendaftaran->jalur),
                'NIK'             => $pendaftaran->nik,
                'NISN'            => $pendaftaran->nisn,
                'Asal Sekolah'    => $pendaftaran->asal_sekolah,
            ] as $label => $value)
            <div>
                <p class="text-xs font-bold uppercase tracking-widest mb-1" style="color:#aaa; letter-spacing:0.08em; font-size:10px;">{{ $label }}</p>
                <p class="font-semibold text-sm {{ $label === 'No. Pendaftaran' ? 'font-mono font-black' : '' }}"
                   style="color:{{ $label === 'No. Pendaftaran' ? '#185fa5' : '#1a1a1a' }};">
                    {{ $value }}
                </p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ===== UNGGAH DOKUMEN (hanya saat draft) ===== --}}
    @if ($pendaftaran->status === 'draft')
    <div class="rounded-2xl overflow-hidden" style="background:#fff; border:0.5px solid #e5e5e5;">
        <div class="px-5 py-4 flex items-center gap-2" style="border-bottom:0.5px solid #f0f0f0;">
            <span class="material-symbols-outlined" style="font-size:16px; color:#185fa5;">folder_open</span>
            <h2 class="text-xs font-black uppercase tracking-widest" style="color:#185fa5; letter-spacing:0.1em;">Unggah Dokumen</h2>
        </div>
        <div class="p-5 space-y-2.5">
            @foreach (\App\Models\Dokumen::$labelJenis as $jenis => $label)
            @php
                $dok   = $pendaftaran->dokumens->firstWhere('jenis', $jenis);
                $wajib = in_array($jenis, ['foto','ijazah','skhun','kartu_keluarga','akta_kelahiran']);
            @endphp
            <div class="flex items-center justify-between p-3.5 rounded-xl transition-all"
                 style="border:0.5px solid {{ $dok ? '#c0dd97' : '#ebebeb' }}; background:{{ $dok ? '#f6fbf0' : '#fafafa' }};">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0"
                         style="background:{{ $dok ? '#eaf3de' : '#f0f0f0' }};">
                        <span class="material-symbols-outlined" style="font-size:16px; color:{{ $dok ? '#1d9e75' : '#aaa' }};">
                            {{ $dok ? 'check_circle' : 'upload_file' }}
                        </span>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold" style="color:#1a1a1a;">
                            {{ $label }}
                            @if ($wajib) <span style="color:#e24b4a;">*</span> @endif
                        </p>
                        @if ($dok)
                            <p class="text-xs mt-0.5 truncate max-w-xs" style="color:#3b6d11;">{{ $dok->file_name }}</p>
                        @else
                            <p class="text-xs mt-0.5" style="color:#bbb;">Belum diunggah · JPG/PNG/PDF maks. 2MB</p>
                        @endif
                    </div>
                </div>
                <form method="POST" action="{{ route('pendaftaran.dokumen', $pendaftaran->id) }}"
                      enctype="multipart/form-data" class="flex-shrink-0 ml-3">
                    @csrf
                    <input type="hidden" name="jenis" value="{{ $jenis }}">
                    <label class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors"
                           style="background:{{ $dok ? '#f0f0f0' : '#00113a' }}; color:{{ $dok ? '#666' : '#fff' }};">
                        <span class="material-symbols-outlined" style="font-size:13px;">{{ $dok ? 'refresh' : 'upload' }}</span>
                        {{ $dok ? 'Ganti' : 'Unggah' }}
                        <input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf"
                               onchange="this.form.submit()" class="sr-only">
                    </label>
                </form>
            </div>
            @endforeach
        </div>
        <p class="px-5 pb-4 text-xs" style="color:#bbb;"><span style="color:#e24b4a;">*</span> Dokumen wajib harus diunggah sebelum mengajukan</p>
    </div>

    {{-- ===== TOMBOL AJUKAN ===== --}}
    @php
        $wajibJenis   = ['foto','ijazah','skhun','kartu_keluarga','akta_kelahiran'];
        $sudahLengkap = collect($wajibJenis)->every(fn($j) => $pendaftaran->dokumens->contains('jenis', $j));
    @endphp
    <div class="rounded-2xl p-5" style="background:#fff; border:0.5px solid #e5e5e5;">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <p class="font-bold text-sm" style="color:#1a1a1a;">Siap untuk mengajukan?</p>
                @if ($sudahLengkap)
                    <p class="text-xs mt-0.5" style="color:#3b6d11;">Semua dokumen wajib telah diunggah.</p>
                @else
                    <p class="text-xs mt-0.5" style="color:#e24b4a;">Lengkapi seluruh dokumen wajib terlebih dahulu.</p>
                @endif
            </div>

            <button type="button"
                {{ !$sudahLengkap ? 'disabled' : '' }}
                @if($sudahLengkap) onclick="document.getElementById('modalAjukan').classList.remove('hidden')" @endif
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-black uppercase tracking-wide transition-all"
                style="background:{{ $sudahLengkap ? '#00113a' : '#e5e5e5' }}; color:{{ $sudahLengkap ? '#fff' : '#aaa' }}; cursor:{{ $sudahLengkap ? 'pointer' : 'not-allowed' }};">
                <span class="material-symbols-outlined" style="font-size:16px;">send</span>
                Ajukan Pendaftaran
            </button>
        </div>
    </div>

    {{-- ===== MODAL KONFIRMASI ===== --}}
    <div id="modalAjukan" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
         style="background:rgba(0,0,0,0.5);">
        <div class="relative w-full max-w-sm rounded-2xl p-6" style="background:#fff;">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4" style="background:#e6f1fb;">
                <span class="material-symbols-outlined" style="font-size:24px; color:#185fa5;">send</span>
            </div>
            <h3 class="text-base font-black text-center mb-1.5" style="color:#1a1a1a;">Ajukan Pendaftaran?</h3>
            <p class="text-xs text-center mb-5" style="color:#888; line-height:1.6;">
                Pastikan semua data sudah benar.<br>
                <span class="font-semibold" style="color:#555;">Data tidak dapat diubah setelah diajukan.</span>
            </p>
            <div class="flex gap-2.5">
                <button type="button"
                    onclick="document.getElementById('modalAjukan').classList.add('hidden')"
                    class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all"
                    style="border:0.5px solid #e5e5e5; color:#666; background:transparent;">
                    Batal
                </button>
                <form action="{{ route('pendaftaran.ajukan', $pendaftaran->id) }}" method="POST" class="flex-1">
                    @csrf
                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-black uppercase tracking-wide transition-all"
                        style="background:#00113a; color:#fff;">
                        <span class="material-symbols-outlined" style="font-size:15px;">check</span>
                        Ya, Ajukan
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== DAFTAR DOKUMEN (sudah diajukan — read only) ===== --}}
    @else
    <div class="rounded-2xl overflow-hidden" style="background:#fff; border:0.5px solid #e5e5e5;">
        <div class="px-5 py-4 flex items-center gap-2" style="border-bottom:0.5px solid #f0f0f0;">
            <span class="material-symbols-outlined" style="font-size:16px; color:#185fa5;">folder</span>
            <h2 class="text-xs font-black uppercase tracking-widest" style="color:#185fa5; letter-spacing:0.1em;">Dokumen yang Diunggah</h2>
        </div>
        <div class="p-5 space-y-2">
            @foreach (\App\Models\Dokumen::$labelJenis as $jenis => $label)
            @php
                $dok   = $pendaftaran->dokumens->firstWhere('jenis', $jenis);
                $wajib = in_array($jenis, ['foto','ijazah','skhun','kartu_keluarga','akta_kelahiran']);
            @endphp
            <div class="flex items-center justify-between py-2.5 px-1"
                 style="border-bottom:0.5px solid #f5f5f5;">
                <div class="flex items-center gap-3">
                    @if ($dok)
                        @php
                            $dokColor = match($dok->status) {
                                'valid'   => '#1d9e75',
                                'invalid' => '#e24b4a',
                                default   => '#ba7517',
                            };
                            $dokIcon = match($dok->status) {
                                'valid'   => 'check_circle',
                                'invalid' => 'cancel',
                                default   => 'pending',
                            };
                        @endphp
                        <span class="material-symbols-outlined" style="font-size:18px; color:{{ $dokColor }};">{{ $dokIcon }}</span>
                    @else
                        <span class="material-symbols-outlined" style="font-size:18px; color:#ddd;">radio_button_unchecked</span>
                    @endif
                    <div>
                        <p class="text-xs font-bold" style="color:#1a1a1a;">
                            {{ $label }} @if($wajib) <span style="color:#e24b4a;">*</span> @endif
                        </p>
                        @if ($dok)
                        <p class="text-xs mt-0.5" style="color:{{ $dokColor }};">
                            {{ match($dok->status) { 'valid' => 'Valid', 'invalid' => 'Tidak Valid', default => 'Menunggu Verifikasi' } }}
                            @if ($dok->catatan) · {{ $dok->catatan }} @endif
                        </p>
                        @else
                        <p class="text-xs mt-0.5" style="color:#ddd;">Tidak diunggah</p>
                        @endif
                    </div>
                </div>
                @if ($dok)
                <a href="{{ Storage::url($dok->file_path) }}" target="_blank"
                   class="text-xs font-bold hover:underline flex-shrink-0"
                   style="color:#185fa5;">Lihat</a>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>
</div>
@endsection