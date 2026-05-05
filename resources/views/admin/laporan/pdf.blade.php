<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111; }
        h1 { font-size: 14px; text-align: center; margin-bottom: 2px; }
        p.sub { text-align: center; font-size: 9px; color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #00113a; color: white; padding: 5px 6px; text-align: left; font-size: 9px; }
        td { padding: 4px 6px; border-bottom: 1px solid #e5e7eb; font-size: 9px; }
        tr:nth-child(even) td { background: #f9fafb; }
    </style>
</head>
<body>
    <h1>Laporan Data Pendaftar PPDB</h1>
    <p class="sub">SMA Negeri 1 Palembang · Dicetak: {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Daftar</th>
                <th>Nama Lengkap</th>
                <th>NISN</th>
                <th>JK</th>
                <th>Asal Sekolah</th>
                <th>Jalur</th>
                <th>Nilai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftarans as $i => $p)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $p->no_pendaftaran ?? '-' }}</td>
                <td>{{ $p->nama_lengkap }}</td>
                <td>{{ $p->nisn }}</td>
                <td>{{ $p->jenis_kelamin }}</td>
                <td>{{ $p->asal_sekolah }}</td>
                <td>{{ ucfirst($p->jalur) }}</td>
                <td>{{ $p->nilai_rata_rata ?? '-' }}</td>
                <td>{{ ucfirst($p->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>