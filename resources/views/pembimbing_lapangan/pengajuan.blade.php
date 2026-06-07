@extends('layouts.app-shell')

@section('title', 'Pengajuan KP')
@section('page_title', 'Pengajuan KP')
@section('page_subtitle', 'Daftar pengajuan mahasiswa yang dapat dipantau pembimbing lapangan')

@section('content')

<div class="grid">

    <div class="card col-12">

        <div class="card-header">
            <div>
                <h3>Daftar Pengajuan KP</h3>
                <p>Pengajuan kerja praktik mahasiswa beserta statusnya.</p>
            </div>

            <a href="{{ route('pembimbing_lapangan.dashboard') }}" class="btn secondary">
                Kembali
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
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pengajuan as $p)

                        @php
                            $status = $p->status;

                            $class = match($status){
                                'disetujui_kaprodi' => 'approved',
                                'ditolak_kaprodi' => 'rejected',
                                'disetujui_admin' => 'waiting',
                                default => 'waiting'
                            };

                            $label = match($status){
                                'disetujui_kaprodi' => 'Disetujui Kaprodi',
                                'ditolak_kaprodi' => 'Ditolak Kaprodi',
                                'disetujui_admin' => 'Menunggu Kaprodi',
                                default => ucfirst(str_replace('_',' ',$status))
                            };
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $p->user->name ?? '-' }}</strong>
                                <br>
                                <small>{{ $p->user->email ?? '-' }}</small>
                            </td>

                            <td>{{ $p->judul_kp ?? '-' }}</td>

                            <td>{{ $p->nama_perusahaan ?? '-' }}</td>

                            <td>
                                <span class="status {{ $class }}">
                                    {{ $label }}
                                </span>
                            </td>

                            <td class="text-right">
                                <a href="{{ route('pembimbing_lapangan.pengajuan.show', $p->id) }}"
                                   class="btn small primary">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                Belum ada data pengajuan KP.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection