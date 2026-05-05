<?php
// app/Helpers/ppdb.php

use App\Models\Pengaturan;
use Carbon\Carbon;

if (! function_exists('ppdb_setting')) {
    function ppdb_setting(string $key, $default = null): mixed
    {
        return Pengaturan::get($key, $default);
    }
}

if (! function_exists('ppdb_sudah_pengumuman')) {
    // Return true jika hari ini >= tanggal pengumuman
    function ppdb_sudah_pengumuman(): bool
    {
        $tgl = Pengaturan::get('pengumuman_tanggal');
        if (! $tgl) return false;
        return Carbon::today()->gte(Carbon::parse($tgl));
    }
}

if (! function_exists('ppdb_sedang_buka')) {
    function ppdb_sedang_buka(): bool
    {
        $aktif = Pengaturan::get('ppdb_aktif', '0');
        $buka  = Pengaturan::get('ppdb_buka');
        $tutup = Pengaturan::get('ppdb_tutup');
        if (! $aktif || ! $buka || ! $tutup) return false;
        return $aktif === '1' && Carbon::today()->between(Carbon::parse($buka), Carbon::parse($tutup));
    }
}