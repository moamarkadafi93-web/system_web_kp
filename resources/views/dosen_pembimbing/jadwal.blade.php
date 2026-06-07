@extends('layouts.app-shell')

@section('title', 'Jadwal Bimbingan')
@section('page_title', 'Jadwal Bimbingan')
@section('page_subtitle', 'Kelola jadwal bimbingan mahasiswa Kerja Praktek')

@section('content')

<div class="grid">

    <div class="card col-4">
        <h3>Total Jadwal</h3>
        <div class="kpi">
            <div class="value">{{ $jadwal->count() ?? 0 }}</div>
            <div class="badge info">Jadwal</div>
        </div>
        <p>Jumlah jadwal bimbingan yang sudah dibuat.</p>
    </div>

    <div class="card col-4">
        <h3>Hari Ini</h3>
        <div class="kpi">
            <div class="value">
                {{ $jadwal->filter(fn($item) => \Carbon\Carbon::parse($item->tanggal)->isToday())->count() ?? 0 }}
            </div>
            <div class="badge warning">Hari Ini</div>
        </div>
        <p>Jadwal bimbingan yang berlangsung hari ini.</p>
    </div>

    <div class="card col-4">
        <h3>Mahasiswa Bimbingan</h3>
        <div class="kpi">
            <div class="value">{{ $mahasiswaList->count() ?? 0 }}</div>
            <div class="badge success">Aktif</div>
        </div>
        <p>Mahasiswa yang berada dalam bimbingan dosen.</p>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Daftar Jadwal Bimbingan</h3>
                <p>Daftar jadwal bimbingan mahasiswa KP.</p>
            </div>

            <a href="{{ route('dosen_pembimbing.jadwal.create') }}" class="btn primary">
                + Tambah Jadwal
            </a>
        </div>

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table wide-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Tempat</th>
                        <th>Catatan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jadwal as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $item->mahasiswa->name ?? '-' }}</strong>
                                <br>
                                <small>{{ $item->mahasiswa->mahasiswaProfile->nim ?? '-' }}</small>
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                            </td>

                            <td>{{ \Carbon\Carbon::parse($item->jam)->format('H:i') }}</td>

                            <td>{{ $item->tempat ?? '-' }}</td>

                            <td>{{ $item->catatan ?? '-' }}</td>

                            <td>
                                @if(\Carbon\Carbon::parse($item->tanggal)->isToday())
                                    <span class="badge warning">Hari Ini</span>
                                @elseif(\Carbon\Carbon::parse($item->tanggal)->isPast())
                                    <span class="badge info">Selesai</span>
                                @else
                                    <span class="badge success">Akan Datang</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                Belum ada jadwal bimbingan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection