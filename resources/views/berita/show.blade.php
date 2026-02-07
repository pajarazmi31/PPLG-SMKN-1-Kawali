@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    // SMART URL: link langsung OR storage path
    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://', '//']) ? $v : Storage::url($v);
    };

    // Ambil HTML asli dari DB
    $rawHtml = $post->description ?: $post->content ?: '';

    // Ambil paragraf valid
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

    // Mapping bagian
    $pTop  = $paragraphs[0] ?? '';
    $pMid  = ($paragraphs[1] ?? '') . ($paragraphs[2] ?? '');
    $pRest = count($paragraphs) > 3 ? implode('', array_slice($paragraphs, 3)) : '';

    // Gambar
    $heroImage = $post->photo_landscape ?: $post->thumbnail;
    $sideImage = $post->photo_square ?: $post->thumbnail ?: $post->photo_landscape;
@endphp

@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="min-h-screen bg-[#F7F8FB]">

    {{-- HERO BERITA --}}
    <section data-hero="true" class="page-container pt-10">
        <div class="relative w-full h-[320px] md:h-[380px] rounded-2xl overflow-hidden shadow-lg">

            @if($heroImage)
                <img src="{{ $imgUrl($heroImage) }}"
                     class="absolute inset-0 w-full h-full object-cover"
                     alt="{{ $post->title }}">
                <div class="absolute inset-0 bg-black/40"></div>
            @else
                <div class="absolute inset-0 bg-gradient-to-b from-gray-300 to-gray-500"></div>
            @endif

            <div class="relative z-10 h-full flex flex-col justify-end px-6 md:px-10 pb-8">
                <h1 class="text-white text-2xl md:text-4xl font-extrabold leading-tight">
                    {{ $post->title }}
                </h1>
                <p class="text-white/90 mt-2 text-sm">
                    {{ $post->created_at->translatedFormat('d F Y') }}
                </p>
            </div>
        </div>
    </section>

    {{-- KONTEN BERITA --}}
    <section class="page-container pt-10 pb-12">

        {{-- Paragraf atas --}}
        <div class="content-prose text-gray-900 leading-relaxed text-justify">
            {!! $pTop ?: '<p class="text-gray-500">Konten belum tersedia.</p>' !!}
        </div>

        {{-- Tengah: teks + gambar --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-10 items-start">

            <div class="content-prose text-gray-900 leading-relaxed text-justify">
                {!! $pMid !!}
            </div>

            <div class="rounded-2xl overflow-hidden bg-white shadow-md border border-gray-100">
                @if($sideImage)
                    <img src="{{ $imgUrl($sideImage) }}"
                         class="w-full h-[360px] object-cover"
                         alt="{{ $post->title }}">
                @else
                    <div class="w-full h-[360px] bg-gray-200"></div>
                @endif
            </div>

        </div>

        {{-- Paragraf bawah --}}
        @if(trim($pRest) !== '')
            <div class="content-prose text-gray-900 leading-relaxed text-justify mt-10">
                {!! $pRest !!}
            </div>
        @endif

    </section>

    {{-- BERITA LAINNYA --}}
    <section class="page-container pb-16">
        <h2 class="text-2xl md:text-3xl font-extrabold text-gray-900 mb-8">
            Berita lainnya
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($relatedPosts as $item)
                @php
                    $thumb = $item->photo_landscape ?: $item->thumbnail;
                @endphp

                <article class="news-card bg-white rounded-2xl border border-gray-100 overflow-hidden">
                    <a href="{{ route('berita.show', $item->slug) }}" class="block overflow-hidden">
                        @if($thumb)
                            <img src="{{ $imgUrl($thumb) }}"
                                 class="w-full h-44 object-cover"
                                 alt="{{ $item->title }}">
                        @else
                            <div class="w-full h-44 bg-gray-200"></div>
                        @endif
                    </a>

                    <div class="p-4">
                        <h3 class="font-semibold text-gray-900 text-sm leading-snug">
                            <a href="{{ route('berita.show', $item->slug) }}" class="hover:text-teal-700">
                                {{ Str::limit($item->title, 80) }}
                            </a>
                        </h3>

                        <p class="text-xs text-gray-500 mt-2">
                            {{ $item->created_at->translatedFormat('d F Y') }}
                        </p>

                        <a href="{{ route('berita.show', $item->slug) }}"
                           class="text-orange-500 text-sm font-semibold mt-3 inline-block hover:text-orange-600">
                            Baca selengkapnya →
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

</div>

{{-- STYLE KHUSUS HALAMAN BERITA --}}
<style>
    /* TYPOGRAPHY */
    .content-prose p { margin-bottom: 18px; }
    .content-prose strong { font-weight: 700; }
    .content-prose em { font-style: italic; }
    .content-prose ul,
    .content-prose ol {
        padding-left: 1.25rem;
        margin-bottom: 18px;
    }

    /* HOVER CARD BERITA */
    .news-card{
        transition: transform .35s ease, box-shadow .35s ease;
        will-change: transform;
        box-shadow: 0 6px 16px rgba(15,23,42,.08);
    }
    .news-card:hover{
        transform: translateY(-8px);
        box-shadow: 0 18px 40px rgba(15,23,42,.18);
    }
    .news-card img{
        transition: transform .4s ease;
    }
    .news-card:hover img{
        transform: scale(1.04);
    }
</style>
@endsection
