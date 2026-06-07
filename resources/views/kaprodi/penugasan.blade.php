@extends('layouts.app-shell')

@section('title', 'Penugasan Pembimbing')
@section('page_title', 'Penugasan Pembimbing')
@section('page_subtitle', 'Menetapkan dosen pembimbing untuk mahasiswa yang sudah disetujui Kaprodi')

@section('content')

<div class="grid">

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Siap Ditugaskan</h3>
                <p>Mahasiswa yang sudah disetujui Kaprodi</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $pengajuanList->count() }}</div>
            <div class="badge info">Mahasiswa</div>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Total Dosen</h3>
                <p>Dosen pembimbing yang tersedia</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $dosenList->count() }}</div>
            <div class="badge success">Aktif</div>
        </div>
    </div>

    <div class="card col-4">
        <div class="card-header">
            <div>
                <h3>Sudah Punya Pembimbing</h3>
                <p>Mahasiswa yang sudah ditugaskan</p>
            </div>
        </div>

        <div class="kpi">
            <div class="value">{{ $pengajuanList->whereNotNull('dosen_pembimbing_id')->count() }}</div>
            <div class="badge success">Terisi</div>
        </div>
    </div>

    <div class="card col-12">
        <div class="card-header">
            <div>
                <h3>Daftar Penugasan Pembimbing</h3>
                <p>Pilih dosen pembimbing untuk setiap mahasiswa yang sudah disetujui.</p>
            </div>

            <a href="{{ route('kaprodi.pengajuan.index') }}" class="btn secondary">
                Pengajuan KP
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

        @if($errors->any())
            <div class="alert danger">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mt-2">
                    @foreach($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengajuanList as $item)
                        @php
                            $mahasiswa = $item->mahasiswa ?? $item->user;
                            $profile = $mahasiswa?->mahasiswaProfile;
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $mahasiswa->name ?? '-' }}</strong>
                                <br>
                                <small>{{ $profile->nim ?? '-' }}</small>
                            </td>

                            <td>{{ $profile->prodi ?? '-' }}</td>

                            <td>{{ $item->judul_kp ?? '-' }}</td>

                            <td>{{ $item->nama_perusahaan ?? '-' }}</td>

                            <td>
                                <span class="badge success">
                                    Siap Ditugaskan
                                </span>
                            </td>

                            <td>
                                <form action="{{ route('kaprodi.penugasan.assign', $item->id) }}" method="POST" class="inline-form">
                                    @csrf

                                    <select name="dosen_pembimbing_id" class="input select-input" required>
                                        <option value="">-- Pilih Dosen --</option>

                                        @foreach($dosenList as $dosen)
                                            <option value="{{ $dosen->id }}"
                                                {{ old('dosen_pembimbing_id', $item->dosen_pembimbing_id) == $dosen->id ? 'selected' : '' }}>
                                                {{ $dosen->name }}
                                            </option>
                                        @endforeach
                                    </select>
                            </td>

                            <td class="text-right">
                                    <button type="submit" class="btn small primary">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">
                                Belum ada mahasiswa yang siap ditugaskan pembimbing.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection