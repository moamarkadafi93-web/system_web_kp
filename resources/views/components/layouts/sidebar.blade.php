<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem Kerja Praktek') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

@php
    $role = strtolower(trim(auth()->user()->role ?? ''));

    $linkClass = function (bool $active) {
        return 'flex items-center gap-3 px-4 py-3 rounded-xl text-sm transition ' .
            ($active
                ? 'bg-white text-blue-700 font-semibold shadow-sm'
                : 'text-blue-50 hover:bg-white/10 hover:text-white');
    };

    $iconClass = 'w-5 h-5';
@endphp

<input id="sidebarToggle" type="checkbox" class="peer hidden">

<div class="min-h-screen flex">

    {{-- Overlay Mobile --}}
    <label for="sidebarToggle"
           class="fixed inset-0 bg-black/40 z-30 hidden peer-checked:block md:hidden"></label>

    {{-- SIDEBAR --}}
    <aside class="fixed md:static z-40 top-0 left-0 h-screen w-72 md:w-64
                  text-white flex flex-col
                  -translate-x-full peer-checked:translate-x-0 md:translate-x-0
                  transition-transform duration-200
                  bg-gradient-to-b from-blue-800 via-blue-700 to-blue-900">

        {{-- Brand --}}
        <div class="p-5 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-full bg-white flex items-center justify-center shadow overflow-hidden">
                    <x-logo-sidebar />
                </div>

                <div class="leading-tight">
                    <div class="text-[10px] uppercase tracking-widest text-blue-100">
                        Universitas Sarjanawiyata Tamansiswa
                    </div>
                    <div class="text-base font-bold">
                        Sistem Kerja Praktek
                    </div>
                    <div class="text-sm font-semibold text-blue-100">
                        Fakultas Teknik
                    </div>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-white/10 p-3">
                <div class="text-sm font-semibold truncate">
                    {{ auth()->user()->name ?? 'Pengguna' }}
                </div>
                <div class="text-xs text-blue-100 capitalize">
                    {{ str_replace('_', ' ', auth()->user()->role ?? '-') }}
                </div>
            </div>
        </div>

        {{-- Menu --}}
        <nav class="p-4 flex-1 space-y-1 overflow-y-auto">

            @if($role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="{{ $linkClass(request()->routeIs('admin.dashboard')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h16V10" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}" class="{{ $linkClass(request()->routeIs('admin.mahasiswa.*')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m0-4a4 4 0 100-8 4 4 0 000 8zm8 0a4 4 0 100-8 4 4 0 000 8z" />
                    </svg>
                    Data Mahasiswa
                </a>
            @endif

            @if($role === 'mahasiswa')
                <a href="{{ route('mahasiswa.dashboard') }}" class="{{ $linkClass(request()->routeIs('mahasiswa.dashboard')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h16V10" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('mahasiswa.pengajuan.create') }}" class="{{ $linkClass(request()->routeIs('mahasiswa.pengajuan.create')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Daftar KP
                </a>

                <a href="{{ route('mahasiswa.pengajuan.index') }}" class="{{ $linkClass(request()->routeIs('mahasiswa.pengajuan.index')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v14H5V6a2 2 0 012-2z" />
                    </svg>
                    Riwayat Pengajuan
                </a>
            @endif

            @if($role === 'kaprodi')
                <a href="{{ route('kaprodi.dashboard') }}" class="{{ $linkClass(request()->routeIs('kaprodi.dashboard')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h16V10" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('kaprodi.pengajuan.index') }}" class="{{ $linkClass(request()->routeIs('kaprodi.pengajuan.*')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M5 4h14v16H5z" />
                    </svg>
                    Validasi Pengajuan KP
                </a>
            @endif

            @if($role === 'dosen_pembimbing')
                <a href="{{ route('dosen_pembimbing.dashboard') }}" class="{{ $linkClass(request()->routeIs('dosen_pembimbing.dashboard')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h16V10" />
                    </svg>
                    Dashboard
                </a>
            @endif

            @if($role === 'pembimbing_lapangan')
                <a href="{{ route('pembimbing_lapangan.dashboard') }}" class="{{ $linkClass(request()->routeIs('pembimbing_lapangan.dashboard')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M4 10v10h16V10" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('pembimbing_lapangan.notifikasi') }}" class="{{ $linkClass(request()->routeIs('pembimbing_lapangan.notifikasi')) }}">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                    </svg>
                    Notifikasi
                </a>
            @endif

        </nav>

        {{-- Footer --}}
        <div class="p-4 border-t border-white/10 space-y-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm text-blue-50 hover:bg-red-500/20 hover:text-white transition">
                    <svg class="{{ $iconClass }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H9m4 8H5a2 2 0 01-2-2V6a2 2 0 012-2h8" />
                    </svg>
                    Logout
                </button>
            </form>

            <div class="text-[11px] text-blue-100/90 leading-relaxed">
                © {{ date('Y') }} Sistem Kerja Praktek<br>
                Fakultas Teknik UST
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 w-full">
        <header class="bg-white shadow-sm border-b border-gray-200">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <label for="sidebarToggle"
                           class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg hover:bg-gray-100 cursor-pointer">
                        <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </label>

                    <div class="font-semibold text-gray-800">
                        {{ $title ?? 'Dashboard' }}
                    </div>
                </div>

                <div class="text-sm text-gray-600">
                    {{ auth()->user()->name ?? '' }}
                </div>
            </div>
        </header>

        <main class="p-6">
            {{ $slot }}
        </main>
    </div>

</div>
</body>
</html>