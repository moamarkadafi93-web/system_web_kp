@extends('layouts.app')

@section('content')
<div class="container">
    <h4 class="mb-3">Jadwal Bimbingan</h4>

    <div class="card">
        <div class="card-body">
            @if($jadwals->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Dosen Pembimbing</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th>Tempat</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jadwals as $index => $jadwal)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $jadwal->dosen->name ?? '-' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jadwal->tanggal)->format('d-m-Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($jadwal->jam)->format('H:i') }}</td>
                                    <td>{{ $jadwal->tempat ?? '-' }}</td>
                                    <td>{{ $jadwal->catatan ?? '-' }}</td>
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