@extends('admin.layouts.app')

@section('title', 'Data Berita')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">

    <div class="mb-6">
        <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
            Manajemen Konten
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Data Berita</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola berita, kabar terbaru, dan berita unggulan di halaman utama.</p>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    <div class="mb-6 bg-[#F5B800]/15 border border-[#F5B800]/30 text-[#141414] px-4 py-3 rounded-2xl">
        <div class="flex items-center gap-2.5">
            <i class="bi bi-info-circle-fill text-[#D9A000]"></i>
            <span class="text-sm font-semibold">Berita yang ditampilkan di halaman utama: <span class="text-[#9A6F00]">{{ $featuredCount }}/3</span></span>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">

        <div class="px-5 sm:px-6 py-5 border-b border-[#ECEAE4] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <h2 class="text-lg sm:text-xl font-bold text-[#141414] flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                Berita Tersedia
            </h2>

            <div class="flex flex-col sm:flex-row sm:items-center gap-3 w-full md:w-auto">
                <form id="beritaSearchForm" method="GET" action="{{ route('admin.berita.index') }}" class="relative w-full sm:w-auto">
                    <input
                        type="text"
                        id="searchInput"
                        name="search"
                        placeholder="Cari judul berita..."
                        value="{{ request('search') }}"
                        autocomplete="off"
                        class="pl-10 pr-10 py-2.5 bg-[#F7F6F2]/60 border border-[#ECEAE4] rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/40 focus:border-[#F5B800] w-full sm:w-72 transition">

                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                    </svg>

                    <div id="searchLoading" class="hidden absolute right-3 top-2.5">
                        <svg class="animate-spin h-5 w-5 text-[#F5B800]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </form>

                <a href="{{ route('admin.hero.edit', 'berita') }}"
                    class="px-4 py-2.5 border border-[#ECEAE4] bg-white hover:bg-[#F7F6F2] text-[#141414] text-sm font-semibold rounded-xl transition-colors text-center w-full sm:w-auto">
                    Pengaturan Hero
                </a>

                <a href="{{ route('admin.berita.create') }}"
                    class="px-5 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors text-center w-full sm:w-auto shadow-sm">
                    + Tambah Data
                </a>
            </div>
        </div>

        {{-- Mobile hint --}}
        <div class="px-5 py-3 bg-[#F5B800]/10 border-b border-[#ECEAE4] sm:hidden">
            <div class="flex items-center gap-2 text-[#9A6F00]">
                <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
                </svg>
                <span class="text-xs font-semibold">Geser tabel ke samping untuk melihat semua kolom</span>
            </div>
        </div>

        <div class="overflow-x-auto" id="beritaTableWrapper" style="-webkit-overflow-scrolling: touch;">
            <table class="min-w-full divide-y divide-[#ECEAE4]">
                <thead>
                    <tr class="border-b border-[#ECEAE4]">
                        <th class="px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Judul</th>
                        <th class="px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3.5 text-center text-[11px] font-bold text-gray-400 uppercase tracking-wider">Ditampilkan</th>
                        <th class="px-6 py-3.5 text-right text-[11px] font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#ECEAE4]/70 bg-white" id="beritaTableBody">
                    @forelse($beritas as $berita)
                    <tr class="hover:bg-[#F7F6F2]/70 transition-colors">
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $loop->iteration + ($beritas->currentPage() - 1) * $beritas->perPage() }}
                        </td>

                        <td class="px-6 py-4 text-sm text-[#141414] font-semibold">
                            {{ \Illuminate\Support\Str::limit($berita->title, 70) }}
                        </td>

                        <td class="px-6 py-4 text-sm text-gray-600 tabular-nums">
                            {{ optional($berita->created_at)->format('d/m/Y') }}
                        </td>

                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('admin.berita.toggleFeatured', $berita) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold border transition-colors {{ $berita->featured ? 'bg-[#F5B800]/15 border-[#F5B800]/30 text-[#9A6F00] hover:bg-[#F5B800]/25' : 'bg-[#F7F6F2] border-[#ECEAE4] text-gray-500 hover:bg-gray-200' }}">
                                    @if($berita->featured)
                                        <i class="bi bi-star-fill text-[11px]"></i>
                                        Ya
                                    @else
                                        <i class="bi bi-x-lg text-[10px]"></i>
                                        Tidak
                                    @endif
                                </button>
                            </form>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center justify-end gap-2">

                                <a href="{{ route('berita.show', $berita->slug) }}"
                                    target="_blank"
                                    class="w-9 h-9 flex items-center justify-center bg-[#F5B800]/20 hover:bg-[#F5B800] text-[#9A6F00] hover:text-[#141414] rounded-xl transition-colors"
                                    title="Lihat">
                                    <i class="bi bi-eye text-base"></i>
                                </a>

                                <a href="{{ route('admin.berita.edit', $berita) }}"
                                    class="w-9 h-9 flex items-center justify-center bg-emerald-100 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl transition-colors"
                                    title="Edit">
                                    <i class="bi bi-pencil-square text-base"></i>
                                </a>

                                <button type="button"
                                    class="w-9 h-9 flex items-center justify-center bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white rounded-xl transition-colors btn-open-delete-berita-modal"
                                    title="Hapus"
                                    data-action="{{ route('admin.berita.destroy', $berita) }}"
                                    data-title="{{ $berita->title }}">
                                    <i class="bi bi-trash text-base"></i>
                                </button>

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-[#F7F6F2] flex items-center justify-center text-gray-300">
                                <i class="bi bi-newspaper text-2xl"></i>
                            </div>
                            <p class="text-sm font-semibold text-gray-500">Belum ada data berita.</p>
                            <p class="text-xs text-gray-400 mt-1">Klik <strong>"+ Tambah Data"</strong> untuk membuat berita baru.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div id="paginationContainer">
            @if($beritas->hasPages())
            <div class="px-6 py-4 border-t border-[#ECEAE4] flex justify-end">
                <div class="flex items-center gap-1.5">

                    @if($beritas->onFirstPage())
                    <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">‹</span>
                    @else
                    <a href="{{ $beritas->previousPageUrl() }}"
                        class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">‹</a>
                    @endif

                    @php
                    $current = $beritas->currentPage();
                    $last = $beritas->lastPage();
                    $range = 2;
                    $start = max(1, $current - $range);
                    $end = min($last, $current + $range);
                    @endphp

                    @if($start > 1)
                    <a href="{{ $beritas->url(1) }}"
                        class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">1</a>
                    @if($start > 2)
                    <span class="px-2 text-gray-400">...</span>
                    @endif
                    @endif

                    @for($page = $start; $page <= $end; $page++)
                        @if($page==$current)
                        <span class="w-9 h-9 flex items-center justify-center bg-[#141414] text-[#F5B800] rounded-full font-bold text-sm shadow-sm">{{ $page }}</span>
                        @else
                        <a href="{{ $beritas->url($page) }}"
                            class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $page }}</a>
                        @endif
                    @endfor

                    @if($end < $last)
                        @if($end < $last - 1)
                        <span class="px-2 text-gray-400">...</span>
                        @endif
                        <a href="{{ $beritas->url($last) }}"
                            class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $last }}</a>
                    @endif

                    @if($beritas->hasMorePages())
                    <a href="{{ $beritas->nextPageUrl() }}"
                        class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">›</a>
                    @else
                    <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">›</span>
                    @endif

                </div>
            </div>
            @endif
        </div>

    </div>
