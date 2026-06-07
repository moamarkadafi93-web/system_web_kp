<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-900">

<div class="min-h-screen grid lg:grid-cols-2">

    <!-- LEFT -->
    <div class="hidden lg:flex relative overflow-hidden bg-gradient-to-br from-blue-700 via-blue-700 to-blue-800 text-white">
        <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-28 -right-28 h-96 w-96 rounded-full bg-black/10 blur-3xl"></div>

        <div class="relative w-full px-14 py-14 flex flex-col justify-center">
            <div class="max-w-xl">

                <!-- Brand header -->
                <div class="flex items-center gap-4 mb-10">
                    <div class="h-14 w-14 rounded-2xl bg-white/15 ring-1 ring-white/15 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo-ust.png') }}"
                             class="h-11 w-auto object-contain"
                             alt="Logo UST">
                    </div>

                    <div class="leading-tight">
                        <div class="text-[11px] uppercase tracking-[0.2em] text-blue-100">
                            Universitas Sarjanawiyata Tamansiswa
                        </div>
                        <div class="text-xl font-bold tracking-tight">
                            Sistem Kerja Praktek
                        </div>
                        <div class="text-sm font-semibold text-blue-100">
                            Fakultas Teknik
                        </div>
                    </div>
                </div>

                <h1 class="text-5xl font-bold leading-[1.05] tracking-tight">
                    Kerja Praktek
                    <span class="block text-blue-100 font-semibold mt-2 text-3xl">
                        Fakultas Teknik
                    </span>
                </h1>

                <p class="mt-6 text-blue-50/90 text-lg leading-relaxed">
                    Platform pengelolaan KP dari pengajuan mahasiswa, validasi kaprodi,
                    penentuan dosen pembimbing, hingga monitoring bimbingan.
                </p>

                <div class="mt-10 space-y-4 text-blue-50/90">
                    <div class="flex gap-3 items-start">
                        <span class="mt-2 h-2 w-2 rounded-full bg-white/80"></span>
                        <p>Pengajuan KP cepat & terdokumentasi rapi</p>
                    </div>
                    <div class="flex gap-3 items-start">
                        <span class="mt-2 h-2 w-2 rounded-full bg-white/80"></span>
                        <p>Status pengajuan dipantau real-time</p>
                    </div>
                    <div class="flex gap-3 items-start">
                        <span class="mt-2 h-2 w-2 rounded-full bg-white/80"></span>
                        <p>Riwayat bimbingan tersimpan aman</p>
                    </div>
                </div>

                <div class="mt-12 text-xs text-blue-100/80">
                    © {{ date('Y') }} Sistem Kerja Praktek Fakultas Teknik UST
                </div>

            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="flex items-center justify-center px-6 py-10 bg-slate-50">
        <div class="w-full max-w-md">

            <!-- Small header (mobile) -->
            <div class="lg:hidden mb-6 text-center">
                <div class="flex justify-center">
                    <div class="h-14 w-14 rounded-2xl bg-white shadow ring-1 ring-black/5 flex items-center justify-center overflow-hidden">
                        <img src="{{ asset('images/logo-ust.png') }}"
                             class="h-11 w-auto object-contain"
                             alt="Logo UST">
                    </div>
                </div>
                <div class="mt-3 font-bold text-lg tracking-tight">Sistem Kerja Praktek</div>
                <div class="text-sm text-slate-500">Fakultas Teknik UST</div>
            </div>

            <!-- Logo small (NOT BIG) -->
            <div class="bg-white rounded-2xl shadow-md ring-1 ring-black/5 p-6 flex items-center justify-center">
                <img src="{{ asset('images/logo-ust.png') }}"
                     style="height:72px; width:auto; max-width:140px;"
                     class="object-contain"
                     alt="Logo UST">
            </div>

            <!-- Form -->
            <div class="mt-6 bg-white rounded-2xl shadow-lg ring-1 ring-black/5 p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-center text-xs text-slate-500 leading-relaxed">
                © {{ date('Y') }} Universitas Sarjanawiyata Tamansiswa<br>
                Sistem Kerja Praktek • Fakultas Teknik
            </p>

        </div>
    </div>

</div>

</body>
</html>