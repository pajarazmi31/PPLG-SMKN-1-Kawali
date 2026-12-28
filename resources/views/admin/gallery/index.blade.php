@extends('admin.layouts.app')

@section('title', 'Data Galeri')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header --}}
    <div class="mb-6">
        <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
            Manajemen Konten
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Data Galeri {{ ucfirst($category) }}</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola dokumentasi foto kegiatan dan prestasi siswa Jurusan PPLG.</p>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
        {{ session('success') }}
    </div>
    @endif

    {{-- Header Card --}}
    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden mb-8">

        {{-- Top Section --}}
        <div class="px-5 sm:px-6 py-5 space-y-4">

            {{-- Baris 1: Judul & Tombol Aksi Utama --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <h2 class="text-lg sm:text-xl font-bold text-[#141414] flex items-center gap-2.5 m-0">
                    <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                    Galeri Tersedia
                </h2>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                    <a href="{{ route('admin.hero.edit', 'gallery') }}"
                        class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#ECEAE4] bg-white text-sm font-semibold text-[#141414] hover:bg-[#F7F6F2] transition-colors whitespace-nowrap">
                        Pengaturan Hero
                    </a>

                    <a href="{{ route('admin.gallery.create') }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors whitespace-nowrap shadow-sm">
                        + Tambah Data
                    </a>
                </div>
            </div>

            {{-- Baris 2: Tab Kategori & Search Bar --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 pt-4 border-t border-[#ECEAE4]">

                {{-- Tabs Kategori --}}
                <div class="flex items-center gap-2 w-full md:w-auto">
                    <a href="{{ route('admin.gallery.index', ['category' => 'kegiatan', 'search' => request('search')]) }}"
                        class="flex-1 md:flex-initial px-5 py-2 rounded-xl text-sm font-bold transition-colors text-center whitespace-nowrap
                        {{ $category == 'kegiatan' ? 'bg-[#141414] text-[#F5B800] shadow-sm' : 'bg-[#F7F6F2] hover:bg-[#F5B800]/20 text-gray-600 hover:text-[#141414]' }}">
                        Kegiatan
                    </a>

                    <a href="{{ route('admin.gallery.index', ['category' => 'prestasi', 'search' => request('search')]) }}"
                        class="flex-1 md:flex-initial px-5 py-2 rounded-xl text-sm font-bold transition-colors text-center whitespace-nowrap
                        {{ $category == 'prestasi' ? 'bg-[#141414] text-[#F5B800] shadow-sm' : 'bg-[#F7F6F2] hover:bg-[#F5B800]/20 text-gray-600 hover:text-[#141414]' }}">
                        Prestasi
                    </a>
                </div>

                {{-- Search Bar --}}
                <form method="GET" action="{{ route('admin.gallery.index') }}"
                    class="relative w-full md:w-72" id="gallerySearchForm">
                    <input type="hidden" name="category" value="{{ $category }}">

                    <input
                        type="text"
                        id="gallerySearchInput"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari {{ ucfirst($category) }}..."
                        autocomplete="off"
                        class="pl-10 pr-10 py-2.5 bg-[#F7F6F2]/60 border border-[#ECEAE4] rounded-xl text-sm text-[#141414]
                               focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/40 focus:border-[#F5B800] w-full transition">

                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                    </svg>

                    {{-- Clear (X) --}}
                    <button type="button" id="galleryClearBtn"
                        class="hidden absolute right-3 top-2.5 text-gray-400 hover:text-[#141414] transition"
                        aria-label="Clear search">
                        <i class="bi bi-x-lg text-sm"></i>
                    </button>
                </form>
            </div>
        </div>

        {{-- Info bar kecil kalau lagi search --}}
        @if(request('search'))
        <div class="px-5 sm:px-6 py-3 bg-[#F5B800]/15 border-t border-[#F5B800]/30">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 text-[#141414]">
                    <i class="bi bi-search text-[#D9A000] text-sm"></i>
                    <span class="text-sm font-medium">
                        Hasil pencarian: <span class="font-bold">"{{ request('search') }}"</span>
                    </span>
                </div>

                <a href="{{ route('admin.gallery.index', ['category' => $category]) }}"
                    class="text-xs font-bold uppercase tracking-wider text-[#9A6F00] hover:text-[#141414] transition">
                    Reset
                </a>
            </div>
        </div>
        @endif
    </div>

    {{-- Gallery Grid --}}
    @if($galleries->isEmpty())
    <div class="bg-white rounded-3xl border border-[#ECEAE4] p-12 text-center shadow-sm">
        <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#F7F6F2] flex items-center justify-center text-gray-300">
            <i class="bi bi-images text-3xl"></i>
        </div>
        <p class="text-gray-600 text-base font-bold">Belum ada data galeri {{ $category }}</p>
        <p class="text-gray-400 text-xs mt-1">Klik "+ Tambah Data" untuk menambahkan foto baru.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($galleries as $gallery)
        @php
            $imgValue = $gallery->image ?? null;
            $img = null;

            if (!empty($imgValue)) {
                $img = \Illuminate\Support\Str::startsWith($imgValue, ['http://', 'https://'])
                    ? $imgValue
                    : \Illuminate\Support\Facades\Storage::url($imgValue);
            }

            $hasImg = !empty($img);
            $fallbackText = mb_substr((string) ($gallery->title ?? 'G'), 0, 1);
        @endphp

        <div class="group bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden hover:shadow-md hover:border-[#F5B800] hover:-translate-y-0.5 transition-all duration-200 flex flex-col">
            <div class="aspect-video relative bg-[#141414] overflow-hidden">
                @if($hasImg)
                <img src="{{ $img }}"
                    alt="{{ $gallery->title }}"
                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    loading="lazy"
                    onerror="this.onerror=null; this.closest('.aspect-video').innerHTML=
                                   `<div class='w-full h-full flex items-center justify-center bg-[#141414] text-[#F5B800]'>
                                        <span class='text-5xl font-bold'>{{ $fallbackText }}</span>
                                    </div>`;">
                @else
                <div class="w-full h-full flex items-center justify-center bg-[#141414] text-[#F5B800]">
                    <span class="text-5xl font-bold">{{ $fallbackText }}</span>
                </div>
                @endif
            </div>

            <div class="p-5 flex flex-col flex-1 justify-between">
                <h3 class="font-bold text-[#141414] text-base mb-4 line-clamp-2">
                    {{ $gallery->title }}
                </h3>

                <div class="flex items-center gap-2 pt-3 border-t border-[#ECEAE4]">
                    <a href="{{ route('admin.gallery.edit', $gallery->id) }}"
                        class="flex-1 flex items-center justify-center gap-2 px-4 py-2 bg-emerald-100 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl text-xs font-bold transition-colors"
                        title="Edit">
                        <i class="bi bi-pencil-square text-sm"></i>
                        <span>Edit</span>
                    </a>

                    <button type="button"
                        class="flex items-center justify-center gap-2 px-4 py-2 bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white rounded-xl text-xs font-bold transition-colors btn-open-delete-gallery-modal"
                        title="Hapus"
                        data-action="{{ route('admin.gallery.destroy', $gallery->id) }}"
                        data-title="{{ $gallery->title }}">
                        <i class="bi bi-trash text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    @if($galleries->hasPages())
    @php
        $current = $galleries->currentPage();
        $last = $galleries->lastPage();
        $range = 1;
        $start = max(1, $current - $range);
        $end = min($last, $current + $range);
    @endphp

    <div class="flex justify-end items-center mt-10 gap-1.5">
        @if ($galleries->onFirstPage())
        <span class="w-10 h-10 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">‹</span>
        @else
        <a href="{{ $galleries->appends(request()->except('page'))->previousPageUrl() }}"
            class="w-10 h-10 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">‹</a>
        @endif

        @if ($start > 1)
        <a href="{{ $galleries->appends(request()->except('page'))->url(1) }}"
            class="w-10 h-10 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">1</a>
        @if ($start > 2)
        <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
        @endif
        @endif

        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $current)
            <span class="w-10 h-10 flex items-center justify-center bg-[#141414] text-[#F5B800] rounded-full font-bold text-sm shadow-sm">{{ $page }}</span>
            @else
            <a href="{{ $galleries->appends(request()->except('page'))->url($page) }}"
                class="w-10 h-10 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $page }}</a>
            @endif
        @endfor

        @if ($end < $last)
            @if ($end < $last - 1)
            <span class="w-10 h-10 flex items-center justify-center text-gray-400">...</span>
            @endif
            <a href="{{ $galleries->appends(request()->except('page'))->url($last) }}"
                class="w-10 h-10 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $last }}</a>
        @endif

        @if ($galleries->hasMorePages())
        <a href="{{ $galleries->appends(request()->except('page'))->nextPageUrl() }}"
            class="w-10 h-10 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">›</a>
        @else
        <span class="w-10 h-10 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">›</span>
        @endif
    </div>
    @endif
    @endif

</div>

{{-- Modal Delete Galeri --}}
<div id="deleteGalleryModal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-delete-gallery-modal></div>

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
                data-close-delete-gallery-modal>
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-6">
            <p class="text-sm text-gray-700 leading-relaxed">
                Kamu yakin mau hapus galeri:
                <span class="font-bold text-[#141414]" id="deleteGalleryTitle">-</span>?
            </p>
            <p class="text-xs text-gray-500 mt-2">
                Aksi ini <span class="font-semibold text-rose-600">tidak bisa dibatalkan</span>.
            </p>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-white border border-[#ECEAE4] hover:bg-gray-50 text-gray-700 transition-colors"
                data-close-delete-gallery-modal>
                Batal
            </button>

            <form id="deleteGalleryForm" action="#" method="POST" class="w-full sm:w-auto">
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('gallerySearchInput');
        const form = document.getElementById('gallerySearchForm');
        const clear = document.getElementById('galleryClearBtn');

        if (!input || !form) return;

        const toggleClear = () => {
            if (!clear) return;
            clear.classList.toggle('hidden', !(input.value || '').trim());
        };

        toggleClear();
        input.addEventListener('input', toggleClear);

        clear?.addEventListener('click', () => {
            input.value = '';
            toggleClear();
            const url = new URL(form.action, window.location.origin);
            const category = form.querySelector('input[name="category"]')?.value;
            if (category) url.searchParams.set('category', category);
            window.location.href = url.toString();
        });

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                form.submit();
            }
            if (e.key === 'Escape') {
                e.preventDefault();
                input.value = '';
                toggleClear();
                const url = new URL(form.action, window.location.origin);
                const category = form.querySelector('input[name="category"]')?.value;
                if (category) url.searchParams.set('category', category);
                window.location.href = url.toString();
            }
        });
    });

    (() => {
        const modal = document.getElementById('deleteGalleryModal');
        const form = document.getElementById('deleteGalleryForm');
        const titleEl = document.getElementById('deleteGalleryTitle');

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
            const btn = e.target.closest('.btn-open-delete-gallery-modal');
            if (!btn) return;
            openModal({ action: btn.getAttribute('data-action'), title: btn.getAttribute('data-title') });
        });

        modal.addEventListener('click', (e) => {
            if (e.target.closest('[data-close-delete-gallery-modal]')) closeModal();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                e.preventDefault();
                closeModal();
            }
        });
    })();
</script>
@endsection