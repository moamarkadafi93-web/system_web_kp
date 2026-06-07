@extends('layouts.app-shell')

@section('title', 'Dashboard Dosen Pembimbing')
@section('page_title', 'Dashboard Dosen Pembimbing')
@section('page_subtitle', 'Monitoring bimbingan, logbook, jadwal, dan penilaian mahasiswa KP')

@section('content')

<div class="grid">

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Mahasiswa Bimbingan</h3>
                <p>Jumlah mahasiswa yang sedang dibimbing.</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $totalMahasiswa ?? 0 }}</div>
            <div class="badge success">Aktif</div>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Logbook Masuk</h3>
                <p>Total logbook dari mahasiswa bimbingan.</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $totalLogbook ?? 0 }}</div>
            <div class="badge warning">Perlu Cek</div>
        </div>

        <div class="actions">
            <a href="{{ route('dosen_pembimbing.bimbingan.index') }}" class="btn primary">
                Lihat Bimbingan
            </a>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Sudah Dinilai</h3>
                <p>Mahasiswa yang sudah mendapatkan nilai.</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $totalSudahDinilai ?? 0 }}</div>
            <div class="badge info">Selesai</div>
        </div>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Daftar Mahasiswa Bimbingan</h3>
                <p>Daftar mahasiswa KP yang ditugaskan kepada dosen pembimbing.</p>
            </div>

            <a href="{{ route('dosen_pembimbing.bimbingan.index') }}" class="btn secondary">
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
                        <th>Logbook</th>
                        <th>Status Nilai</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($mahasiswaBimbingan ?? [] as $item)
                        @php
                            $mahasiswa = $item->mahasiswa ?? $item->user;
                            $profile = $mahasiswa?->mahasiswaProfile;
                            $jumlahLogbook = $item->logbooks->count() ?? 0;
                            $sudahDinilai = !empty($item->nilai_angka) || !empty($item->nilai_huruf);
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $mahasiswa->name ?? '-' }}</strong>
                                <br>
                                <small>{{ $profile->nim ?? '-' }}</small>
                            </td>

                            <td>{{ $item->judul_kp ?? '-' }}</td>

                            <td>{{ $item->nama_perusahaan ?? '-' }}</td>

                            <td>{{ $jumlahLogbook }}</td>

                            <td>
                                @if($sudahDinilai)
                                    <span class="badge success">Sudah Dinilai</span>
                                @else
                                    <span class="badge warning">Belum Dinilai</span>
                                @endif
                            </td>

                            <td class="text-right">
                                <a href="{{ route('dosen_pembimbing.bimbingan.show', $item->id) }}" class="btn small primary">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                Belum ada mahasiswa bimbingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection