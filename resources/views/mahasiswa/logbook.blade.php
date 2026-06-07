@extends('layouts.app-shell')

@section('title', 'Logbook KP')
@section('page_title', 'Logbook Kerja Praktek')
@section('page_subtitle', 'Catatan aktivitas harian selama kerja praktek')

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

    @if($pengajuan)

        {{-- INFO KP --}}
        <div class="card col-12">
            <h3>Informasi Kerja Praktek</h3>

            <table class="table" style="margin-top:10px;">
                <tr>
                    <th style="width:200px;">Judul KP</th>
                    <td>{{ $pengajuan->judul_kp ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Perusahaan</th>
                    <td>{{ $pengajuan->nama_perusahaan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="status waiting">
                            {{ $pengajuan->status ?? '-' }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Dosen Pembimbing</th>
                    <td>{{ $pengajuan->dosenPembimbing->name ?? 'Belum ditentukan' }}</td>
                </tr>
            </table>
        </div>

        {{-- FORM LOGBOOK --}}
        @if($pengajuan->status == 'disetujui_kaprodi')
        <div class="card col-12">
            <h3>Tambah Logbook</h3>

            <form method="POST" action="{{ route('mahasiswa.logbook.store') }}" style="margin-top:12px;">
                @csrf

                <div class="grid">
                    <div class="col-4">
                        <label class="form-label">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ old('tanggal') }}" class="form-input" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Kegiatan</label>
                        <textarea name="kegiatan" rows="4" class="form-input" required>{{ old('kegiatan') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="form-input">{{ old('keterangan') }}</textarea>
                    </div>
                </div>

                <div class="actions" style="margin-top:12px;">
                    <button type="submit" class="btn primary">
                        Simpan Logbook
                    </button>
                </div>
            </form>
        </div>
        @else
        <div class="card col-12">
            <p style="color:#92400e;">
                Logbook hanya bisa diisi setelah pengajuan KP disetujui Kaprodi.
            </p>
        </div>
        @endif

        {{-- RIWAYAT --}}
        <div class="card col-12">
            <h3>Riwayat Logbook</h3>

            <table class="table" style="margin-top:10px;">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuan->logbooks ?? [] as $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $log->tanggal }}</td>
                            <td>{{ $log->kegiatan }}</td>
                            <td>{{ $log->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:var(--muted);">
                                Belum ada data logbook.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    @else
        <div class="card col-12">
            <p style="color:#92400e;">
                Kamu belum memiliki pengajuan KP.
            </p>
        </div>
    @endif

</div>
@endsection