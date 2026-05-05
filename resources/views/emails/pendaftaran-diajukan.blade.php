<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f9fafb; margin:0; padding:0; color:#1f2937; }
        .container { max-width:560px; margin:32px auto; background:white; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb; }
        .header { background:#00113a; padding:28px 32px; text-align:center; }
        .header h1 { color:white; font-size:18px; font-weight:900; margin:0; text-transform:uppercase; letter-spacing:1px; }
        .header p { color:#b3c5ff; font-size:12px; margin:6px 0 0; }
        .body { padding:32px; }
        .nomor-box { background:#f0f4ff; border-left:4px solid #00113a; padding:14px 16px; margin:20px 0; border-radius:4px; }
        .nomor-box .label { font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1px; color:#6b7280; }
        .nomor-box .nomor { font-size:20px; font-weight:900; color:#00113a; letter-spacing:2px; }
        .info-table { width:100%; border-collapse:collapse; margin:16px 0; }
        .info-table td { padding:8px 0; border-bottom:1px solid #f3f4f6; font-size:13px; }
        .info-table td:first-child { color:#6b7280; width:45%; }
        .info-table td:last-child { font-weight:700; }
        .btn { display:inline-block; background:#00113a; color:white; padding:12px 28px; border-radius:8px; text-decoration:none; font-weight:700; font-size:13px; margin-top:20px; }
        .footer { background:#f9fafb; padding:20px 32px; text-align:center; border-top:1px solid #e5e7eb; }
        .footer p { font-size:11px; color:#9ca3af; margin:4px 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>SMA Negeri 1 Palembang</h1>
        <p>Penerimaan Peserta Didik Baru 2024/2025</p>
    </div>
    <div class="body">
        <p style="font-size:14px; margin-bottom:4px;">Halo, <strong>{{ $pendaftaran->nama_lengkap }}</strong>!</p>
        <p style="font-size:14px; color:#4b5563; line-height:1.6;">
            Pendaftaran Anda telah berhasil diajukan dan sedang dalam proses verifikasi oleh panitia PPDB.
            Kami akan menghubungi Anda kembali setelah proses verifikasi selesai.
        </p>

        <div class="nomor-box">
            <div class="label">Nomor Pendaftaran Anda</div>
            <div class="nomor">{{ $pendaftaran->no_pendaftaran }}</div>
        </div>

        <table class="info-table">
            <tr>
                <td>Jalur</td>
                <td>{{ ucfirst($pendaftaran->jalur) }}</td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td>{{ $pendaftaran->asal_sekolah }}</td>
            </tr>
            <tr>
                <td>Tanggal Diajukan</td>
                <td>{{ $pendaftaran->diajukan_at?->format('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Status</td>
                <td style="color:#d97706;">⏳ Menunggu Verifikasi</td>
            </tr>
        </table>

        <p style="font-size:13px; color:#4b5563;">
            Pantau status pendaftaran Anda melalui dashboard:
        </p>
        <a href="{{ route('dashboard') }}" class="btn">Lihat Dashboard →</a>

        <p style="font-size:12px; color:#9ca3af; margin-top:24px;">
            Jika ada pertanyaan, hubungi kami di
            <a href="mailto:ppdb@sman1palembang.sch.id" style="color:#00113a;">ppdb@sman1palembang.sch.id</a>
            atau (0711) 1234-5678.
        </p>
    </div>
    <div class="footer">
        <p>© {{ date('Y') }} SMA Negeri 1 Palembang · Palembang, Sumatera Selatan</p>
        <p>Email ini dikirim otomatis, mohon tidak membalas.</p>
    </div>
</div>
</body>
</html>