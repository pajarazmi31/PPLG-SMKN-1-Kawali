@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://', '//']) ? $v : Storage::url($v);
    };

    $heroBg = (isset($heroSetting) && $heroSetting->hero_background)
        ? Storage::url($heroSetting->hero_background)
        : asset('image/heroimage.png');

    $heroJudul = $heroSetting->hero_judul ?? 'Berita & Kabar Terbaru';
    $heroSubjudul = $heroSetting->hero_subjudul ?? 'Ikuti perkembangan terkini, prestasi siswa, dan berbagai kegiatan seru di Jurusan PPLG.';
@endphp

@extends('layouts.app')

@section('title', 'Berita - PPLG')

@section('content')

{{-- HERO SECTION (Menyatu dengan Navbar Transparan di app.blade.php) --}}
<section id="hero-section" data-hero="true" class="hero-berita relative rounded-3xl overflow-hidden mb-12 shadow-2xl">
    <img src="{{ $heroBg }}"
         alt="Berita PPLG"
         class="absolute inset-0 w-full h-full object-cover object-center hero-kenburns">
    <div class="hero-blue-overlay absolute inset-0"></div>

    <div class="relative z-10 flex flex-col justify-end h-full px-6 md:px-14 pt-32 md:pt-40 pb-10 md:pb-12">
        <div class="w-full max-w-3xl mx-auto text-center text-white hero-slide-up">

            <h1 class="text-3xl sm:text-5xl md:text-[54px] font-bold leading-[1.1] tracking-[-0.03em] mb-4 hero-title-shadow">
                Berita & Kabar Terbaru
            </h1>

            <p class="text-sm md:text-base text-white/90 leading-relaxed m-0">
                Ikuti perkembangan terkini, prestasi siswa, dan berbagai kegiatan seru di Jurusan PPLG.
            </p>
        </div>
    </div>
</section>

