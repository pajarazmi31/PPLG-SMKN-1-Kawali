<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PPLG</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo-smk.png') }}">

    <!-- Google Fonts - Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F7F6F2;
            background-image:
                radial-gradient(circle at 0% 0%, rgba(245, 184, 0, 0.14) 0%, transparent 35%),
                radial-gradient(circle at 100% 100%, rgba(245, 184, 0, 0.12) 0%, transparent 35%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #141414;
        }

        .login-container {
            display: flex;
            width: 100%;
            max-width: 920px;
            min-height: 520px;
            background: #FFFFFF;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 55px rgba(20, 20, 20, 0.08);
            border: 1px solid #ECEAE4;
        }

        /* Panel Kiri - Bersih Putih */
        .login-left {
            flex: 1;
            padding: 44px 42px;
            background: #FFFFFF;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 30px;
        }

        .logo-section img {
            width: 38px;
            height: 38px;
            object-fit: contain;
        }

        .logo-section h1 {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 0.4px;
            color: #141414;
            margin: 0;
        }

        .logo-section h1 span {
            color: #E0A800;
        }

        .login-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: #141414;
            margin-bottom: 6px;
            letter-spacing: -0.3px;
        }

        .login-header h2 span {
            color: #F5B800;
        }

        .login-header p {
            font-size: 13.5px;
            color: #6B7280;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 600;
            color: #1F2937;
            margin-bottom: 7px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            background: #F9FAFB;
            border: 1.5px solid #E5E7EB;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .input-wrapper:focus-within {
            border-color: #F5B800;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(245, 184, 0, 0.2);
        }

        .input-icon {
            padding: 12px 14px;
            background: transparent;
            border-right: 1.5px solid #E5E7EB;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #9CA3AF;
            transition: all 0.25s ease;
        }

        .input-wrapper:focus-within .input-icon {
            border-right-color: #F5B800;
            color: #D9A000;
        }

        .form-control {
            flex: 1;
            border: none;
            background: transparent !important;
            padding: 12px 14px;
            font-size: 14px;
            color: #141414 !important;
            outline: none;
            box-shadow: none !important;
        }

        .form-control::placeholder {
            color: #9CA3AF;
        }

        /* Tombol Hitam Tegas dengan Aksen Kuning saat Hover */
        .btn-login {
            width: 100%;
            background: #141414;
            color: #FFFFFF;
            border: none;
            padding: 13px;
            border-radius: 10px;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.25s ease;
            margin-top: 8px;
            letter-spacing: 0.2px;
        }

        .btn-login:hover {
            background: #F5B800;
            color: #141414;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(245, 184, 0, 0.35);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .back-link {
            color: #6B7280;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .back-link:hover {
            color: #141414;
        }

        /* Panel Kanan - Kuning Amber Cerah Bersih */
        .login-right {
            flex: 1;
            position: relative;
            min-height: 520px;
            background: linear-gradient(145deg, #FFC928 0%, #F5B800 58%, #E6A800 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            padding: 36px;
        }

        /* Aksen garis diagonal lembut di sudut ala referensi */
        .accent-stripe {
            position: absolute;
            background: rgba(255, 255, 255, 0.22);
            transform: rotate(-28deg);
            pointer-events: none;
        }

        .accent-stripe.one {
            width: 140px;
            height: 620px;
            top: -80px;
            right: -30px;
        }

        .accent-stripe.two {
            width: 36px;
            height: 620px;
            top: -80px;
            left: 38px;
            background: rgba(20, 20, 20, 0.06);
        }

        .login-right-content {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 18px;
        }

        .login-right-content img {
            width: 220px;
            height: 220px;
            object-fit: contain;
            filter: drop-shadow(0 16px 26px rgba(20, 20, 20, 0.18));
        }

        .login-right-badge {
            background: #141414;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 7px 16px;
            border-radius: 999px;
        }

        .login-right-badge span {
            color: #F5B800;
        }

        /* Strip dekoratif bawah di sudut kanan */
        .mini-bars {
            position: absolute;
            bottom: 22px;
            right: 24px;
            display: flex;
            gap: 5px;
            z-index: 1;
        }

        .mini-bars i {
            display: block;
            width: 10px;
            height: 16px;
            background: rgba(20, 20, 20, 0.85);
            transform: skewX(-22deg);
            border-radius: 2px;
        }

        .mini-bars i:nth-child(2) {
            background: rgba(255, 255, 255, 0.75);
        }

        .mini-bars i:nth-child(3) {
            background: rgba(20, 20, 20, 0.35);
        }

        /* Error Alert */
        .alert {
            border-radius: 10px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 13px;
        }

        .alert-danger {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }

        /* Icons */
        .icon-user,
        .icon-lock {
            width: 18px;
            height: 18px;
        }

        .toggle-password {
            border: none;
            background: transparent;
            padding: 0 14px;
            height: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #9CA3AF;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .toggle-password:hover,
        .input-wrapper:focus-within .toggle-password {
            color: #141414;
        }

        .toggle-password svg {
            width: 18px;
            height: 18px;
        }

        /* Responsive Design */
        @media (max-width: 968px) {
            .login-container {
                flex-direction: column;
            }

            .login-right {
                min-height: 240px;
                order: -1;
            }

            .login-right-content img {
                width: 145px;
                height: 145px;
            }

            .login-left {
                padding: 34px 24px;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 12px;
            }

            .login-container {
                border-radius: 16px;
            }

            .login-left {
                padding: 26px 20px;
            }

            .login-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <!-- Left Side - Clean White Form -->
        <div class="login-left">
            <div class="logo-section">
                <img src="{{ asset('image/logo-pplg.png') }}" alt="Logo PPLG">
                <h1>JURUSAN <span>PPLG</span></h1>
            </div>

            <div class="login-header">
                <h2>Halaman <span>Log In</span></h2>
                <p>Login untuk mengakses Dashboard</p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Error!</strong> {{ $errors->first() }}
                </div>
                @endif

                <div class="form-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg class="icon-user" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            class="form-control"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            autofocus
                            placeholder="Masukkan NIS / Username Anda">
                    </div>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <div class="input-icon">
                            <svg class="icon-lock" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            required
                            placeholder="Masukkan password Anda">

                        <button type="button" class="toggle-password" id="togglePassword" aria-label="Tampilkan password">
                            <svg id="iconEye" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>

                            <svg id="iconEyeOff" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 3l18 18" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10.58 10.58A3 3 0 0012 15a3 3 0 002.42-4.42" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9.88 5.09A9.953 9.953 0 0112 5c4.48 0 8.27 2.94 9.54 7a9.99 9.99 0 01-4.12 5.36" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6.61 6.61A9.99 9.99 0 002.46 12c1.27 4.06 5.06 7 9.54 7 1.05 0 2.06-.16 3-.46" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    Log In
                </button>

                <div style="text-align: center; margin-top: 20px;">
                    <a href="{{ route('home') }}" class="back-link">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </form>
        </div>

        <!-- Right Side - Amber Yellow Panel -->
        <div class="login-right">
            <div class="accent-stripe one"></div>
            <div class="accent-stripe two"></div>
            <div class="login-right-content">
                <img src="{{ asset('image/logo.png') }}" alt="Logo PPLG">
                <div class="login-right-badge">SMKN 1 <span>Kawali</span></div>
            </div>
            <div class="mini-bars" aria-hidden="true">
                <i></i><i></i><i></i>
            </div>
        </div>
    </div>

    <script>
        (function() {
            const input = document.getElementById('password');
            const btn = document.getElementById('togglePassword');
            const eye = document.getElementById('iconEye');
            const eyeOff = document.getElementById('iconEyeOff');

            if (!input || !btn) return;

            btn.addEventListener('click', function() {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';

                if (eye && eyeOff) {
                    eye.style.display = isHidden ? 'none' : 'block';
                    eyeOff.style.display = isHidden ? 'block' : 'none';
                }

                btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
            });
        })();
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>