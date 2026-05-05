@extends('layouts.app')
@section('title', 'Formulir Pendaftaran')

@section('content')
<div class="page bg-gray-50">
<div class="container">

    <a href="{{ route('dashboard') }}" class="back-link">
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M10 3L5 8l5 5"/></svg>
        Kembali ke Dashboard
    </a>

    <div class="page-header">
        <p class="eyebrow">PPDB Online · Kota Palembang</p>
        <h1>Formulir Pendaftaran</h1>
        <p>Isi data dengan benar sesuai dokumen resmi</p>
    </div>

    <div class="progress-bar">
        <div class="step active">
            <div class="step-num">1</div>
            <span>Data Diri</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <div class="step-num">2</div>
            <span>Dokumen</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <div class="step-num">3</div>
            <span>Konfirmasi</span>
        </div>
    </div>

    @if ($errors->any())
    <div class="error-box">
        <p class="error-title">Mohon perbaiki kesalahan berikut:</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('pendaftaran.store') }}">
    @csrf

        {{-- SEKSI 1: Data Pribadi --}}
        <div class="card">
            <div class="card-header">
                <div class="card-num">1</div>
                <h2>Data Pribadi</h2>
            </div>
            <div class="grid grid-2">

                <div class="col-2">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                           placeholder="Sesuai akta kelahiran" class="@error('nama_lengkap') input-error @enderror">
                    @error('nama_lengkap') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>NIK</label>
                    <input type="text" name="nik" value="{{ old('nik') }}" maxlength="16"
                           placeholder="16 digit" class="@error('nik') input-error @enderror">
                    @error('nik') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" maxlength="10"
                           placeholder="10 digit" class="@error('nisn') input-error @enderror">
                    @error('nisn') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="@error('jenis_kelamin') input-error @enderror">
                        <option value="">— Pilih —</option>
                        <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div>
                    <label>Agama</label>
                    <select name="agama" class="@error('agama') input-error @enderror">
                        <option value="">— Pilih —</option>
                        @foreach (['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agama)
                        <option value="{{ $agama }}" {{ old('agama') === $agama ? 'selected' : '' }}>{{ $agama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                           class="@error('tempat_lahir') input-error @enderror">
                </div>

                <div>
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                           class="@error('tanggal_lahir') input-error @enderror">
                    @error('tanggal_lahir') <p class="err">{{ $message }}</p> @enderror
                </div>

                <div class="col-2">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat" rows="3" placeholder="Jalan, RT/RW, No. Rumah"
                              class="@error('alamat') input-error @enderror">{{ old('alamat') }}</textarea>
                </div>

                <div>
                    <label>Kelurahan</label>
                    <input type="text" name="kelurahan" value="{{ old('kelurahan') }}">
                </div>

                <div>
                    <label>Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan') }}">
                </div>

                <div>
                    <label>Kota</label>
                    <input type="text" value="Palembang" disabled>
                </div>

                <div>
                    <label>Kode Pos</label>
                    <input type="text" name="kode_pos" value="{{ old('kode_pos') }}" maxlength="10">
                </div>

            </div>
        </div>

        {{-- SEKSI 2: Data Orang Tua --}}
        <div class="card">
            <div class="card-header">
                <div class="card-num">2</div>
                <h2>Data Orang Tua / Wali</h2>
            </div>
            <div class="grid grid-2">
                <div>
                    <label>Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah') }}">
                </div>
                <div>
                    <label>Pekerjaan Ayah</label>
                    <input type="text" name="pekerjaan_ayah" value="{{ old('pekerjaan_ayah') }}">
                </div>
                <div>
                    <label>Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu') }}">
                </div>
                <div>
                    <label>Pekerjaan Ibu</label>
                    <input type="text" name="pekerjaan_ibu" value="{{ old('pekerjaan_ibu') }}">
                </div>
                <div class="col-2">
                    <label>No. HP Orang Tua / Wali</label>
                    <input type="text" name="no_hp_ortu" value="{{ old('no_hp_ortu') }}" placeholder="08xxxxxxxxxx">
                </div>
            </div>
        </div>

        {{-- SEKSI 3: Data Akademik --}}
        <div class="card">
            <div class="card-header">
                <div class="card-num">3</div>
                <h2>Data Akademik</h2>
            </div>
            <div class="grid grid-2">
                <div class="col-2">
                    <label>Asal Sekolah <span class="opt">(SMP/MTs)</span></label>
                    <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', auth()->user()->asal_sekolah) }}">
                </div>
                <div>
                    <label>NPSN Sekolah Asal <span class="opt">opsional</span></label>
                    <input type="text" name="npsn_sekolah" value="{{ old('npsn_sekolah') }}" maxlength="10">
                </div>
                <div>
                    <label>Nilai Rata-rata Raport <span class="opt">opsional</span></label>
                    <input type="number" name="nilai_rata_rata" value="{{ old('nilai_rata_rata') }}"
                           min="0" max="100" step="0.01" placeholder="0.00">
                </div>
                <div class="col-2">
                    <label>Jalur Pendaftaran</label>
                    <div class="radio-group">
                        @foreach (['zonasi' => 'Zonasi', 'prestasi' => 'Prestasi', 'afirmasi' => 'Afirmasi', 'mutasi' => 'Mutasi'] as $val => $label)
                        <label class="radio-opt">
                            <input type="radio" name="jalur" value="{{ $val }}"
                                   {{ old('jalur', 'zonasi') === $val ? 'checked' : '' }}>
                            <span class="radio-label">{{ $label }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        {{-- Submit --}}
        <div class="actions">
            <a href="{{ route('dashboard') }}" class="btn-secondary">Batal</a>
            <button type="submit" class="btn-primary">
                Simpan & Lanjutkan ke Unggah Dokumen
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
            </button>
        </div>

    </form>
</div>
</div>

@push('styles')
<style>
    *, *::before, *::after { box-sizing: border-box; }

    .page { background: #f5f5f3; min-height: 100vh; padding: 2.5rem 1rem; }
    .container { max-width: 680px; margin: 0 auto; }

    .back-link { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 500;
                 color: #888; text-decoration: none; letter-spacing: 0.06em; text-transform: uppercase; margin-bottom: 1.5rem; }
    .back-link:hover { color: #185FA5; }
    .back-link svg { width: 14px; height: 14px; }

    .page-header { margin-bottom: 2rem; }
    .page-header .eyebrow { font-size: 11px; font-weight: 500; letter-spacing: 0.12em; text-transform: uppercase; color: #185FA5; margin-bottom: 6px; }
    .page-header h1 { font-size: 26px; font-weight: 600; color: #1a1a1a; line-height: 1.2; }
    .page-header p { font-size: 13px; color: #888; margin-top: 4px; }

    /* Progress */
    .progress-bar { display: flex; align-items: center; margin-bottom: 2rem; }
    .step { display: flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 500; color: #bbb; }
    .step.active { color: #185FA5; }
    .step.done { color: #1D9E75; }
    .step-num { width: 24px; height: 24px; border-radius: 50%; border: 1.5px solid currentColor;
                display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; flex-shrink: 0; }
    .step.active .step-num { background: #185FA5; border-color: #185FA5; color: #fff; }
    .step-line { flex: 1; height: 1px; background: #e0e0e0; margin: 0 10px; }

    /* Error box */
    .error-box { background: #fef2f2; border: 0.5px solid #fca5a5; border-radius: 10px; padding: 1rem 1.25rem; margin-bottom: 1.5rem; }
    .error-title { font-size: 13px; font-weight: 600; color: #dc2626; margin-bottom: 6px; }
    .error-box ul { list-style: none; padding: 0; }
    .error-box li { font-size: 12px; color: #ef4444; padding: 2px 0; }

    /* Card */
    .card { background: #fff; border: 0.5px solid #e5e5e5; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; }
    .card-header { display: flex; align-items: center; gap: 10px; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 0.5px solid #f0f0f0; }
    .card-num { width: 28px; height: 28px; border-radius: 50%; background: #E6F1FB; display: flex; align-items: center;
                justify-content: center; font-size: 12px; font-weight: 600; color: #185FA5; flex-shrink: 0; }
    .card-header h2 { font-size: 14px; font-weight: 600; color: #1a1a1a; }

    /* Grid */
    .grid { display: grid; gap: 12px; }
    .grid-2 { grid-template-columns: 1fr 1fr; }
    .col-2 { grid-column: 1 / -1; }

    /* Form elements */
    label { display: block; font-size: 11px; font-weight: 600; letter-spacing: 0.08em;
            text-transform: uppercase; color: #555; margin-bottom: 5px; }
    label .opt { font-weight: 400; text-transform: none; letter-spacing: 0; color: #aaa; font-size: 11px; }

    input[type=text], input[type=date], input[type=number], select, textarea {
        width: 100%; padding: 9px 12px; background: #fff; border: 0.5px solid #d5d5d5;
        border-radius: 8px; font-size: 13px; color: #1a1a1a; font-family: inherit;
        transition: border-color 0.15s, box-shadow 0.15s; outline: none;
        appearance: none; -webkit-appearance: none;
    }
    input:focus, select:focus, textarea:focus {
        border-color: #378ADD;
        box-shadow: 0 0 0 3px rgba(55,138,221,0.12);
    }
    input:disabled { background: #f9f9f9; color: #aaa; cursor: default; }
    textarea { resize: vertical; min-height: 72px; line-height: 1.5; }
    select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23999' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 12px center; padding-right: 32px;
    }
    .input-error { border-color: #fca5a5 !important; background: #fef2f2 !important; }
    .err { font-size: 11px; color: #ef4444; margin-top: 4px; }

    /* Radio group */
    .radio-group { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-top: 6px; }
    .radio-opt { position: relative; cursor: pointer; }
    .radio-opt input { position: absolute; opacity: 0; width: 0; height: 0; }
    .radio-label { display: block; padding: 9px 8px; text-align: center; font-size: 12px; font-weight: 600;
                   border: 0.5px solid #d5d5d5; border-radius: 8px; color: #666;
                   transition: all 0.15s; text-transform: none; letter-spacing: 0; }
    .radio-opt input:checked + .radio-label { border: 1.5px solid #185FA5; background: #E6F1FB; color: #185FA5; }
    .radio-opt:hover .radio-label { border-color: #999; color: #333; }

    /* Actions */
    .actions { display: flex; gap: 10px; margin-top: 1.5rem; align-items: center; }
    .btn-secondary { padding: 10px 20px; border: 0.5px solid #d5d5d5; border-radius: 8px; font-size: 13px;
                     font-weight: 500; color: #666; background: transparent; cursor: pointer;
                     text-decoration: none; display: inline-block; transition: all 0.15s; }
    .btn-secondary:hover { background: #f5f5f5; color: #333; }
    .btn-primary { flex: 1; padding: 11px 20px; background: #185FA5; border: none; border-radius: 8px;
                   font-size: 13px; font-weight: 600; color: #fff; cursor: pointer;
                   display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.15s; }
    .btn-primary:hover { background: #0C447C; }
    .btn-primary:active { transform: scale(0.99); }
    .btn-primary svg { width: 14px; height: 14px; }

    @media (max-width: 540px) {
        .grid-2 { grid-template-columns: 1fr; }
        .radio-group { grid-template-columns: repeat(2, 1fr); }
        .step span { display: none; }
    }
</style>
@endpush

@endsection