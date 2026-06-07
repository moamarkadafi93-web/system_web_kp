@extends('layouts.app-shell')

@section('title', 'Laporan KP')
@section('page_title', 'Laporan KP')
@section('page_subtitle', 'Rekap mahasiswa KP, dosen pembimbing, logbook, dan penilaian')

@section('content')

<div class="grid">

    <div class="card col-4">
        <h3>Total Data</h3>
        <div class="kpi">
            <div class="value">{{ $totalLaporan ?? 0 }}</div>
            <div class="badge info">Laporan</div>
        </div>
        <p>Jumlah seluruh data laporan KP.</p>
    </div>

    <div class="card col-4">
        <h3>Sudah Dinilai</h3>
        <div class="kpi">
            <div class="value">{{ $totalSelesai ?? 0 }}</div>
            <div class="badge success">Selesai</div>
        </div>
        <p>Mahasiswa yang sudah mendapatkan nilai.</p>
    </div>

    <div class="card col-4">
        <h3>Belum Dinilai</h3>
        <div class="kpi">
            <div class="value">{{ $totalBelumDinilai ?? 0 }}</div>
            <div class="badge warning">Pending</div>
        </div>
        <p>Mahasiswa yang belum mendapatkan nilai.</p>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Data Laporan KP</h3>
                <p>Rekap lengkap mahasiswa, perusahaan, logbook, dan nilai.</p>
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
                        <th>Nilai</th>
                        <th>Catatan Dosen</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($laporanList as $index => $item)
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

                            <td>
                                <strong>{{ $item->nilai_angka ?? '-' }}</strong>
                                <br>
                                <small>{{ $item->nilai_huruf ?? '-' }}</small>
                            </td>

                            <td>{{ $item->catatan_dosen ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="empty-state">
                                Belum ada data laporan KP.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection