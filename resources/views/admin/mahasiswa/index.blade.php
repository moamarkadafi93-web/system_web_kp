@extends('layouts.app-shell')

@section('title', 'Data Mahasiswa')
@section('page_title', 'Data Mahasiswa')
@section('page_subtitle', 'Kelola data mahasiswa kerja praktek')

@section('content')
<div class="grid">

    {{-- Statistik --}}
    <div class="card col-4">
        <h3>Total Mahasiswa</h3>
        <div class="kpi">
            <div class="value">{{ $mahasiswas->count() }}</div>
            <div class="badge">Data</div>
        </div>
        <p>Jumlah seluruh mahasiswa yang terdaftar.</p>
    </div>

    <div class="card col-4">
        <h3>Program Studi</h3>
        <div class="kpi">
            <div class="value">
                {{ $mahasiswas->pluck('prodi')->filter()->unique()->count() }}
            </div>
            <div class="badge">Prodi</div>
        </div>
        <p>Jumlah program studi yang terdata.</p>
    </div>

    <div class="card col-4">
        <h3>Angkatan Terbaru</h3>
        <div class="kpi">
            <div class="value">{{ $mahasiswas->max('angkatan') ?? '-' }}</div>
            <div class="badge">Tahun</div>
        </div>
        <p>Angkatan mahasiswa terbaru.</p>
    </div>

    {{-- TABEL --}}
    <div class="card col-12">

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <div>
                <h3>Daftar Mahasiswa</h3>
                <p>Data mahasiswa yang dapat dikelola oleh admin.</p>
            </div>

            <a href="{{ route('admin.mahasiswa.create') }}" class="btn primary">
                Tambah Mahasiswa
            </a>
        </div>

        @if (session('success'))
            <div class="status approved" style="margin-bottom:12px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>NIM</th>
                        <th>Prodi</th>
                        <th>Angkatan</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($mahasiswas as $index => $mahasiswa)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $mahasiswa->user->name ?? '-' }}</td>
                            <td>{{ $mahasiswa->user->email ?? '-' }}</td>
                            <td>{{ $mahasiswa->nim ?? '-' }}</td>
                            <td>{{ $mahasiswa->prodi ?? '-' }}</td>
                            <td>{{ $mahasiswa->angkatan ?? '-' }}</td>
                            <td>{{ $mahasiswa->no_hp ?? '-' }}</td>
                            <td>{{ $mahasiswa->alamat ?? '-' }}</td>
                            <td>
                                <form action="{{ route('admin.mahasiswa.destroy', $mahasiswa->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn" style="background:#ef4444; color:white;">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;">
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