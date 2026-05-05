@extends('layouts.admin')
@section('title', 'Detail Peserta')
@section('page-title', 'Detail Peserta')

@section('content')
<div class="max-w-4xl space-y-6">

    {{-- Header --}}
    <div class="flex items-start justify-between">
        <div>
            <a href="{{ route('admin.peserta') }}" class="text-xs text-gray-400 font-bold uppercase tracking-widest hover:text-primary">← Kembali</a>
            <h2 class="font-display text-2xl font-black text-primary mt-2">{{ $pendaftaran->nama_lengkap }}</h2>
            <p class="text-gray-500 text-sm">{{ $pendaftaran->no_pendaftaran }} · {{ ucfirst($pendaftaran->jalur) }}</p>
        </div>
        @php $color = $pendaftaran->statusColor() @endphp
        <span class="px-4 py-2 rounded-full text-xs font-black uppercase
            {{ $color === 'green' ? 'bg-green-100 text-green-700' :
              ($color === 'yellow' ? 'bg-yellow-100 text-yellow-700' :
              ($color === 'blue' ? 'bg-blue-100 text-blue-700' :
              ($color === 'red' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-500'))) }}">
            {{ $pendaftaran->statusLabel() }}
        </span>
    </div>

    {{-- Data Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Data Pribadi --}}
        <div class="bg-white border border-gray-200 rounded-2xl p-6">
            <h3 class="font-display font-black text-primary text-sm uppercase tracking-widest mb-4">Data Pribadi</h3>
            <dl class="space-y-3 text-sm">
                @foreach ([
                    'NIK'           => $pendaftaran->nik,
                    'NISN'          => $pendaftaran->nisn,
                    'Jenis Kelamin' => $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                    'Tempat Lahir'  => $pendaftaran->tempat_lahir,
                    'Tanggal Lahir' => $pendaftaran->tanggal_lahir->format('d/m/Y'),
                    'Agama'         => $pendaftaran->agama,
                    'Alamat'        => $pendaftaran->alamat . ', ' . $pendaftaran->kelurahan . ', ' . $pendaftaran->kecamatan,
                ] as $label => $value)
                <div class="flex justify-between gap-4">
                    <dt class="text-gray-400 font-semibold text-xs uppercase tracking-wider shrink-0">{{ $label }}</dt>
                    <dd class="text-gray-800 font-semibold text-right">{{ $value }}</dd>
                </div>
                @endforeach
            </dl>
        </div>

        {{-- Data Akademik & Ortu --}}
        <div class="space-y-4">
            <div class="bg-white border border-gray-200 rounded-2xl p-6">
                <h3 class="font-display font-black text-primary text-sm uppercase tracking-widest mb-4">Data Akademik</h3>
                <dl class="space-y-3 text-sm">
                    @foreach ([
                        'Asal Sekolah'  => $pendaftaran->asal_sekolah,
                        'NPSN'          => $pendaftaran->npsn_sekolah ?? '-',
                        'Nilai Rata-rata'=> $pendaftaran->nilai_rata_rata ?? '-',
                        'Jalur'         => ucfirst($pendaftaran->jalur),
                    ] as $label => $value)
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-400 font-semibold text-xs uppercase tracking-wider">{{ $label }}</dt>
                        <dd class="text-gray-800 font-semibold">{{ $value }}</dd>
                    </div>
                    @endforeach
                </dl>
            </div>
            <div class="bg-white border border-gray-200 rounded-2xl p-6">
                <h3 class="font-display font-black text-primary text-sm uppercase tracking-widest mb-4">Orang Tua</h3>
                <dl class="space-y-3 text-sm">
                    @foreach ([
                        'Ayah'    => $pendaftaran->nama_ayah . ' (' . $pendaftaran->pekerjaan_ayah . ')',
                        'Ibu'     => $pendaftaran->nama_ibu . ' (' . $pendaftaran->pekerjaan_ibu . ')',
                        'No. HP'  => $pendaftaran->no_hp_ortu,
                    ] as $label => $value)
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-400 font-semibold text-xs uppercase tracking-wider">{{ $label }}</dt>
                        <dd class="text-gray-800 font-semibold">{{ $value }}</dd>
                    </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>

</div>
@endsection