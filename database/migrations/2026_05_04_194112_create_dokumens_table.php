<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained()->onDelete('cascade');
            $table->enum('jenis', [
                'foto',
                'ijazah',
                'skhun',
                'kartu_keluarga',
                'akta_kelahiran',
                'raport',
                'sertifikat_prestasi',
            ]);
            $table->string('file_path');
            $table->string('file_name');
            $table->bigInteger('file_size')->nullable(); // bytes
            $table->enum('status', ['pending', 'valid', 'invalid'])->default('pending');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};