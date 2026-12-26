@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

$heroBg = (isset($heroSetting) && $heroSetting->hero_background)
? Storage::url($heroSetting->hero_background)
: asset('image/heroimage.png');

$heroJudul = $heroSetting->hero_judul ?? 'Galeri Jurusan PPLG';
$heroSubjudul = $heroSetting->hero_subjudul ?? 'Jelajahi momen seru, dokumentasi kegiatan, dan berbagai prestasi membanggakan dari siswa-siswi PPLG.';

$currentCategory = $category ?? 'semua';

// Siapkan array data untuk carousel & lightbox (mendukung paginator maupun collection)
$rawItems = method_exists($galleries, 'items') ? $galleries->items() : $galleries->all();
$galleryData = collect($rawItems)->map(function ($item) {
$imgUrl = ($item->image && Str::startsWith($item->image, ['http://', 'https://', '//']))
? $item->image
: ($item->image ? Storage::url($item->image) : '');

return [
'id' => $item->id,
'title' => $item->title,
'category' => strtolower($item->category ?? 'kegiatan'),
'description' => $item->description ?? '',
'image' => $imgUrl,
'created_at' => $item->created_at
? \Carbon\Carbon::parse($item->created_at)->locale('id')->translatedFormat('d F Y')
: '',
];
})->values();
@endphp

@extends('layouts.app')

@section('title', 'Galeri - Jurusan PPLG')

@section('content')

{{-- HERO SECTION (Menyatu dengan Navbar Transparan di app.blade.php) --}}
<section id="hero-section" data-hero="true" class="hero-gallery relative rounded-3xl overflow-hidden mb-14 shadow-2xl">
    <img src="{{ $heroBg }}"
        alt="Galeri Jurusan PPLG"
        class="absolute inset-0 w-full h-full object-cover object-center hero-kenburns">
    <div class="hero-blue-overlay absolute inset-0"></div>

    <div class="relative z-10 flex flex-col justify-end h-full px-6 md:px-14 pt-32 md:pt-40 pb-10 md:pb-12">
        <div class="w-full max-w-3xl mx-auto text-center text-white hero-slide-up">
            <h1 class="text-3xl sm:text-5xl md:text-[54px] font-bold leading-[1.1] tracking-[-0.03em] mb-4 hero-title-shadow">
                {{ $heroJudul }}
            </h1>
            <p class="text-sm md:text-base text-white/90 leading-relaxed m-0">
                {{ $heroSubjudul }}
            </p>
        </div>
    </div>
</section>

