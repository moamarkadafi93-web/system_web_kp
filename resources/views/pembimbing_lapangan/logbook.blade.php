@extends('layouts.app-shell')

@section('title', 'Logbook Mahasiswa')
@section('page_title', 'Logbook Mahasiswa')
@section('page_subtitle', 'Pantau aktivitas dan progres mahasiswa Kerja Praktek')

@section('content')

<div class="grid">

    <div class="card col-4">
        <h3>Total Logbook</h3>
        <div class="kpi">
            <div class="value">{{ $logbooks->count() }}</div>
            <div class="badge info">Logbook</div>
        </div>
        <p>Jumlah seluruh logbook mahasiswa.</p>
    </div>

    <div class="card col-4">
        <h3>Mahasiswa Aktif</h3>
        <div class="kpi">
            <div class="value">
                {{ $logbooks->pluck('pengajuanKp.user.id')->filter()->unique()->count() }}
            </div>
            <div class="badge success">Aktif</div>
        </div>
        <p>Mahasiswa yang sudah mengisi logbook.</p>
    </div>

    <div class="card col-4">
        <h3>Logbook Terbaru</h3>
        <div class="kpi">
            <div class="value" style="font-size:18px;">
                {{ $logbooks->first()?->tanggal ? \Carbon\Carbon::parse($logbooks->first()->tanggal)->format('d-m-Y') : '-' }}
            </div>
            <div class="badge warning">Terbaru</div>
        </div>
        <p>Tanggal entri logbook terakhir.</p>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Daftar Logbook</h3>
                <p>Seluruh aktivitas mahasiswa kerja praktik yang sudah tercatat.</p>
            </div>

            <a href="{{ route('pembimbing_lapangan.dashboard') }}" class="btn secondary">
                Kembali
            </a>
        </div>

        <div class="table-responsive">
            <table class="table wide-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Perusahaan</th>
                        <th>Tanggal</th>
                        <th>Kegiatan</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($logbooks as $logbook)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ optional(optional($logbook->pengajuanKp)->user)->name ?? '-' }}</strong>
                                <br>
                                <small>{{ optional(optional(optional($logbook->pengajuanKp)->user)->mahasiswaProfile)->nim ?? '-' }}</small>
                            </td>

                            <td>{{ optional($logbook->pengajuanKp)->nama_perusahaan ?? '-' }}</td>

                            <td>
                                {{ $logbook->tanggal ? \Carbon\Carbon::parse($logbook->tanggal)->format('d-m-Y') : '-' }}
                            </td>

                            <td>{{ $logbook->kegiatan ?? '-' }}</td>

                            <td>{{ $logbook->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada data logbook mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection