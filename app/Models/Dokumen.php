<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $fillable = [
        'pendaftaran_id', 'jenis', 'file_path',
        'file_name', 'file_size', 'status', 'catatan',
    ];

    public static $labelJenis = [
        'foto'                => 'Pas Foto 3x4',
        'ijazah'              => 'Ijazah / SKL',
        'skhun'               => 'SKHUN',
        'kartu_keluarga'      => 'Kartu Keluarga',
        'akta_kelahiran'      => 'Akta Kelahiran',
        'raport'              => 'Raport Semester 1-5',
        'sertifikat_prestasi' => 'Sertifikat Prestasi',
    ];

    public function labelJenis(): string
    {
        return self::$labelJenis[$this->jenis] ?? $this->jenis;
    }

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}