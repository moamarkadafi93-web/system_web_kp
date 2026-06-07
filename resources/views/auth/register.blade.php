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
            font-size: 18px;
            line-height: 1;
            padding: 4px;
            color: #64748b;
        }

        .toggle-password:hover {
            color: #0f172a;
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
                        Registrasi Akun
                        <span>Mahasiswa KP</span>
                    </h1>

                    <p>
                        Buat akun untuk mengajukan Kerja Praktek, memantau status pengajuan,
                        mengunggah dokumen, dan mengikuti proses bimbingan secara online.
                    </p>
                </div>

                <div class="bullets">
                    <div class="item"><span class="dot"></span><p>Registrasi akun mahasiswa dengan cepat</p></div>
                    <div class="item"><span class="dot"></span><p>Pengajuan KP terhubung langsung ke sistem</p></div>
                    <div class="item"><span class="dot"></span><p>Pantau status dan bimbingan secara real-time</p></div>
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
                <div class="h1">Buat Akun Baru</div>
                <div class="h2">Registrasi Mahasiswa KP</div>
            </div>

            <div class="card">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input class="input" id="name" name="name" type="text"
                               value="{{ old('name') }}" required autofocus autocomplete="name">
                        @error('name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input class="input" id="email" name="email" type="email"
                               value="{{ old('email') }}" required autocomplete="username">
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input class="input" id="password" name="password" type="password"
                                   required autocomplete="new-password">
                            <button type="button" class="toggle-password" id="togglePassword" aria-label="Lihat password">
                                👁️
                            </button>
                        </div>
                        @error('password')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <div class="password-wrap">
                            <input class="input" id="password_confirmation" name="password_confirmation" type="password"
                                   required autocomplete="new-password">
                            <button type="button" class="toggle-password" id="togglePasswordConfirm" aria-label="Lihat konfirmasi password">
                                👁️
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn" type="submit">Daftar Sekarang</button>

                    <div class="auth-links-bottom">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Masuk di sini</a>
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

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePassword.textContent = isPassword ? '🙈' : '👁️';
            togglePassword.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Lihat password');
        });
    }

    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirmInput = document.getElementById('password_confirmation');

    if (togglePasswordConfirm && passwordConfirmInput) {
        togglePasswordConfirm.addEventListener('click', function () {
            const isPassword = passwordConfirmInput.getAttribute('type') === 'password';
            passwordConfirmInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePasswordConfirm.textContent = isPassword ? '🙈' : '👁️';
            togglePasswordConfirm.setAttribute('aria-label', isPassword ? 'Sembunyikan konfirmasi password' : 'Lihat konfirmasi password');
        });
    }
</script>
</body>
</html>