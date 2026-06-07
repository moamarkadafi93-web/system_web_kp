@extends('layouts.app-shell')

@section('title', 'Validasi Pengajuan KP')
@section('page_title', 'Validasi Pengajuan KP')
@section('page_subtitle', 'Daftar pengajuan Kerja Praktek yang menunggu keputusan Kaprodi')

@section('content')

<div class="grid">

    <div class="card col-12">

        <div class="card-header">
            <div>
                <h3>Daftar Validasi Pengajuan KP</h3>
                <p>Kaprodi dapat mengecek detail pengajuan, lalu menyetujui atau menolak pengajuan KP.</p>
            </div>

            <a href="{{ route('kaprodi.dashboard') }}" class="btn secondary">
                Kembali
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
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mahasiswa</th>
                        <th>Judul KP</th>
                        <th>Perusahaan</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengajuanList as $item)
                        @php
                            $status = strtolower($item->status ?? '');

                            $badgeClass = match ($status) {
                                'disetujui_admin' => 'warning',
                                'disetujui_kaprodi' => 'success',
                                'ditolak_kaprodi' => 'danger',
                                default => 'info',
                            };

                            $statusText = match ($status) {
                                'disetujui_admin' => 'Menunggu Validasi Kaprodi',
                                'disetujui_kaprodi' => 'Sudah Disetujui Kaprodi',
                                'ditolak_kaprodi' => 'Ditolak Kaprodi',
                                default => ucfirst(str_replace('_', ' ', $item->status ?? 'Menunggu')),
                            };

                            $buttonText = $status === 'disetujui_admin' ? 'Validasi' : 'Detail';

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

                            <td>{{ $item->judul_kp ?? '-' }}</td>

                            <td>{{ $item->nama_perusahaan ?? '-' }}</td>

                            <td>
                                <span class="badge {{ $badgeClass }}">
                                    {{ $statusText }}
                                </span>
                            </td>

                            <td class="text-right">
                                <a href="{{ route('kaprodi.pengajuan.show', $item->id) }}"
                                   class="btn small {{ $status === 'disetujui_admin' ? 'primary' : 'secondary' }}">
                                    {{ $buttonText }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada pengajuan yang menunggu validasi Kaprodi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection