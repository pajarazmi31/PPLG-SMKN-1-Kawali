<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Siswa') - Jurusan PPLG</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('image/logo-smk.png') }}">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- Google Fonts - Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        'surface': '#F7F6F2',
                        'amber-primary': '#F5B800',
                        'amber-hover': '#E0A800',
                        'amber-deep': '#D9A000',
                        'charcoal': '#141414',
                        'border-soft': '#ECEAE4',
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F7F6F2;
            color: #141414;
        }
        aside::-webkit-scrollbar { width: 4px; }
        aside::-webkit-scrollbar-thumb { background: #ECEAE4; border-radius: 9999px; }
    </style>

    @stack('styles')
</head>

<body class="bg-[#F7F6F2] text-[#141414] antialiased">
<div class="flex min-h-screen">

    {{-- Overlay Mobile --}}
    <div
        class="fixed inset-0 bg-[#141414]/60 backdrop-blur-sm z-[999] hidden pointer-events-none transition-opacity"
        id="sidebarOverlay"
        aria-hidden="true"
    ></div>

    {{-- SIDEBAR --}}
    <aside id="sidebar"
           class="w-[268px] bg-white border-r border-[#ECEAE4] flex flex-col fixed h-screen overflow-y-auto z-[1000]
                  transition-transform duration-300 -translate-x-full lg:translate-x-0 shadow-sm lg:shadow-none">

        {{-- Brand Header --}}
        <div class="px-6 py-6 border-b border-[#ECEAE4]">
            <a href="{{ route('siswa.dashboard') }}" class="flex items-center gap-3.5 group no-underline">
                <div class="w-11 h-11 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4] flex items-center justify-center shrink-0 group-hover:border-[#F5B800] transition-colors">
                    <img src="{{ asset('image/logo-pplg.png') }}" alt="Logo PPLG" class="w-8 h-8 object-contain">
                </div>
                <div class="min-w-0">
                    <h1 class="text-base font-bold text-[#141414] leading-tight truncate">Jurusan PPLG</h1>
                    <p class="text-[11px] font-medium text-gray-400 tracking-wide uppercase">Portal Siswa</p>
                </div>
            </a>
        </div>

        {{-- Menu --}}
        <nav class="px-4 py-5 flex-1 space-y-1.5">
            <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-gray-400">Menu Utama</p>

            {{-- Beranda --}}
            <a href="{{ route('siswa.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                      {{ request()->routeIs('siswa.dashboard')
                          ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                          : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Beranda</span>
            </a>

            {{-- Data Proyek --}}
            <a href="{{ route('siswa.proyek.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                      {{ request()->routeIs('siswa.proyek.*')
                          ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                          : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                </svg>
                <span>Data Proyek</span>
            </a>

            {{-- Link ke Halaman Publik --}}
            <div class="pt-4 mt-4 border-t border-[#ECEAE4]">
                <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-gray-400">Pintasan</p>
                <a href="{{ route('home') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium text-gray-500 hover:bg-[#F7F6F2] hover:text-[#141414] transition-all duration-200">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Lihat Website</span>
                </a>
            </div>
        </nav>

        {{-- Profil Ringkas + Logout --}}
        <div class="p-4 border-t border-[#ECEAE4] space-y-3">
            <div class="flex items-center gap-3 px-3 py-2.5 rounded-xl bg-[#F7F6F2] border border-[#ECEAE4]">
                <div class="w-9 h-9 rounded-full bg-[#F5B800] text-[#141414] font-bold text-sm flex items-center justify-center shrink-0">
                    {{ strtoupper(substr(Auth::user()->nama ?? 'S', 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-bold text-[#141414] truncate">{{ Auth::user()->nama ?? 'Siswa' }}</p>
                    <p class="text-[11px] text-gray-500 truncate">{{ Auth::user()->kelas ?? 'Siswa PPLG' }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200 text-rose-600 bg-rose-50/70 hover:bg-rose-600 hover:text-white border border-rose-100 w-full cursor-pointer">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- MAIN CONTENT --}}
    <main class="flex-1 ml-0 lg:ml-[268px] transition-all duration-300 overflow-x-hidden min-w-0">
        {{-- Mobile Header --}}
        <div class="lg:hidden bg-white/90 backdrop-blur-md border-b border-[#ECEAE4] px-4 py-3.5 sticky top-0 z-50 flex items-center justify-between">
            <button id="hamburgerBtn"
                    aria-label="Buka menu"
                    class="w-10 h-10 rounded-xl bg-[#F7F6F2] text-[#141414] hover:bg-[#F5B800] flex items-center justify-center transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <div class="flex items-center gap-2">
                <img src="{{ asset('image/logo-pplg.png') }}" alt="Logo PPLG" class="w-6 h-6 object-contain">
                <span class="font-bold text-sm text-[#141414]">Portal Siswa PPLG</span>
            </div>
            <div class="w-10"></div>
        </div>

        <div class="p-4 sm:p-6 lg:p-10 max-w-[1440px] mx-auto">
            @yield('content')
        </div>
    </main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const btn = document.getElementById('hamburgerBtn');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden', 'pointer-events-none');
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden', 'pointer-events-none');
    }

    btn?.addEventListener('click', () => {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        isClosed ? openSidebar() : closeSidebar();
    });

    overlay?.addEventListener('click', closeSidebar);

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            overlay.classList.add('hidden', 'pointer-events-none');
        }
    });
</script>

@stack('scripts')
</body>
</html>