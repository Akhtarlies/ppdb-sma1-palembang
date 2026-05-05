<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Data Pribadi
            $table->string('nik', 16)->unique();
            $table->string('nisn', 10)->unique();
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->enum('agama', ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']);
            $table->text('alamat');
            $table->string('kelurahan');
            $table->string('kecamatan');
            $table->string('kota')->default('Palembang');
            $table->string('provinsi')->default('Sumatera Selatan');
            $table->string('kode_pos', 10)->nullable();

            // Data Orang Tua
            $table->string('nama_ayah');
            $table->string('pekerjaan_ayah');
            $table->string('nama_ibu');
            $table->string('pekerjaan_ibu');
            $table->string('no_hp_ortu');

            // Data Akademik
            $table->string('asal_sekolah');
            $table->string('npsn_sekolah', 10)->nullable();
            $table->decimal('nilai_rata_rata', 5, 2)->nullable();
            $table->enum('jalur', ['zonasi', 'prestasi', 'afirmasi', 'mutasi'])->default('zonasi');

            // Status
            $table->enum('status', ['draft', 'diajukan', 'diverifikasi', 'diterima', 'ditolak'])->default('draft');
            $table->string('no_pendaftaran')->unique()->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamp('diajukan_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftarans');
    }
};