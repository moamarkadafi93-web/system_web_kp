@extends('layouts.app-shell')

@section('title', 'Daftar KP')
@section('page_title', 'Daftar Kerja Praktek')
@section('page_subtitle', 'Ajukan kerja praktek Anda dengan mengisi data berikut')

@section('content')
<div class="card col-12" style="max-width:900px; margin:0 auto;">

    <div style="display:flex; justify-content:space-between; gap:12px; align-items:flex-start; margin-bottom:16px;">
        <div>
            <h3>Form Pendaftaran Kerja Praktek</h3>
            <p>Silakan lengkapi data mahasiswa dan data kerja praktek dengan benar.</p>
        </div>

        <a href="{{ route('mahasiswa.dashboard') }}" class="btn">Kembali</a>
    </div>

    @if (session('success'))
        <div class="status approved" style="margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div style="margin-bottom:14px; padding:12px; border-radius:14px; background:#fee2e2; color:#991b1b; border:1px solid #fecaca;">
            <ul style="margin:0; padding-left:18px; font-size:13px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}">
        @csrf

        <h3 style="margin-top:18px;">Data Mahasiswa</h3>

        <div class="grid" style="margin-top:10px;">
            <div class="col-6">
                <label class="form-label">Nama Mahasiswa</label>
                <input class="form-input" type="text" value="{{ auth()->user()->name }}" readonly>
            </div>

            <div class="col-6">
                <label class="form-label">Email</label>
                <input class="form-input" type="text" value="{{ auth()->user()->email }}" readonly>
            </div>

            <div class="col-6">
                <label class="form-label">NIM</label>
                <input class="form-input" type="text" name="nim"
                       value="{{ old('nim', optional(auth()->user()->mahasiswaProfile)->nim) }}"
                       placeholder="Masukkan NIM" required>
            </div>

            <div class="col-6">
                <label class="form-label">Program Studi</label>
                <input class="form-input" type="text" name="prodi"
                       value="{{ old('prodi', optional(auth()->user()->mahasiswaProfile)->prodi) }}"
                       placeholder="Masukkan program studi" required>
            </div>

            <div class="col-6">
                <label class="form-label">Angkatan</label>
                <input class="form-input" type="text" name="angkatan"
                       value="{{ old('angkatan', optional(auth()->user()->mahasiswaProfile)->angkatan) }}"
                       placeholder="Contoh: 2022" required>
            </div>

            <div class="col-6">
                <label class="form-label">No HP</label>
                <input class="form-input" type="text" name="no_hp"
                       value="{{ old('no_hp', optional(auth()->user()->mahasiswaProfile)->no_hp) }}"
                       placeholder="Masukkan nomor HP" required>
            </div>

            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea class="form-input" name="alamat" rows="3"
                          placeholder="Masukkan alamat lengkap" required>{{ old('alamat', optional(auth()->user()->mahasiswaProfile)->alamat) }}</textarea>
            </div>
        </div>

        <h3 style="margin-top:22px;">Data Kerja Praktek</h3>

        <div class="grid" style="margin-top:10px;">
            <div class="col-12">
                <label class="form-label">Judul KP</label>
                <input class="form-input" type="text" name="judul_kp"
                       value="{{ old('judul_kp') }}"
                       placeholder="Masukkan judul kerja praktek" required>
            </div>

            <div class="col-12">
                <label class="form-label">Nama Perusahaan</label>
                <input class="form-input" type="text" name="nama_perusahaan"
                       value="{{ old('nama_perusahaan') }}"
                       placeholder="Masukkan nama perusahaan" required>
            </div>

            <div class="col-12">
                <label class="form-label">Alamat Perusahaan</label>
                <textarea class="form-input" name="alamat_perusahaan" rows="4"
                          placeholder="Masukkan alamat perusahaan" required>{{ old('alamat_perusahaan') }}</textarea>
            </div>
        </div>

        <div class="actions" style="justify-content:flex-end; border-top:1px solid var(--border); padding-top:16px; margin-top:18px;">
            <a href="{{ route('mahasiswa.dashboard') }}" class="btn">Batal</a>
            <button type="submit" class="btn primary">Simpan Pengajuan</button>
        </div>
    </form>
</div>
@endsection