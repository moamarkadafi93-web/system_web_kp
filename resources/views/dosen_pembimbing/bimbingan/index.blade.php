@extends('layouts.app-shell')

@section('title', 'Mahasiswa Bimbingan')
@section('page_title', 'Mahasiswa Bimbingan')
@section('page_subtitle', 'Daftar mahasiswa Kerja Praktek yang dibimbing oleh dosen pembimbing')

@section('content')

<div class="grid">

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Daftar Mahasiswa Bimbingan</h3>
                <p>Kelola detail bimbingan, logbook, dan penilaian mahasiswa KP.</p>
            </div>

            <a href="{{ route('dosen_pembimbing.dashboard') }}" class="btn secondary">
                Kembali
            </a>
        </div>

        <div class="table-responsive">
            <table class="table wide-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Judul KP</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th>Status Nilai</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bimbingan as $item)
                        @php
                            $mahasiswa = $item->mahasiswa ?? $item->user;
                            $profile = $mahasiswa?->mahasiswaProfile;

                            $sudahDinilai = !empty($item->nilai_angka) || !empty($item->nilai_huruf);

                            $statusText = match ($item->status) {
                                'disetujui_kaprodi' => 'Aktif Bimbingan',
                                default => ucfirst(str_replace('_', ' ', $item->status ?? '-')),
                            };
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

                            <td>
                                <span class="badge success">
                                    {{ $statusText }}
                                </span>
                            </td>

                            <td>
                                @if($sudahDinilai)
                                    <span class="badge success">
                                        {{ $item->nilai_angka }} / {{ $item->nilai_huruf }}
                                    </span>
                                @else
                                    <span class="badge warning">Belum Dinilai</span>
                                @endif
                            </td>

                            <td class="text-right">
                                <div class="actions" style="justify-content:flex-end; margin-top:0;">
                                    <a href="{{ route('dosen_pembimbing.bimbingan.show', $item->id) }}" class="btn small primary">
                                        Detail
                                    </a>

                                    <a href="{{ route('dosen_pembimbing.bimbingan.logbook', $item->id) }}" class="btn small success">
                                        Logbook
                                    </a>

                                    <a href="{{ route('dosen_pembimbing.bimbingan.penilaian', $item->id) }}" class="btn small secondary">
                                        Penilaian
                                    </a>
                                </div>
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