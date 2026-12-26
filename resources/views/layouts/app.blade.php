@php
use Illuminate\Support\Facades\Storage;

// supaya pendek: data setting beranda aktif
$b = $berandaSettings ?? null;
@endphp

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'PPLG - Jurusan Pengembangan Perangkat Lunak dan Gim')</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo-smk.png') }}">

    <!-- Google Fonts - Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'manrope': ['Manrope', 'sans-serif'],
                    },
                    colors: {
                        'gray-custom': '#F5F5F5',
                        'orange-accent': '#FF8800',
                        'teal-custom': '#295A60',
                        'teal-hover': '#0F766E',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            font-weight: 400;
            line-height: 1.6;
        }

        .hero-gradient {
            background: linear-gradient(to right, rgba(0, 0, 0, 0.65) 0%, rgba(0, 0, 0, 0.3) 50%, transparent 100%);
        }

        .burger-line {
            width: 28px;
            height: 3px;
            background-color: #1f2937;
            transition: all 0.3s;
            border-radius: 2px;
        }

        .burger-line:nth-child(1).active {
            transform: translateY(9px) rotate(45deg);
        }

        .burger-line:nth-child(2).active {
            opacity: 0;
            transform: translateX(-20px);
        }

        .burger-line:nth-child(3).active {
            transform: translateY(-9px) rotate(-45deg);
        }

        /* Navbar default (saat di halaman selain hero atau setelah di-scroll) */
        .glass-nav {
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(229, 231, 235, 0.9);
            backdrop-filter: blur(18px) saturate(160%);
            -webkit-backdrop-filter: blur(18px) saturate(160%);
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12);
            transition: all 0.35s ease;
        }

        .nav-color,
        .nav-link-base {
            color: #111827;
            transition: color 0.3s ease;
        }

        .nav-link-base:hover {
            color: #FF8800;
        }

        .nav-link-active {
            color: #FF8800;
            font-weight: 600;
        }

        /* NAV TRANSPARAN (Saat berada di atas Hero - Menyatu seperti di foto!) */
        .nav-dark.glass-nav {
            background: transparent !important;
            border: 1px solid transparent !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            box-shadow: none !important;
        }

        .nav-dark .nav-color,
        .nav-dark .nav-link-base {
            color: rgba(255, 255, 255, 0.92);
        }

        .nav-dark .nav-link-base:hover {
            color: #E6FF66;
        }

        .nav-dark .nav-link-active {
            color: #E6FF66;
            font-weight: 600;
        }

        .nav-dark .burger-line {
            background-color: #ffffff;
        }

        /* Tombol Pill Neon seperti "BUY TEMPLATE" di foto */
        .btn-nav-pill {
            background-color: #E6FF66;
            color: #111827 !important;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 0.6rem 1.4rem;
            transition: all 0.25s ease;
            box-shadow: 0 4px 14px rgba(230, 255, 102, 0.28);
            text-decoration: none;
        }

        .btn-nav-pill:hover {
            background-color: #d8f542;
            transform: translateY(-1px);
        }

        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height .4s, opacity .3s, transform .25s;
            opacity: 0;
            transform: translateY(-6px);
        }

        .mobile-menu-panel {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 1rem;
            border: 1px solid rgba(229, 231, 235, 0.9);
            margin-top: .5rem;
            padding: 1rem 1.25rem;
        }

        .mobile-menu.active {
            max-height: 500px;
            opacity: 1;
            transform: translateY(0);
        }

        .btn-login {
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .2);
            transform: translate(-50%, -50%);
            transition: width .6s, height .6s;
        }

        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }

        /* =========================
           CONTAINER STANDAR (BARU)
           - agar semua halaman bisa sejajar
           ========================= */
        :root {
            --container-w: 1280px;
            /* setara max-w-screen-xl */
            --container-px: 1.5rem;
            /* px-6 */
        }

        @media (min-width: 768px) {
            :root {
                --container-px: 2rem;
                /* md:px-8 */
            }
        }

        .page-container {
            max-width: var(--container-w);
            margin-left: auto;
            margin-right: auto;
            padding-left: var(--container-px);
            padding-right: var(--container-px);
        }

        /* FOOTER */
        @media (max-width: 767px) {
            .footer-mobile-center {
                text-align: center !important;
            }

            .footer-logo-mobile {
                display: block;
                margin: 0 auto 1.5rem auto;
                height: 100px;
                width: auto;
                object-fit: contain;
            }

            .footer-logo-desktop {
                display: none;
            }
        }

        @media (min-width: 768px) {
            .footer-logo-mobile {
                display: none;
            }

            .footer-logo-desktop {
                display: block;
                height: 120px;
                width: auto;
                object-fit: contain;
                margin-left: auto;
            }
        }

        .footer-section-title {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .footer-text {
            font-size: 14px;
            line-height: 1.6;
        }
    </style>

    @stack('styles')
</head>

<body class="m-0 font-manrope bg-gray-custom text-gray-800">

    <!-- HEADER / NAVBAR -->
    <header class="fixed top-7 left-0 right-0 z-50">
        <nav class="page-container">
            <div id="nav-wrapper" class="glass-nav nav-dark w-full h-[72px] rounded-2xl px-4 md:px-8 flex justify-between items-center">
                @php
                $navbarLogo = ($b && $b->logo_navbar)
                ? Storage::url($b->logo_navbar)
                : 'https://cdn-icons-png.flaticon.com/512/6295/6295417.png';
                @endphp

                <a href="{{ route('home') }}" class="flex items-center gap-3 no-underline font-bold text-base md:text-lg">
                    <img src="{{ $navbarLogo }}" alt="logo" class="h-9 w-9 object-contain rounded">
                    <span class="nav-color">
                        {{ $b->title ?? 'Jurusan PPLG' }}
                    </span>
                </a>

                <ul class="hidden lg:flex gap-8 items-center text-xs tracking-wider uppercase mb-0 list-none">
                    <li>
                        <a href="{{ route('home') }}"
                            class="{{ request()->routeIs('home') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile') }}"
                            class="{{ request()->routeIs('profile') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                            Profil
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('berita.index') }}"
                            class="{{ request()->routeIs('berita.*') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                            Berita
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('gallery') }}"
                            class="{{ request()->routeIs('gallery') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                            Galeri
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('proyek.index') }}"
                            class="{{ request()->routeIs('proyek.*') ? 'nav-link-active' : 'nav-link-base' }} no-underline font-medium">
                            Proyek
                        </a>
                    </li>
                </ul>

                <div class="flex gap-3 items-center">
                    @auth
                    @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-nav-pill hidden lg:inline-flex items-center">
                        Admin
                    </a>
                    @endif

                    @if(auth()->user()->role === 'user')
                    <a href="{{ route('siswa.dashboard') }}" class="btn-nav-pill hidden lg:inline-flex items-center">
                        Siswa
                    </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="hidden lg:block m-0">
                        @csrf
                        <button class="btn-nav-pill border-0 cursor-pointer">
                            Logout
                        </button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="btn-nav-pill hidden lg:inline-flex items-center">
                        Login
                    </a>
                    @endauth

                    <button id="burger-btn" class="lg:hidden p-2 flex flex-col gap-1.5 border-0 bg-transparent">
                        <span class="burger-line"></span>
                        <span class="burger-line"></span>
                        <span class="burger-line"></span>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu (tetap sama) -->
            <div id="mobile-menu" class="mobile-menu lg:hidden">
                <div class="mobile-menu-panel">
                    <ul class="flex flex-col gap-3 pt-4 pb-4 mb-0 list-none">
                        <li>
                            <a href="{{ route('home') }}"
                                class="{{ request()->routeIs('home') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent no-underline">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('profile') }}"
                                class="{{ request()->routeIs('profile') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent no-underline">
                                Profil
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('berita.index') }}"
                                class="{{ request()->routeIs('berita.*') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent no-underline">
                                Berita
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('gallery') }}"
                                class="{{ request()->routeIs('gallery') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent no-underline">
                                Galeri
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('proyek.index') }}"
                                class="{{ request()->routeIs('proyek.*') ? 'text-orange-accent font-semibold' : 'text-gray-800' }} transition-colors hover:text-orange-accent no-underline">
                                Proyek
                            </a>
                        </li>

                        @auth
                        @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="block btn-nav-pill text-center">Admin</a>
                        </li>
                        @endif
                        @if(auth()->user()->role === 'user')
                        <li>
                            <a href="{{ route('siswa.dashboard') }}" class="block btn-nav-pill text-center">Siswa</a>
                        </li>
                        @endif
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="w-full btn-nav-pill border-0">Logout</button>
                            </form>
                        </li>
                        @else
                        <li>
                            <a href="{{ route('login') }}" class="block btn-nav-pill text-center">Login</a>
                        </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- CONTAINER (GLOBAL) -->
    <div class="page-container py-4 md:py-8">
        @yield('content')

        {{-- FOOTER (Dua Kartu Berdampingan seperti Referensi) --}}
        <footer class="mt-16 mb-6">
            @php
            $footerLogo = ($b && $b->logo_footer)
            ? Storage::url($b->logo_footer)
            : 'https://cdn-icons-png.flaticon.com/512/6295/6295417.png';

            $socials = $b->socials ?? [];
            $igHandle = $socials['instagram'] ?? 'pplg.smkn1kawali';
            $ttHandle = $socials['tiktok'] ?? 'pplg.smkn1kawali';
            $ytHandle = $socials['youtube'] ?? 'pplgsmkn1kawali';
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-stretch">

                {{-- KARTU KIRI: Biru Gradasi PPLG + Tagline + Sosial Media --}}
                <div class="lg:col-span-4 rounded-3xl p-7 sm:p-8 text-white flex flex-col justify-between min-h-[290px] sm:min-h-[320px] shadow-lg relative overflow-hidden"
                    style="background: linear-gradient(155deg, #075EA8 0%, #0E74C2 60%, #1d8fe1 100%);">

                    {{-- Aksen cahaya lembut di sudut kanan atas --}}
                    <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-[#E6FF66]/15 blur-2xl pointer-events-none"></div>

                    {{-- Logo: Tengah Horizontal --}}
                    <a href="{{ route('home') }}"
                        class="relative z-10 flex justify-center w-full mb-5">
                        <img src="{{ $footerLogo }}"
                            alt="Logo PPLG"
                            class="w-40 h-40 sm:w-44 sm:h-44 object-contain">
                    </a>

                    {{-- Baris Bawah: Tagline & Ikon Sosial Media --}}
                    <div class="relative z-10 mt-auto">
                        <p class="text-lg sm:text-base leading-snug tracking-tight mb-6 m-0 text-white">
                            Pengembangan Perangkat Lunak dan Gim<br>
                            <span class="text-white/75 font-normal">smkn 1 kawali</span>
                        </p>

                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <span class="text-xs italic font-medium text-white/85">
                                Media Sosial Kami!
                            </span>

                            <div class="flex items-center gap-2">
                                {{-- Instagram --}}
                                <a href="https://instagram.com/{{ ltrim($igHandle, '@') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="Instagram"
                                    class="w-9 h-9 rounded-xl bg-[#0B0F17]/80 hover:bg-[#E6FF66] text-white hover:text-gray-900 flex items-center justify-center transition-all duration-300 border border-white/10">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                    </svg>
                                </a>

                                {{-- TikTok --}}
                                <a href="https://tiktok.com/@{{ ltrim($ttHandle, '@') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="TikTok"
                                    class="w-9 h-9 rounded-xl bg-[#0B0F17]/80 hover:bg-[#E6FF66] text-white hover:text-gray-900 flex items-center justify-center transition-all duration-300 border border-white/10">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
                                    </svg>
                                </a>

                                {{-- YouTube --}}
                                <a href="https://youtube.com/{{ ltrim($ytHandle, '@') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="YouTube"
                                    class="w-9 h-9 rounded-xl bg-[#0B0F17]/80 hover:bg-[#E6FF66] text-white hover:text-gray-900 flex items-center justify-center transition-all duration-300 border border-white/10">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                                        <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>
                                    </svg>
                                </a>

                                {{-- Email --}}
                                <a href="mailto:{{ $b->footer_email ?? 'sekolah@gmail.com' }}"
                                    aria-label="Email"
                                    class="w-9 h-9 rounded-xl bg-[#0B0F17]/80 hover:bg-[#E6FF66] text-white hover:text-gray-900 flex items-center justify-center transition-all duration-300 border border-white/10">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                        <rect width="20" height="16" x="2" y="4" rx="2"></rect>
                                        <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- KARTU KANAN: Putih Bersih + Navigasi + Kontak + Media Sosial + Copyright --}}
                <div class="lg:col-span-8 bg-white rounded-3xl p-7 sm:p-10 border border-gray-100 shadow-sm flex flex-col justify-between gap-10 relative overflow-hidden">

                    {{-- Bagian Atas: 3 Kolom (Navigasi, Kontak, Media Sosial) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-8">
                        {{-- Kolom Navigasi --}}
                        <div class="sm:col-span-3">
                            <h4 class="text-sm italic font-medium text-gray-400 mb-4 m-0">
                                Navigasi
                            </h4>
                            <ul class="space-y-2.5 m-0 p-0 list-none text-base">
                                <li>
                                    <a href="{{ route('home') }}" class="text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline">
                                        Beranda
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('profile') }}" class="text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline">
                                        Profil Jurusan
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('berita.index') }}" class="text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline">
                                        Berita
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('gallery') }}" class="text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline">
                                        Galeri
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('proyek.index') }}" class="text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline">
                                        Proyek Siswa
                                    </a>
                                </li>
                            </ul>
                        </div>

                        {{-- Kolom Media Sosial --}}
                        <div class="sm:col-span-4">
                            <h4 class="text-sm italic font-medium text-gray-400 mb-4 m-0">
                                Media Sosial
                            </h4>
                            <ul class="space-y-3 m-0 p-0 list-none text-sm">
                                {{-- Instagram --}}
                                <li>
                                    <a href="https://instagram.com/{{ ltrim($igHandle, '@') }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex items-center gap-2.5 text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline group">
                                        <span class="w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-[#075EA8]/10 flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4 text-gray-600 group-hover:text-[#075EA8]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                                                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                                            </svg>
                                        </span>
                                        <span class="truncate">{{ '@' . ltrim($igHandle, '@') }}</span>
                                    </a>
                                </li>

                                {{-- TikTok --}}
                                <li>
                                    <a href="https://tiktok.com/{{ '@' . ltrim($ttHandle, '@') }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex items-center gap-2.5 text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline group">
                                        <span class="w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-[#075EA8]/10 flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4 text-gray-600 group-hover:text-[#075EA8]" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z" />
                                            </svg>
                                        </span>
                                        <span class="truncate">{{ '@' . ltrim($ttHandle, '@') }}</span>
                                    </a>
                                </li>

                                {{-- YouTube --}}
                                <li>
                                    <a href="https://youtube.com/{{ '@' . ltrim($ytHandle, '@') }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex items-center gap-2.5 text-gray-900 hover:text-[#075EA8] font-medium transition-colors no-underline group">
                                        <span class="w-8 h-8 rounded-lg bg-gray-100 group-hover:bg-[#075EA8]/10 flex items-center justify-center shrink-0 transition-colors">
                                            <svg class="w-4 h-4 text-gray-600 group-hover:text-[#075EA8]" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                                                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>
                                            </svg>
                                        </span>
                                        <span class="truncate">{{ '@' . ltrim($ytHandle, '@') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>


                        {{-- Kolom Informasi & Kontak --}}
                        <div class="sm:col-span-5">
                            <h4 class="text-sm italic font-medium text-gray-400 mb-4 m-0">
                                Informasi &amp; Kontak
                            </h4>
                            <ul class="space-y-2.5 m-0 p-0 list-none text-base text-gray-900 font-medium">
                                <li class="break-all">{{ $b->footer_email ?? 'sekolah@gmail.com' }}</li>
                                <li>{{ $b->footer_phone ?? '(089) 001-009-098' }}</li>
                                <li class="text-gray-500 font-normal leading-relaxed max-w-sm pt-1 text-xs sm:text-sm">
                                    {!! nl2br(e($b->footer_address ?? "SMKN 1 Kawali\nJalan Talagasari, No. 35, Kawalimukti, Kawali, Ciamis 46253")) !!}
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Bagian Bawah: Copyright --}}
                    <div class="grid grid-cols-1 gap-6 items-end pt-4 border-t border-gray-100">
                        <p class="text-sm text-gray-400 m-0">
                            © {{ date('Y') }} Jurusan PPLG — SMKN 1 Kawali. All rights reserved.
                        </p>
                    </div>
                </div>

            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Navbar + Hero Scroll Logic -->
    <script>
        const burgerBtn = document.getElementById('burger-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const burgerLines = document.querySelectorAll('.burger-line');
        const navWrapper = document.getElementById('nav-wrapper');

        const heroSection =
            document.getElementById('hero-section') ||
            document.querySelector('[data-hero="true"]');

        if (burgerBtn) {
            burgerBtn.addEventListener('click', () => {
                if (mobileMenu) mobileMenu.classList.toggle('active');
                burgerLines.forEach(line => line.classList.toggle('active'));
            });
        }

        function updateNavTheme() {
            if (!navWrapper) return;

            // Jika sudah di-scroll lebih dari 20px ke bawah, langsung pakai background glass
            if (window.scrollY > 20) {
                navWrapper.classList.remove('nav-dark');
            } else {
                // Jika kembali ke paling atas & halaman punya hero, jadikan transparan
                if (heroSection) {
                    navWrapper.classList.add('nav-dark');
                } else {
                    navWrapper.classList.remove('nav-dark');
                }
            }
        }

        window.addEventListener('scroll', updateNavTheme);
        window.addEventListener('resize', updateNavTheme);
        window.addEventListener('load', updateNavTheme);
    </script>

    @stack('scripts')
</body>

</html>