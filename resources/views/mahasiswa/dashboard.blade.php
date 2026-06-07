@extends('layouts.app-shell')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard Mahasiswa')
@section('page_subtitle', 'Ringkasan status Kerja Praktek Anda')

@section('content')
<div class="grid">

  {{-- Status Pengajuan --}}
  <div class="card col-4">
    <h3>Status Pengajuan</h3>

    <div class="kpi">
      <div class="value">
        <span class="status waiting">Menunggu</span>
      </div>
      <div class="badge">KP-2026</div>
    </div>

    <p>Terakhir update: hari ini 10:12</p>

    <div class="actions">
      <a class="btn primary" href="{{ url('/mahasiswa/pengajuan') }}">Lihat Detail</a>
      <a class="btn" href="{{ url('/mahasiswa/daftar-kp') }}">Edit Pengajuan</a>
    </div>
  </div>

  {{-- Dosen Pembimbing --}}
  <div class="card col-4">
    <h3>Dosen Pembimbing</h3>

    <div class="kpi">
      <div class="value">-</div>
      <div class="badge">Belum</div>
    </div>

    <p>Belum ditugaskan oleh kaprodi.</p>

    <div class="actions">
      <a class="btn" href="{{ url('/mahasiswa/status') }}">Lihat Status</a>
    </div>
  </div>

  {{-- Logbook --}}
  <div class="card col-4">
    <h3>Logbook</h3>

    <div class="kpi">
      <div class="value">0</div>
      <div class="badge">Entri</div>
    </div>

    <p>Mulai isi logbook setelah KP disetujui.</p>

    <div class="actions">
      <a class="btn primary" href="{{ url('/mahasiswa/logbook') }}">Tambah Entri</a>
      <a class="btn" href="{{ url('/mahasiswa/logbook') }}">Lihat Logbook</a>
    </div>
  </div>

  {{-- Timeline Proses KP --}}
  <div class="card col-8">
    <h3>Timeline Proses KP</h3>
    <p>Pantau progress pengajuan KP kamu di sini.</p>

    <table class="table" style="margin-top:10px;">
      <thead>
        <tr>
          <th>Tahap</th>
          <th>Status</th>
          <th>Tanggal</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Pengajuan</td>
          <td><span class="status approved">Terkirim</span></td>
          <td>2026-03-05</td>
        </tr>
        <tr>
          <td>Validasi Kaprodi</td>
          <td><span class="status waiting">Menunggu</span></td>
          <td>-</td>
        </tr>
        <tr>
          <td>Penugasan Pembimbing</td>
          <td><span class="status waiting">Menunggu</span></td>
          <td>-</td>
        </tr>
      </tbody>
    </table>
  </div>

  {{-- Pengingat --}}
  <div class="card col-4">
    <h3>Pengingat</h3>
    <p>Hal-hal yang sebaiknya kamu lakukan berikutnya.</p>

    <div style="margin-top:10px; display:grid; gap:10px;">
      <div style="padding:12px; border:1px solid var(--border); border-radius:14px; background:var(--panel2);">
        <div style="font-weight:900; font-size:13px;">Lengkapi berkas pengajuan</div>
        <div style="font-size:13px; color:var(--muted); margin-top:4px;">
          Pastikan file proposal/instansi sudah diunggah (jika diperlukan).
        </div>
      </div>

      <div style="padding:12px; border:1px solid var(--border); border-radius:14px; background:var(--panel2);">
        <div style="font-weight:900; font-size:13px;">Pantau validasi kaprodi</div>
        <div style="font-size:13px; color:var(--muted); margin-top:4px;">
          Jika terlalu lama, kamu bisa hubungi admin prodi.
        </div>
      </div>
    </div>

    <div class="actions" style="margin-top:12px;">
      <a class="btn primary" href="{{ url('/mahasiswa/daftar-kp') }}">Buat Pengajuan</a>
      <a class="btn" href="{{ url('/mahasiswa/dokumen') }}">Buka Dokumen</a>
    </div>
  </div>

</div>
@endsection