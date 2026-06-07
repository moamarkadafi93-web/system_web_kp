@extends('layouts.app-shell')

@section('title', 'Dashboard Pembimbing Lapangan')
@section('page_title', 'Dashboard Pembimbing Lapangan')
@section('page_subtitle', 'Pantau progres dan logbook mahasiswa Kerja Praktek')

@section('content')

<div class="grid">

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Mahasiswa Bimbingan</h3>
                <p>Jumlah mahasiswa yang sedang dibimbing di lapangan.</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $totalMahasiswa ?? 0 }}</div>
            <div class="badge success">Aktif</div>
        </div>

        <div class="actions">
            <a class="btn primary" href="{{ route('pembimbing_lapangan.mahasiswa.index') }}">
                Lihat Mahasiswa
            </a>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Total Logbook</h3>
                <p>Jumlah logbook mahasiswa yang sudah tercatat.</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $totalLogbook ?? 0 }}</div>
            <div class="badge info">Tersedia</div>
        </div>

        <div class="actions">
            <a class="btn primary" href="{{ route('pembimbing_lapangan.logbook.index') }}">
                Lihat Logbook
            </a>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Notifikasi</h3>
                <p>Informasi terbaru terkait aktivitas mahasiswa KP.</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $totalNotifikasi ?? 0 }}</div>
            <div class="badge warning">Info</div>
        </div>

        <div class="actions">
            <a class="btn primary" href="{{ route('pembimbing_lapangan.notifikasi.index') }}">
                Buka Notifikasi
            </a>
        </div>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Ringkasan Mahasiswa KP</h3>
                <p>Pantau progres singkat mahasiswa yang sedang dibimbing.</p>
            </div>

            <a href="{{ route('pembimbing_lapangan.mahasiswa.index') }}" class="btn secondary">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table wide-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Perusahaan</th>
                        <th>Status KP</th>
                        <th>Update Terakhir</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($mahasiswaList ?? [] as $mahasiswa)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $mahasiswa->name ?? '-' }}</strong>
                                <br>
                                <small>{{ $mahasiswa->nim ?? '-' }}</small>
                            </td>

                            <td>{{ $mahasiswa->tempat_kp ?? '-' }}</td>

                            <td>
                                <span class="badge success">
                                    {{ $mahasiswa->progres ?? 'Aktif' }}
                                </span>
                            </td>

                            <td>{{ $mahasiswa->update_terakhir ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada data mahasiswa untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Logbook Terbaru</h3>
                <p>Pantau entri logbook terbaru dari mahasiswa.</p>
            </div>

            <a href="{{ route('pembimbing_lapangan.logbook.index') }}" class="btn secondary">
                Lihat Semua
            </a>
        </div>

        <div class="table-responsive">
            <table class="table wide-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($logbookList ?? [] as $logbook)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $logbook->mahasiswa_nama ?? '-' }}</strong>
                            </td>

                            <td>{{ $logbook->tanggal ?? '-' }}</td>

                            <td>{{ $logbook->aktivitas ?? '-' }}</td>

                            <td>
                                <span class="badge success">
                                    {{ $logbook->status ?? 'Terkirim' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                Belum ada data logbook untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection