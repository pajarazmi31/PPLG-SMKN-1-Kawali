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
            <div class="hero-container relative w-full rounded-lg md:rounded-xl lg:rounded-2xl overflow-hidden shadow-lg group"
                 style="animation: fadeIn 0.8s ease-out;">

                @php $heroImage = $proyek->thumbnail; @endphp

                @if($heroImage)
                    <img src="{{ $imgUrl($heroImage) }}"
                         class="w-full h-full object-cover opacity-90 transition-all duration-700 group-hover:scale-105"
                         alt="{{ $proyek->judul }}">
                @endif

                {{-- SOFT DARK OVERLAY (NATURAL, TIDAK ABU TERANG) --}}
                <div class="absolute inset-0 bg-gradient-to-b from-black/10 via-black/15 to-black/35"></div>

                <div class="absolute inset-0 flex items-end">
                    <div class="w-full px-4 sm:px-6 md:px-8 pb-5 md:pb-8">
                        <h1 class="hero-title text-xl sm:text-2xl md:text-3xl font-bold text-white leading-tight drop-shadow-xl transition-transform duration-500 group-hover:translate-x-2"
                            style="animation: slideUp 0.8s ease-out 0.2s both;">
                            {{ $proyek->judul ?? '-' }}
                        </h1>

                        {{-- ✅ TAMPILKAN DESKRIPSI SINGKAT DI HERO --}}
                        @if(!empty($proyek->deskripsi_singkat))
                            <p class="text-white/95 mt-2 text-sm md:text-base leading-relaxed transition-all duration-500 group-hover:translate-x-2"
                               style="animation: slideUp 0.8s ease-out 0.25s both;">
                                {{ $proyek->deskripsi_singkat }}
                            </p>
                        @endif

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

    {{-- DETAIL SECTION --}}
    <section class="pt-8 md:pt-10 pb-20 md:pb-28">
        <div class="max-w-6xl mx-auto px-6"
             style="animation: fadeInUp 0.8s ease-out 0.4s both;">

            <div class="mb-5 md:mb-6">
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900">Deskripsi Lengkap</h2>
            </div>

            <div class="space-y-4 md:space-y-5 text-sm md:text-base text-gray-700">
                <div class="prose prose-sm sm:prose max-w-none leading-relaxed">
                    {!! $proyek->deskripsi ?: '<p class="text-gray-400">Deskripsi belum tersedia.</p>' !!}
                </div>

                @if(!empty($proyek->link_demo))
                    <div class="pt-3 md:pt-4">
                        <p class="text-gray-900 font-normal text-sm md:text-base italic">
                            Link Demo :
                            <a href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer"
                               class="text-orange-accent hover:text-orange-600 transition hover:translate-x-1 inline-block underline">
                                {{ $proyek->link_demo }}
                            </a>
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </section>

    {{-- REKOMENDASI PROYEK --}}
    @if(isset($relatedProyeks) && $relatedProyeks->count())
        <section class="pb-10 md:pb-16">
            <div class="max-w-6xl mx-auto px-6"
                 style="animation: fadeInUp 0.8s ease-out 0.55s both;">

                <h2 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 mb-6">
                    {{ $relatedTitle ?? 'Proyek Lainnya Yang Mungkin Anda Suka' }}
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach (
                        $relatedProyeks
                            ->sortByDesc('created_at')
                            ->take(10)
                            ->shuffle()
                            ->take(3)
                        as $item
                    )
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

                                {{-- ✅ TAMPILKAN DESKRIPSI SINGKAT DI CARD --}}
                                @if(!empty($item->deskripsi_singkat))
                                    <p class="text-xs text-gray-600 mt-2 line-clamp-2 leading-relaxed">
                                        {{ Str::limit($item->deskripsi_singkat, 100) }}
                                    </p>
                                @endif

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
    .hero-container { height: 280px; }

    @media (max-width: 640px){
        .hero-container { height: 220px; }
    }

    @media (min-width: 1025px){
        .hero-container { height: 370px; }
    }

    /* LINE CLAMP untuk deskripsi singkat di card */
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
</style>
@endsection