{{-- SEARCH BAR, FILTER RENTANG TANGGAL & LABEL --}}
<section class="mb-10 scroll-animate">
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-800 shrink-0">
            <span class="w-1.5 h-1.5 rounded-full bg-gray-900"></span>
            @if(request('q'))
                Hasil Pencarian: "{{ request('q') }}"
            @else
                Semua Berita
            @endif
        </span>

        <div class="flex flex-col lg:flex-row items-stretch lg:items-center gap-3 w-full xl:w-auto">
            {{-- Filter Rentang Tanggal (Mulai - Selesai) --}}
            <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 bg-white border border-gray-200 rounded-2xl sm:rounded-full px-3 py-1.5 shadow-sm transition-all duration-300 focus-within:border-[#075EA8] focus-within:shadow-md">
                <div class="flex items-center gap-1.5 flex-1 sm:flex-initial">
                    <label for="berita-start-date" class="text-[11px] font-semibold text-gray-500 whitespace-nowrap pl-1">
                        Dari
                    </label>
                    <input
                        type="date"
                        id="berita-start-date"
                        aria-label="Tanggal mulai"
                        class="border-0 bg-transparent text-xs sm:text-sm text-gray-700 focus:outline-none focus:ring-0 cursor-pointer w-full sm:w-auto"
                    />
                </div>

                <span class="hidden sm:inline-block text-gray-300 text-xs">—</span>

                <div class="flex items-center gap-1.5 flex-1 sm:flex-initial">
                    <label for="berita-end-date" class="text-[11px] font-semibold text-gray-500 whitespace-nowrap pl-1 sm:pl-0">
                        Sampai
                    </label>
                    <input
                        type="date"
                        id="berita-end-date"
                        aria-label="Tanggal selesai"
                        class="border-0 bg-transparent text-xs sm:text-sm text-gray-700 focus:outline-none focus:ring-0 cursor-pointer w-full sm:w-auto"
                    />
                </div>

                <button
                    type="button"
                    id="berita-reset-date"
                    title="Reset tanggal"
                    class="hidden shrink-0 px-3 py-1 rounded-full bg-gray-100 hover:bg-[#E6FF66] text-gray-600 hover:text-gray-900 text-[11px] font-bold transition-colors border-0 cursor-pointer"
                >
                    Reset
                </button>
            </div>

            {{-- Search Bar --}}
            <form method="GET" action="{{ route('berita.index') }}" class="w-full lg:w-[300px]">
                <div class="flex items-center bg-white border border-gray-200 rounded-full px-2 py-1.5 shadow-sm gap-2 transition-all duration-300 focus-within:border-[#075EA8] focus-within:shadow-md">
                    <button
                        type="submit"
                        class="flex-shrink-0 w-9 h-9 rounded-full bg-gray-900 hover:bg-[#E6FF66] text-white hover:text-gray-900 flex items-center justify-center transition-all duration-300 border-0 cursor-pointer"
                        aria-label="Cari"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
                        </svg>
                    </button>

                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Cari berita atau kegiatan..."
                        class="w-full border-0 bg-transparent text-sm text-gray-700 placeholder-gray-400 pr-3 focus:outline-none focus:ring-0"
                        autocomplete="off"
                        inputmode="search"
                    />
                </div>
            </form>
        </div>
    </div>
</section>

{{-- DAFTAR CARD BERITA --}}
<section class="mb-16 scroll-animate">
    @if ($posts->isEmpty())
        <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm">
            <p class="text-sm text-gray-500 m-0">
                @if(request('q'))
                    Tidak ada berita yang cocok dengan pencarian "{{ request('q') }}".
                @else
                    Belum ada berita yang tersedia.
                @endif
            </p>
            @if(request('q'))
                <a href="{{ route('berita.index') }}"
                   class="inline-flex items-center gap-2 mt-5 bg-gray-900 hover:bg-[#E6FF66] text-white hover:text-gray-900 text-xs font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-all duration-300 no-underline">
                    Reset Pencarian
                </a>
            @endif
        </div>
    @else
        <div id="berita-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($posts as $post)
                @php
                    $thumb = $post->thumbnail ?? $post->photo_landscape ?? $post->photo_square ?? null;
                    $thumbUrl = $imgUrl($thumb);

                    $ringkasan = !empty($post->description)
                        ? strip_tags($post->description)
                        : strip_tags($post->content);
                @endphp

                <a href="{{ route('berita.show', $post->slug) }}"
                   data-date="{{ $post->created_at->format('Y-m-d') }}"
                   class="berita-card group relative rounded-3xl overflow-hidden flex flex-col justify-between aspect-[3/4] min-h-[380px] bg-[#0B0F17] text-white shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 no-underline">

                    {{-- Background Foto Berita --}}
                    @if($thumbUrl)
                        <img src="{{ $thumbUrl }}"
                             alt="{{ $post->title }}"
                             class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
                    @endif

                    {{-- Gradient Overlay Gelap di Bawah --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-black/10"></div>

                    {{-- Baris Atas: Badge Pill Tanggal --}}
                    <div class="relative z-10 p-4 flex items-start">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium bg-black/50 text-white backdrop-blur-sm border border-white/15">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#E6FF66]"></span>
                            {{ $post->created_at->locale('id')->translatedFormat('d M Y') }}
                        </span>
                    </div>

                    {{-- Baris Bawah: Judul, Ringkasan & Link Aksi --}}
                    <div class="relative z-10 mt-auto p-5 pt-0 flex flex-col">
                        <h3 class="text-base sm:text-lg font-bold tracking-tight leading-snug text-white line-clamp-2 mb-2">
                            {{ $post->title }}
                        </h3>

                        <p class="text-xs leading-relaxed text-white/80 line-clamp-2 mb-4 m-0">
                            {{ Str::limit($ringkasan, 100) }}
                        </p>

                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#E6FF66] group-hover:text-[#d8f542] transition-colors">
                            <span>Lihat Detail Berita</span>
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-1"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Pesan kosong saat filter tanggal tidak menemukan hasil --}}
        <div id="berita-empty-filter" class="hidden bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm mt-6">
            <p class="text-sm text-gray-500 m-0">
                Tidak ada berita pada rentang tanggal yang dipilih.
            </p>
        </div>

        {{-- PAGINATION --}}
        @if ($posts->hasPages())
            @php
                $current = $posts->currentPage();
                $last    = $posts->lastPage();
                $range   = 1;
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="flex justify-center items-center mt-12 gap-2 flex-wrap">
                {{-- Previous --}}
                @if ($posts->onFirstPage())
                    <span class="pagination-btn pagination-disabled">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </span>
                @else
                    <a href="{{ $posts->previousPageUrl() }}" class="pagination-btn pagination-number">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                @endif

                {{-- First Page --}}
                @if ($start > 1)
                    <a href="{{ $posts->url(1) }}" class="pagination-btn pagination-number">1</a>
                    @if ($start > 2)
                        @php $middlePageLeft = floor(($start + 1) / 2); @endphp
                        <a href="{{ $posts->url($middlePageLeft) }}" class="pagination-btn pagination-dots">...</a>
                    @endif
                @endif

                {{-- Numbers --}}
                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="pagination-btn pagination-active">{{ $page }}</span>
                    @else
                        <a href="{{ $posts->url($page) }}" class="pagination-btn pagination-number">{{ $page }}</a>
                    @endif
                @endfor

                {{-- Last Page --}}
                @if ($end < $last)
                    @if ($end < $last - 1)
                        @php $middlePageRight = ceil(($end + $last) / 2); @endphp
                        <a href="{{ $posts->url($middlePageRight) }}" class="pagination-btn pagination-dots">...</a>
                    @endif
                    <a href="{{ $posts->url($last) }}" class="pagination-btn pagination-number">{{ $last }}</a>
                @endif

                {{-- Next --}}
                @if ($posts->hasMorePages())
                    <a href="{{ $posts->nextPageUrl() }}" class="pagination-btn pagination-number">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @else
                    <span class="pagination-btn pagination-disabled">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </span>
                @endif
            </div>
        @endif
    @endif
</section>

<style>
    @keyframes kenBurns {
        from { transform: scale(1); }
        to { transform: scale(1.08); }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-berita {
        min-height: 360px;
    }
    .hero-kenburns {
        animation: kenBurns 22s ease-in-out infinite alternate;
    }
    .hero-slide-up {
        animation: slideUp 0.8s ease-out;
    }
    .hero-title-shadow {
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.2);
    }
    .hero-blue-overlay {
        background: linear-gradient(
            105deg,
            rgba(7, 94, 168, 0.92) 0%,
            rgba(14, 116, 194, 0.72) 45%,
            rgba(14, 116, 194, 0.25) 100%
        );
    }

    .scroll-animate {
        opacity: 0;
        transform: translateY(40px);
        transition: 0.6s ease;
    }
    .scroll-animate.visible {
        opacity: 1;
        transform: translateY(0);
    }

    .pagination-btn {
        width: 2.5rem;
        height: 2.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
        transition: all 0.25s ease;
        text-decoration: none;
    }
    .pagination-number {
        background: #ffffff;
        color: #111827;
        border: 1px solid #e5e7eb;
    }
    .pagination-number:hover {
        background: #E6FF66;
        border-color: #E6FF66;
        color: #111827;
        transform: translateY(-2px);
    }
    .pagination-active {
        background: #0B0F17;
        color: #E6FF66;
        box-shadow: 0 4px 14px rgba(11, 15, 23, 0.2);
    }
    .pagination-dots {
        color: #6b7280;
    }
    .pagination-dots:hover {
        color: #111827;
    }
    .pagination-disabled {
        background: #f3f4f6;
        color: #9ca3af;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .hero-berita {
            min-height: 300px;
            border-radius: 16px;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Scroll Animate
        const els = document.querySelectorAll('.scroll-animate');
        const onScroll = () => {
            els.forEach(el => {
                if (el.getBoundingClientRect().top <= window.innerHeight * 0.85) {
                    el.classList.add('visible');
                }
            });
        };
        window.addEventListener('scroll', onScroll);
        onScroll();

        // Filter Berdasarkan Tanggal Mulai & Selesai
        const startInput = document.getElementById('berita-start-date');
        const endInput = document.getElementById('berita-end-date');
        const resetBtn = document.getElementById('berita-reset-date');
        const grid = document.getElementById('berita-grid');
        const emptyMsg = document.getElementById('berita-empty-filter');

        if (!startInput || !endInput || !grid) return;

        const cards = Array.from(grid.querySelectorAll('.berita-card'));

        function applyDateFilter() {
            const startDate = startInput.value; // format YYYY-MM-DD
            const endDate = endInput.value;     // format YYYY-MM-DD

            // Sinkronkan batas min/max agar tanggal selesai tidak lebih kecil dari tanggal mulai
            endInput.min = startDate || '';
            startInput.max = endDate || '';

            // Tampilkan tombol Reset jika salah satu input terisi
            if (resetBtn) {
                resetBtn.classList.toggle('hidden', !startDate && !endDate);
            }

            let visibleCount = 0;

            cards.forEach(card => {
                const cardDate = card.dataset.date; // format YYYY-MM-DD
                let show = true;

                if (startDate && cardDate < startDate) {
                    show = false;
                }
                if (endDate && cardDate > endDate) {
                    show = false;
                }

                card.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });

            if (emptyMsg) {
                emptyMsg.classList.toggle('hidden', visibleCount > 0);
            }
        }

        startInput.addEventListener('change', applyDateFilter);
        endInput.addEventListener('change', applyDateFilter);

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                startInput.value = '';
                endInput.value = '';
                applyDateFilter();
            });
        }
    });
</script>
@endsection