{{-- HEADER & 3 TAB KATEGORI (SEMUA, KEGIATAN, PRESTASI) --}}
<section class="mb-20 scroll-animate">
    <div class="text-center max-w-2xl mx-auto mb-8">
        <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-900 mb-3">
            <span class="w-2 h-2 rounded-full bg-[#075EA8]"></span>
            Dokumentasi &amp; Karya
        </span>
        <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-[-0.03em] text-gray-900 mb-3">
            Momen Terbaik <span class="text-[#075EA8]">PPLG</span>
        </h2>
        <p class="text-sm text-gray-500 m-0">
            Pilih kategori di bawah atau geser ke samping untuk melihat dokumentasi kegiatan dan prestasi siswa.
        </p>

        {{-- 3 Tab Pill Kategori --}}
        <div class="inline-flex items-center gap-1.5 bg-white p-1.5 rounded-full border border-gray-200 shadow-sm mt-6 flex-wrap justify-center">
            <a href="{{ route('gallery', ['category' => 'semua']) }}"
                class="px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all duration-300 no-underline
               {{ $currentCategory === 'semua'
                    ? 'bg-[#0B0F17] text-[#E6FF66] shadow-sm'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                Semua
            </a>
            <a href="{{ route('gallery', ['category' => 'kegiatan']) }}"
                class="px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all duration-300 no-underline
               {{ $currentCategory === 'kegiatan'
                    ? 'bg-[#0B0F17] text-[#E6FF66] shadow-sm'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                Kegiatan
            </a>
            <a href="{{ route('gallery', ['category' => 'prestasi']) }}"
                class="px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all duration-300 no-underline
               {{ $currentCategory === 'prestasi'
                    ? 'bg-[#0B0F17] text-[#E6FF66] shadow-sm'
                    : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' }}">
                Prestasi
            </a>
        </div>
    </div>

    {{-- COVERFLOW / STACKED CAROUSEL SEPERTI REFERENSI --}}
    @if($galleryData->isEmpty())
    <div class="bg-white rounded-3xl p-12 text-center border border-gray-100 shadow-sm max-w-2xl mx-auto">
        <div class="w-16 h-16 rounded-2xl bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <p class="text-gray-500 text-sm md:text-base m-0">
            Belum ada foto di kategori <span class="font-semibold text-gray-700">{{ ucfirst($currentCategory) }}</span>.
        </p>
    </div>
    @else
    <div class="relative max-w-6xl mx-auto px-2 sm:px-10">
        {{-- Tombol Panah Kiri --}}
        <button type="button"
            id="cf-prev"
            aria-label="Sebelumnya"
            class="hidden sm:flex absolute left-0 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-white hover:bg-[#E6FF66] text-gray-700 hover:text-gray-900 border border-gray-200 shadow-md items-center justify-center transition-all duration-300 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        {{-- Tombol Panah Kanan --}}
        <button type="button"
            id="cf-next"
            aria-label="Berikutnya"
            class="hidden sm:flex absolute right-0 top-1/2 -translate-y-1/2 z-30 w-11 h-11 rounded-full bg-white hover:bg-[#E6FF66] text-gray-700 hover:text-gray-900 border border-gray-200 shadow-md items-center justify-center transition-all duration-300 cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        {{-- Area Kartu Bertumpuk (Coverflow Stage) --}}
        <div class="relative h-[360px] sm:h-[420px] md:h-[460px] w-full flex items-center justify-center overflow-hidden select-none"
            id="cf-stage">
            @foreach($galleryData as $idx => $item)
            <div class="cf-slide absolute w-[240px] sm:w-[270px] md:w-[300px] h-[320px] sm:h-[370px] md:h-[410px] rounded-3xl overflow-hidden bg-[#0B0F17] cursor-pointer"
                data-index="{{ $idx }}">
                <img src="{{ $item['image'] }}"
                    alt="{{ $item['title'] }}"
                    class="w-full h-full object-cover object-center pointer-events-none">

                {{-- Overlay Gradien --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/25 to-black/10"></div>

                {{-- Badge Kategori & Judul di Bawah (seperti referensi) --}}
                <div class="absolute bottom-0 left-0 right-0 p-5 text-white">
                    <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full mb-2
                                {{ $item['category'] === 'prestasi'
                                    ? 'bg-[#E6FF66] text-gray-900'
                                    : 'bg-white/20 text-white backdrop-blur-sm border border-white/25' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $item['category'] === 'prestasi' ? 'bg-gray-900' : 'bg-[#E6FF66]' }}"></span>
                        {{ ucfirst($item['category']) }}
                    </span>
                    <h3 class="text-base sm:text-lg font-bold leading-snug line-clamp-2 m-0">
                        {{ $item['title'] }}
                    </h3>
                    <p class="text-[11px] text-white/75 mt-1 m-0">
                        Klik untuk melihat detail
                    </p>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Navigasi Mobile --}}
        <div class="flex sm:hidden justify-center gap-3 mt-2">
            <button type="button"
                id="cf-prev-mobile"
                class="w-10 h-10 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center text-gray-700 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button type="button"
                id="cf-next-mobile"
                class="w-10 h-10 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center text-gray-700 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        {{-- Deskripsi Foto yang Sedang Aktif di Tengah --}}
        <div class="text-center max-w-xl mx-auto mt-5 px-4 min-h-[56px]">
            <p id="cf-caption" class="text-xs sm:text-sm text-gray-500 leading-relaxed m-0 transition-opacity duration-300"></p>
        </div>

        {{-- Indikator Dots di Bawah --}}
        <div class="flex items-center justify-center gap-2 mt-5 flex-wrap" id="cf-dots">
            @foreach($galleryData as $idx => $item)
            <button type="button"
                data-dot="{{ $idx }}"
                aria-label="Slide {{ $idx + 1 }}"
                class="cf-dot h-2 rounded-full transition-all duration-300 cursor-pointer border-0 w-2 bg-gray-300 hover:bg-gray-400">
            </button>
            @endforeach
        </div>
    </div>
    @endif
</section>

{{-- Lightbox Modal (Popup) --}}
<div id="lightbox"
    class="fixed inset-0 z-50 flex items-center justify-center p-4
            bg-black/60 backdrop-blur-sm
            opacity-0 pointer-events-none
            transition-opacity duration-300">

    <button onclick="closeLightbox()"
        class="absolute top-5 right-5 text-white hover:text-gray-900 hover:bg-[#E6FF66] transition-all duration-300 z-10 w-11 h-11 flex items-center justify-center bg-black/50 backdrop-blur-sm border border-white/20 rounded-full cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>

    <div id="lightbox-panel"
        class="max-w-lg md:max-w-3xl w-full relative
                bg-white rounded-3xl overflow-hidden shadow-2xl border border-gray-100
                transform scale-90 opacity-0
                transition-all duration-300">
        <div id="lightbox-content"></div>
    </div>
</div>

<style>
    @keyframes kenBurns {
        from {
            transform: scale(1);
        }

        to {
            transform: scale(1.08);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-gallery {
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
        background: linear-gradient(105deg,
                rgba(7, 94, 168, 0.92) 0%,
                rgba(14, 116, 194, 0.72) 45%,
                rgba(14, 116, 194, 0.25) 100%);
    }

    .cf-slide {
        transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1),
            opacity 0.55s ease,
            box-shadow 0.55s ease;
        will-change: transform, opacity;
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

    @media (max-width: 768px) {
        .hero-gallery {
            min-height: 300px;
            border-radius: 16px;
        }
    }
</style>

<script>
    const galleries = @json($galleryData);

    // Animasi Scroll
    document.addEventListener('DOMContentLoaded', () => {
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

        initCoverflow();
    });

    // Coverflow Carousel Logic
    function initCoverflow() {
        const slides = Array.from(document.querySelectorAll('.cf-slide'));
        const dots = Array.from(document.querySelectorAll('.cf-dot'));
        const captionEl = document.getElementById('cf-caption');
        if (!slides.length) return;

        let active = Math.floor(slides.length / 2);
        const total = slides.length;

        function getOffset(index) {
            let diff = index - active;
            if (diff > total / 2) diff -= total;
            if (diff < -total / 2) diff += total;
            return diff;
        }

        function render() {
            const isMobile = window.innerWidth < 640;
            const step1 = isMobile ? 110 : 190;
            const step2 = isMobile ? 185 : 340;

            slides.forEach((slide, i) => {
                const offset = getOffset(i);
                const abs = Math.abs(offset);

                if (abs === 0) {
                    slide.style.transform = 'translateX(0px) scale(1)';
                    slide.style.zIndex = 20;
                    slide.style.opacity = 1;
                    slide.style.boxShadow = '0 24px 50px -12px rgba(7, 94, 168, 0.35)';
                } else if (abs === 1) {
                    slide.style.transform = `translateX(${offset * step1}px) scale(0.86)`;
                    slide.style.zIndex = 15;
                    slide.style.opacity = 0.9;
                    slide.style.boxShadow = '0 16px 35px -10px rgba(0, 0, 0, 0.25)';
                } else if (abs === 2) {
                    slide.style.transform = `translateX(${offset > 0 ? step2 : -step2}px) scale(0.72)`;
                    slide.style.zIndex = 10;
                    slide.style.opacity = isMobile ? 0.45 : 0.72;
                    slide.style.boxShadow = '0 10px 25px -10px rgba(0, 0, 0, 0.2)';
                } else {
                    slide.style.transform = `translateX(${offset > 0 ? step2 + 120 : -(step2 + 120)}px) scale(0.6)`;
                    slide.style.zIndex = 1;
                    slide.style.opacity = 0;
                    slide.style.boxShadow = 'none';
                }
            });

            // Update dots
            dots.forEach((dot, i) => {
                if (i === active) {
                    dot.classList.add('w-7', 'bg-[#075EA8]');
                    dot.classList.remove('w-2', 'bg-gray-300');
                } else {
                    dot.classList.remove('w-7', 'bg-[#075EA8]');
                    dot.classList.add('w-2', 'bg-gray-300');
                }
            });

            // Update caption deskripsi di bawah
            if (captionEl && galleries[active]) {
                const desc = galleries[active].description || galleries[active].title;
                captionEl.textContent = desc.length > 140 ? desc.slice(0, 140) + '...' : desc;
            }
        }

        function prev() {
            active = (active - 1 + total) % total;
            render();
        }

        function next() {
            active = (active + 1) % total;
            render();
        }

        slides.forEach((slide, i) => {
            slide.addEventListener('click', () => {
                if (i === active) {
                    openLightbox(galleries[i].id);
                } else {
                    active = i;
                    render();
                }
            });
        });

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                active = i;
                render();
            });
        });

        document.getElementById('cf-prev')?.addEventListener('click', prev);
        document.getElementById('cf-next')?.addEventListener('click', next);
        document.getElementById('cf-prev-mobile')?.addEventListener('click', prev);
        document.getElementById('cf-next-mobile')?.addEventListener('click', next);

        // Dukungan geser (swipe) di HP
        const stage = document.getElementById('cf-stage');
        let startX = 0;
        stage?.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
        }, {
            passive: true
        });
        stage?.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].clientX - startX;
            if (Math.abs(diff) > 40) {
                diff < 0 ? next() : prev();
            }
        }, {
            passive: true
        });

        window.addEventListener('resize', render);
        render();
    }

    // Lightbox Modal
    function openLightbox(id) {
        const item = galleries.find(g => g.id === id);
        if (!item) return;

        const overlay = document.getElementById('lightbox');
        const panel = document.getElementById('lightbox-panel');
        const content = document.getElementById('lightbox-content');

        const categoryBadge = item.category === 'kegiatan' ?
            '<span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#0B0F17] text-[#E6FF66] shrink-0">Kegiatan</span>' :
            '<span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#E6FF66] text-gray-900 shrink-0">Prestasi</span>';

        content.innerHTML = `
            <div class="relative bg-[#0B0F17]">
                <img src="${item.image}"
                     class="w-full max-h-[60vh] object-contain mx-auto"
                     alt="${item.title}">
            </div>
            <div class="p-6 md:p-8">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 mb-3">
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 m-0 leading-snug">${item.title}</h3>
                    ${categoryBadge}
                </div>
                <p class="text-gray-600 leading-relaxed text-sm md:text-base m-0">
                    ${item.description || 'Tidak ada deskripsi'}
                </p>
                ${item.created_at ? `
                <div class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 mt-5 px-3 py-1.5 rounded-full bg-gray-100">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    ${item.created_at}
                </div>` : ''}
            </div>
        `;

        overlay.classList.remove('pointer-events-none', 'opacity-0');
        overlay.classList.add('opacity-100');

        requestAnimationFrame(() => {
            panel.classList.remove('scale-90', 'opacity-0');
            panel.classList.add('scale-100', 'opacity-100');
        });

        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        const overlay = document.getElementById('lightbox');
        const panel = document.getElementById('lightbox-panel');

        panel.classList.remove('scale-100', 'opacity-100');
        panel.classList.add('scale-90', 'opacity-0');

        overlay.classList.remove('opacity-100');
        overlay.classList.add('opacity-0');

        setTimeout(() => {
            overlay.classList.add('pointer-events-none');
        }, 300);

        document.body.style.overflow = 'auto';
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeLightbox();
    });

    document.getElementById('lightbox').addEventListener('click', function(e) {
        const panel = document.getElementById('lightbox-panel');
        if (!panel.contains(e.target)) closeLightbox();
    });
</script>
@endsection