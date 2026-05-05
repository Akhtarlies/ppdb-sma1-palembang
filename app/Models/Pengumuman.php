<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    // Tambahkan baris ini untuk memberitahu Laravel nama tabel yang benar
    protected $table = 'pengumumans'; 

    protected $fillable = ['judul', 'isi', 'jenis', 'aktif', 'tanggal_publish', 'user_id'];

    protected $casts = [
        'aktif' => 'boolean',
        'tanggal_publish' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}