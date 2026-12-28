@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imgUrl = function ($v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://', '//']) ? $v : Storage::url($v);
    };

    $defaultBg = (isset($pengaturan) && $pengaturan && $pengaturan->hero_background)
        ? ($imgUrl($pengaturan->hero_background) ?? $pengaturan->hero_background)
        : asset('image/heroimage.png');

    $rawProyeks = method_exists($proyeks, 'items') ? $proyeks->items() : $proyeks->all();
    $sliderData = collect($rawProyeks)->map(function ($p) use ($imgUrl, $defaultBg) {
        $thumb = $imgUrl($p->thumbnail) ?: $defaultBg;
        $tanggalRaw = $p->tanggal ?? $p->created_at ?? null;
        $bulanTahun = $tanggalRaw
            ? \Carbon\Carbon::parse($tanggalRaw)->locale('id')->translatedFormat('F Y')
            : '';

        $desc = !empty($p->deskripsi_singkat)
            ? strip_tags($p->deskripsi_singkat)
            : Str::limit(strip_tags($p->deskripsi ?? ''), 140);

        return [
            'id'         => $p->id,
            'judul'      => $p->judul ?? 'Proyek Siswa',
            'kategori'   => $p->kategori ?? 'Website',
            'deskripsi'  => $desc ?: 'Karya inovatif siswa Jurusan PPLG SMKN 1 Kawali.',
            'nama_siswa' => $p->nama_siswa ?? 'Siswa PPLG',
            'kelas'      => $p->kelas ?? '',
            'tanggal'    => $bulanTahun,
            'thumbnail'  => $thumb,
            'url'        => route('proyek.show', $p),
        ];
    })->values();

    $first = $sliderData->first();
@endphp

@extends('layouts.app')

@section('title', 'Proyek - Jurusan PPLG')

@section('content')

