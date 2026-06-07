@extends('layouts.app-shell')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Kelola data sistem Kerja Praktek')

@section('content')
<div class="grid">

  {{-- Card Mahasiswa --}}
  <div class="card col-6">
    <h3>Data Mahasiswa</h3>

    <div class="kpi">
      <div class="value">-</div>
      <div class="badge">Data</div>
    </div>

    <p>Kelola seluruh data mahasiswa kerja praktek.</p>

    <div class="actions">
      <a class="btn primary" href="{{ route('admin.mahasiswa.index') }}">
        Lihat Data
      </a>
    </div>
  </div>

  {{-- Card Pengajuan --}}
  <div class="card col-6">
    <h3>Pengajuan KP</h3>

    <div class="kpi">
      <div class="value">-</div>
      <div class="badge">Data</div>
    </div>

    <p>Kelola pengajuan kerja praktek mahasiswa.</p>

    <div class="actions">
      <a class="btn primary" href="{{ route('admin.pengajuan.index') }}">
        Lihat Pengajuan
      </a>
    </div>
  </div>

</div>
@endsection