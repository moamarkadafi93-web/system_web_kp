@extends('layouts.app-shell')

@section('title', 'Riwayat Pengajuan KP')
@section('page_title', 'Riwayat Pengajuan KP')
@section('page_subtitle', 'Daftar pengajuan kerja praktek yang pernah Anda kirim')

@section('content')
<div class="card col-12">

    @if(session('success'))
        <div class="status approved" style="margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:16px;">
        <div>
            <h3>Daftar Pengajuan KP</h3>
            <p>Data pengajuan kerja praktek beserta status verifikasinya.</p>
        </div>

        <a href="{{ route('mahasiswa.pengajuan.create') }}" class="btn primary">
            Daftar KP
        </a>
    </div>

    <div style="overflow-x:auto;">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Perusahaan</th>
                    <th>Status</th>
                    <th>Dosen Pembimbing</th>
                    <th>Catatan Admin</th>
                    <th>Catatan Kaprodi</th>
                    <th>Tanggal</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pengajuan as $item)
                    @php
                        $statusLabel = match ($item->status) {
                            'pending' => 'Menunggu Verifikasi Admin',
                            'disetujui_admin' => 'Disetujui Admin',
                            'ditolak_admin' => 'Ditolak Admin',
                            'disetujui_kaprodi' => 'Disetujui Kaprodi',
                            'ditolak_kaprodi' => 'Ditolak Kaprodi',
                            default => $item->status,
                        };

                        $statusClass = 'waiting';

                        if (in_array($item->status, ['disetujui_admin', 'disetujui_kaprodi'])) {
                            $statusClass = 'approved';
                        } elseif (in_array($item->status, ['ditolak_admin', 'ditolak_kaprodi'])) {
                            $statusClass = 'rejected';
                        }
                    @endphp

                    <tr>
                        <td>
                            <strong>{{ $item->judul_kp }}</strong>
                        </td>
                        <td>{{ $item->nama_perusahaan }}</td>
                        <td>
                            <span class="status {{ $statusClass }}">
                                {{ $statusLabel }}
                            </span>
                        </td>
                        <td>{{ $item->dosenPembimbing->name ?? '-' }}</td>
                        <td>{{ $item->catatan_admin ?: '-' }}</td>
                        <td>{{ $item->catatan_kaprodi ?: '-' }}</td>
                        <td>{{ optional($item->created_at)->format('d-m-Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; color:var(--muted); padding:24px;">
                            Belum ada pengajuan KP.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection