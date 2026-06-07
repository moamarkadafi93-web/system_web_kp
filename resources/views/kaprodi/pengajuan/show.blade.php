@extends('layouts.app-shell')

@section('title', 'Detail Pengajuan KP')
@section('page_title', 'Detail Pengajuan KP')
@section('page_subtitle', 'Validasi pengajuan Kerja Praktek mahasiswa')

@section('content')

@php
    $status = strtolower($pengajuan->status ?? '');

    $badgeClass = match ($status) {
        'disetujui_admin' => 'warning',
        'disetujui_kaprodi' => 'success',
        'ditolak_kaprodi' => 'danger',
        default => 'info',
    };

    $statusText = match ($status) {
        'disetujui_admin' => 'Menunggu Validasi Kaprodi',
        'disetujui_kaprodi' => 'Sudah Disetujui Kaprodi',
        'ditolak_kaprodi' => 'Ditolak Kaprodi',
        default => ucfirst(str_replace('_', ' ', $pengajuan->status ?? '-')),
    };

    $mahasiswa = $pengajuan->mahasiswa ?? $pengajuan->user;
    $profile = $mahasiswa?->mahasiswaProfile;
@endphp

<div class="grid">

    @if(session('success'))
        <div class="alert success col-12">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert danger col-12">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert danger col-12">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mt-2">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Informasi Pengajuan</h3>
                <p>Detail mahasiswa, tempat KP, status, dan catatan pengajuan.</p>
            </div>

            <span class="badge {{ $badgeClass }}">
                {{ $statusText }}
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
                <span>Dosen Pembimbing</span>
                <strong>{{ $pengajuan->dosenPembimbing->name ?? 'Belum ditugaskan' }}</strong>
            </div>

            <div class="detail-item col-span-2">
                <span>Judul KP</span>
                <strong>{{ $pengajuan->judul_kp ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Nama Perusahaan</span>
                <strong>{{ $pengajuan->nama_perusahaan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Alamat Perusahaan</span>
                <strong>{{ $pengajuan->alamat_perusahaan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Catatan Admin</span>
                <strong>{{ $pengajuan->catatan_admin ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Catatan Kaprodi</span>
                <strong>{{ $pengajuan->catatan_kaprodi ?? '-' }}</strong>
            </div>
        </div>
    </div>

    @if($pengajuan->status == 'disetujui_admin')
        <div class="card col-6">
            <div class="card-header">
                <div>
                    <h3>Approve Pengajuan</h3>
                    <p>Setujui pengajuan agar dapat lanjut ke penugasan pembimbing.</p>
                </div>
            </div>

            <form action="{{ route('kaprodi.pengajuan.approve', $pengajuan->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="catatan_kaprodi_approve">Catatan Kaprodi (Opsional)</label>
                    <textarea
                        name="catatan_kaprodi"
                        id="catatan_kaprodi_approve"
                        rows="4"
                        class="input"
                        placeholder="Tulis catatan persetujuan jika diperlukan..."
                    >{{ old('catatan_kaprodi', $pengajuan->catatan_kaprodi) }}</textarea>
                </div>

                <button type="submit" class="btn success">
                    Approve Pengajuan
                </button>
            </form>
        </div>

        <div class="card col-6">
            <div class="card-header">
                <div>
                    <h3>Reject Pengajuan</h3>
                    <p>Tolak pengajuan jika data belum sesuai atau perlu diperbaiki.</p>
                </div>
            </div>

            <form action="{{ route('kaprodi.pengajuan.reject', $pengajuan->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="catatan_kaprodi_reject">Alasan Penolakan</label>
                    <textarea
                        name="catatan_kaprodi"
                        id="catatan_kaprodi_reject"
                        rows="4"
                        class="input"
                        required
                        placeholder="Tulis alasan penolakan..."
                    >{{ old('catatan_kaprodi') }}</textarea>
                </div>

                <button type="submit" class="btn danger">
                    Reject Pengajuan
                </button>
            </form>
        </div>
    @else
        <div class="alert info col-12">
            Pengajuan ini sudah diproses oleh Kaprodi. Jika status sudah disetujui, mahasiswa dapat masuk ke tahap penugasan pembimbing.
        </div>
    @endif

    <div class="col-12 flex gap-2 mt-4 flex-wrap">
        <a href="{{ route('kaprodi.pengajuan.index') }}" class="btn secondary">
            Kembali
        </a>

        @if($pengajuan->status == 'disetujui_kaprodi')
            <a href="{{ route('kaprodi.penugasan.index') }}" class="btn primary">
                Ke Penugasan Pembimbing
            </a>
        @endif
    </div>

</div>

@endsection