@extends('layouts.app-shell')

@section('title', 'Dashboard Kaprodi')
@section('page_title', 'Dashboard Kaprodi')
@section('page_subtitle', 'Ringkasan pengajuan Kerja Praktek mahasiswa')

@section('content')

<div class="grid">

    {{-- Card Statistik --}}
    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Total Pengajuan</h3>
                <p>Seluruh pengajuan KP mahasiswa</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $totalPengajuan ?? 0 }}</div>
            <div class="badge info">Total</div>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Menunggu Validasi</h3>
                <p>Pengajuan yang perlu ditinjau</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $menungguValidasi ?? 0 }}</div>
            <div class="badge warning">Pending</div>
        </div>

        <div class="actions">
            <a class="btn primary" href="{{ route('kaprodi.pengajuan.index') }}">
                Validasi Sekarang
            </a>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Pengajuan Disetujui</h3>
                <p>Pengajuan KP yang telah disetujui</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $disetujui ?? 0 }}</div>
            <div class="badge success">Disetujui</div>
        </div>
    </div>

    {{-- Tabel Pengajuan Terbaru --}}
    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Daftar Pengajuan Terbaru</h3>
                <p>Data pengajuan Kerja Praktek terbaru dari mahasiswa</p>
            </div>

            <a href="{{ route('kaprodi.pengajuan.index') }}" class="btn secondary">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Judul KP</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengajuanTerbaru ?? [] as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $item->user->name ?? '-' }}</strong>
                                <br>
                                <small>{{ $item->user->nim ?? '-' }}</small>
                            </td>

                            <td>{{ $item->judul_kp ?? '-' }}</td>

                            <td>{{ $item->nama_perusahaan ?? '-' }}</td>

                            <td>
                                @php
                                    $status = strtolower($item->status ?? 'menunggu');

                                    $badgeClass = match ($status) {
                                        'disetujui', 'diterima' => 'success',
                                        'ditolak' => 'danger',
                                        'revisi', 'perbaikan' => 'warning',
                                        default => 'warning',
                                    };
                                @endphp

                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($item->status ?? 'Menunggu') }}
                                </span>
                            </td>

                            <td class="text-right">
                                <a href="{{ route('kaprodi.pengajuan.show', $item->id) }}" class="btn small secondary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada data pengajuan KP.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection