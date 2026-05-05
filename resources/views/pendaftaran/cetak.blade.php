<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran {{ $pendaftaran->no_pendaftaran }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1a1a2e;
            background: #fff;
        }

        /* ===== HEADER ===== */
        .header {
            background: #00113a;
            color: white;
            padding: 20px 30px;
            display: flex; /* DomPDF tidak support flexbox sepenuhnya, gunakan tabel */
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td { vertical-align: middle; }

        .logo-box {
            width: 60px;
            height: 60px;
            background: #fcd400;
            border-radius: 50%;
            text-align: center;
            line-height: 60px;
            font-size: 22px;
            font-weight: 900;
            color: #00113a;
        }

        .header-title {
            padding-left: 15px;
        }

        .header-title h1 {
            font-size: 16px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .header-title p {
            font-size: 10px;
            color: #b3c5ff;
            margin-top: 3px;
        }

        .header-right {
            text-align: right;
        }

        .header-right .badge {
            background: #fcd400;
            color: #00113a;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ===== NOMOR PENDAFTARAN ===== */
        .nomor-box {
            background: #f0f4ff;
            border-left: 5px solid #00113a;
            padding: 14px 20px;
            margin: 20px 30px;
        }

        .nomor-box .label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7280;
        }

        .nomor-box .nomor {
            font-size: 22px;
            font-weight: 900;
            color: #00113a;
            letter-spacing: 2px;
            margin-top: 4px;
        }

        .nomor-box .meta {
            font-size: 10px;
            color: #6b7280;
            margin-top: 4px;
        }

        /* ===== STATUS BADGE ===== */
        .status-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .status-diajukan     { background: #fef9c3; color: #854d0e; }
        .status-diverifikasi { background: #dbeafe; color: #1e40af; }
        .status-diterima     { background: #dcfce7; color: #166534; }
        .status-ditolak      { background: #fee2e2; color: #991b1b; }

        /* ===== SEKSI DATA ===== */
        .content { padding: 0 30px; }

        .section-title {
            font-size: 9px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #00113a;
            border-bottom: 2px solid #fcd400;
            padding-bottom: 6px;
            margin-bottom: 12px;
            margin-top: 18px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table tr td {
            padding: 5px 0;
            vertical-align: top;
            border-bottom: 1px solid #f3f4f6;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table .key {
            width: 35%;
            color: #6b7280;
            font-size: 10px;
            font-weight: 600;
        }

        .data-table .sep {
            width: 5%;
            color: #d1d5db;
        }

        .data-table .val {
            font-weight: 700;
            font-size: 10px;
            color: #1f2937;
        }

        /* ===== DOKUMEN ===== */
        .dokumen-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .dokumen-grid td {
            padding: 5px 8px;
            font-size: 10px;
            border: 1px solid #e5e7eb;
        }

        .dokumen-grid th {
            background: #f9fafb;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            padding: 6px 8px;
            text-align: left;
            border: 1px solid #e5e7eb;
        }

        .dok-valid   { color: #16a34a; font-weight: 700; }
        .dok-invalid { color: #dc2626; font-weight: 700; }
        .dok-pending { color: #d97706; font-weight: 700; }

        /* ===== FOOTER ===== */
        .footer {
            margin: 24px 30px 0;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-table td { vertical-align: top; }

        .ttd-box {
            border: 1px dashed #d1d5db;
            padding: 10px 16px;
            text-align: center;
            width: 160px;
        }

        .ttd-space { height: 50px; }

        .ttd-name {
            font-weight: 900;
            font-size: 10px;
            border-top: 1px solid #374151;
            padding-top: 4px;
            margin-top: 4px;
        }

        .watermark {
            font-size: 9px;
            color: #9ca3af;
            margin-top: 10px;
        }

        .page-break { page-break-after: always; }
    </style>
</head>
<body>

    {{-- ===== HEADER ===== --}}
    <div style="background:#00113a; padding: 20px 30px;">
        <table class="header-table">
            <tr>
                <td style="width:70px;">
                    <div class="logo-box">S1</div>
                </td>
                <td>
                    <div class="header-title">
                        <h1 style="font-size:16px; font-weight:900; color:white; text-transform:uppercase; letter-spacing:1px;">
                            SMA Negeri 1 Palembang
                        </h1>
                        <p style="font-size:10px; color:#b3c5ff; margin-top:4px;">
                            Jl. Srijaya Negara, Bukit Besar, Palembang, Sumatera Selatan
                        </p>
                        <p style="font-size:10px; color:#b3c5ff;">
                            Telp: (0711) 1234-5678 · sman1palembang.sch.id
                        </p>
                    </div>
                </td>
                <td style="text-align:right; vertical-align:middle;">
                    <div style="font-size:9px; color:#fcd400; font-weight:900; letter-spacing:1px; text-transform:uppercase;">
                        Bukti Pendaftaran
                    </div>
                    <div style="font-size:9px; color:#b3c5ff; margin-top:4px;">PPDB 2024/2025</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ===== NOMOR PENDAFTARAN ===== --}}
    <div style="background:#f0f4ff; border-left:5px solid #00113a; padding:14px 20px; margin:20px 30px;">
        <table style="width:100%;">
            <tr>
                <td>
                    <div style="font-size:9px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#6b7280;">
                        Nomor Pendaftaran
                    </div>
                    <div style="font-size:22px; font-weight:900; color:#00113a; letter-spacing:2px; margin-top:4px;">
                        {{ $pendaftaran->no_pendaftaran }}
                    </div>
                    <div style="font-size:10px; color:#6b7280; margin-top:4px;">
                        Tanggal Daftar: {{ $pendaftaran->created_at->format('d F Y, H:i') }} WIB
                        @if ($pendaftaran->diajukan_at)
                        · Diajukan: {{ $pendaftaran->diajukan_at->format('d F Y, H:i') }} WIB
                        @endif
                    </div>
                </td>
                <td style="text-align:right; vertical-align:middle;">
                    @php
                        $statusClass = match($pendaftaran->status) {
                            'diajukan'     => 'status-diajukan',
                            'diverifikasi' => 'status-diverifikasi',
                            'diterima'     => 'status-diterima',
                            'ditolak'      => 'status-ditolak',
                            default        => '',
                        };
                        $statusBg = match($pendaftaran->status) {
                            'diajukan'     => '#fef9c3',
                            'diverifikasi' => '#dbeafe',
                            'diterima'     => '#dcfce7',
                            'ditolak'      => '#fee2e2',
                            default        => '#f3f4f6',
                        };
                        $statusColor = match($pendaftaran->status) {
                            'diajukan'     => '#854d0e',
                            'diverifikasi' => '#1e40af',
                            'diterima'     => '#166534',
                            'ditolak'      => '#991b1b',
                            default        => '#374151',
                        };
                    @endphp
                    <span style="background:{{ $statusBg }}; color:{{ $statusColor }}; padding:5px 14px; border-radius:20px; font-size:10px; font-weight:900; text-transform:uppercase; letter-spacing:1px;">
                        {{ $pendaftaran->statusLabel() }}
                    </span>
                    <div style="font-size:9px; color:#6b7280; margin-top:6px;">Jalur: {{ ucfirst($pendaftaran->jalur) }}</div>
                </td>
            </tr>
        </table>
    </div>

    {{-- ===== KONTEN ===== --}}
    <div class="content">

        {{-- Data Pribadi --}}
        <div class="section-title">Data Pribadi</div>
        <table class="data-table">
            @foreach ([
                'Nama Lengkap'   => $pendaftaran->nama_lengkap,
                'NIK'            => $pendaftaran->nik,
                'NISN'           => $pendaftaran->nisn,
                'Jenis Kelamin'  => $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan',
                'Tempat, Tgl Lahir' => $pendaftaran->tempat_lahir . ', ' . $pendaftaran->tanggal_lahir->format('d F Y'),
                'Agama'          => $pendaftaran->agama,
                'Alamat'         => $pendaftaran->alamat . ', Kel. ' . $pendaftaran->kelurahan . ', Kec. ' . $pendaftaran->kecamatan,
                'Kota'           => $pendaftaran->kota . ', ' . $pendaftaran->provinsi,
            ] as $key => $val)
            <tr>
                <td class="key">{{ $key }}</td>
                <td class="sep">:</td>
                <td class="val">{{ $val }}</td>
            </tr>
            @endforeach
        </table>

        {{-- Data Orang Tua --}}
        <div class="section-title">Data Orang Tua / Wali</div>
        <table class="data-table">
            @foreach ([
                'Nama Ayah'      => $pendaftaran->nama_ayah . ' (' . $pendaftaran->pekerjaan_ayah . ')',
                'Nama Ibu'       => $pendaftaran->nama_ibu . ' (' . $pendaftaran->pekerjaan_ibu . ')',
                'No. HP Wali'    => $pendaftaran->no_hp_ortu,
            ] as $key => $val)
            <tr>
                <td class="key">{{ $key }}</td>
                <td class="sep">:</td>
                <td class="val">{{ $val }}</td>
            </tr>
            @endforeach
        </table>

        {{-- Data Akademik --}}
        <div class="section-title">Data Akademik</div>
        <table class="data-table">
            @foreach ([
                'Asal Sekolah'    => $pendaftaran->asal_sekolah,
                'NPSN'            => $pendaftaran->npsn_sekolah ?? '-',
                'Nilai Rata-rata' => $pendaftaran->nilai_rata_rata ? number_format($pendaftaran->nilai_rata_rata, 2) : '-',
                'Jalur Masuk'     => ucfirst($pendaftaran->jalur),
            ] as $key => $val)
            <tr>
                <td class="key">{{ $key }}</td>
                <td class="sep">:</td>
                <td class="val">{{ $val }}</td>
            </tr>
            @endforeach
        </table>

        {{-- Daftar Dokumen --}}
        <div class="section-title">Kelengkapan Dokumen</div>
        <table class="dokumen-grid">
            <thead>
                <tr>
                    <th style="width:5%">No</th>
                    <th>Jenis Dokumen</th>
                    <th style="width:20%">Status</th>
                    <th style="width:30%">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $allJenis = \App\Models\Dokumen::$labelJenis;
                    $i = 1;
                @endphp
                @foreach ($allJenis as $jenis => $label)
                @php
                    $dok = $pendaftaran->dokumens->firstWhere('jenis', $jenis);
                    $wajib = in_array($jenis, ['foto','ijazah','skhun','kartu_keluarga','akta_kelahiran']);
                @endphp
                <tr>
                    <td style="text-align:center;">{{ $i++ }}</td>
                    <td>{{ $label }} @if($wajib) <span style="color:#dc2626;">*</span> @endif</td>
                    <td>
                        @if ($dok)
                            @if ($dok->status === 'valid')
                                <span class="dok-valid">✓ Valid</span>
                            @elseif ($dok->status === 'invalid')
                                <span class="dok-invalid">✗ Tidak Valid</span>
                            @else
                                <span class="dok-pending">⏳ Menunggu</span>
                            @endif
                        @else
                            <span style="color:#9ca3af;">— Belum Diunggah</span>
                        @endif
                    </td>
                    <td style="color:#6b7280; font-size:9px;">{{ $dok->catatan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <p style="font-size:9px; color:#9ca3af; margin-top:6px;">* Dokumen wajib</p>

        @if ($pendaftaran->catatan_admin)
        <div style="background:#fef9c3; border:1px solid #fde68a; padding:10px 14px; margin-top:16px; border-radius:6px;">
            <div style="font-size:9px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#92400e; margin-bottom:4px;">
                Catatan Panitia
            </div>
            <p style="font-size:10px; color:#78350f;">{{ $pendaftaran->catatan_admin }}</p>
        </div>
        @endif

    </div>

    {{-- ===== FOOTER / TTD ===== --}}
    <div style="margin:24px 30px 0; padding-top:16px; border-top:1px solid #e5e7eb;">
        <table style="width:100%;">
            <tr>
                <td style="vertical-align:top; font-size:10px; color:#6b7280; width:60%;">
                    <p style="font-weight:700; color:#1f2937; margin-bottom:4px;">Informasi Penting:</p>
                    <ul style="margin-left:14px; line-height:1.8;">
                        <li>Simpan bukti pendaftaran ini sebagai referensi.</li>
                        <li>Pengumuman hasil seleksi akan disampaikan melalui portal PPDB.</li>
                        <li>Hubungi panitia jika ada ketidaksesuaian data.</li>
                        <li>Dokumen ini sah tanpa tanda tangan basah.</li>
                    </ul>
                    <p style="margin-top:10px; font-size:9px; color:#9ca3af;">
                        Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB
                    </p>
                </td>
                <td style="text-align:center; vertical-align:top; width:40%;">
                    <div style="border:1px dashed #d1d5db; padding:10px 16px; display:inline-block; width:160px;">
                        <div style="font-size:9px; color:#6b7280; margin-bottom:4px;">Panitia PPDB</div>
                        <div style="font-size:9px; color:#6b7280;">SMA N 1 Palembang</div>
                        <div style="height:45px;"></div>
                        <div style="border-top:1px solid #374151; padding-top:4px; font-size:10px; font-weight:900; color:#00113a;">
                            Kepala Sekolah
                        </div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>