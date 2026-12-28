@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<style>
    .login-card-yellow-bw {
        background: #FFFFFF;
        border: 2px solid #111111;
        border-top: 6px solid #FACC15;
        border-radius: 18px;
        padding: 36px;
        box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
    }

    .login-card-yellow-bw .form-control {
        background-color: #FAFAFA;
        border: 2px solid #E4E4E7;
        color: #111111;
    }

    .login-card-yellow-bw .form-control:focus {
        background-color: #FFFFFF;
        border-color: #111111;
        box-shadow: 0 0 0 0.2rem rgba(250, 204, 21, 0.55);
    }

    .login-card-yellow-bw .form-check-input:checked {
        background-color: #111111;
        border-color: #111111;
    }

    .login-card-yellow-bw .btn-login-submit {
        background: #FACC15;
        border: 2px solid #111111;
        color: #111111 !important;
        font-weight: 700;
        padding: 12px;
        border-radius: 10px;
        transition: all 0.25s ease;
    }

    .login-card-yellow-bw .btn-login-submit:hover {
        background: #111111;
        border-color: #111111;
        color: #FACC15 !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.22);
    }

    .login-card-yellow-bw .forgot-link {
        color: #111111;
        font-size: 14px;
        font-weight: 600;
    }

    .login-card-yellow-bw .forgot-link:hover {
        color: #CA8A04;
        text-decoration: underline !important;
    }
</style>

<div class="login-container">
    <div class="login-card login-card-yellow-bw">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo-pplg.png') }}"
                 alt="Logo PPLG"
                 style="height: 80px; margin-bottom: 16px;">
            <h3 class="fw-bold mb-2" style="color: #111111; font-size: 28px;">Login Admin PPLG</h3>
            <p class="text-muted mb-0" style="font-size: 14px;">Silakan login untuk melanjutkan ke dashboard</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="mt-4">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: #18181B; border-color: #FACC15; color: #FACC15;">
                    <strong>Oops!</strong> Ada masalah dengan login Anda.
                    <ul class="mb-0 mt-2" style="font-size: 14px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #18181B; font-size: 14px;">
                    NIS / Username
                </label>
                <input type="text"
                       class="form-control @error('username') is-invalid @enderror"
                       name="username"
                       value="{{ old('username') }}"
                       required
                       autofocus
                       placeholder="Masukkan NIS / Username Anda"
                       style="padding: 12px; border-radius: 10px; font-size: 14px;">
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 position-relative">
                <label class="form-label fw-semibold" style="color: #18181B; font-size: 14px;">
                    Password
                </label>
                <input type="password"
                       id="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password"
                       required
                       placeholder="Masukkan password Anda"
                       style="padding: 12px 44px 12px 12px; border-radius: 10px; font-size: 14px;">

                {{-- Icon Mata --}}
                <span id="togglePassword"
                      style="position: absolute; right: 14px; top: 43px; cursor: pointer; color: #52525B;">
                    <i class="bi bi-eye"></i>
                </span>

                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox"
                       class="form-check-input"
                       name="remember"
                       id="remember"
                       style="cursor: pointer;">
                <label class="form-check-label" for="remember" style="font-size: 14px; cursor: pointer; color: #18181B;">
                    Ingat saya selama 30 hari
                </label>
            </div>

            <button type="submit" class="btn btn-login-submit w-100">
                <span style="position: relative; z-index: 1;">Login ke Dashboard</span>
            </button>

            @if (Route::has('password.request'))
                <div class="text-center mt-3">
                    <a href="{{ route('password.request') }}"
                       class="text-decoration-none forgot-link">
                        Lupa password?
                    </a>
                </div>
            @endif
        </form>

        <hr class="my-4" style="border-color: #E4E4E7; opacity: 1;">

        <div class="text-center">
            <p class="mb-0" style="font-size: 13px; color: #52525B;">
                © {{ date('Y') }} <strong style="color: #111111;">Jurusan PPLG</strong> - SMKN 1 Kawali
            </p>
        </div>
    </div>
</div>

<script>
    (function () {
        const input = document.getElementById('password');
        const btn = document.getElementById('togglePassword');
        if (!input || !btn) return;

        btn.addEventListener('click', function () {
            const icon = this.querySelector('i');
            const isHidden = input.type === 'password';

            input.type = isHidden ? 'text' : 'password';
            if (icon) {
                icon.classList.toggle('bi-eye', !isHidden);
                icon.classList.toggle('bi-eye-slash', isHidden);
            }
        });
    })();
</script>
@endsection