@extends('layouts.app-shell')

@section('title', 'Detail Mahasiswa Bimbingan')
@section('page_title', 'Detail Mahasiswa Bimbingan')
@section('page_subtitle', 'Informasi lengkap pengajuan KP mahasiswa bimbingan')

@section('content')

@php
    $mahasiswa = $data->mahasiswa ?? $data->user;
    $profile = $mahasiswa?->mahasiswaProfile;

    $sudahDinilai = !empty($data->nilai_angka) || !empty($data->nilai_huruf);
@endphp

<div class="grid">

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Informasi Mahasiswa & KP</h3>
                <p>Detail data mahasiswa, perusahaan, dan status bimbingan.</p>
            </div>

            <span class="badge success">
                Aktif Bimbingan
            </span>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Nama Mahasiswa</span>
                <strong>{{ $mahasiswa->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>NIM</span>
                <strong>{{ $profile->nim ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Email</span>
                <strong>{{ $mahasiswa->email ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Program Studi</span>
                <strong>{{ $profile->prodi ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Angkatan</span>
                <strong>{{ $profile->angkatan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>No HP</span>
                <strong>{{ $profile->no_hp ?? '-' }}</strong>
            </div>

            <div class="detail-item col-span-2">
                <span>Alamat Mahasiswa</span>
                <strong>{{ $profile->alamat ?? '-' }}</strong>
            </div>

            <div class="detail-item col-span-2">
                <span>Judul KP</span>
                <strong>{{ $data->judul_kp ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Nama Perusahaan</span>
                <strong>{{ $data->nama_perusahaan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Dosen Pembimbing</span>
                <strong>{{ $data->dosenPembimbing->name ?? '-' }}</strong>
            </div>

            <div class="detail-item col-span-2">
                <span>Alamat Perusahaan</span>
                <strong>{{ $data->alamat_perusahaan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Catatan Admin</span>
                <strong>{{ $data->catatan_admin ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Catatan Kaprodi</span>
                <strong>{{ $data->catatan_kaprodi ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Status Nilai</span>
                <strong>
                    @if($sudahDinilai)
                        {{ $data->nilai_angka }} / {{ $data->nilai_huruf }}
                    @else
                        Belum Dinilai
                    @endif
                </strong>
            </div>

            <div class="detail-item">
                <span>Catatan Dosen</span>
                <strong>{{ $data->catatan_dosen ?? '-' }}</strong>
            </div>
        </div>
    </div>

    <div class="col-12 flex gap-2 mt-4 flex-wrap">
        <a href="{{ route('dosen_pembimbing.bimbingan.index') }}" class="btn secondary">
            Kembali
        </a>

        <a href="{{ route('dosen_pembimbing.bimbingan.logbook', $data->id) }}" class="btn success">
            Lihat Logbook
        </a>

        <a href="{{ route('dosen_pembimbing.bimbingan.penilaian', $data->id) }}" class="btn primary">
            Beri Penilaian
        </a>
    </div>

</div>

@endsection