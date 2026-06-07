@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Jadwal Bimbingan</h4>
        <a href="#" class="btn btn-primary">
            + Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if(isset($jadwals) && $jadwals->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Mahasiswa</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Tempat</th>
                                <th>Catatan</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwals as $index => $jadwal)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $jadwal->mahasiswa->name ?? '-' }}</td>
                                    <td>{{ $jadwal->tanggal ? \Carbon\Carbon::parse($jadwal->tanggal)->format('d-m-Y') : '-' }}</td>
                                    <td>{{ $jadwal->jam ? \Carbon\Carbon::parse($jadwal->jam)->format('H:i') : '-' }}</td>
                                    <td>{{ $jadwal->tempat ?? '-' }}</td>
                                    <td>{{ $jadwal->catatan ?? '-' }}</td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" disabled>Edit</button>
                                        <button class="btn btn-danger btn-sm" disabled>Hapus</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-3">
                    Belum ada jadwal bimbingan.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection