@extends('layouts.app-shell')

@section('title', 'Bimbingan KP')
@section('page_title', 'Bimbingan Kerja Praktek')
@section('page_subtitle', 'Informasi dosen pembimbing dan status bimbingan Anda')

@section('content')
<div class="grid">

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
            <h3>Informasi Bimbingan</h3>
            <p>Data pengajuan KP dan dosen pembimbing yang ditugaskan.</p>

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
                    <th>Status</th>
                    <td>
                        <span class="status {{ $statusClass }}">
                            {{ $statusLabel }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Dosen Pembimbing</th>
                    <td>{{ $pengajuan->dosenPembimbing->name ?? 'Belum ditentukan' }}</td>
                </tr>
            </table>
        </div>

        @if($pengajuan->dosenPembimbing)
            <div class="card col-12">
                <h3>Instruksi Bimbingan</h3>
                <p>
                    Silakan hubungi dosen pembimbing Anda untuk memulai proses bimbingan kerja praktek.
                </p>
            </div>
        @else
            <div class="card col-12">
                <h3>Belum Ada Dosen Pembimbing</h3>
                <p style="color:#92400e;">
                    Dosen pembimbing belum ditentukan oleh Kaprodi.
                </p>
            </div>
        @endif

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