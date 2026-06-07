@extends('layouts.app-shell')

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')
@section('page_subtitle', 'Informasi aktivitas mahasiswa Kerja Praktek')

@section('content')

<div class="grid">

    <div class="card col-12">

        <div class="card-header">
            <div>
                <h3>Daftar Notifikasi</h3>
                <p>Informasi terbaru mengenai aktivitas mahasiswa bimbingan.</p>
            </div>

            <a href="{{ route('pembimbing_lapangan.dashboard') }}" class="btn secondary">
                Kembali
            </a>
        </div>

        <div class="empty-state" style="padding:40px 20px;">
            <div style="font-size:40px; margin-bottom:10px;">🔔</div>
            <strong>Belum Ada Notifikasi</strong>
            <p style="margin-top:6px;">
                Notifikasi aktivitas mahasiswa kerja praktik akan muncul di halaman ini.
            </p>
        </div>

    </div>

</div>

@endsection