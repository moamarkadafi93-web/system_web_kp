@extends('layouts.app-shell')

@section('title', 'Detail Pengajuan KP')
@section('page_title', 'Detail Pengajuan KP')
@section('page_subtitle', 'Informasi lengkap pengajuan kerja praktek')

@section('content')
<div class="grid">

    @if(session('success'))
        <div class="status approved col-12">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="status rejected col-12">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="card col-12" style="background:#fee2e2; color:#991b1b;">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $statusLabel = match ($pengajuan->status) {
            'pending' => 'Menunggu Verifikasi Admin',
            'disetujui_admin' => 'Disetujui Admin',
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

        $statusDokumen = $pengajuan->status_dokumen ?? 'belum_upload';

        $statusDokumenLabel = match ($statusDokumen) {
            'lengkap' => 'Lengkap',
            'revisi' => 'Perlu Revisi',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            default => 'Belum Upload',
        };

        $statusDokumenClass = match ($statusDokumen) {
            'lengkap' => 'approved',
            'revisi' => 'rejected',
            'menunggu_verifikasi' => 'waiting',
            default => '',
        };
    @endphp

    <div class="card col-12">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:14px;">
            <div>
                <h3>Informasi Pengajuan</h3>
                <p>Data mahasiswa dan detail kerja praktek.</p>
            </div>

            <a href="{{ route('admin.pengajuan.index') }}" class="btn">Kembali</a>
        </div>

        <table class="table">
            <tr>
                <th style="width:220px;">Nama Mahasiswa</th>
                <td>{{ $pengajuan->mahasiswa->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $pengajuan->mahasiswa->email ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIM</th>
                <td>{{ $pengajuan->mahasiswa->mahasiswaProfile->nim ?? '-' }}</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>{{ $pengajuan->mahasiswa->mahasiswaProfile->prodi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Angkatan</th>
                <td>{{ $pengajuan->mahasiswa->mahasiswaProfile->angkatan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Judul KP</th>
                <td>{{ $pengajuan->judul_kp ?? '-' }}</td>
            </tr>
            <tr>
                <th>Perusahaan</th>
                <td>{{ $pengajuan->nama_perusahaan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Alamat Perusahaan</th>
                <td>{{ $pengajuan->alamat_perusahaan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td><span class="status {{ $statusClass }}">{{ $statusLabel }}</span></td>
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
                <td>{{ $pengajuan->dosenPembimbing->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    @if($pengajuan->status == 'pending')
        <div class="card col-12">
            <h3>Verifikasi Pengajuan</h3>
            <p>Berikan keputusan verifikasi untuk pengajuan mahasiswa.</p>

            <form method="POST" action="{{ route('admin.pengajuan.verifikasi', $pengajuan->id) }}" style="margin-top:12px;">
                @csrf

                <label class="form-label">Catatan Admin</label>
                <textarea name="catatan_admin" rows="3" class="form-input">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>

                <div class="actions">
                    <button type="submit" name="status" value="disetujui_admin" class="btn primary">
                        Setujui
                    </button>

                    <button type="submit" name="status" value="ditolak_admin" class="btn" style="background:#ef4444; color:white;">
                        Tolak
                    </button>
                </div>
            </form>
        </div>
    @endif

    <div class="card col-12">
        <h3>Status Dokumen</h3>
        <p>Status kelengkapan dokumen mahasiswa.</p>

        <div style="margin-top:10px;">
            <span class="status {{ $statusDokumenClass }}">{{ $statusDokumenLabel }}</span>
        </div>

        @if($pengajuan->catatan_dokumen)
            <p style="margin-top:10px; color:#92400e;">
                <strong>Catatan:</strong> {{ $pengajuan->catatan_dokumen }}
            </p>
        @endif
    </div>

    <div class="card col-12">
        <h3>Dokumen Mahasiswa</h3>
        <p>Daftar dokumen persyaratan yang diunggah mahasiswa.</p>

        <div style="overflow-x:auto; margin-top:12px;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Jenis Dokumen</th>
                        <th>Status</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jenisDokumenMahasiswa as $key => $label)
                        @php $dokumen = $dokumenMap[$key] ?? null; @endphp
                        <tr>
                            <td><strong>{{ $label }}</strong></td>
                            <td>
                                @if($dokumen)
                                    <span class="status approved">Sudah Upload</span>
                                @else
                                    <span class="status">Belum Upload</span>
                                @endif
                            </td>
                            <td>
                                @if($dokumen)
                                    <div class="actions" style="margin-top:0;">
                                        <a href="{{ route('admin.dokumen.lihat', $dokumen->id) }}" target="_blank" class="btn">
                                            Lihat
                                        </a>
                                        <a href="{{ route('admin.dokumen.download', $dokumen->id) }}" class="btn primary">
                                            Download
                                        </a>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card col-12">
        <h3>Verifikasi Dokumen</h3>
        <p>Tentukan status dokumen dan berikan catatan jika perlu revisi.</p>

        <form method="POST" action="{{ route('admin.pengajuan.verifikasi_dokumen', $pengajuan->id) }}" style="margin-top:12px;">
            @csrf

            <div class="grid">
                <div class="col-4">
                    <label class="form-label">Status Dokumen</label>
                    <select name="status_dokumen" class="form-input" required>
                        <option value="">Pilih Status</option>
                        <option value="lengkap" {{ old('status_dokumen', $pengajuan->status_dokumen) == 'lengkap' ? 'selected' : '' }}>Lengkap</option>
                        <option value="revisi" {{ old('status_dokumen', $pengajuan->status_dokumen) == 'revisi' ? 'selected' : '' }}>Revisi</option>
                    </select>
                </div>

                <div class="col-8">
                    <label class="form-label">Catatan Dokumen</label>
                    <textarea name="catatan_dokumen" rows="3" class="form-input" placeholder="Tulis catatan jika dokumen perlu revisi">{{ old('catatan_dokumen', $pengajuan->catatan_dokumen) }}</textarea>
                </div>
            </div>

            <div class="actions">
                <button type="submit" class="btn primary">Simpan Verifikasi</button>
            </div>
        </form>
    </div>

    <div class="card col-12">
        <h3>Surat dari Admin</h3>
        <p>Upload surat resmi untuk mahasiswa.</p>

        <div style="overflow-x:auto; margin-top:12px;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th>File Saat Ini</th>
                        <th>Upload / Ganti Surat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jenisDokumenAdmin as $key => $label)
                        @php $dokumen = $dokumenMap[$key] ?? null; @endphp
                        <tr>
                            <td><strong>{{ $label }}</strong></td>
                            <td>
                                @if($dokumen)
                                    <span class="status approved">Tersedia</span>
                                @else
                                    <span class="status">Belum Ada</span>
                                @endif
                            </td>
                            <td>
                                @if($dokumen)
                                    <div class="actions" style="margin-top:0;">
                                        <a href="{{ route('admin.dokumen.lihat', $dokumen->id) }}" target="_blank" class="btn">
                                            Lihat
                                        </a>
                                        <a href="{{ route('admin.dokumen.download', $dokumen->id) }}" class="btn primary">
                                            Download
                                        </a>
                                    </div>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.pengajuan.upload_surat', $pengajuan->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="jenis_dokumen" value="{{ $key }}">

                                    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
                                        <input type="file" name="file" class="form-input" style="max-width:260px;" required>
                                        <button type="submit" class="btn primary">
                                            {{ $dokumen ? 'Ganti' : 'Upload' }}
                                        </button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection