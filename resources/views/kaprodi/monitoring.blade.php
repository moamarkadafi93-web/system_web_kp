@extends('layouts.app-shell')

@section('title', 'Monitoring KP')
@section('page_title', 'Monitoring KP')
@section('page_subtitle', 'Pantau progres mahasiswa, dosen pembimbing, dan logbook KP')

@section('content')

<div class="grid">

    <div class="card col-6">
        <h3>Total Monitoring</h3>
        <div class="kpi">
            <div class="value">{{ $totalPengajuan ?? 0 }}</div>
            <div class="badge info">Data</div>
        </div>
        <p>Jumlah data mahasiswa KP yang dipantau.</p>
    </div>

    <div class="card col-6">
        <h3>Disetujui Kaprodi</h3>
        <div class="kpi">
            <div class="value">{{ $totalDisetujui ?? 0 }}</div>
            <div class="badge success">Setuju</div>
        </div>
        <p>Pengajuan yang sudah disetujui Kaprodi.</p>
    </div>

    <div class="card col-6">
        <h3>Ditolak Kaprodi</h3>
        <div class="kpi">
            <div class="value">{{ $totalDitolak ?? 0 }}</div>
            <div class="badge danger">Ditolak</div>
        </div>
        <p>Pengajuan yang ditolak Kaprodi.</p>
    </div>

    <div class="card col-6">
        <h3>Belum Ada Dospem</h3>
        <div class="kpi">
            <div class="value">{{ $totalBelumAdaDospem ?? 0 }}</div>
            <div class="badge warning">Pending</div>
        </div>
        <p>Mahasiswa yang belum ditugaskan dosen pembimbing.</p>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Data Monitoring Mahasiswa KP</h3>
                <p>Pantauan status pengajuan, dosen pembimbing, dan progres logbook mahasiswa.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table wide-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Prodi</th>
                        <th>Judul KP</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Dosen Pembimbing</th>
                        <th>Logbook</th>
                        <th>Update Terakhir</th>
                        <th>Progres</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($monitoringList as $index => $item)
                        @php
                            $status = strtolower($item->status ?? '');

                            $badgeClass = match ($status) {
                                'disetujui_kaprodi' => 'success',
                                'ditolak_kaprodi' => 'danger',
                                'disetujui_admin' => 'warning',
                                default => 'info',
                            };

                            $statusText = match ($status) {
                                'disetujui_kaprodi' => 'Disetujui Kaprodi',
                                'ditolak_kaprodi' => 'Ditolak Kaprodi',
                                'disetujui_admin' => 'Menunggu Kaprodi',
                                default => ucfirst(str_replace('_', ' ', $item->status ?? '-')),
                            };

                            $progressBadge = ($item->jumlah_logbook ?? 0) > 0 ? 'success' : 'warning';
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <strong>{{ $item->nama_mahasiswa ?? '-' }}</strong>
                                <br>
                                <small>{{ $item->nim ?? '-' }}</small>
                            </td>

                            <td>{{ $item->prodi ?? '-' }}</td>

                            <td>{{ $item->judul_kp ?? '-' }}</td>

                            <td>{{ $item->nama_perusahaan ?? '-' }}</td>

                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>

                            <td>{{ $item->dosen_pembimbing ?? '-' }}</td>

                            <td>{{ $item->jumlah_logbook ?? 0 }}</td>

                            <td>{{ $item->update_terakhir ?? '-' }}</td>

                            <td>
                                <span class="badge {{ $progressBadge }}">
                                    {{ $item->progres ?? '-' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-state">
                                Belum ada data monitoring mahasiswa KP.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection