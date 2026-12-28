@extends('admin.layouts.app')

@section('title', 'Kelola User - PPLG')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header --}}
    <div class="mb-6">
        <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
            Manajemen Data
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Data Pengguna</h1>
        <p class="text-sm text-gray-500 mt-1">
            Kelola akun Siswa, Alumni &amp; Admin.
        </p>
    </div>

    @if(session('success'))
    <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm">
        <div class="font-bold mb-1">Terjadi kesalahan:</div>
        <ul class="list-disc pl-5 space-y-1 text-xs">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if(session('import_errors'))
    <div class="mb-5 bg-[#F5B800]/15 border border-[#F5B800]/30 text-[#141414] px-4 py-3 rounded-2xl text-sm">
        <div class="font-bold mb-1.5">Beberapa data tidak diimport (diskip):</div>
        <ul class="list-disc pl-5 space-y-1 text-xs">
            @foreach(session('import_errors') as $msg)
            <li>{{ $msg }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @php
    $activeRole   = request('role', 'siswa');
    $activeKelas  = request('kelas', '');
    $activeSearch = request('search', '');
    $showKelasCol = in_array($activeRole, ['siswa', 'alumni']);
    $colspan = $activeRole === 'siswa' ? 6 : ($activeRole === 'alumni' ? 6 : 5);
    @endphp

    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">

        {{-- Top Bar: Title, Tabs, Excel Buttons --}}
        <div class="px-6 py-5 border-b border-[#ECEAE4]">
            <h2 class="text-lg font-bold text-[#141414] flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800] inline-block"></span>
                Pengguna Tersedia
            </h2>

            <div class="mt-4 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                {{-- Tabs --}}
                <div class="flex flex-wrap gap-2 w-full md:w-auto">
                    <a href="{{ route('admin.users.index', ['role' => 'siswa', 'kelas' => $activeKelas, 'search' => $activeSearch]) }}"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold transition-colors text-center
                              {{ $activeRole == 'siswa' ? 'bg-[#141414] text-[#F5B800]' : 'bg-[#F7F6F2] hover:bg-[#ECEAE4] text-gray-700' }}">
                        Siswa
                    </a>

                    <a href="{{ route('admin.users.index', ['role' => 'alumni', 'search' => $activeSearch]) }}"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold transition-colors text-center
                              {{ $activeRole == 'alumni' ? 'bg-[#141414] text-[#F5B800]' : 'bg-[#F7F6F2] hover:bg-[#ECEAE4] text-gray-700' }}">
                        Alumni
                    </a>

                    <a href="{{ route('admin.users.index', ['role' => 'admin', 'search' => $activeSearch]) }}"
                        class="px-5 py-2.5 rounded-xl text-sm font-bold transition-colors text-center
                              {{ $activeRole == 'admin' ? 'bg-[#141414] text-[#F5B800]' : 'bg-[#F7F6F2] hover:bg-[#ECEAE4] text-gray-700' }}">
                        Admin
                    </a>
                </div>

                {{-- Excel buttons --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 w-full md:w-auto md:justify-end">
                    <a href="{{ route('admin.users.export', ['role' => $activeRole, 'kelas' => $activeKelas, 'search' => $activeSearch]) }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition-colors text-center w-full sm:w-auto shadow-sm">
                        <i class="bi bi-file-earmark-excel"></i>
                        <span>Export Excel</span>
                    </a>

                    <form id="importForm" action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" class="w-full sm:w-auto">
                        @csrf
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                        <input type="hidden" name="kelas" value="{{ $activeKelas }}">
                        <input type="hidden" name="search" value="{{ $activeSearch }}">
                        <input type="file" name="file" id="fileInput" accept=".xlsx,.xls,.csv" class="hidden">

                        <button type="button"
                            onclick="document.getElementById('fileInput').click()"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-[#ECEAE4] hover:bg-[#F7F6F2] text-[#141414] text-sm font-semibold rounded-xl transition-colors text-center w-full sm:w-auto cursor-pointer">
                            <i class="bi bi-upload"></i>
                            <span>Import Excel</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- FILTER ROW --}}
        <div class="px-6 py-4 border-b border-[#ECEAE4] bg-[#F7F6F2]/60">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">

                {{-- Kiri: Search + Filter Kelas --}}
                <div class="flex flex-col sm:flex-row sm:items-center gap-3 flex-1 min-w-0">

                    {{-- SEARCH --}}
                    <form method="GET" action="{{ route('admin.users.index') }}" class="relative flex-1 min-w-[200px]">
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                        <input type="hidden" name="kelas" value="{{ $activeKelas }}">

                        <input type="text"
                            name="search"
                            value="{{ $activeSearch }}"
                            placeholder="Cari nama / username / kelas..."
                            autocomplete="off"
                            class="w-full pl-10 pr-3.5 py-2.5 bg-white border border-[#ECEAE4] rounded-xl text-sm text-[#141414] focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">

                        <i class="bi bi-search text-gray-400 absolute left-3.5 top-3 text-sm"></i>
                    </form>

                    {{-- FILTER KELAS --}}
                    @if($activeRole === 'siswa')
                    <form method="GET" action="{{ route('admin.users.index') }}" id="kelasFilterForm" class="w-full sm:w-52 shrink-0">
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                        <input type="hidden" name="search" value="{{ $activeSearch }}">

                        <select name="kelas" id="kelasSelect" class="hidden">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $kelas)
                            <option value="{{ $kelas->nama }}" {{ $activeKelas == $kelas->nama ? 'selected' : '' }}>
                                {{ $kelas->nama }}
                            </option>
                            @endforeach
                        </select>

                        <div class="relative" id="kelasDropdown">
                            <button type="button"
                                id="kelasBtn"
                                class="w-full bg-white border border-[#ECEAE4] rounded-xl pl-4 pr-10 py-2.5 text-sm leading-5 text-left transition-all duration-200
                                       focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] hover:border-[#F5B800]/60 cursor-pointer">
                                <span id="kelasBtnText" class="block truncate text-[#141414] font-medium">
                                    {{ $activeKelas !== '' ? $activeKelas : 'Semua Kelas' }}
                                </span>
                            </button>

                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3.5">
                                <i id="kelasChevron" class="bi bi-chevron-down text-gray-400 text-xs transition-transform duration-200"></i>
                            </div>

                            <div id="kelasMenu" class="absolute left-0 z-30 mt-2 w-full sm:w-60 bg-white border border-[#ECEAE4] rounded-2xl shadow-xl hidden overflow-hidden">
                                <div class="p-3 border-b border-[#ECEAE4] bg-[#F7F6F2]/60">
                                    <div class="relative">
                                        <input type="text"
                                            id="kelasSearch"
                                            placeholder="Cari kelas..."
                                            class="w-full bg-white border border-[#ECEAE4] rounded-xl pl-9 pr-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition-colors">
                                        <i class="bi bi-search absolute left-3 top-2.5 text-xs text-gray-400 pointer-events-none"></i>
                                    </div>
                                </div>

                                <div class="relative">
                                    <button type="button" id="scrollUpBtn"
                                        class="absolute top-0 left-0 right-0 z-10 h-8 bg-gradient-to-b from-white to-transparent flex items-center justify-center text-gray-400 hover:text-[#D9A000] transition-all opacity-0 pointer-events-none">
                                        <i class="bi bi-chevron-up text-xs"></i>
                                    </button>

                                    <div id="kelasList" class="max-h-72 overflow-y-auto py-1 scroll-smooth">
                                        <button type="button"
                                            class="kelas-item w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-[#F5B800]/15 hover:text-[#141414] transition-colors duration-150 focus:outline-none focus:bg-[#F5B800]/15"
                                            data-value=""
                                            data-label="semua kelas">
                                            <span class="flex items-center gap-2">
                                                <i class="bi bi-list text-gray-400"></i>
                                                <span class="truncate">Semua Kelas</span>
                                            </span>
                                        </button>

                                        @foreach($kelasList as $kelas)
                                        <button type="button"
                                            class="kelas-item w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-[#F5B800]/15 hover:text-[#141414] transition-colors duration-150 focus:outline-none focus:bg-[#F5B800]/15 {{ $activeKelas == $kelas->nama ? 'bg-[#F5B800]/20 text-[#141414] font-bold' : '' }}"
                                            data-value="{{ $kelas->nama }}"
                                            data-label="{{ strtolower($kelas->nama) }}">
                                            <span class="flex items-center gap-2">
                                                @if($activeKelas == $kelas->nama)
                                                <i class="bi bi-check2 text-[#D9A000] flex-shrink-0"></i>
                                                @else
                                                <i class="bi bi-door-open text-gray-400 flex-shrink-0"></i>
                                                @endif
                                                <span class="truncate">{{ $kelas->nama }}</span>
                                            </span>
                                        </button>
                                        @endforeach
                                    </div>

                                    <button type="button" id="scrollDownBtn"
                                        class="absolute bottom-0 left-0 right-0 z-10 h-8 bg-gradient-to-t from-white to-transparent flex items-center justify-center text-gray-400 hover:text-[#D9A000] transition-all opacity-0 pointer-events-none">
                                        <i class="bi bi-chevron-down text-xs"></i>
                                    </button>
                                </div>

                                <div id="kelasEmpty" class="px-4 py-6 text-sm text-center text-gray-400 hidden">
                                    <i class="bi bi-search text-xl mb-1 block"></i>
                                    <p>Kelas tidak ditemukan</p>
                                </div>
                            </div>
                        </div>
                    </form>
                    @endif
                </div>

                {{-- Kanan: Tombol Aksi --}}
                <div class="flex flex-col sm:flex-row gap-2.5 shrink-0">

                    <a href="{{ route('admin.users.create') }}?role={{ $activeRole }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors text-center w-full sm:w-auto shadow-sm whitespace-nowrap">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Data</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Mobile hint --}}
        <div class="px-6 py-2.5 bg-[#F5B800]/15 border-b border-[#F5B800]/20 sm:hidden">
            <div class="flex items-center gap-2 text-[#141414]">
                <i class="bi bi-arrows-expand-vertical rotate-90 text-xs"></i>
                <span class="text-xs font-semibold">Geser tabel ke samping untuk melihat semua kolom</span>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto" id="usersTableWrapper" style="-webkit-overflow-scrolling: touch;">
            <table class="min-w-full divide-y divide-[#ECEAE4]">
                <thead class="bg-[#F7F6F2]">
                    <tr>
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">No</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Nama</th>
                        @if($showKelasCol)
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                            {{ $activeRole === 'alumni' ? 'Angkatan / Status' : 'Kelas' }}
                        </th>
                        @endif
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Username</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Password</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#ECEAE4] bg-white">
                    @php $no = ($users->currentPage() - 1) * $users->perPage() + 1; @endphp

                    @forelse($users as $user)
                    <tr class="hover:bg-[#F7F6F2]/70 transition-colors">

                        <td class="px-6 py-4 text-sm text-gray-500 tabular-nums">{{ $no++ }}</td>

                        <td class="px-6 py-4 text-sm text-[#141414] font-bold">
                            {{ $user->nama }}
                        </td>

                        @if($showKelasCol)
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($activeRole === 'alumni')
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-[#F5B800]/20 text-[#141414]">
                                {{ $user->tahun_lulus ? 'Alumni ' . $user->tahun_lulus : ($user->kelas ?? 'Alumni') }}
                            </span>
                            @else
                            {{ $user->kelas ?? '-' }}
                            @endif
                        </td>
                        @endif

                        <td class="px-6 py-4 text-sm text-gray-700 font-medium">{{ $user->username }}</td>

                        <td class="px-6 py-4 text-sm text-gray-400 tracking-widest">••••••••</td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                    class="w-9 h-9 flex items-center justify-center bg-emerald-100 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl transition-colors"
                                    title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button"
                                    class="w-9 h-9 flex items-center justify-center bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white rounded-xl transition-colors btn-open-delete-modal cursor-pointer"
                                    title="Hapus"
                                    data-action="{{ route('admin.users.destroy', $user) }}"
                                    data-name="{{ $user->nama }}">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ $colspan }}" class="px-6 py-12 text-center text-gray-400 text-sm">
                            Tidak ada data pengguna.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
        @php
        $qs      = request()->except('page');
        $current = $users->currentPage();
        $last    = $users->lastPage();
        $range   = 2;
        $start   = max(1, $current - $range);
        $end     = min($last, $current + $range);
        @endphp

        <div class="px-6 py-4 border-t border-[#ECEAE4] flex justify-end">
            <div class="flex items-center gap-1.5">

                @if($users->onFirstPage())
                <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">‹</span>
                @else
                <a href="{{ $users->appends($qs)->previousPageUrl() }}"
                    class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">‹</a>
                @endif

                @if($start > 1)
                <a href="{{ $users->appends($qs)->url(1) }}"
                    class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">1</a>
                @if($start > 2)
                <span class="px-2 text-gray-400">...</span>
                @endif
                @endif

                @for($page = $start; $page <= $end; $page++)
                    @if($page == $current)
                    <span class="w-9 h-9 flex items-center justify-center bg-[#141414] text-[#F5B800] rounded-full font-bold text-sm shadow-sm">{{ $page }}</span>
                    @else
                    <a href="{{ $users->appends($qs)->url($page) }}"
                        class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $page }}</a>
                    @endif
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)
                    <span class="px-2 text-gray-400">...</span>
                    @endif
                    <a href="{{ $users->appends($qs)->url($last) }}"
                        class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $last }}</a>
                @endif

                @if($users->hasMorePages())
                <a href="{{ $users->appends($qs)->nextPageUrl() }}"
                    class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">›</a>
                @else
                <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">›</span>
                @endif

            </div>
        </div>
        @endif

    </div>
</div>

{{-- Modal Delete --}}
<div id="deleteUserModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-delete-modal></div>

    <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-[#ECEAE4] overflow-hidden">
        <div class="px-6 py-4 border-b border-rose-100 bg-rose-50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h3 class="text-base font-bold text-rose-900">Konfirmasi Hapus</h3>
            </div>
            <button type="button"
                class="w-8 h-8 rounded-lg hover:bg-rose-100 text-rose-400 hover:text-rose-700 grid place-items-center transition"
                aria-label="Close"
                data-close-delete-modal>
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-6">
            <p class="text-sm text-gray-700 leading-relaxed">
                Kamu yakin mau hapus user:
                <span class="font-bold text-[#141414]" id="deleteUserName">-</span>?
            </p>
            <p class="text-xs text-gray-500 mt-2">
                Aksi ini <span class="font-semibold text-rose-600">tidak bisa dibatalkan</span>.
            </p>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-white border border-[#ECEAE4] hover:bg-gray-50 text-gray-700 transition-colors"
                data-close-delete-modal>
                Batal
            </button>

            <form id="deleteUserForm" action="#" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white transition-colors cursor-pointer">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    #kelasList::-webkit-scrollbar { width: 6px }
    #kelasList::-webkit-scrollbar-thumb { background: #d4d0c7; border-radius: 3px }
    #kelasList::-webkit-scrollbar-thumb:hover { background: #b8b2a6 }
    #kelasList { scrollbar-width: thin; scrollbar-color: #d4d0c7 #f7f6f2 }

    #usersTableWrapper {
        overflow-x: auto !important;
        overflow-y: hidden !important;
        max-width: 100%;
        width: 100%;
        display: block;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-y;
        overscroll-behavior-x: contain;
    }

    @media (max-width: 639px) {
        #usersTableWrapper table { min-width: 860px !important; }
    }
</style>

<script>
    document.getElementById('fileInput')?.addEventListener('change', () => {
        document.getElementById('importForm')?.submit();
    });
    // Modal Delete
    (() => {
        const modal  = document.getElementById('deleteUserModal');
        const form   = document.getElementById('deleteUserForm');
        const nameEl = document.getElementById('deleteUserName');
        if (!modal || !form || !nameEl) return;

        const openModal = ({ action, name }) => {
            form.setAttribute('action', action || '#');
            nameEl.textContent = name || '-';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            form.setAttribute('action', '#');
            nameEl.textContent = '-';
            document.body.style.overflow = '';
        };

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-open-delete-modal');
            if (!btn) return;
            openModal({
                action: btn.getAttribute('data-action'),
                name: btn.getAttribute('data-name'),
            });
        });

        modal.addEventListener('click', (e) => {
            if (e.target.closest('[data-close-delete-modal]')) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                e.preventDefault();
                closeModal();
            }
        });
    })();

    // Dropdown Filter Kelas
    (() => {
        const form          = document.getElementById('kelasFilterForm');
        const select        = document.getElementById('kelasSelect');
        const dd            = document.getElementById('kelasDropdown');
        const btn           = document.getElementById('kelasBtn');
        const btnText       = document.getElementById('kelasBtnText');
        const menu          = document.getElementById('kelasMenu');
        const search        = document.getElementById('kelasSearch');
        const list          = document.getElementById('kelasList');
        const empty         = document.getElementById('kelasEmpty');
        const chevron       = document.getElementById('kelasChevron');
        const scrollUpBtn   = document.getElementById('scrollUpBtn');
        const scrollDownBtn = document.getElementById('scrollDownBtn');

        if (!form || !select || !dd || !btn || !btnText || !menu || !search || !list || !empty || !chevron) return;

        let focusedIndex = -1;
        const visibleItems = () => Array.from(list.querySelectorAll('.kelas-item:not(.hidden)'));

        const updateScrollButtons = () => {
            const { scrollTop, scrollHeight, clientHeight } = list;
            if (!scrollUpBtn || !scrollDownBtn) return;

            if (scrollHeight > clientHeight + 5) {
                scrollUpBtn.style.opacity = scrollTop > 10 ? '1' : '0';
                scrollUpBtn.style.pointerEvents = scrollTop > 10 ? 'auto' : 'none';
                scrollDownBtn.style.opacity = scrollTop < (scrollHeight - clientHeight - 10) ? '1' : '0';
                scrollDownBtn.style.pointerEvents = scrollTop < (scrollHeight - clientHeight - 10) ? 'auto' : 'none';
            } else {
                scrollUpBtn.style.opacity = '0';
                scrollUpBtn.style.pointerEvents = 'none';
                scrollDownBtn.style.opacity = '0';
                scrollDownBtn.style.pointerEvents = 'none';
            }
        };

        list.addEventListener('scroll', updateScrollButtons);
        scrollUpBtn?.addEventListener('click', () => list.scrollBy({ top: -120, behavior: 'smooth' }));
        scrollDownBtn?.addEventListener('click', () => list.scrollBy({ top: 120, behavior: 'smooth' }));

        const filter = (q) => {
            const query = (q || '').toLowerCase().trim();
            let shown = 0;

            list.querySelectorAll('.kelas-item').forEach((item) => {
                const label = (item.getAttribute('data-label') || '').toLowerCase();
                const ok = label.includes(query);
                item.classList.toggle('hidden', !ok);
                if (ok) shown++;
            });

            empty.classList.toggle('hidden', shown !== 0);
            focusedIndex = -1;
            setTimeout(updateScrollButtons, 30);
        };

        const openMenu = () => {
            menu.classList.remove('hidden');
            chevron.style.transform = 'rotate(180deg)';
            search.value = '';
            filter('');
            setTimeout(() => {
                search.focus();
                updateScrollButtons();
            }, 0);
        };

        const closeMenu = () => {
            menu.classList.add('hidden');
            chevron.style.transform = 'rotate(0deg)';
            focusedIndex = -1;
        };

        const isOpen = () => !menu.classList.contains('hidden');

        btn.addEventListener('click', () => {
            isOpen() ? closeMenu() : openMenu();
        });

        search.addEventListener('input', (e) => filter(e.target.value));

        list.addEventListener('click', (e) => {
            const item = e.target.closest('.kelas-item');
            if (!item) return;

            const value = item.getAttribute('data-value') ?? '';
            select.value = value;
            btnText.textContent = value !== '' ? value : 'Semua Kelas';

            closeMenu();
            form.submit();
        });

        document.addEventListener('click', (e) => {
            if (isOpen() && !dd.contains(e.target)) closeMenu();
        });

        document.addEventListener('keydown', (e) => {
            if (!isOpen()) return;
            if (e.key === 'Escape') {
                e.preventDefault();
                closeMenu();
                btn.focus();
            }
        });

        search.addEventListener('keydown', (e) => {
            const items = visibleItems();
            if (items.length === 0) return;

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                focusedIndex = (focusedIndex + 1) % items.length;
                items[focusedIndex].focus();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                focusedIndex = focusedIndex <= 0 ? items.length - 1 : focusedIndex - 1;
                items[focusedIndex].focus();
            } else if (e.key === 'Enter' && focusedIndex >= 0) {
                e.preventDefault();
                items[focusedIndex].click();
            }
        });

        list.addEventListener('keydown', (e) => {
            const items = visibleItems();
            const currentIndex = items.indexOf(document.activeElement);

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                const next = (currentIndex + 1) % items.length;
                items[next]?.focus();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (currentIndex <= 0) {
                    search.focus();
                } else {
                    items[currentIndex - 1]?.focus();
                }
            } else if (e.key === 'Enter') {
                e.preventDefault();
                document.activeElement?.click();
            }
        });
    })();
</script>
@endsection