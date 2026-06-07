@extends('layouts.app-shell')

@section('title', 'Logbook Mahasiswa')
@section('page_title', 'Logbook Mahasiswa')
@section('page_subtitle', 'Pantau aktivitas logbook mahasiswa bimbingan')

@section('content')

@php
    $mahasiswa = $data->mahasiswa ?? $data->user;
@endphp

<div class="grid">

    {{-- INFO MAHASISWA --}}
    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Informasi Mahasiswa</h3>
                <p>Ringkasan data mahasiswa dan KP</p>
            </div>

            <a href="{{ route('dosen_pembimbing.bimbingan.index') }}" class="btn secondary">
                Kembali
            </a>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <span>Nama Mahasiswa</span>
                <strong>{{ $mahasiswa->name ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Judul KP</span>
                <strong>{{ $data->judul_kp ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Perusahaan</span>
                <strong>{{ $data->nama_perusahaan ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Status</span>
                <strong>{{ ucfirst(str_replace('_',' ', $data->status ?? '-')) }}</strong>
            </div>
        </div>
    </div>


    {{-- LOGBOOK --}}
    <div class="card col-12">
        <h3>Daftar Logbook</h3>

        @if($data->logbooks->isEmpty())
            <div class="alert warning">
                Belum ada logbook dari mahasiswa ini.
            </div>
        @else

        <div class="table-responsive">
            <table class="table wide-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($data->logbooks as $logbook)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ \Carbon\Carbon::parse($logbook->tanggal)->format('d-m-Y') }}
                            </td>

                            <td>{{ $logbook->kegiatan }}</td>

                            <td>{{ $logbook->keterangan ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @endif
    </div>

</div>

@endsection