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
  <div class="app">
    @include('partials.sidebar')

    <main class="main">
      <header class="topbar">
        <div class="topbar-inner">
          <div>
            <div class="page-title">@yield('page_title', 'Dashboard')</div>
            <div class="page-sub">@yield('page_subtitle', 'Ringkasan aktivitas Anda')</div>
          </div>

          <div class="userbox">
            <div class="avatar">
              {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
            </div>
            <div class="meta">
              <div class="name">{{ auth()->user()->name ?? 'User' }}</div>
              <div class="role">{{ auth()->user()->role ?? 'role' }}</div>
            </div>
          </div>
        </div>
      </header>

      <div class="content">
        @yield('content')
      </div>
    </main>
  </div>
</body>
</html>