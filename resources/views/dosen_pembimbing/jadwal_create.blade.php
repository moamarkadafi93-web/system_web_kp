@extends('layouts.app-shell')

@section('title', 'Tambah Jadwal')
@section('page_title', 'Tambah Jadwal Bimbingan')
@section('page_subtitle', 'Buat jadwal bimbingan mahasiswa')

@section('content')

<div class="card col-6">

<form method="POST" action="{{ route('dosen_pembimbing.jadwal.store') }}">
    @csrf

    <div class="mb-4">
        <label class="form-label">Mahasiswa</label>
        <select name="mahasiswa_id" class="form-input" required>
            <option value="">-- Pilih Mahasiswa --</option>
            @foreach($mahasiswaList as $item)
                <option value="{{ $item->mahasiswa->id }}">
                    {{ $item->mahasiswa->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-input" required>
    </div>

    <div class="mb-4">
        <label class="form-label">Jam</label>
        <input type="time" name="jam" class="form-input" required>
    </div>

    <div class="mb-4">
        <label class="form-label">Tempat</label>
        <input type="text" name="tempat" class="form-input">
    </div>

    <div class="mb-4">
        <label class="form-label">Catatan</label>
        <textarea name="catatan" class="form-input"></textarea>
    </div>

    <button class="btn primary">Simpan</button>

</form>

</div>

@endsection