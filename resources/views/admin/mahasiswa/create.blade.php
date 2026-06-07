@extends('layouts.app-shell')

@section('title', 'Tambah Mahasiswa')
@section('page_title', 'Tambah Data Mahasiswa')
@section('page_subtitle', 'Lengkapi data mahasiswa baru')

@section('content')
<div class="card col-12" style="max-width:900px; margin:0 auto;">

    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:16px;">
        <div>
            <h3>Form Data Mahasiswa</h3>
            <p>Masukkan data mahasiswa dengan benar.</p>
        </div>

        <a href="{{ route('admin.mahasiswa.index') }}" class="btn">Kembali</a>
    </div>

    @if ($errors->any())
        <div style="margin-bottom:14px; padding:12px; border-radius:14px; background:#fee2e2; color:#991b1b; border:1px solid #fecaca;">
            <ul style="margin:0; padding-left:18px; font-size:13px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.mahasiswa.store') }}" method="POST">
        @csrf

        <div class="grid">
            <div class="col-6">
                <label class="form-label">Nama Mahasiswa</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-input" placeholder="Masukkan nama mahasiswa" required>
            </div>

            <div class="col-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="Masukkan email" required>
            </div>

            <div class="col-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-input" placeholder="Masukkan password" required>
            </div>

            <div class="col-6">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" class="form-input" placeholder="Masukkan NIM">
            </div>

            <div class="col-6">
                <label class="form-label">Program Studi</label>
                <select name="prodi" class="form-input" required>
                    <option value="">Pilih Program Studi</option>
                    <option value="Informatika" {{ old('prodi') == 'Informatika' ? 'selected' : '' }}>Informatika</option>
                    <option value="Teknik Sipil" {{ old('prodi') == 'Teknik Sipil' ? 'selected' : '' }}>Teknik Sipil</option>
                    <option value="Teknik Industri" {{ old('prodi') == 'Teknik Industri' ? 'selected' : '' }}>Teknik Industri</option>
                    <option value="Teknik Mesin" {{ old('prodi') == 'Teknik Mesin' ? 'selected' : '' }}>Teknik Mesin</option>
                    <option value="Teknik Elektro" {{ old('prodi') == 'Teknik Elektro' ? 'selected' : '' }}>Teknik Elektro</option>
                    <option value="Arsitektur" {{ old('prodi') == 'Arsitektur' ? 'selected' : '' }}>Arsitektur</option>
                </select>
            </div>

            <div class="col-6">
                <label class="form-label">Angkatan</label>
                <input type="text" name="angkatan" value="{{ old('angkatan') }}" class="form-input" placeholder="Contoh: 2022">
            </div>

            <div class="col-6">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-input" placeholder="Masukkan nomor HP">
            </div>

            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="3" class="form-input" placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
            </div>
        </div>

        <div class="actions" style="justify-content:flex-end; border-top:1px solid var(--border); padding-top:16px; margin-top:18px;">
            <a href="{{ route('admin.mahasiswa.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn primary">Simpan Mahasiswa</button>
        </div>
    </form>
</div>
@endsection