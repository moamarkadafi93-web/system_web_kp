@extends('layouts.app-shell')

@section('title', 'Status Pengajuan KP')
@section('page_title', 'Status Pengajuan KP')
@section('page_subtitle', 'Pantau status verifikasi pengajuan kerja praktek Anda')

@section('content')
<div class="grid">

    @if(session('success'))
        <div class="status approved col-12">
            {{ session('success') }}
        </div>
    @endif

    @if($pengajuan)
        @php
            $statusLabel = match ($pengajuan->status) {
                'pending' => 'Menunggu Verifikasi Admin',
                'disetujui_admin' => 'Disetujui Admin - Menunggu Kaprodi',
                'ditolak_admin' => 'Ditolak Admin',
                'disetujui_kaprodi' => 'Disetujui Kaprodi',
                'ditolak_kaprodi' => 'Ditolak Kaprodi',
                default => $pengajuan->status ?? '-',
            };

            $statusClass = 'waiting';

            if (in_array($pengajuan->status, ['disetujui_admin', 'disetujui_kaprodi'])) {
                $statusClass = 'approved';
            } elseif (in_array($pengajuan->status, ['ditolak_admin', 'ditolak_kaprodi'])) {
                $statusClass = 'rejected';
            }
        @endphp

        <div class="card col-12">
            <h3>Detail Status Pengajuan</h3>
            <p>Informasi lengkap pengajuan kerja praktek Anda.</p>

            <table class="table" style="margin-top:10px;">
                <tr>
                    <th style="width:220px;">Judul KP</th>
                    <td>{{ $pengajuan->judul_kp ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Perusahaan</th>
                    <td>{{ $pengajuan->nama_perusahaan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alamat Perusahaan</th>
                    <td>{{ $pengajuan->alamat_perusahaan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="status {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Catatan Admin</th>
                    <td>{{ $pengajuan->catatan_admin ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Catatan Kaprodi</th>
                    <td>{{ $pengajuan->catatan_kaprodi ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Dosen Pembimbing</th>
                    <td>{{ $pengajuan->dosenPembimbing->name ?? 'Belum ditentukan' }}</td>
                </tr>
            </table>
        </div>
    @else
        <div class="card col-12">
            <h3>Belum Ada Pengajuan</h3>
            <p>Kamu belum memiliki pengajuan KP.</p>

            <div class="actions">
                <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn primary">
                    Daftar KP
                </a>
            </div>
        </div>
    @endif

</div>
@endsection