<!DOCTYPE html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@yield('title', 'Dashboard') - {{ config('app.name','Sistem-KP') }}</title>

  <link rel="stylesheet" href="{{ asset('css/app-shell.css') }}">
</head>
<body>

  {{-- Mobile topbar (muncul hanya di layar kecil) --}}
  <div class="mobilebar">
    <div class="mb-left">
      <img src="{{ asset('images/logo-ust.png') }}" alt="UST">
      <span>Sistem KP</span>
    </div>
    <button class="icon-btn" type="button" onclick="toggleSidebar()" aria-label="Toggle sidebar">
      ☰
    </button>
  </div>

  {{-- Overlay (klik untuk menutup sidebar di HP) --}}
  <div class="overlay" onclick="closeSidebar()"></div>

  <div class="app">
    {{-- Desktop sidebar --}}
    <div class="sidebar desktop">
      @include('partials.sidebar')
    </div>

    {{-- Mobile sidebar drawer --}}
    <div class="sidebar drawer">
      @include('partials.sidebar')
    </div>

    <main class="main">
      <header class="topbar">
        <div class="topbar-inner">
          <div>
            <div class="page-title">@yield('page_title', 'Dashboard')</div>
            <div class="page-sub">@yield('page_subtitle', 'Ringkasan aktivitas Anda')</div>
          </div>

          <div class="userbox">
            <div class="avatar">
              {{ strtoupper(substr(data_get(auth()->user(), 'name', 'U'), 0, 1)) }}
            </div>
            <div class="meta">
              <div class="name">{{ data_get(auth()->user(), 'name', 'User') }}</div>
              <div class="role">{{ data_get(auth()->user(), 'role', 'user') }}</div>
            </div>
          </div>
        </div>
      </header>

      <div class="content">
        @yield('content')
      </div>
    </main>
  </div>

  <script>
    function toggleSidebar(){
      document.body.classList.toggle('sidebar-open');
    }
    function closeSidebar(){
      document.body.classList.remove('sidebar-open');
    }

    // Tutup drawer kalau layar dibesarkan lagi (biar tidak nyangkut)
    window.addEventListener('resize', function(){
      if (window.innerWidth > 780) closeSidebar();
    });
  </script>
</body>
</html>