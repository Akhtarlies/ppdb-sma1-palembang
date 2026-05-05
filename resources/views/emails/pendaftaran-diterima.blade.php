<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f9fafb; margin:0; padding:0; }
        .container { max-width:560px; margin:32px auto; background:white; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb; }
        .header { background:#166534; padding:28px 32px; text-align:center; }
        .header h1 { color:white; font-size:18px; font-weight:900; margin:0; }
        .header p { color:#bbf7d0; font-size:12px; margin:6px 0 0; }
        .congrats { background:#dcfce7; border:1px solid #bbf7d0; padding:20px; margin:24px 0; border-radius:8px; text-align:center; }
        .congrats h2 { color:#166534; font-size:22px; font-weight:900; margin:0 0 6px; }
        .congrats p { color:#15803d; font-size:13px; margin:0; }
        .body { padding:0 32px 32px; }
        .info-table { width:100%; border-collapse:collapse; margin:16px 0; }
        .info-table td { padding:8px 0; border-bottom:1px solid #f3f4f6; font-size:13px; }
        .info-table td:first-child { color:#6b7280; width:45%; }
        .info-table td:last-child { font-weight:700; }
        .btn { display:inline-block; background:#166534; color:white; padding:12px 28px; border-radius:8px; text-decoration:none; font-weight:700; font-size:13px; margin-top:8px; }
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
        <div class="congrats" style="margin-top:24px;">
            <h2>🎉 Selamat!</h2>
            <p>Anda dinyatakan <strong>DITERIMA</strong> di SMA Negeri 1 Palembang</p>
        </div>

        <p style="font-size:14px; color:#4b5563; line-height:1.6;">
            Halo <strong>{{ $pendaftaran->nama_lengkap }}</strong>, kami dengan bangga mengumumkan bahwa
            Anda telah resmi diterima sebagai peserta didik baru SMA Negeri 1 Palembang
            Tahun Pelajaran 2024/2025.
        </p>

        <table class="info-table">
            <tr>
                <td>No. Pendaftaran</td>
                <td style="color:#00113a; font-size:15px; letter-spacing:1px;">{{ $pendaftaran->no_pendaftaran }}</td>
            </tr>
            <tr>
                <td>Jalur Masuk</td>
                <td>{{ ucfirst($pendaftaran->jalur) }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td style="color:#166534;">✓ Diterima</td>
            </tr>
        </table>

        @if ($pendaftaran->catatan_admin)
        <div style="background:#fef9c3; border:1px solid #fde68a; padding:12px 16px; border-radius:6px; margin:16px 0;">
            <p style="font-size:12px; font-weight:700; color:#92400e; margin:0 0 4px;">Catatan Panitia:</p>
            <p style="font-size:13px; color:#78350f; margin:0;">{{ $pendaftaran->catatan_admin }}</p>
        </div>
        @endif

        <p style="font-size:13px; color:#4b5563; margin-top:16px;">
            Silakan unduh bukti penerimaan dan lakukan daftar ulang sesuai jadwal yang telah ditentukan.
        </p>
        <a href="{{ route('pendaftaran.cetak', $pendaftaran->id) }}" class="btn">Unduh Bukti Penerimaan →</a>
    </div>
    <div class="footer">
        <p>© {{ date('Y') }} SMA Negeri 1 Palembang · Palembang, Sumatera Selatan</p>
        <p>Email ini dikirim otomatis, mohon tidak membalas.</p>
    </div>
</div>
</body>
</html>