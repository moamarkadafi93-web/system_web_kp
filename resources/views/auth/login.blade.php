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

    <style>
        .password-wrap {
            position: relative;
        }

        .password-wrap .input {
            padding-right: 48px;
        }

        .toggle-password {
            position: absolute;
            top: 50%;
            right: 12px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            padding: 6px;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password:hover {
            color: #0f172a;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
            stroke: currentColor;
        }

        .auth-links-bottom {
            margin-top: 16px;
            text-align: center;
            font-size: 14px;
            color: #64748b;
        }

        .auth-links-bottom a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-links-bottom a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
<div class="auth">

    <!-- LEFT -->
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
                        Kerja Praktek
                        <span>Fakultas Teknik</span>
                    </h1>

                    <p>
                        Platform pengelolaan KP dari pengajuan mahasiswa, validasi kaprodi,
                        penentuan dosen pembimbing, hingga monitoring bimbingan.
                    </p>
                </div>

                <div class="left-footer">
                    © {{ date('Y') }} Sistem Kerja Praktek Fakultas Teknik UST
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="right">
        <div class="wrap">

            <div class="header">
                <div class="logo-box">
                    <img src="{{ asset('images/logo-ust.png') }}" alt="Logo UST">
                </div>
                <div class="h1">Sistem Kerja Praktek</div>
                <div class="h2">Fakultas Teknik UST</div>
            </div>

            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            <div class="card">
                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input class="input" id="email" name="email" type="email"
                               value="{{ old('email') }}" required autofocus autocomplete="username">
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input class="input" id="password" name="password" type="password"
                                   required autocomplete="current-password">
                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Lihat password">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <label class="check">
                            <input type="checkbox" name="remember">
                            <span>Remember me</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="link" href="{{ route('password.request') }}">Lupa password?</a>
                        @endif
                    </div>

                    <button class="btn" type="submit">Log in</button>

                    @if (Route::has('register'))
                        <div class="auth-links-bottom">
                            Belum punya akun?
                            <a href="{{ route('register') }}">Daftar di sini</a>
                        </div>
                    @endif
                </form>
            </div>

            <div class="footer">
                © {{ date('Y') }} Universitas Sarjanawiyata Tamansiswa<br>
                Sistem Kerja Praktek • Fakultas Teknik
            </div>

        </div>
    </div>

</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    const eyeSvg = `
        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12 18 18.75 12 18.75 2.25 12 2.25 12z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
    `;

    const eyeOffSvg = `
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 9.88A3 3 0 0 0 14.12 14.12" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M6.1 6.86C3.65 8.73 2.25 12 2.25 12S6 18.75 12 18.75c1.67 0 3.13-.52 4.36-1.27" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M19.08 15.31C20.72 13.68 21.75 12 21.75 12S18 5.25 12 5.25c-.86 0-1.68.14-2.44.38" />
    `;

    if (togglePassword && passwordInput && eyeIcon) {
        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';

            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeIcon.innerHTML = isPassword ? eyeOffSvg : eyeSvg;
            togglePassword.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Lihat password');
        });
    }
</script>
</body>
</html>