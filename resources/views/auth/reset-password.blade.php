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
    </style>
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
                        Atur Ulang Password
                        <span>Akun Sistem KP</span>
                    </h1>

                    <p>
                        Gunakan password baru yang aman agar akun kamu tetap terlindungi.
                    </p>
                </div>

                <div class="bullets">
                    <div class="item"><span class="dot"></span><p>Password baru harus mudah diingat tapi aman</p></div>
                    <div class="item"><span class="dot"></span><p>Pastikan konfirmasi password sama</p></div>
                    <div class="item"><span class="dot"></span><p>Setelah reset, login kembali dengan password baru</p></div>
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
                <div class="h1">Password Baru</div>
                <div class="h2">Masukkan password baru untuk akun kamu</div>
            </div>

            <div class="card">
                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input class="input" id="email" name="email" type="email"
                               value="{{ old('email', $request->email) }}" required autocomplete="username">
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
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
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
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

                    <button class="btn" type="submit">Reset Password</button>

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

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePassword.textContent = isPassword ? '🙈' : '👁️';
        });
    }

    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordConfirmInput = document.getElementById('password_confirmation');

    if (togglePasswordConfirm && passwordConfirmInput) {
        togglePasswordConfirm.addEventListener('click', function () {
            const isPassword = passwordConfirmInput.getAttribute('type') === 'password';
            passwordConfirmInput.setAttribute('type', isPassword ? 'text' : 'password');
            togglePasswordConfirm.textContent = isPassword ? '🙈' : '👁️';
        });
    }
</script>
</body>
</html>