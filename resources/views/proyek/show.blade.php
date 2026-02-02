@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://']) ? $v : Storage::url($v);
    };
@endphp

@extends('layouts.app')

@section('title', ($proyek->judul ?? 'Detail Proyek') . ' - Jurusan PPLG')

@section('content')
<div class="min-h-screen bg-[#F7F8FB]">

    {{-- HERO SECTION --}}
    <section class="pt-2 md:pt-4">
        <div class="max-w-6xl mx-auto px-6">
            <div class="hero-container relative w-full rounded-lg md:rounded-xl lg:rounded-2xl overflow-hidden bg-gradient-to-b from-gray-800 via-gray-600 to-gray-500 shadow-lg group"
                 style="animation: fadeIn 0.8s ease-out;">

                @php $heroImage = $proyek->thumbnail; @endphp

                @if($heroImage)
                    <img src="{{ $imgUrl($heroImage) }}"
                         class="w-full h-full object-cover opacity-50 transition-all duration-700 group-hover:opacity-60 group-hover:scale-105"
                         alt="{{ $proyek->judul }}">
                @endif

                <div class="absolute inset-0 bg-gradient-to-b from-black/30 via-black/20 to-black/50"></div>

                <div class="absolute inset-0 flex items-end">
                    <div class="w-full px-4 sm:px-6 md:px-8 pb-5 md:pb-8">
                        <h1 class="hero-title text-xl sm:text-2xl md:text-3xl font-bold text-white leading-tight drop-shadow-2xl transition-transform duration-500 group-hover:translate-x-2"
                            style="animation: slideUp 0.8s ease-out 0.2s both;">
                            {{ $proyek->judul ?? '-' }}
                        </h1>

                        <p class="text-gray-100 mt-2 text-xs sm:text-sm md:text-base transition-all duration-500 group-hover:translate-x-2"
                           style="animation: slideUp 0.8s ease-out 0.3s both;">
                            Pembuat : {{ $proyek->nama_siswa ?? '-' }}
                            @if(!empty($proyek->kelas))
                                <span class="text-white/90"> • {{ $proyek->kelas }}</span>
                            @endif
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- DETAIL SECTION - TANPA CARD --}}
    <section class="pt-8 md:pt-10 pb-20 md:pb-28">
        <div class="max-w-6xl mx-auto px-6"
             style="animation: fadeInUp 0.8s ease-out 0.4s both;">

            <div class="mb-5 md:mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Deskripsi Singkat</h2>
            </div>

            <div class="space-y-4 md:space-y-5 text-sm md:text-base text-gray-700">
                <div class="prose prose-sm sm:prose max-w-none leading-relaxed">
                    {!! $proyek->deskripsi ?: '<p class="text-gray-400">Deskripsi belum tersedia.</p>' !!}
                </div>

                @if(!empty($proyek->link_demo))
                    <div class="pt-3 md:pt-4">
                        <p class="text-gray-900 font-normal text-sm md:text-base italic">
                            Link Demo : <a href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer"
                           class="text-orange-accent hover:text-orange-600 font-normal transition hover:translate-x-1 inline-block underline">{{ $proyek->link_demo }}</a>
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </section>

    {{-- REKOMENDASI PROYEK LAINNYA - TANPA CARD PEMBUNGKUS --}}
    @if(isset($relatedProyeks) && $relatedProyeks->count())
        <section class="pb-10 md:pb-16" style="font-family: 'Poppins', sans-serif;">
            <div class="max-w-6xl mx-auto px-6"
                 style="animation: fadeInUp 0.8s ease-out 0.55s both;">

                <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 mb-6">
                    {{ $relatedTitle ?? 'Proyek Lainnya Yang Mungkin Anda Suka' }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($relatedProyeks as $item)
                        <article class="floating-card bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-2xl transition-all duration-500"
                                 style="animation: fadeInUp 0.6s ease-out {{ $loop->index * 0.08 }}s both;">
                            <a href="{{ route('proyek.show', $item) }}" class="block overflow-hidden">
                                @if($imgUrl($item->thumbnail))
                                    <img src="{{ $imgUrl($item->thumbnail) }}"
                                         class="w-full h-44 object-cover transition-transform duration-500 hover:scale-110"
                                         alt="{{ $item->judul }}">
                                @else
                                    <div class="w-full h-44 bg-gradient-to-b from-gray-200 via-gray-300 to-gray-400"></div>
                                @endif
                            </a>

                            <div class="p-4">
                                <h3 class="font-semibold text-gray-900 text-sm leading-snug">
                                    <a href="{{ route('proyek.show', $item) }}" class="hover:text-teal-700 transition-colors">
                                        {{ Str::limit($item->judul, 80) }}
                                    </a>
                                </h3>

                                <p class="text-xs text-gray-500 mt-2">
                                    {{ $item->nama_siswa ?? '-' }}
                                    @if(!empty($item->kelas))
                                        <span class="text-gray-400"> • {{ $item->kelas }}</span>
                                    @endif
                                </p>

                                <a href="{{ route('proyek.show', $item) }}"
                                   class="text-sm text-orange-accent hover:text-orange-600 transition hover:translate-x-1 font-semibold mt-3 inline-block underline">
                                    Lihat selengkapnya...
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

            </div>
        </section>
    @endif

</div>

<style>
    /* Import Poppins Font */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap');

    /* Prose styling */
    .prose p { margin: 0 0 1rem 0; }
    .prose strong { font-weight: 700; }
    .prose em { font-style: italic; }
    .prose ul, .prose ol { padding-left: 1.25rem; margin: 0 0 1rem 0; }
    .prose li { margin: 0.25rem 0; }
    .prose a { color: #0d9488; text-decoration: underline; }
    .prose a:hover { color: #0f766e; }

    /* Hero height */
    .hero-container { height: 280px; }

    /* Floating Card Animation - Lebih Terlihat */
    .floating-card {
        animation: floating 4s ease-in-out infinite;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .floating-card:hover {
        animation-play-state: paused;
        transform: translateY(-15px) scale(1.02);
    }

    .floating-card:nth-child(1) {
        animation-delay: 0s;
    }

    .floating-card:nth-child(2) {
        animation-delay: 1.3s;
    }

    .floating-card:nth-child(3) {
        animation-delay: 2.6s;
    }

    @keyframes floating {
        0%, 100% {
            transform: translateY(0px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        50% {
            transform: translateY(-20px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    }

    /* Animations */
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

    @media (max-width: 640px){
        .hero-container { height: 220px; }
        .hero-title { font-size: 1.125rem; line-height: 1.5rem; }
    }

    @media (min-width: 1025px){
        .hero-container { height: 370px; }
    }
</style>
@endsection