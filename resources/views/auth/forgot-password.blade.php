<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Sistem-KP') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet"/>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>

<body>
<div class="auth">

    <div class="left">
        <div class="left-inner">
            <div class="left-content">
                <div class="brand">
                    <div class="brand-badge">
                        <img src="{{ asset('images/logo-ust.png') }}" alt="Logo UST">
                    </div>
                    <div>
                        <small>Universitas Sarjanawiyata Tamansiswa</small>
                        <div class="title">Sistem Kerja Praktek</div>
                        <div class="sub">Fakultas Teknik</div>
                    </div>
                </div>

                <div class="hero">
                    <h1>
                        Lupa Password
                        <span>Akun Sistem KP</span>
                    </h1>

                    <p>
                        Masukkan email akun kamu. Sistem akan mengirimkan tautan untuk mengatur ulang password.
                    </p>
                </div>

                <div class="bullets">
                    <div class="item"><span class="dot"></span><p>Reset password dengan aman</p></div>
                    <div class="item"><span class="dot"></span><p>Tautan dikirim ke email terdaftar</p></div>
                    <div class="item"><span class="dot"></span><p>Gunakan password baru untuk login kembali</p></div>
                </div>

                <div class="left-footer">
                    © {{ date('Y') }} Sistem Kerja Praktek Fakultas Teknik UST
                </div>
            </div>
        </div>
    </div>

    <div class="right">
        <div class="wrap">

            <div class="header">
                <div class="logo-box">
                    <img src="{{ asset('images/logo-ust.png') }}" alt="Logo UST">
                </div>
                <div class="h1">Reset Password</div>
                <div class="h2">Masukkan email untuk menerima tautan reset</div>
            </div>

            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            <div class="card">
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input class="input" id="email" name="email" type="email"
                               value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn" type="submit">Kirim Link Reset Password</button>

                    <div style="margin-top:16px; text-align:center; font-size:14px;">
                        <a class="link" href="{{ route('login') }}">Kembali ke login</a>
                    </div>
                </form>
            </div>

            <div class="footer">
                © {{ date('Y') }} Universitas Sarjanawiyata Tamansiswa<br>
                Sistem Kerja Praktek • Fakultas Teknik
            </div>

        </div>
    </div>

</div>
</body>
</html>