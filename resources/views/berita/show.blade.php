@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://', '//']) ? $v : Storage::url($v);
    };

    $rawHtml = $post->description ?: $post->content ?: '';

    $paragraphs = [];
    if (is_string($rawHtml) && trim($rawHtml) !== '') {
        preg_match_all('/<p\b[^>]*>.*?<\/p>/is', $rawHtml, $m);
        $paragraphs = $m[0] ?? [];

        $paragraphs = array_values(array_filter($paragraphs, function ($p) {
            $plain = trim(strip_tags(str_replace('&nbsp;', ' ', $p)));
            $onlyBr = preg_replace('/\s+/', '', strtolower($p));
            $onlyBr = in_array($onlyBr, [
                '<p><br></p>',
                '<p><br/></p>',
                '<p><br></br></p>'
            ]);
            return $plain !== '' && !$onlyBr;
        }));
    }

    $pTop  = $paragraphs[0] ?? '';
    $pMid  = ($paragraphs[1] ?? '') . ($paragraphs[2] ?? '');
    $pRest = count($paragraphs) > 3 ? implode('', array_slice($paragraphs, 3)) : '';

    $heroImage = $post->photo_landscape ?: $post->thumbnail;
    $sideImage = $post->photo_square ?: $post->thumbnail ?: $post->photo_landscape;
@endphp

@extends('layouts.app')

@section('title', $post->title . ' - PPLG')

@section('content')

{{-- HERO BERITA (Menyatu dengan Navbar Transparan di app.blade.php) --}}
<section id="hero-section" data-hero="true" class="hero-berita-show relative rounded-3xl overflow-hidden mb-12 shadow-2xl bg-[#141414]">
    @if($heroImage)
        <img src="{{ $imgUrl($heroImage) }}"
             class="absolute inset-0 w-full h-full object-cover object-center hero-kenburns"
             alt="{{ $post->title }}">
    @else
        <div class="absolute inset-0" style="background: linear-gradient(145deg, #FFC928 0%, #F5B800 50%, #141414 100%);"></div>
    @endif

    <div class="hero-amber-overlay absolute inset-0"></div>

    <div class="relative z-10 flex flex-col justify-end h-full px-6 md:px-14 pt-32 md:pt-44 pb-10 md:pb-12">
        <div class="max-w-4xl text-white hero-slide-up">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <a href="{{ route('berita.index') }}"
                   class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider bg-white/15 hover:bg-[#F5B800] text-white hover:text-[#141414] backdrop-blur-md border border-white/25 px-3.5 py-1.5 rounded-full transition-colors no-underline">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>

                <span class="inline-flex items-center gap-2 text-[11px] font-semibold bg-[#141414]/55 backdrop-blur-md border border-white/20 px-3.5 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                    {{ $post->created_at->locale('id')->translatedFormat('d F Y') }}
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl md:text-[46px] font-medium leading-[1.15] tracking-[-0.02em] m-0 hero-title-shadow">
                {{ $post->title }}
            </h1>
        </div>
    </div>
</section>

{{-- KONTEN BERITA --}}
<section class="mb-20 scroll-animate">
    <div class="bg-white rounded-3xl p-6 md:p-12 border border-[#ECEAE4] shadow-sm">
        {{-- Paragraf atas --}}
        <div class="content-prose text-gray-700 text-sm md:text-base leading-[1.8] text-justify">
            {!! $pTop ?: '<p class="text-gray-500">Konten belum tersedia.</p>' !!}
        </div>

        {{-- Tengah: teks + gambar --}}
        @if(trim($pMid) !== '' || $sideImage)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-10 mt-8 items-start">
                @if(trim($pMid) !== '')
                    <div class="content-prose text-gray-700 text-sm md:text-base leading-[1.8] text-justify">
                        {!! $pMid !!}
                    </div>
                @endif

                @if($sideImage)
                    <div class="rounded-3xl overflow-hidden bg-[#F7F6F2] shadow-md border border-[#ECEAE4]">
                        <img src="{{ $imgUrl($sideImage) }}"
                             class="w-full h-[320px] md:h-[380px] object-cover"
                             alt="{{ $post->title }}">
                    </div>
                @endif
            </div>
        @endif

        {{-- Paragraf bawah --}}
        @if(trim($pRest) !== '')
            <div class="content-prose text-gray-700 text-sm md:text-base leading-[1.8] text-justify mt-8">
                {!! $pRest !!}
            </div>
        @endif
    </div>
</section>

{{-- BERITA LAINNYA --}}
<section class="mb-16 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-[#141414]">
            <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
            Berita Lainnya
        </span>

        <a href="{{ route('berita.index') }}"
           class="inline-flex items-center gap-2 self-start sm:self-auto bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] text-[11px] font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-all duration-300 no-underline shadow-sm">
            <span>Lihat Semua Berita</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($relatedPosts as $item)
            @php
                $thumb = $item->thumbnail ?? $item->photo_landscape ?? $item->photo_square ?? null;
                $thumbUrl = $imgUrl($thumb);

                $ringkasan = !empty($item->description)
                    ? strip_tags($item->description)
                    : strip_tags($item->content);
            @endphp

            <a href="{{ route('berita.show', $item->slug) }}"
               class="group relative rounded-3xl overflow-hidden flex flex-col justify-between aspect-[3/4] min-h-[380px] bg-[#141414] text-white shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 no-underline">

                {{-- Background Foto Berita --}}
                @if($thumbUrl)
                    <img src="{{ $thumbUrl }}"
                         alt="{{ $item->title }}"
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
                @endif

                {{-- Gradient Overlay Gelap di Bawah --}}
                <div class="absolute inset-0 bg-gradient-to-t from-[#141414]/95 via-[#141414]/45 to-black/10"></div>

                {{-- Baris Atas: Badge Pill Tanggal --}}
                <div class="relative z-10 p-4 flex items-start">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium bg-[#141414]/65 text-white backdrop-blur-sm border border-white/15">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                        {{ $item->created_at->locale('id')->translatedFormat('d M Y') }}
                    </span>
                </div>

                {{-- Baris Bawah: Judul, Ringkasan & Link Aksi --}}
                <div class="relative z-10 mt-auto p-5 pt-0 flex flex-col">
                    <h3 class="text-base sm:text-lg font-bold tracking-tight leading-snug text-white line-clamp-2 mb-2">
                        {{ $item->title }}
                    </h3>

                    <p class="text-xs leading-relaxed text-white/80 line-clamp-2 mb-4 m-0">
                        {{ Str::limit($ringkasan, 100) }}
                    </p>

                    <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#F5B800] group-hover:text-[#FFC928] transition-colors">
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

    .hero-berita-show {
        min-height: 400px;
    }
    .hero-kenburns {
        animation: kenBurns 22s ease-in-out infinite alternate;
    }
    .hero-slide-up {
        animation: slideUp 0.8s ease-out;
    }
    .hero-title-shadow {
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
    }
    .hero-amber-overlay {
        background: linear-gradient(
            180deg,
            rgba(20, 20, 20, 0.65) 0%,
            rgba(20, 20, 20, 0.45) 50%,
            rgba(20, 20, 20, 0.90) 100%
        );
    }

    .content-prose p { margin-bottom: 18px; }
    .content-prose strong { font-weight: 700; color: #141414; }
    .content-prose em { font-style: italic; }
    .content-prose ul,
    .content-prose ol {
        padding-left: 1.25rem;
        margin-bottom: 18px;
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
        .hero-berita-show {
            min-height: 320px;
            border-radius: 16px;
        }
    }
</style>

<script>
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
    });
</script>
@endsection