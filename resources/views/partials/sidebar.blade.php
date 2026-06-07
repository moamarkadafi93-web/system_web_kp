@php
    $role = data_get(auth()->user(), 'role', '');

    $isRoute = function ($patterns) {
        foreach ((array) $patterns as $pattern) {
            if (request()->routeIs($pattern)) {
                return 'active';
            }
        }
        return '';
    };
@endphp

<aside>
    <div class="brand">
        <img src="{{ asset('images/logo-ust.png') }}" alt="UST">
        <div>
            <div class="t1">Sistem KP</div>
            <div class="t2">Fakultas Teknik UST</div>
        </div>
    </div>

    <nav class="nav">
        <div class="label">Menu</div>

        {{-- ================= ADMIN ================= --}}
        @if ($role === 'admin')
            <a class="{{ $isRoute('admin.dashboard') }}" href="{{ route('admin.dashboard') }}">
                <span class="dot"></span><span class="txt">Dashboard</span>
            </a>

            <div class="label">Manajemen</div>

            <a class="{{ $isRoute('admin.mahasiswa.*') }}" href="{{ route('admin.mahasiswa.index') }}">
                <span class="dot"></span><span class="txt">Data Mahasiswa</span>
            </a>

            <a class="{{ $isRoute('admin.pengajuan.*') }}" href="{{ route('admin.pengajuan.index') }}">
                <span class="dot"></span><span class="txt">Pengajuan KP</span>
            </a>


        {{-- ================= MAHASISWA ================= --}}
        @elseif ($role === 'mahasiswa')
            <a class="{{ $isRoute('mahasiswa.dashboard') }}" href="{{ route('mahasiswa.dashboard') }}">
                <span class="dot"></span><span class="txt">Dashboard</span>
            </a>

            <div class="label">Kerja Praktek</div>

            <a class="{{ $isRoute('mahasiswa.pengajuan.create') }}" href="{{ route('mahasiswa.pengajuan.create') }}">
                <span class="dot"></span><span class="txt">Daftar KP</span>
            </a>

            <a class="{{ $isRoute('mahasiswa.pengajuan.*') }}" href="{{ route('mahasiswa.pengajuan.index') }}">
                <span class="dot"></span><span class="txt">Riwayat Pengajuan</span>
            </a>

            <a class="{{ $isRoute('mahasiswa.bimbingan.*') }}" href="{{ route('mahasiswa.bimbingan.index') }}">
                <span class="dot"></span><span class="txt">Bimbingan</span>
            </a>

            <a class="{{ $isRoute('mahasiswa.logbook.*') }}" href="{{ route('mahasiswa.logbook.index') }}">
                <span class="dot"></span><span class="txt">Logbook</span>
            </a>

            <a class="{{ $isRoute('mahasiswa.dokumen.*') }}" href="{{ route('mahasiswa.dokumen.index') }}">
                <span class="dot"></span><span class="txt">Dokumen</span>
            </a>

            <a class="{{ $isRoute('mahasiswa.status.*') }}" href="{{ route('mahasiswa.status.index') }}">
                <span class="dot"></span><span class="txt">Status KP</span>
            </a>


        {{-- ================= KAPRODI ================= --}}
        @elseif ($role === 'kaprodi')
            <a class="{{ $isRoute('kaprodi.dashboard') }}" href="{{ route('kaprodi.dashboard') }}">
                <span class="dot"></span><span class="txt">Dashboard</span>
            </a>

            <div class="label">Manajemen KP</div>

            <a class="{{ $isRoute('kaprodi.pengajuan.*') }}" href="{{ route('kaprodi.pengajuan.index') }}">
                <span class="dot"></span><span class="txt">Pengajuan KP</span>
            </a>

            <a class="{{ $isRoute('kaprodi.penugasan.*') }}" href="{{ route('kaprodi.penugasan.index') }}">
                <span class="dot"></span><span class="txt">Penugasan Pembimbing</span>
            </a>

            <a class="{{ $isRoute('kaprodi.monitoring.*') }}" href="{{ route('kaprodi.monitoring.index') }}">
                <span class="dot"></span><span class="txt">Monitoring KP</span>
            </a>

            <a class="{{ $isRoute('kaprodi.laporan.*') }}" href="{{ route('kaprodi.laporan.index') }}">
                <span class="dot"></span><span class="txt">Laporan KP</span>
            </a>


        {{-- ================= DOSEN PEMBIMBING ================= --}}
        @elseif ($role === 'dosen_pembimbing')
            <a class="{{ $isRoute('dosen_pembimbing.dashboard') }}" href="{{ route('dosen_pembimbing.dashboard') }}">
                <span class="dot"></span><span class="txt">Dashboard</span>
            </a>

            <div class="label">Bimbingan</div>

            <a class="{{ $isRoute('dosen_pembimbing.bimbingan.*') }}" href="{{ route('dosen_pembimbing.bimbingan.index') }}">
                <span class="dot"></span><span class="txt">Daftar Bimbingan</span>
            </a>

            <a class="{{ $isRoute('dosen_pembimbing.jadwal.*') }}" href="{{ route('dosen_pembimbing.jadwal.index') }}">
                <span class="dot"></span><span class="txt">Jadwal Bimbingan</span>
            </a>


        {{-- ================= PEMBIMBING LAPANGAN ================= --}}
        @elseif ($role === 'pembimbing_lapangan')
            <a class="{{ $isRoute('pembimbing_lapangan.dashboard') }}" href="{{ route('pembimbing_lapangan.dashboard') }}">
                <span class="dot"></span><span class="txt">Dashboard</span>
            </a>

            <div class="label">Lapangan</div>

            <a class="{{ $isRoute('pembimbing_lapangan.mahasiswa.*') }}" href="{{ route('pembimbing_lapangan.mahasiswa.index') }}">
                <span class="dot"></span><span class="txt">Mahasiswa</span>
            </a>

            <a class="{{ $isRoute('pembimbing_lapangan.pengajuan.*') }}" href="{{ route('pembimbing_lapangan.pengajuan.index') }}">
                <span class="dot"></span><span class="txt">Pengajuan</span>
            </a>

            <a class="{{ $isRoute('pembimbing_lapangan.logbook.*') }}" href="{{ route('pembimbing_lapangan.logbook.index') }}">
                <span class="dot"></span><span class="txt">Logbook</span>
            </a>

            <a class="{{ $isRoute('pembimbing_lapangan.notifikasi.*') }}" href="{{ route('pembimbing_lapangan.notifikasi.index') }}">
                <span class="dot"></span><span class="txt">Notifikasi</span>
            </a>
        @endif


        {{-- ================= AKUN ================= --}}
        <div class="label">Akun</div>

        <a class="{{ $isRoute('profile.edit') }}" href="{{ route('profile.edit') }}">
            <span class="dot"></span><span class="txt">Profil</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn" style="width:100%; justify-content:center; margin-top:10px;">
                Logout
            </button>
        </form>
    </nav>

    <div class="sidebar-footer">
        © {{ date('Y') }} Sistem Kerja Praktek
    </div>
</aside>