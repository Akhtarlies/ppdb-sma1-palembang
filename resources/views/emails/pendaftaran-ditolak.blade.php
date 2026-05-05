<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background:#f9fafb; margin:0; padding:0; }
        .container { max-width:560px; margin:32px auto; background:white; border-radius:12px; overflow:hidden; border:1px solid #e5e7eb; }
        .header { background:#00113a; padding:28px 32px; text-align:center; }
        .header h1 { color:white; font-size:18px; font-weight:900; margin:0; }
        .header p { color:#b3c5ff; font-size:12px; margin:6px 0 0; }
        .body { padding:32px; }
        .info-table { width:100%; border-collapse:collapse; margin:16px 0; }
        .info-table td { padding:8px 0; border-bottom:1px solid #f3f4f6; font-size:13px; }
        .info-table td:first-child { color:#6b7280; width:45%; }
        .info-table td:last-child { font-weight:700; }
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
        <p style="font-size:14px; margin-bottom:12px;">
            Halo, <strong>{{ $pendaftaran->nama_lengkap }}</strong>.
        </p>
        <p style="font-size:14px; color:#4b5563; line-height:1.7;">
            Terima kasih atas minat dan kepercayaan Anda kepada SMA Negeri 1 Palembang.
            Setelah melalui proses seleksi yang ketat, dengan menyesal kami menyampaikan bahwa
            pendaftaran Anda <strong style="color:#dc2626;">belum dapat kami terima</strong>
            pada tahun pelajaran 2024/2025.
        </p>

        <table class="info-table" style="margin-top:20px;">
            <tr>
                <td>No. Pendaftaran</td>
                <td>{{ $pendaftaran->no_pendaftaran }}</td>
            </tr>
            <tr>
                <td>Jalur</td>
                <td>{{ ucfirst($pendaftaran->jalur) }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td style="color:#dc2626;">Tidak Diterima</td>
            </tr>
        </table>

        @if ($pendaftaran->catatan_admin)
        <div style="background:#fee2e2; border:1px solid #fecaca; padding:12px 16px; border-radius:6px; margin:16px 0;">
            <p style="font-size:12px; font-weight:700; color:#991b1b; margin:0 0 4px;">Alasan / Catatan:</p>
            <p style="font-size:13px; color:#7f1d1d; margin:0;">{{ $pendaftaran->catatan_admin }}</p>
        </div>
        @endif

        <p style="font-size:13px; color:#4b5563; line-height:1.7; margin-top:16px;">
            Kami mendorong Anda untuk terus bersemangat dan mencoba peluang di sekolah-sekolah
            lain yang juga berkualitas. Semoga sukses di langkah selanjutnya.
        </p>
    </div>
    <div class="footer">
        <p>© {{ date('Y') }} SMA Negeri 1 Palembang · Palembang, Sumatera Selatan</p>
        <p>Email ini dikirim otomatis, mohon tidak membalas.</p>
    </div>
</div>
</body>
</html>