@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

$heroImage = ($beranda && $beranda->hero_image)
? Storage::url($beranda->hero_image)
: asset('image/heroimage.png');

$karyaList = $proyeks ?? collect();
@endphp

@extends('layouts.app')

@section('title', 'Beranda - PPLG')

@section('content')

{{-- HERO SECTION --}}
<section id="hero-section" data-hero="true" class="hero-container relative rounded-3xl overflow-hidden mb-16 shadow-2xl">
    <img src="{{ $heroImage }}"
        alt="Hero Background"
        class="absolute inset-0 w-full h-full object-cover object-center hero-kenburns">

    <div class="hero-blue-overlay absolute inset-0"></div>

    <div class="relative z-10 flex flex-col justify-between h-full px-6 md:px-14 pt-24 md:pt-40 pb-6 md:pb-8">
        {{-- Teks Utama & CTA --}}
        <div class="max-w-3xl text-white hero-slide-up">
            <h1 class="text-3xl sm:text-6xl leading-[1.15] tracking-[-0.03em] mb-3 hero-title-shadow">
                {{ $beranda->hero_title ?? 'Membangun masa depan lewat kode & inovasi' }}
            </h1>

            <p class="text-sm md:text-base text-white/90 leading-relaxed max-w-lg mb-7">
                {{ $beranda->hero_subtitle ?? 'Jurusan Pengembangan Perangkat Lunak dan Gim mencetak talenta digital siap kerja melalui pembelajaran berbasis proyek nyata.' }}
            </p>

            <a href="{{ route('proyek.index') }}"
                class="inline-flex items-center gap-3 bg-[#E6FF66] hover:bg-[#d8f542] text-gray-900 font-bold text-xs md:text-sm tracking-wide uppercase pl-6 pr-2 py-2 rounded-full transition-all duration-300 shadow-lg hover:scale-105 no-underline">
                <span>Lihat Karya</span>
                <span class="w-8 h-8 rounded-full bg-gray-900 text-[#E6FF66] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
                    </svg>
                </span>
            </a>
        </div>

        {{-- Deretan Card Hasil Karya Siswa --}}
        <div class="mt-10 md:mt-12 -mx-2 px-2 overflow-x-auto pb-2 no-scrollbar hero-slide-up-delay">
            @if($karyaList->isEmpty())
            <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 text-center text-white/85 text-sm">
                Belum ada karya siswa yang dipublikasikan.
            </div>
            @else
            <div class="grid grid-flow-col auto-cols-[230px] md:auto-cols-fr md:grid-flow-row md:grid-cols-4 gap-3.5 md:gap-4">
                @foreach($karyaList->take(4) as $karya)
                @php
                $thumb = $karya->thumbnail ?? null;
                $thumbUrl = $thumb
                ? (Str::startsWith($thumb, ['http://', 'https://', '//']) ? $thumb : Storage::url($thumb))
                : null;

                $linkUrl = (!empty($karya->slug) && $karya->slug !== '#')
                ? route('proyek.show', $karya->slug)
                : route('proyek.index');

                $tanggalRaw = $karya->tanggal ?? $karya->created_at ?? null;
                $bulanTahun = $tanggalRaw
                ? \Carbon\Carbon::parse($tanggalRaw)->locale('id')->translatedFormat('F Y')
                : null;

                $isDarkText = !$thumbUrl;
                @endphp

                <a href="{{ $linkUrl }}"
                    class="hero-karya-card group relative min-h-[260px] rounded-2xl overflow-hidden flex flex-col justify-between p-4 transition-all duration-300 hover:-translate-y-1.5 no-underline bg-white/95 backdrop-blur-md border border-white/60 shadow-lg {{ $isDarkText ? 'text-gray-900' : 'text-white' }}">

                    @if($thumbUrl)
                    <img src="{{ $thumbUrl }}"
                        alt="{{ $karya->judul ?? 'Karya Siswa' }}"
                        class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/40 to-black/10"></div>
                    @endif

                    {{-- BARIS ATAS: KATEGORI & BULAN TAHUN --}}
                    <div class="relative z-10 flex items-start justify-between gap-2">
                        <span class="text-[10px] font-semibold uppercase tracking-wider px-2.5 py-1 rounded-full shrink-0
                                    {{ $isDarkText
                                        ? 'bg-gray-100 text-gray-700'
                                        : 'bg-white/20 text-white backdrop-blur-sm border border-white/30' }}">
                            {{ $karya->kategori ?? 'Karya Siswa' }}
                        </span>

                        @if($bulanTahun)
                        <span class="text-[10px] font-medium px-2 py-1 rounded-full shrink-0
                                        {{ $isDarkText
                                            ? 'bg-gray-100/80 text-gray-600'
                                            : 'bg-black/35 text-white/90 backdrop-blur-sm' }}">
                            {{ $bulanTahun }}
                        </span>
                        @endif
                    </div>

                    {{-- BARIS BAWAH: JUDUL, NAMA SISWA, KELAS --}}
                    <div class="relative z-10 mt-auto pt-3">
                        <h3 class="text-sm font-bold leading-snug line-clamp-2 mb-2.5 {{ $isDarkText ? 'text-gray-900' : 'text-white' }}">
                            {{ $karya->judul ?? 'Proyek Siswa' }}
                        </h3>

                        <div class="flex items-center justify-between gap-2 pt-2 border-t {{ $isDarkText ? 'border-gray-200' : 'border-white/20' }}">
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold truncate {{ $isDarkText ? 'text-gray-800' : 'text-white' }}">
                                    {{ $karya->nama_siswa ?? 'Siswa PPLG' }}
                                </div>
                                @if(!empty($karya->kelas))
                                <div class="text-[10px] truncate {{ $isDarkText ? 'text-gray-500' : 'text-white/75' }}">
                                    {{ $karya->kelas }}
                                </div>
                                @endif
                            </div>

                            <span class="w-6 h-6 rounded-full shrink-0 flex items-center justify-center transition-all duration-300 group-hover:translate-x-0.5
                                        {{ $isDarkText
                                            ? 'bg-gray-900 text-white group-hover:bg-[#E6FF66] group-hover:text-gray-900'
                                            : 'bg-white/25 text-white backdrop-blur-sm group-hover:bg-[#E6FF66] group-hover:text-gray-900' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>

{{-- SECTION TENTANG KAMI --}}
<section id="tentang" class="mb-20 scroll-animate">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

        {{-- Kolom Kiri: Judul, Deskripsi & Statistik --}}
        <div class="lg:col-span-6 flex flex-col">
            <div class="mb-6">
                <h2 class="text-3xl sm:text-4xl font-bold tracking-[-0.03em] leading-[1.15]">
                    <span class="text-[#075EA8]">Tentang</span>
                    <span class="text-gray-900">Kami</span>
                </h2>
                {{-- Ornamen Garis / Titik Selaras dengan Hero --}}
                <div class="flex items-center gap-1.5 mt-3">
                    <span class="w-25 h-1 rounded-full bg-[#075EA8]"></span>
                </div>
            </div>

            {{-- Deskripsi dari Database --}}
            @if($beranda && $beranda->about)
            <div class="text-sm sm:text-xl text-justify text-gray-600 leading-relaxed space-y-4 mb-8">
                {!! $beranda->about !!}
            </div>
            @endif

            {{-- 3 Card Statistik --}}
            <div class="grid grid-cols-3 gap-3 sm:gap-4 mt-auto">
                <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 text-center shadow-sm hover:border-[#075EA8]/20 transition-colors">
                    <div class="text-xl sm:text-2xl font-bold tracking-tight text-[#075EA8] mb-1">
                        {{ $totalSiswa ?? 0 }}
                    </div>
                    <div class="text-[11px] sm:text-xs text-gray-500 font-medium">Siswa Aktif</div>
                </div>
                <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 text-center shadow-sm hover:border-[#075EA8]/20 transition-colors">
                    <div class="text-xl sm:text-2xl font-bold tracking-tight text-[#075EA8] mb-1">
                        {{ $totalWebsite ?? 0 }}
                    </div>
                    <div class="text-[11px] sm:text-xs text-gray-500 font-medium">Karya Website</div>
                </div>
                <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 text-center shadow-sm hover:border-[#075EA8]/20 transition-colors">
                    <div class="text-xl sm:text-2xl font-bold tracking-tight text-[#075EA8] mb-1">
                        {{ $totalGame ?? 0 }}
                    </div>
                    <div class="text-[11px] sm:text-xs text-gray-500 font-medium">Karya Game</div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Card Tab Visi & Misi --}}
        <div class="lg:col-span-6">
            <div class="bg-white border border-gray-100 rounded-3xl shadow-sm overflow-hidden">
                {{-- Header Tab --}}
                <div class="grid grid-cols-2 border-b border-gray-100">
                    <button type="button"
                        onclick="switchTentangTab('visi')"
                        id="tab-btn-visi"
                        class="py-4 text-sm font-bold text-[#075EA8] border-b-2 border-[#075EA8] transition-colors cursor-pointer bg-white">
                        Visi
                    </button>
                    <button type="button"
                        onclick="switchTentangTab('misi')"
                        id="tab-btn-misi"
                        class="py-4 text-sm font-bold text-gray-400 border-b-2 border-transparent hover:text-gray-700 transition-colors cursor-pointer bg-white">
                        Misi
                    </button>
                </div>

                {{-- Isi Tab --}}
                <div class="p-6 sm:p-8 min-h-[240px]">
                    {{-- Konten Visi --}}
                    <div id="tab-content-visi" class="block">
                        <div class="w-11 h-11 rounded-xl bg-[#075EA8]/10 flex items-center justify-center text-[#075EA8] mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9" />
                                <circle cx="12" cy="12" r="5" />
                                <circle cx="12" cy="12" r="1.5" fill="currentColor" />
                            </svg>
                        </div>
                        <div class="text-sm sm:text-xl text-gray-600 leading-relaxed">
                            @if(!empty($profile?->vision))
                            {!! $profile->vision !!}
                            @else
                            Menjadi wadah pengembangan talenta digital di bidang perangkat lunak dan gim yang kolaboratif, adaptif, dan berdaya saing.
                            @endif
                        </div>
                    </div>

                    {{-- Konten Misi --}}
                    <div id="tab-content-misi" class="hidden">
                        <div class="w-11 h-11 rounded-xl bg-[#075EA8]/10 flex items-center justify-center text-[#075EA8] mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="text-sm sm:text-xl text-gray-600 leading-relaxed">
                            @if(!empty($profile?->mission))
                            {!! $profile->mission !!}
                            @else
                            Menyelenggarakan pembelajaran berbasis proyek nyata, meningkatkan kompetensi teknis dan soft skill siswa, serta membangun ekosistem kreatif yang relevan dengan industri.
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- SECTION BERITA TERBARU --}}
<section id="berita" class="mb-20 scroll-animate">
    {{-- Header Berita & Tombol Lihat Semua --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-900">
            <span class="w-2 h-2 rounded-full bg-[#075EA8]"></span>
            Berita Terbaru
        </span>

        <a href="{{ route('berita.index') }}"
            class="inline-flex items-center gap-2 self-start sm:self-auto bg-gray-900 hover:bg-[#E6FF66] text-white hover:text-gray-900 text-[11px] font-bold uppercase tracking-wider px-5 py-2.5 rounded-full transition-all duration-300 no-underline shadow-sm">
            <span>Lihat Semua Berita</span>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H7M17 7V17" />
            </svg>
        </a>
    </div>

    {{-- Grid Card Berita (Gaya Poster Portrait) --}}
    @if($news->isEmpty())
    <div class="bg-white rounded-3xl p-10 text-center border border-gray-100 shadow-sm">
        <p class="text-sm text-gray-500">Belum ada berita yang dipublikasikan.</p>
    </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($news->take(3) as $item)
        @php
        $thumb = $item->thumbnail ?? $item->photo_landscape ?? $item->photo_square ?? null;
        $thumbUrl = $thumb
        ? (Str::startsWith($thumb, ['http://', 'https://', '//']) ? $thumb : Storage::url($thumb))
        : null;

        $ringkasan = !empty($item->description)
        ? strip_tags($item->description)
        : strip_tags($item->content);
        @endphp

        <a href="{{ route('berita.show', $item->slug) }}"
            class="group relative rounded-3xl overflow-hidden flex flex-col justify-between aspect-[3/4] min-h-[380px] bg-[#0B0F17] text-white shadow-md hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 no-underline">

            {{-- Background Foto Berita --}}
            @if($thumbUrl)
            <img src="{{ $thumbUrl }}"
                alt="{{ $item->title }}"
                class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
            @endif

            {{-- Gradient Overlay Gelap di Bawah --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/45 to-black/10"></div>

            {{-- Baris Atas: Badge Pill Tanggal --}}
            <div class="relative z-10 p-4 flex items-start">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-medium bg-black/50 text-white backdrop-blur-sm border border-white/15">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E6FF66]"></span>
                    {{ $item->created_at->locale('id')->translatedFormat('d M Y') }}
                </span>
            </div>

            {{-- Baris Bawah: Judul, Ringkasan & Link Aksi --}}
            <div class="relative z-10 mt-auto p-4 pt-0 flex flex-col">
                <h3 class="text-base sm:text-lg font-bold tracking-tight leading-snug text-white line-clamp-2 mb-2">
                    {{ $item->title }}
                </h3>

                <p class="text-xs leading-relaxed text-white/80 line-clamp-2 mb-4">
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
    @endif
</section>

<style>
    @keyframes kenBurns {
        from {
            transform: scale(1);
        }

        to {
            transform: scale(1.1);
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

    .hero-container {
        min-height: 580px;
    }

    .hero-kenburns {
        animation: kenBurns 22s ease-in-out infinite alternate;
    }

    .hero-slide-up {
        animation: slideUp 0.8s ease-out;
    }

    .hero-slide-up-delay {
        animation: slideUp 0.9s ease-out 0.2s both;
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

    .hero-karya-card {
        min-height: 185px;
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

    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    @media (max-width: 768px) {
        .hero-container {
            min-height: auto;
            border-radius: 16px;
        }

        .hero-karya-card {
            min-height: 170px;
        }
    }
</style>

<script>
    function switchTentangTab(tab) {
        const btnVisi = document.getElementById('tab-btn-visi');
        const btnMisi = document.getElementById('tab-btn-misi');
        const contentVisi = document.getElementById('tab-content-visi');
        const contentMisi = document.getElementById('tab-content-misi');

        if (tab === 'visi') {
            btnVisi.classList.add('text-[#075EA8]', 'border-[#075EA8]');
            btnVisi.classList.remove('text-gray-400', 'border-transparent');
            btnMisi.classList.add('text-gray-400', 'border-transparent');
            btnMisi.classList.remove('text-[#075EA8]', 'border-[#075EA8]');

            contentVisi.classList.remove('hidden');
            contentMisi.classList.add('hidden');
        } else {
            btnMisi.classList.add('text-[#075EA8]', 'border-[#075EA8]');
            btnMisi.classList.remove('text-gray-400', 'border-transparent');
            btnVisi.classList.add('text-gray-400', 'border-transparent');
            btnVisi.classList.remove('text-[#075EA8]', 'border-[#075EA8]');

            contentMisi.classList.remove('hidden');
            contentVisi.classList.add('hidden');
        }
    }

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