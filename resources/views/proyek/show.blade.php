@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $imgUrl = function (?string $v) {
        if (!$v) return null;
        return Str::startsWith($v, ['http://', 'https://', '//']) ? $v : Storage::url($v);
    };

    $heroImage = $imgUrl($proyek->thumbnail);
@endphp

@extends('layouts.app')

@section('title', ($proyek->judul ?? 'Detail Proyek') . ' - Jurusan PPLG')

@section('content')

{{-- HERO SECTION (Menyatu dengan Navbar Transparan di app.blade.php) --}}
<section id="hero-section" data-hero="true" class="hero-proyek-show relative rounded-3xl overflow-hidden mb-12 shadow-2xl">
    @if($heroImage)
        <img src="{{ $heroImage }}"
             class="absolute inset-0 w-full h-full object-cover object-center hero-kenburns"
             alt="{{ $proyek->judul }}">
    @else
        <div class="absolute inset-0" style="background: linear-gradient(135deg, #075EA8 0%, #0B0F17 100%);"></div>
    @endif

    <div class="hero-blue-overlay absolute inset-0"></div>

    <div class="relative z-10 flex flex-col justify-end h-full px-6 md:px-14 pt-32 md:pt-44 pb-10 md:pb-12">
        <div class="max-w-4xl text-white hero-slide-up">
            <div class="flex flex-wrap items-center gap-3 mb-4">
                <a href="{{ route('proyek.index') }}"
                   class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider bg-white/15 hover:bg-[#E6FF66] text-white hover:text-gray-900 backdrop-blur-md border border-white/25 px-3.5 py-1.5 rounded-full transition-colors no-underline">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali
                </a>

                @if(!empty($proyek->kategori))
                    <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider bg-[#E6FF66]/20 text-[#E6FF66] backdrop-blur-md border border-[#E6FF66]/35 px-3.5 py-1.5 rounded-full">
                        {{ $proyek->kategori }}
                    </span>
                @endif

                <span class="inline-flex items-center gap-2 text-[11px] font-semibold bg-black/35 backdrop-blur-md border border-white/20 px-3.5 py-1.5 rounded-full">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E6FF66]"></span>
                    {{ $proyek->nama_siswa ?? '-' }}
                    @if(!empty($proyek->kelas))
                        • {{ $proyek->kelas }}
                    @endif
                </span>
            </div>

            <h1 class="text-2xl sm:text-4xl md:text-[46px] font-medium leading-[1.15] tracking-[-0.02em] mb-3 hero-title-shadow">
                {{ $proyek->judul ?? '-' }}
            </h1>

            @if(!empty($proyek->deskripsi_singkat))
                <p class="text-white/90 text-sm md:text-base leading-relaxed max-w-2xl m-0">
                    {{ $proyek->deskripsi_singkat }}
                </p>
            @endif
        </div>
    </div>
</section>

{{-- DETAIL SECTION --}}
<section class="mb-20 scroll-animate">
    <div class="bg-white rounded-3xl p-6 md:p-12 border border-gray-100 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-5 border-b border-gray-100">
            <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-800">
                <span class="w-1.5 h-1.5 rounded-full bg-gray-900"></span>
                Deskripsi Lengkap
            </span>

            @if(!empty($proyek->link_demo))
                <a href="{{ $proyek->link_demo }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex items-center gap-3 self-start sm:self-auto bg-[#E6FF66] hover:bg-[#d8f542] text-gray-900 font-bold text-xs tracking-wide uppercase pl-5 pr-2 py-2 rounded-full transition-all duration-300 shadow-sm no-underline">
                    <span>Buka Link Demo</span>
                    <span class="w-7 h-7 rounded-full bg-gray-900 text-[#E6FF66] flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                        </svg>
                    </span>
                </a>
            @endif
        </div>

        <div class="content-prose text-gray-700 text-sm md:text-base leading-[1.8]">
            {!! $proyek->deskripsi ?: '<p class="text-gray-400">Deskripsi belum tersedia.</p>' !!}
        </div>
    </div>
</section>

{{-- REKOMENDASI PROYEK --}}
@if(isset($relatedProyeks) && $relatedProyeks->count())
    <section class="mb-16 scroll-animate">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-800">
                <span class="w-1.5 h-1.5 rounded-full bg-gray-900"></span>
                {{ $relatedTitle ?? 'Proyek Lainnya' }}
            </span>

            <a href="{{ route('proyek.index') }}"
               class="inline-flex items-center gap-2 self-start sm:self-auto bg-gray-900 hover:bg-[#E6FF66] text-white hover:text-gray-900 text-[11px] font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-all duration-300 no-underline shadow-sm">
                <span>Lihat Semua Proyek</span>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach (
                $relatedProyeks
                    ->sortByDesc('created_at')
                    ->take(10)
                    ->shuffle()
                    ->take(3)
                as $index => $item
            )
                @php
                    $thumbUrl = $imgUrl($item->thumbnail);
                    $isDarkText = !$thumbUrl;
                @endphp

                <a href="{{ route('proyek.show', $item) }}"
                   class="group relative min-h-[280px] rounded-3xl overflow-hidden flex flex-col justify-between p-5 transition-all duration-300 hover:-translate-y-1.5 hover:shadow-xl no-underline shadow-sm
                   {{ $thumbUrl ? 'bg-gray-900 text-white' : 'bg-white border border-gray-100 text-gray-900' }}">

                    @if($thumbUrl)
                        <img src="{{ $thumbUrl }}"
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                             alt="{{ $item->judul }}">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/15"></div>
                    @endif

                    <div class="relative z-10 flex items-start justify-between gap-2">
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full shrink-0
                            {{ $isDarkText ? 'bg-gray-100 text-gray-700' : 'bg-white/20 text-white backdrop-blur-sm border border-white/30' }}">
                            {{ $item->kategori ?? 'Karya Siswa' }}
                        </span>
                    </div>

                    <div class="relative z-10 mt-auto pt-4">
                        <h3 class="text-base font-bold leading-snug line-clamp-2 mb-2 {{ $isDarkText ? 'text-gray-900' : 'text-white' }}">
                            {{ Str::limit($item->judul, 80) }}
                        </h3>

                        @if(!empty($item->deskripsi_singkat))
                            <p class="text-xs leading-relaxed line-clamp-2 mb-3 {{ $isDarkText ? 'text-gray-500' : 'text-white/80' }}">
                                {{ Str::limit($item->deskripsi_singkat, 90) }}
                            </p>
                        @endif

                        <div class="flex items-center justify-between gap-2 pt-2.5 border-t {{ $isDarkText ? 'border-gray-200' : 'border-white/20' }}">
                            <div class="min-w-0">
                                <div class="text-xs font-semibold truncate {{ $isDarkText ? 'text-gray-800' : 'text-white' }}">
                                    {{ $item->nama_siswa ?? '-' }}
                                </div>
                                @if(!empty($item->kelas))
                                    <div class="text-[10px] truncate {{ $isDarkText ? 'text-gray-500' : 'text-white/75' }}">
                                        {{ $item->kelas }}
                                    </div>
                                @endif
                            </div>

                            <span class="w-8 h-8 rounded-full shrink-0 flex items-center justify-center transition-all duration-300 group-hover:translate-x-0.5
                                {{ $isDarkText ? 'bg-gray-900 text-white group-hover:bg-[#E6FF66] group-hover:text-gray-900' : 'bg-white/25 text-white backdrop-blur-sm group-hover:bg-[#E6FF66] group-hover:text-gray-900' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif

<style>
    @keyframes kenBurns {
        from { transform: scale(1); }
        to { transform: scale(1.08); }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero-proyek-show {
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
    .hero-blue-overlay {
        background: linear-gradient(
            180deg,
            rgba(7, 94, 168, 0.65) 0%,
            rgba(11, 15, 23, 0.45) 50%,
            rgba(11, 15, 23, 0.88) 100%
        );
    }

    .content-prose p { margin-bottom: 18px; }
    .content-prose strong { font-weight: 700; color: #111827; }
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
        .hero-proyek-show {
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