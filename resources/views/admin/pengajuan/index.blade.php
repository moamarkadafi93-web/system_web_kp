@extends('layouts.app-shell')

@section('title', 'Daftar Pengajuan KP')
@section('page_title', 'Daftar Pengajuan KP')
@section('page_subtitle', 'Kelola pengajuan kerja praktek mahasiswa')

@section('content')
<div class="grid">

    {{-- CARD TABLE --}}
    <div class="card col-12">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <div>
                <h3>Daftar Pengajuan KP</h3>
                <p>Data pengajuan kerja praktek mahasiswa.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="status approved" style="margin-bottom:10px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="status rejected" style="margin-bottom:10px;">
                {{ session('error') }}
            </div>
        @endif

        @if($pengajuans->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Judul KP</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pengajuans as $item)

                        @php
                            // LABEL STATUS
                            $statusLabel = match ($item->status) {
                                'pending' => 'Menunggu Verifikasi Admin',
                                'disetujui_admin' => 'Disetujui Admin',
                                'ditolak_admin' => 'Ditolak Admin',
                                'disetujui_kaprodi' => 'Disetujui Kaprodi',
                                'ditolak_kaprodi' => 'Ditolak Kaprodi',
                                default => $item->status ?? '-',
                            };

                            // WARNA STATUS
                            $statusClass = 'waiting';

                            if (in_array($item->status, ['disetujui_admin', 'disetujui_kaprodi'])) {
                                $statusClass = 'approved';
                            } elseif (in_array($item->status, ['ditolak_admin', 'ditolak_kaprodi'])) {
                                $statusClass = 'rejected';
                            }
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->mahasiswa->name ?? '-' }}
                            </td>

                            <td>
                                <strong>{{ $item->judul_kp }}</strong>
                            </td>

                            <td>
                                {{ $item->nama_perusahaan }}
                            </td>

                            <td>
                                <span class="status {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td>
                                {{ $item->created_at ? $item->created_at->format('d-m-Y H:i') : '-' }}
                            </td>

                            <td>
                                <a href="{{ route('admin.pengajuan.detail', $item->id) }}"
                                   class="btn primary">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>
        @else
            <div style="margin-top:10px; padding:12px; background:#fef3c7; border-radius:10px;">
                Belum ada data pengajuan KP.
            </div>
        @endif

    </div>

</div>
@endsection