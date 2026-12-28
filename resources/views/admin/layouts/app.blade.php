<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Admin') - Jurusan PPLG</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo-smk.png') }}">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>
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
        html, body { overflow-x: hidden !important; margin: 0 !important; padding: 0 !important; }
        .min-w-0 { min-width: 0; }
        aside::-webkit-scrollbar { width: 4px; }
        aside::-webkit-scrollbar-thumb { background: #ECEAE4; border-radius: 9999px; }

        #tableWrapper {
            overflow-x: auto !important;
            overflow-y: hidden !important;
            max-width: 100%;
            -webkit-overflow-scrolling: touch;
            touch-action: pan-x;
            overscroll-behavior-x: contain;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-[#F7F6F2] text-[#141414] antialiased overflow-x-hidden">
    <div class="flex min-h-screen w-full">

        {{-- Overlay mobile --}}
        <div class="fixed inset-0 bg-[#141414]/60 backdrop-blur-sm z-[999] hidden transition-opacity" id="sidebarOverlay"></div>

        {{-- SIDEBAR --}}
        <aside
            id="sidebar"
            class="w-[268px] bg-white border-r border-[#ECEAE4] flex flex-col fixed left-0 top-0 h-screen overflow-y-auto z-[1000]
                   transition-transform duration-300 -translate-x-full lg:translate-x-0 shadow-sm lg:shadow-none">

            {{-- Brand Header --}}
            <div class="px-6 py-6 border-b border-[#ECEAE4]">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3.5 group no-underline">
                    <div class="w-11 h-11 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4] flex items-center justify-center shrink-0 group-hover:border-[#F5B800] transition-colors">
                        <img src="{{ asset('image/logo-pplg.png') }}" alt="Logo PPLG" class="w-8 h-8 object-contain">
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-base font-bold text-[#141414] leading-tight truncate">Jurusan PPLG</h1>
                        <p class="text-[11px] font-medium text-gray-400 tracking-wide uppercase">Portal Admin</p>
                    </div>
                </a>
            </div>

            {{-- MENU --}}
            <nav class="px-4 py-5 flex-1 space-y-1.5">
                <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.16em] text-gray-400">Menu Utama</p>

                {{-- Beranda --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ request()->routeIs('admin.dashboard')
                              ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                              : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>

{{-- Data Pengguna --}}
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ request()->routeIs('admin.users.*')
                              ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                              : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Data Pengguna</span>
                    </div>
                    <i class="bi bi-chevron-right text-xs opacity-50"></i>
                </a>

                {{-- Data Kelas (Menu Baru) --}}
                <a href="{{ route('admin.kelas.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ request()->routeIs('admin.kelas.*')
                              ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                              : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Data Kelas</span>
                    </div>
                    <i class="bi bi-chevron-right text-xs opacity-50"></i>
                </a>

                {{-- Data Berita --}}
                <a href="{{ route('admin.berita.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ request()->routeIs('admin.berita.*')
                              ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                              : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                        </svg>
                        <span>Data Berita</span>
                    </div>
                    <i class="bi bi-chevron-right text-xs opacity-50"></i>
                </a>

                {{-- Data Proyek --}}
                <a href="{{ route('admin.proyek.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ request()->routeIs('admin.proyek.*')
                              ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                              : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                        </svg>
                        <span>Data Proyek</span>
                    </div>
                    <i class="bi bi-chevron-right text-xs opacity-50"></i>
                </a>

                {{-- Data Galeri --}}
                <a href="{{ route('admin.gallery.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ request()->routeIs('admin.gallery.*')
                              ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                              : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Data Galeri</span>
                    </div>
                    <i class="bi bi-chevron-right text-xs opacity-50"></i>
                </a>

                {{-- Data Guru --}}
                <a href="{{ route('admin.staffs.index') }}"
                   class="flex items-center justify-between px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ request()->routeIs('admin.staffs.*')
                              ? 'bg-[#141414] text-[#F5B800] shadow-sm'
                              : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <span>Data Guru</span>
                    </div>
                    <i class="bi bi-chevron-right text-xs opacity-50"></i>
                </a>

                {{-- Kelola Konten (dropdown) --}}
                <div>
                    <button type="button"
                            id="kelolaKontenBtn"
                            class="flex items-center justify-between w-full px-4 py-3 rounded-xl text-sm font-semibold transition-all duration-200
                                   {{ request()->routeIs('admin.beranda.*', 'admin.profile.*')
                                       ? 'text-[#141414] bg-[#F7F6F2]'
                                       : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                        <div class="flex items-center gap-3">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <span>Kelola Konten</span>
                        </div>
                        <i id="dropdownIcon" class="bi bi-chevron-down text-xs opacity-50 transition-transform duration-300"></i>
                    </button>

                    <div id="kelolaKontenCollapse" class="overflow-hidden transition-all duration-300" style="max-height: 0;">
                        <div class="mt-1 space-y-1 pl-3">
                            <a href="{{ route('admin.beranda.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                      {{ request()->routeIs('admin.beranda.*') ? 'text-[#141414] bg-[#F5B800]/15 font-semibold' : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0 {{ request()->routeIs('admin.beranda.*') ? 'bg-[#F5B800]' : 'bg-gray-300' }}"></span>
                                <span>Kelola Beranda</span>
                            </a>

                            <a href="{{ route('admin.profile.index') }}"
                               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                      {{ request()->routeIs('admin.profile.*') ? 'text-[#141414] bg-[#F5B800]/15 font-semibold' : 'text-gray-600 hover:bg-[#F7F6F2] hover:text-[#141414]' }}">
                                <span class="w-1.5 h-1.5 rounded-full flex-shrink-0 {{ request()->routeIs('admin.profile.*') ? 'bg-[#F5B800]' : 'bg-gray-300' }}"></span>
                                <span>Kelola Profil</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Pintasan ke Website Publik --}}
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
                        {{ strtoupper(substr(Auth::user()->nama ?? 'A', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-[#141414] truncate">{{ Auth::user()->nama ?? 'Admin' }}</p>
                        <p class="text-[11px] text-gray-500 truncate">Administrator</p>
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
        <main class="flex-1 ml-0 lg:ml-[268px] transition-all duration-300 min-w-0 w-full">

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
                    <span class="font-bold text-sm text-[#141414]">Portal Admin PPLG</span>
                </div>
                <div class="w-10"></div>
            </div>

            <div class="p-4 sm:p-6 lg:p-10 max-w-[1440px] mx-auto min-w-0">
                @yield('content')
            </div>
        </main>
    </div>

    <script>
        const hamburger = document.getElementById('hamburgerBtn');
        const sidebar   = document.getElementById('sidebar');
        const overlay   = document.getElementById('sidebarOverlay');

        hamburger?.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        });

        const kelolaBtn  = document.getElementById('kelolaKontenBtn');
        const kelolaDrop = document.getElementById('kelolaKontenCollapse');
        const dropIcon   = document.getElementById('dropdownIcon');

        const isOnSubmenu = {{ request()->routeIs('admin.beranda.*', 'admin.profile.*') ? 'true' : 'false' }};

        if (isOnSubmenu && kelolaDrop) {
            kelolaDrop.style.maxHeight = kelolaDrop.scrollHeight + 'px';
            dropIcon.style.transform   = 'rotate(180deg)';
        }

        kelolaBtn?.addEventListener('click', () => {
            const open = kelolaDrop.style.maxHeight && kelolaDrop.style.maxHeight !== '0px';
            kelolaDrop.style.maxHeight = open ? '0' : kelolaDrop.scrollHeight + 'px';
            dropIcon.style.transform   = open ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    </script>

    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>