{{-- HERO DINAMIS PROYEK --}}
<section id="hero-section" data-hero="true" class="hero-proyek relative rounded-3xl overflow-hidden mb-16 shadow-2xl bg-[#141414]">
    <img id="ps-bg"
         src="{{ $first['thumbnail'] ?? $defaultBg }}"
         alt="{{ $first['judul'] ?? 'Hero Proyek' }}"
         class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-out">

    <div class="hero-proyek-overlay absolute inset-0"></div>

    <div class="relative z-10 flex flex-col justify-between h-full px-6 md:px-14 pt-28 md:pt-36 pb-8 md:pb-12 min-h-[540px] lg:min-h-[600px]">
        @if($sliderData->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center my-auto">

                {{-- KOLOM KIRI: Teks Dinamis --}}
                <div class="lg:col-span-5 text-white" id="ps-text-wrap">
                    <div class="flex flex-wrap items-center gap-2 mb-4">
                        <span id="ps-category"
                              class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#F5B800]/20 text-[#F5B800] border border-[#F5B800]/40 backdrop-blur-sm">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                            <span id="ps-category-text">{{ $first['kategori'] }}</span>
                        </span>

                        <span id="ps-date"
                              class="text-[10px] font-medium px-3 py-1 rounded-full bg-[#141414]/50 text-white/90 backdrop-blur-sm border border-white/15 {{ empty($first['tanggal']) ? 'hidden' : '' }}">
                            {{ $first['tanggal'] }}
                        </span>
                    </div>

                    <h1 id="ps-title"
                        class="text-3xl sm:text-4xl lg:text-5xl font-extrabold uppercase leading-[1.1] tracking-[-0.03em] mb-4 hero-title-shadow line-clamp-3">
                        {{ $first['judul'] }}
                    </h1>

                    <p id="ps-desc"
                       class="text-xs sm:text-sm md:text-base text-white/85 leading-relaxed max-w-lg mb-5 line-clamp-3">
                        {{ $first['deskripsi'] }}
                    </p>

                    <div class="flex items-center gap-2 text-xs text-white/80 mb-7">
                        <span class="font-semibold text-white" id="ps-student">{{ $first['nama_siswa'] }}</span>
                        <span id="ps-class-sep" class="{{ empty($first['kelas']) ? 'hidden' : '' }}">•</span>
                        <span id="ps-class">{{ $first['kelas'] }}</span>
                    </div>

                    <a id="ps-link"
                       href="{{ $first['url'] }}"
                       class="inline-flex items-center gap-3 bg-[#F5B800] hover:bg-white text-[#141414] font-bold text-xs tracking-wide uppercase pl-6 pr-2 py-2 rounded-full transition-all duration-300 shadow-lg hover:scale-105 no-underline">
                        <span>Lihat Detail</span>
                        <span class="w-8 h-8 rounded-full bg-[#141414] text-[#F5B800] flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                            </svg>
                        </span>
                    </a>
                </div>

                {{-- KOLOM KANAN: Deretan Card Proyek --}}
                <div class="lg:col-span-7 flex flex-col justify-center">
                    <div id="ps-cards"
                         class="flex gap-4 overflow-x-auto pb-4 pt-2 px-1 no-scrollbar snap-x snap-mandatory items-center">
                        @foreach($sliderData as $idx => $item)
                            <div class="ps-card group relative shrink-0 w-[190px] sm:w-[210px] h-[250px] sm:h-[280px] rounded-2xl overflow-hidden cursor-pointer snap-start transition-all duration-500 border-2 {{ $idx === 0 ? 'scale-105 border-[#F5B800] shadow-2xl' : 'border-white/20 opacity-75 hover:opacity-100' }}"
                                 data-index="{{ $idx }}">
                                <img src="{{ $item['thumbnail'] }}"
                                     alt="{{ $item['judul'] }}"
                                     class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-110 pointer-events-none">

                                <div class="absolute inset-0 bg-gradient-to-t from-[#141414]/90 via-black/30 to-black/10"></div>

                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="text-[9px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#141414]/65 text-[#F5B800] backdrop-blur-sm border border-white/15 truncate">
                                        {{ $item['kategori'] }}
                                    </span>
                                </div>

                                <div class="absolute bottom-3 left-3 right-3 text-white">
                                    <h3 class="text-sm font-bold leading-snug line-clamp-2 m-0">
                                        {{ $item['judul'] }}
                                    </h3>
                                    <p class="text-[10px] text-white/75 mt-1 truncate m-0">
                                        {{ $item['nama_siswa'] }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($sliderData->count() > 1)
                        <div class="flex items-center justify-between mt-3 px-1">
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        id="ps-prev"
                                        aria-label="Sebelumnya"
                                        class="w-10 h-10 rounded-full bg-white/15 hover:bg-[#F5B800] text-white hover:text-[#141414] backdrop-blur-md border border-white/25 flex items-center justify-center transition-all duration-300 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>
                                <button type="button"
                                        id="ps-next"
                                        aria-label="Berikutnya"
                                        class="w-10 h-10 rounded-full bg-white/15 hover:bg-[#F5B800] text-white hover:text-[#141414] backdrop-blur-md border border-white/25 flex items-center justify-center transition-all duration-300 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="flex items-center gap-3 text-white text-xs font-bold tracking-widest">
                                <span id="ps-counter" class="text-[#F5B800]">01</span>
                                <span class="w-10 h-[2px] bg-white/30 rounded-full overflow-hidden">
                                    <span id="ps-progress" class="block h-full bg-[#F5B800] transition-all duration-500" style="width: {{ 100 / $sliderData->count() }}%"></span>
                                </span>
                                <span class="text-white/60">{{ str_pad($sliderData->count(), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        @else
            <div class="w-full max-w-3xl mx-auto text-center text-white my-auto">
                <h1 class="text-3xl sm:text-5xl font-bold leading-[1.1] tracking-[-0.03em] mb-4 hero-title-shadow">
                    {{ $pengaturan->hero_judul ?? 'Proyek Pembuatan Aplikasi dan Website Siswa PPLG' }}
                </h1>
                <p class="text-sm md:text-base text-white/90 leading-relaxed m-0">
                    {{ $pengaturan->hero_subjudul ?? 'Belum ada proyek yang dipublikasikan.' }}
                </p>
            </div>
        @endif
    </div>
</section>

{{-- HEADER SECTION GRID & TAB KATEGORI --}}
<section class="mb-8 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-[#141414]">
            <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
            Semua Karya Siswa
        </span>

        <div class="inline-flex items-center gap-1.5 bg-white p-1.5 rounded-full border border-[#ECEAE4] shadow-sm self-start sm:self-auto">
            <button type="button"
                    data-filter="semua"
                    class="proyek-filter-btn px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all duration-300 cursor-pointer border-0 bg-[#141414] text-[#F5B800] shadow-sm">
                Semua
            </button>
            <button type="button"
                    data-filter="website"
                    class="proyek-filter-btn px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all duration-300 cursor-pointer border-0 bg-transparent text-gray-600 hover:text-[#141414] hover:bg-[#F7F6F2]">
                Website
            </button>
            <button type="button"
                    data-filter="game"
                    class="proyek-filter-btn px-5 py-2 rounded-full text-xs font-bold uppercase tracking-wider transition-all duration-300 cursor-pointer border-0 bg-transparent text-gray-600 hover:text-[#141414] hover:bg-[#F7F6F2]">
                Game
            </button>
        </div>
    </div>
</section>

{{-- PROJECT GRID --}}
<section class="mb-16 scroll-animate">
    @if($proyeks->count())
        <div id="proyek-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($proyeks as $index => $proyek)
                @php
                    $thumbUrl = $imgUrl($proyek->thumbnail);
                    $tanggalRaw = $proyek->tanggal ?? $proyek->created_at ?? null;
                    $bulanTahun = $tanggalRaw
                        ? \Carbon\Carbon::parse($tanggalRaw)->locale('id')->translatedFormat('F Y')
                        : null;

                    $kategoriLower = strtolower(trim($proyek->kategori ?? 'website'));
                    $filterTag = str_contains($kategoriLower, 'game') || str_contains($kategoriLower, 'gim')
                        ? 'game'
                        : 'website';

                    $isCenterDark = ($index % 3 === 1) && !$thumbUrl;
                    $isDarkText = !$isCenterDark && !$thumbUrl;

                    $cardClasses = $isCenterDark
                        ? 'bg-[#141414] text-white border border-white/15 shadow-xl'
                        : 'bg-white text-[#141414] border border-[#ECEAE4] shadow-sm';
                @endphp

                <div role="button"
                     tabindex="0"
                     data-grid-index="{{ $index }}"
                     data-category="{{ $filterTag }}"
                     class="proyek-grid-card group relative min-h-[300px] rounded-3xl overflow-hidden flex flex-col justify-between p-5 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl cursor-pointer {{ $cardClasses }}">

                    @if($thumbUrl)
                        <img src="{{ $thumbUrl }}"
                             alt="{{ $proyek->judul }}"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110 pointer-events-none">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#141414]/90 via-black/35 to-black/15 pointer-events-none"></div>
                    @endif

                    <div class="relative z-10 flex items-start justify-between gap-2 pointer-events-none">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full shrink-0
                            {{ $isCenterDark
                                ? 'bg-[#F5B800]/20 text-[#F5B800] border border-[#F5B800]/35'
                                : ($isDarkText ? 'bg-[#F5B800]/15 text-[#141414]' : 'bg-white/20 text-white backdrop-blur-sm border border-white/30') }}">
                            {{ $proyek->kategori ?? 'Website' }}
                        </span>

                        @if($bulanTahun)
                            <span class="text-[10px] font-medium px-2.5 py-1 rounded-full shrink-0
                                {{ $isDarkText ? 'bg-[#F7F6F2] text-gray-600' : 'bg-[#141414]/55 text-white/90 backdrop-blur-sm border border-white/15' }}">
                                {{ $bulanTahun }}
                            </span>
                        @endif
                    </div>

                    <div class="relative z-10 mt-auto pt-4 pointer-events-none">
                        <h3 class="text-lg font-bold leading-snug line-clamp-2 mb-3 {{ $isDarkText ? 'text-[#141414] group-hover:text-[#D9A000] transition-colors' : 'text-white' }}">
                            {{ $proyek->judul }}
                        </h3>

                        <div class="flex items-center justify-between gap-2 pt-3 border-t {{ $isDarkText ? 'border-[#ECEAE4]' : 'border-white/20' }}">
                            <div class="min-w-0">
                                <div class="text-xs font-semibold truncate {{ $isDarkText ? 'text-[#141414]' : 'text-white' }}">
                                    {{ $proyek->nama_siswa ?? 'Siswa PPLG' }}
                                </div>
                                @if(!empty($proyek->kelas))
                                    <div class="text-[11px] truncate {{ $isDarkText ? 'text-gray-500' : 'text-white/75' }}">
                                        {{ $proyek->kelas }}
                                    </div>
                                @endif
                            </div>

                            <span class="w-8 h-8 rounded-full shrink-0 flex items-center justify-center transition-all duration-300 group-hover:translate-x-0.5
                                {{ $isCenterDark ? 'bg-[#F5B800] text-[#141414]' : ($isDarkText ? 'bg-[#141414] text-white group-hover:bg-[#F5B800] group-hover:text-[#141414]' : 'bg-white/25 text-white backdrop-blur-sm group-hover:bg-[#F5B800] group-hover:text-[#141414]') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div id="proyek-empty-filter" class="hidden bg-white rounded-3xl p-12 text-center border border-[#ECEAE4] shadow-sm mt-6">
            <p class="text-gray-500 text-sm md:text-base m-0">
                Belum ada proyek di kategori ini.
            </p>
        </div>

        {{-- CUSTOM PAGINATION --}}
        @if ($proyeks->hasPages())
            @php
                $current = $proyeks->currentPage();
                $last    = $proyeks->lastPage();
                $range   = 1;
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="flex justify-center items-center mt-12 gap-2 flex-wrap">
                @if ($proyeks->onFirstPage())
                    <span class="pagination-btn pagination-disabled">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </span>
                @else
                    <a href="{{ $proyeks->previousPageUrl() }}" class="pagination-btn pagination-number">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                @endif

                @if ($start > 1)
                    <a href="{{ $proyeks->url(1) }}" class="pagination-btn pagination-number">1</a>
                    @if ($start > 2)
                        @php $middleLeft = floor(($start + 1) / 2); @endphp
                        <a href="{{ $proyeks->url($middleLeft) }}" class="pagination-btn pagination-dots">...</a>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="pagination-btn pagination-active">{{ $page }}</span>
                    @else
                        <a href="{{ $proyeks->url($page) }}" class="pagination-btn pagination-number">{{ $page }}</a>
                    @endif
                @endfor

                @if ($end < $last)
                    @if ($end < $last - 1)
                        @php $middleRight = ceil(($end + $last) / 2); @endphp
                        <a href="{{ $proyeks->url($middleRight) }}" class="pagination-btn pagination-dots">...</a>
                    @endif
                    <a href="{{ $proyeks->url($last) }}" class="pagination-btn pagination-number">{{ $last }}</a>
                @endif

                @if ($proyeks->hasMorePages())
                    <a href="{{ $proyeks->nextPageUrl() }}" class="pagination-btn pagination-number">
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
    @else
        <div class="bg-white rounded-3xl p-12 text-center border border-[#ECEAE4] shadow-sm">
            <p class="text-gray-500 text-sm md:text-base m-0">
                Belum ada proyek yang dipublikasikan.
            </p>
        </div>
    @endif
</section>

<style>
    .hero-proyek {
        min-height: 540px;
    }
    .hero-title-shadow {
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.35);
    }
    .hero-proyek-overlay {
        background: linear-gradient(
            100deg,
            rgba(20, 20, 20, 0.92) 0%,
            rgba(20, 20, 20, 0.68) 48%,
            rgba(245, 184, 0, 0.30) 100%
        );
    }

    #ps-text-wrap {
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    #ps-text-wrap.is-changing {
        opacity: 0;
        transform: translateY(10px);
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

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
        color: #141414;
        border: 1px solid #ECEAE4;
    }
    .pagination-number:hover {
        background: #F5B800;
        border-color: #F5B800;
        color: #141414;
        transform: translateY(-2px);
    }
    .pagination-active {
        background: #141414;
        color: #F5B800;
        box-shadow: 0 4px 14px rgba(20, 20, 20, 0.2);
    }
    .pagination-dots { color: #6b7280; }
    .pagination-dots:hover { color: #141414; }
    .pagination-disabled {
        background: #f3f2ed;
        color: #9ca3af;
        cursor: not-allowed;
    }

    @media (max-width: 768px) {
        .hero-proyek {
            min-height: auto;
            border-radius: 16px;
        }
    }
</style>

<script>
    const proyekSliderData = @json($sliderData);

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

        const heroSection = document.getElementById('hero-section');
        const cards = Array.from(document.querySelectorAll('.ps-card'));
        const gridCards = Array.from(document.querySelectorAll('.proyek-grid-card'));
        const filterBtns = Array.from(document.querySelectorAll('.proyek-filter-btn'));
        const emptyFilterMsg = document.getElementById('proyek-empty-filter');

        const bgEl = document.getElementById('ps-bg');
        const textWrap = document.getElementById('ps-text-wrap');
        const catText = document.getElementById('ps-category-text');
        const dateEl = document.getElementById('ps-date');
        const titleEl = document.getElementById('ps-title');
        const descEl = document.getElementById('ps-desc');
        const studentEl = document.getElementById('ps-student');
        const classEl = document.getElementById('ps-class');
        const classSep = document.getElementById('ps-class-sep');
        const linkEl = document.getElementById('ps-link');
        const counterEl = document.getElementById('ps-counter');
        const progressEl = document.getElementById('ps-progress');

        let activeIndex = 0;
        const total = proyekSliderData.length;

        function setActive(index, scrollToHero = false) {
            if (!total) return;
            activeIndex = (index + total) % total;
            const data = proyekSliderData[activeIndex];

            if (scrollToHero && heroSection) {
                heroSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            if (textWrap && bgEl) {
                textWrap.classList.add('is-changing');
                bgEl.style.opacity = '0.5';

                setTimeout(() => {
                    bgEl.src = data.thumbnail;
                    bgEl.alt = data.judul;
                    bgEl.style.opacity = '1';

                    catText.textContent = data.kategori;
                    titleEl.textContent = data.judul;
                    descEl.textContent = data.deskripsi;
                    studentEl.textContent = data.nama_siswa;
                    linkEl.href = data.url;

                    if (data.tanggal) {
                        dateEl.textContent = data.tanggal;
                        dateEl.classList.remove('hidden');
                    } else {
                        dateEl.classList.add('hidden');
                    }

                    if (data.kelas) {
                        classEl.textContent = data.kelas;
                        classSep.classList.remove('hidden');
                    } else {
                        classEl.textContent = '';
                        classSep.classList.add('hidden');
                    }

                    if (counterEl) {
                        counterEl.textContent = String(activeIndex + 1).padStart(2, '0');
                    }
                    if (progressEl) {
                        progressEl.style.width = `${((activeIndex + 1) / total) * 100}%`;
                    }

                    textWrap.classList.remove('is-changing');
                }, 180);
            }

            cards.forEach((card, i) => {
                if (i === activeIndex) {
                    card.classList.add('scale-105', 'border-[#F5B800]', 'shadow-2xl');
                    card.classList.remove('border-white/20', 'opacity-75');
                    card.scrollIntoView({ behavior: 'smooth', inline: 'start', block: 'nearest' });
                } else {
                    card.classList.remove('scale-105', 'border-[#F5B800]', 'shadow-2xl');
                    card.classList.add('border-white/20', 'opacity-75');
                }
            });
        }

        cards.forEach((card, idx) => {
            card.addEventListener('click', () => setActive(idx, false));
        });

        gridCards.forEach((card) => {
            const idx = parseInt(card.dataset.gridIndex, 10);
            card.addEventListener('click', () => setActive(idx, true));
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    setActive(idx, true);
                }
            });
        });

        document.getElementById('ps-prev')?.addEventListener('click', () => setActive(activeIndex - 1, false));
        document.getElementById('ps-next')?.addEventListener('click', () => setActive(activeIndex + 1, false));

        filterBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.dataset.filter;

                filterBtns.forEach((b) => {
                    b.classList.remove('bg-[#141414]', 'text-[#F5B800]', 'shadow-sm');
                    b.classList.add('bg-transparent', 'text-gray-600');
                });
                btn.classList.add('bg-[#141414]', 'text-[#F5B800]', 'shadow-sm');
                btn.classList.remove('bg-transparent', 'text-gray-600');

                let visibleCount = 0;
                gridCards.forEach((card) => {
                    const cat = card.dataset.category;
                    if (filter === 'semua' || cat === filter) {
                        card.classList.remove('hidden');
                        visibleCount++;
                    } else {
                        card.classList.add('hidden');
                    }
                });

                if (emptyFilterMsg) {
                    emptyFilterMsg.classList.toggle('hidden', visibleCount > 0);
                }
            });
        });
    });
</script>
@endsection