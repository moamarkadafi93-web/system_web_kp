@extends('layouts.app-shell')

@section('title', 'Mahasiswa KP')
@section('page_title', 'Mahasiswa KP')
@section('page_subtitle', 'Lihat data mahasiswa yang sedang menjalani Kerja Praktek')

@section('content')

<div class="grid">

    <div class="card col-4">
        <h3>Total Mahasiswa</h3>
        <div class="kpi">
            <div class="value">{{ $mahasiswa->count() }}</div>
            <div class="badge info">Mahasiswa</div>
        </div>
        <p>Jumlah mahasiswa kerja praktik yang terdata.</p>
    </div>

    <div class="card col-4">
        <h3>Prodi Terdata</h3>
        <div class="kpi">
            <div class="value">{{ $mahasiswa->pluck('prodi')->filter()->unique()->count() }}</div>
            <div class="badge success">Prodi</div>
        </div>
        <p>Jumlah program studi dari data mahasiswa.</p>
    </div>

    <div class="card col-4">
        <h3>Angkatan Terbaru</h3>
        <div class="kpi">
            <div class="value">{{ $mahasiswa->max('angkatan') ?? '-' }}</div>
            <div class="badge warning">Angkatan</div>
        </div>
        <p>Angkatan mahasiswa terbaru yang sedang KP.</p>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Data Mahasiswa</h3>
                <p>Informasi mahasiswa kerja praktik yang dapat dipantau pembimbing lapangan.</p>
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
                        <th>Prodi</th>
                        <th>Angkatan</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($mahasiswa as $m)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $m->user->name ?? '-' }}</strong>
                                <br>
                                <small>{{ $m->nim ?? '-' }} | {{ $m->user->email ?? '-' }}</small>
                            </td>

                            <td>{{ $m->prodi ?? '-' }}</td>

                            <td>{{ $m->angkatan ?? '-' }}</td>

                            <td>{{ $m->no_hp ?? '-' }}</td>

                            <td>{{ $m->alamat ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada data mahasiswa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection