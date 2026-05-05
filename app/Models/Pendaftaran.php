<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Pendaftaran extends Model
{
    protected $fillable = [
        'user_id', 'nik', 'nisn', 'nama_lengkap', 'jenis_kelamin',
        'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat',
        'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
        'nama_ayah', 'pekerjaan_ayah', 'nama_ibu', 'pekerjaan_ibu', 'no_hp_ortu',
        'asal_sekolah', 'npsn_sekolah', 'nilai_rata_rata', 'jalur',
        'status', 'no_pendaftaran', 'catatan_admin', 'diajukan_at',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'diajukan_at'   => 'datetime',
        'nilai_rata_rata' => 'decimal:2',
    ];

    // Generate nomor pendaftaran otomatis
    public static function generateNoPendaftaran(): string
    {
        $tahun = date('Y');
        $urut  = str_pad(self::whereYear('created_at', $tahun)->count() + 1, 4, '0', STR_PAD_LEFT);
        return "PPDB-{$tahun}-{$urut}";
    }

    // Label status
    public function statusLabel(): string
    {
        return match($this->status) {
            'draft'       => 'Belum Diajukan',
            'diajukan'    => 'Menunggu Verifikasi',
            'diverifikasi'=> 'Sedang Diverifikasi',
            'diterima'    => 'Diterima',
            'ditolak'     => 'Tidak Diterima',
            default       => '-',
        };
    }

    // Warna badge status
    public function statusColor(): string
    {
        return match($this->status) {
            'draft'        => 'gray',
            'diajukan'     => 'yellow',
            'diverifikasi' => 'blue',
            'diterima'     => 'green',
            'ditolak'      => 'red',
            default        => 'gray',
        };
    }

    // Cek kelengkapan dokumen wajib
    public function dokumenLengkap(): bool
    {
        $wajib = ['foto', 'ijazah', 'skhun', 'kartu_keluarga', 'akta_kelahiran'];
        $ada   = $this->dokumens->pluck('jenis')->toArray();
        return count(array_diff($wajib, $ada)) === 0;
    }

    // Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function dokumens()
    {
        return $this->hasMany(Dokumen::class);
    }
}