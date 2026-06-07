@extends('layouts.app-shell')

@section('title', 'Dokumen Mahasiswa')
@section('page_title', 'Dokumen Mahasiswa')
@section('page_subtitle', 'Kelola dan upload berkas kerja praktek')

@section('content')
<div class="grid">

    @if(session('success'))
        <div class="status approved col-12">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="status rejected col-12">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="col-12" style="background:#fee2e2; color:#991b1b; padding:12px; border-radius:14px;">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $statusDokumen = $pengajuan->status_dokumen ?? 'belum_upload';

        $suratAdmin = [
            'surat_pengantar_kp' => 'Surat Pengantar Kerja Praktek',
            'surat_keterangan_kp' => 'Surat Keterangan Kerja Praktek',
        ];
    @endphp

    {{-- STATUS --}}
    <div class="card col-12">
        <h3>Status Dokumen</h3>

        <div style="margin-top:10px;">
            @if($statusDokumen === 'lengkap')
                <span class="status approved">Lengkap</span>
            @elseif($statusDokumen === 'revisi')
                <span class="status rejected">Perlu Revisi</span>
            @elseif($statusDokumen === 'menunggu_verifikasi')
                <span class="status waiting">Menunggu Verifikasi</span>
            @else
                <span class="status">Belum Upload</span>
            @endif
        </div>

        @if($pengajuan->catatan_dokumen)
            <div style="margin-top:12px; color:#92400e;">
                <strong>Catatan Admin:</strong> {{ $pengajuan->catatan_dokumen }}
            </div>
        @endif
    </div>

    {{-- DOKUMEN MAHASISWA --}}
    <div class="card col-12">
        <h3>Dokumen Persyaratan</h3>

        <div class="grid" style="margin-top:10px;">
            @foreach($jenisDokumenMahasiswa as $key => $label)
                @php
                    $dokumen = $dokumenMap[$key] ?? null;
                    $isLocked = $statusDokumen === 'lengkap';
                @endphp

                <div class="card col-6">
                    <h3>{{ $label }}</h3>

                    <p>
                        {{ $dokumen ? 'Dokumen sudah diupload.' : 'Dokumen belum diupload.' }}
                    </p>

                    <div style="margin-top:6px;">
                        @if($dokumen)
                            <span class="status approved">Sudah Upload</span>
                        @else
                            <span class="status">Belum Upload</span>
                        @endif
                    </div>

                    @if($dokumen)
                        <div class="actions">
                            <a href="{{ route('mahasiswa.dokumen.view', $dokumen->id) }}" target="_blank" class="btn">
                                Lihat
                            </a>

                            <a href="{{ route('mahasiswa.dokumen.download', $dokumen->id) }}" class="btn primary">
                                Download
                            </a>
                        </div>
                    @endif

                    @if($isLocked)
                        <p style="margin-top:10px; color:#92400e;">
                            Dokumen sudah diverifikasi dan tidak dapat diubah.
                        </p>
                    @else
                        <form action="{{ route('mahasiswa.dokumen.upload') }}"
                              method="POST"
                              enctype="multipart/form-data"
                              style="margin-top:10px;">
                            @csrf
                            <input type="hidden" name="jenis_dokumen" value="{{ $key }}">

                            <input type="file" name="file" class="form-input" required>

                            <div class="actions">
                                <button type="submit" class="btn primary">
                                    {{ $dokumen ? 'Ganti' : 'Upload' }}
                                </button>
                            </div>
                        </form>

                        @if($dokumen)
                            <form action="{{ route('mahasiswa.dokumen.destroy', $dokumen->id) }}"
                                  method="POST"
                                  style="margin-top:10px;"
                                  onsubmit="return confirm('Yakin ingin menghapus dokumen ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- SURAT ADMIN --}}
    <div class="card col-12">
        <h3>Surat Resmi dari Admin</h3>

        <div class="grid" style="margin-top:10px;">
            @foreach($suratAdmin as $key => $label)
                @php
                    $dokumen = $dokumenMap[$key] ?? null;
                @endphp

                <div class="card col-6">
                    <h3>{{ $label }}</h3>

                    <p>
                        {{ $dokumen ? 'Surat tersedia.' : 'Surat belum tersedia.' }}
                    </p>

                    @if($dokumen)
                        <span class="status approved">Tersedia</span>

                        <div class="actions">
                            <a href="{{ route('mahasiswa.dokumen.view', $dokumen->id) }}" target="_blank" class="btn">
                                Lihat
                            </a>

                            <a href="{{ route('mahasiswa.dokumen.download', $dokumen->id) }}" class="btn primary">
                                Download
                            </a>
                        </div>
                    @else
                        <span class="status">Belum Ada</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="card col-12">
        <p>
            Format file: PDF, JPG, JPEG, PNG. Maksimal ukuran 2 MB.
        </p>
    </div>

</div>
@endsection