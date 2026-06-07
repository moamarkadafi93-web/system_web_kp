@extends('layouts.app-shell')

@section('title', 'Detail Pengajuan KP')
@section('page_title', 'Detail Pengajuan KP')
@section('page_subtitle', 'Informasi lengkap pengajuan Kerja Praktik mahasiswa')

@section('content')

@php
    $status = strtolower($pengajuan->status ?? '');

    $badgeClass = match ($status) {
        'disetujui_kaprodi' => 'success',
        'ditolak_kaprodi' => 'danger',
        'disetujui_admin' => 'warning',
        default => 'info',
    };

    $statusText = match ($status) {
        'disetujui_kaprodi' => 'Disetujui Kaprodi',
        'ditolak_kaprodi' => 'Ditolak Kaprodi',
        'disetujui_admin' => 'Menunggu Kaprodi',
        default => ucfirst(str_replace('_', ' ', $pengajuan->status ?? '-')),
    };
@endphp

<div class="grid">

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Detail Pengajuan KP</h3>
                <p>Informasi mahasiswa, perusahaan, status, dan catatan pengajuan.</p>
            </div>

            <span class="badge {{ $badgeClass }}">
                {{ $statusText }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table">
                <tbody>
                    <tr>
                        <th style="width:240px;">Nama Mahasiswa</th>
                        <td>{{ $pengajuan->user->name ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Email</th>
                        <td>{{ $pengajuan->user->email ?? '-' }}</td>
                    </tr>

                    <tr>
                        <th>Judul KP</th>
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
                            <span class="badge {{ $badgeClass }}">
                                {{ $statusText }}
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <th>Catatan Admin</th>
                        <td>{{ $pengajuan->catatan_admin ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="actions">
            <a href="{{ route('pembimbing_lapangan.pengajuan.index') }}" class="btn secondary">
                Kembali
            </a>
        </div>
    </div>

</div>

@endsection