</div>

{{-- Modal Delete Berita --}}
<div id="deleteBeritaModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-delete-berita-modal></div>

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
                data-close-delete-berita-modal>
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-6">
            <p class="text-sm text-gray-700 leading-relaxed">
                Kamu yakin mau hapus berita:
                <span class="font-bold text-[#141414]" id="deleteBeritaTitle">-</span>?
            </p>
            <p class="text-xs text-gray-500 mt-2">
                Aksi ini <span class="font-semibold text-rose-600">tidak bisa dibatalkan</span>.
            </p>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-white border border-[#ECEAE4] hover:bg-gray-50 text-gray-700 transition-colors"
                data-close-delete-berita-modal>
                Batal
            </button>

            <form id="deleteBeritaForm" action="#" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white transition-colors">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    #beritaTableWrapper {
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
        #beritaTableWrapper table {
            min-width: 760px !important;
        }
    }
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('beritaSearchForm');
        const searchInput = document.getElementById('searchInput');
        const searchLoading = document.getElementById('searchLoading');
        const tableBody = document.getElementById('beritaTableBody');
        const paginationContainer = document.getElementById('paginationContainer');
        const tableWrapper = document.getElementById('beritaTableWrapper');

        if (!form || !searchInput || !tableBody || !paginationContainer) return;

        function setLoading(isLoading) {
            if (!searchLoading) return;
            searchLoading.classList.toggle('hidden', !isLoading);
        }

        async function fetchAndSwap(url) {
            try {
                setLoading(true);
                const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
                if (!response.ok) throw new Error('Network response was not ok');
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTableBody = doc.getElementById('beritaTableBody');
                if (newTableBody) tableBody.innerHTML = newTableBody.innerHTML;
                const newPagination = doc.getElementById('paginationContainer');
                if (newPagination) paginationContainer.innerHTML = newPagination.innerHTML;
            } catch (e) {
                console.error('AJAX error:', e);
            } finally {
                setLoading(false);
            }
        }

        function buildAjaxUrl(baseHref) {
            const url = new URL(baseHref || window.location.href);
            const q = (searchInput.value || '').trim();
            if (q) url.searchParams.set('search', q);
            else url.searchParams.delete('search');
            url.searchParams.set('ajax', '1');
            return url.toString();
        }

        function pushCleanUrl(href) {
            const cleanUrl = new URL(href || window.location.href);
            const q = (searchInput.value || '').trim();
            if (q) cleanUrl.searchParams.set('search', q);
            else cleanUrl.searchParams.delete('search');
            cleanUrl.searchParams.delete('ajax');
            window.history.pushState({}, '', cleanUrl.toString());
        }

        searchInput.addEventListener('keydown', async (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                await fetchAndSwap(buildAjaxUrl(window.location.href));
                pushCleanUrl(window.location.href);
            }
            if (e.key === 'Escape') {
                e.preventDefault();
                searchInput.value = '';
                await fetchAndSwap(buildAjaxUrl(window.location.href));
                const cleanUrl = new URL(window.location.href);
                cleanUrl.searchParams.delete('search');
                cleanUrl.searchParams.delete('ajax');
                window.history.pushState({}, '', cleanUrl.toString());
            }
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            await fetchAndSwap(buildAjaxUrl(window.location.href));
            pushCleanUrl(window.location.href);
        });

        document.addEventListener('click', async (e) => {
            const link = e.target.closest('#paginationContainer a');
            if (!link) return;
            e.preventDefault();
            await fetchAndSwap(buildAjaxUrl(link.href));
            pushCleanUrl(link.href);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        if (tableWrapper) {
            let startX = 0, startY = 0, isHorizontal = null;
            tableWrapper.addEventListener('touchstart', (e) => {
                const t = e.touches[0];
                startX = t.clientX;
                startY = t.clientY;
                isHorizontal = null;
            }, { passive: true });
            tableWrapper.addEventListener('touchmove', (e) => {
                if (e.touches.length !== 1) return;
                const t = e.touches[0];
                const dx = Math.abs(t.clientX - startX);
                const dy = Math.abs(t.clientY - startY);
                if (isHorizontal === null) isHorizontal = dx > dy && dx > 6;
                if (isHorizontal) e.preventDefault();
            }, { passive: false });
        }
    });

    (() => {
        const modal = document.getElementById('deleteBeritaModal');
        const form = document.getElementById('deleteBeritaForm');
        const titleEl = document.getElementById('deleteBeritaTitle');
        if (!modal || !form || !titleEl) return;

        const openModal = ({ action, title }) => {
            form.setAttribute('action', action || '#');
            titleEl.textContent = title || '-';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        };

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            form.setAttribute('action', '#');
            titleEl.textContent = '-';
            document.body.style.overflow = '';
        };

        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-open-delete-berita-modal');
            if (!btn) return;
            openModal({ action: btn.getAttribute('data-action'), title: btn.getAttribute('data-title') });
        });

        modal.addEventListener('click', (e) => {
            if (e.target.closest('[data-close-delete-berita-modal]')) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                e.preventDefault();
                closeModal();
            }
        });
    })();
</script>
@endpush
@endsection