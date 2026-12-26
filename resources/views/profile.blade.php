@php
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

$profileImage = ($profile && $profile->hero_image)
? (Str::startsWith($profile->hero_image, ['http://', 'https://'])
? $profile->hero_image
: Storage::url($profile->hero_image))
: 'https://images.unsplash.com/photo-1562774053-701939374585?w=1200&q=80&auto=format&fit=crop';

$kaprogPhoto = ($profile && !empty($profile->head_photo))
? (Str::startsWith($profile->head_photo, ['http://', 'https://'])
? $profile->head_photo
: Storage::url($profile->head_photo))
: null;

$facilityList = $facilities ?? collect();
@endphp

@extends('layouts.app')

@section('title', 'Profil Jurusan - PPLG')

@section('content')

{{-- HERO SECTION (Menyatu dengan Navbar Transparan di app.blade.php) --}}
<section id="hero-section" data-hero="true" class="hero-profile relative rounded-3xl overflow-hidden mb-20 shadow-2xl">
    <img src="{{ $profileImage }}"
        alt="Profil Jurusan PPLG"
        class="absolute inset-0 w-full h-full object-cover object-center hero-kenburns">

    <div class="hero-blue-overlay absolute inset-0"></div>

    <div class="relative z-10 flex flex-col justify-center items-center h-full px-6 md:px-14 pt-32 md:pt-44 pb-12 md:pb-16">
        <div class="w-full max-w-3xl mx-auto text-center text-white hero-slide-up">

            <h1 class="text-3xl sm:text-5xl md:text-[52px] font-bold leading-[1.12] tracking-[-0.03em] mb-4 hero-title-shadow">
                Profil Jurusan Pengembangan Perangkat Lunak dan Gim
            </h1>

            <p class="max-w-xl mx-auto text-sm md:text-base text-white/90 leading-relaxed m-0">
                Mencetak talenta digital yang kreatif, kompeten, dan siap bersaing di era industri teknologi modern.
            </p>
        </div>
    </div>
</section>

{{-- 1. SEJARAH JURUSAN (Horizontal Timeline Staggered seperti Referensi) --}}
@php
// Jika nanti ada data $histories / $timelines dari database, otomatis dipakai.
// Jika belum, gunakan data default berikut sebagai contoh tampilan.
$sejarahList = $histories ?? collect([
(object) [
'year' => '2007',
'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&q=80&auto=format&fit=crop',
'offset' => 'top', // naik
'points' => [
'Pembentukan awal kompetensi keahlian bidang teknologi informasi di SMKN 1 Kawali.',
'Fokus utama pada pengenalan perangkat lunak, algoritma dasar, dan jaringan komputer.',
'Mulai mencetak lulusan pertama yang siap berkarya di bidang IT.',
],
],
(object) [
'year' => '2013',
'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&q=80&auto=format&fit=crop',
'offset' => 'bottom', // turun
'points' => [
'Resmi menggunakan kurikulum Rekayasa Perangkat Lunak (RPL) dengan laboratorium komputer yang diperbarui.',
],
],
(object) [
'year' => '2018',
'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=80&auto=format&fit=crop',
'offset' => 'top', // naik
'points' => [
'Memperkuat kerja sama dengan Dunia Usaha dan Dunia Industri (DUDI) untuk program PKL siswa.',
'Penerapan pembelajaran berbasis proyek nyata (Project Based Learning).',
],
],
(object) [
'year' => '2022',
'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600&q=80&auto=format&fit=crop',
'offset' => 'bottom', // turun
'points' => [
'Transformasi resmi dari RPL menjadi Pengembangan Perangkat Lunak dan Gim (PPLG) sesuai Kurikulum Merdeka.',
],
],
(object) [
'year' => '2026',
'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=600&q=80&auto=format&fit=crop',
'offset' => 'top', // naik
'points' => [
'Terus berinovasi mencetak talenta digital di bidang Web, Mobile App, UI/UX, dan Game Development.',
'Aktif menampilkan berbagai karya unggulan siswa melalui portal resmi jurusan.',
],
],
]);
@endphp

<section id="sejarah" class="mb-24 scroll-animate">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-[-0.03em] leading-[1.15] text-gray-900 m-0">
                Sejarah Jurusan
            </h2>
            <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-900 mb-3">
                
                Pengembangan Perangkat Lunak dan Gim (PPLG)
            </span>
        </div>

        <p class="text-xs sm:text-sm text-gray-500 m-0 max-w-xs sm:text-right">
            Geser ke samping untuk melihat jejak langkah perkembangan jurusan dari masa ke masa.
        </p>
    </div>

    {{-- Horizontal Timeline Container --}}
    <div class="relative -mx-4 px-4 sm:mx-0 sm:px-0">
        <div class="flex gap-5 sm:gap-6 overflow-x-auto pb-6 no-scrollbar snap-x snap-mandatory items-start">
            @foreach($sejarahList as $index => $item)
            @php
            $isDown = isset($item->offset) ? ($item->offset === 'bottom') : ($index % 2 === 1);
            $imgUrl = !empty($item->image)
            ? (Str::startsWith($item->image, ['http://', 'https://']) ? $item->image : Storage::url($item->image))
            : null;
            $points = $item->points ?? (!empty($item->description) ? [$item->description] : []);
            @endphp

            <div class="group shrink-0 w-[230px] sm:w-[250px] lg:w-[260px] snap-start flex flex-col {{ $isDown ? 'mt-16 sm:mt-24' : 'mt-0' }}">
                {{-- Foto Vertikal + Angka Tahun Besar di Bawah (Ukuran Seragam) --}}
                <div class="relative w-full aspect-[3/4] overflow-hidden rounded-[10px] bg-[#0B0F17] mb-4 shadow-md">
                    @if($imgUrl)
                    <img src="{{ $imgUrl }}"
                        alt="Sejarah PPLG {{ $item->year }}"
                        class="w-full h-full object-cover object-center transition-transform duration-500 group-hover:scale-105">
                    @endif

                    {{-- Overlay Gradien Bawah agar angka tahun selalu jelas --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/15 to-transparent"></div>

                    {{-- Angka Tahun Besar --}}
                    <span class="absolute bottom-3 left-4 text-4xl sm:text-5xl font-bold tracking-[-0.04em] text-white leading-none select-none group-hover:text-[#E6FF66] transition-colors duration-300">
                        {{ $item->year }}
                    </span>
                </div>

                {{-- Poin-poin Penjelasan di Bawah Foto --}}
                @if(!empty($points))
                <ul class="space-y-2.5 m-0 p-0 list-none">
                    @foreach($points as $point)
                    <li class="flex items-start gap-2 text-xs leading-relaxed text-gray-600">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#075EA8] mt-1.5 shrink-0"></span>
                        <span>{{ $point }}</span>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 2. VISI & MISI JURUSAN --}}
<section id="visi-misi" class="mb-20 scroll-animate">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-900 mb-3">
                <span class="w-2 h-2 rounded-full bg-[#075EA8]"></span>
                Arah &amp; Komitmen
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-[-0.03em] text-gray-900 m-0">
                Visi &amp; Misi Jurusan
            </h2>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- VISI (Putih) --}}
        <div class="group bg-white border border-gray-100 rounded-3xl p-7 sm:p-9 flex flex-col justify-between shadow-sm hover:-translate-y-1.5 hover:border-[#075EA8]/20 transition-all duration-300">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#075EA8]/10 text-[#075EA8]">
                        01 / Visi
                    </span>
                    <div class="w-11 h-11 rounded-full bg-[#075EA8]/10 text-[#075EA8] flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-2xl font-bold tracking-tight text-gray-900 mb-3">Visi</h3>
                <div class="text-gray-600 text-sm sm:text-base leading-relaxed">
                    @if(!empty($profile?->vision))
                    {!! $profile->vision !!}
                    @else
                    Menjadi jurusan unggulan dalam pengembangan perangkat lunak dan gim yang berkarakter, kompeten, inovatif, serta berdaya saing global.
                    @endif
                </div>
            </div>
        </div>

        {{-- MISI (Neon Lime - Aksen khas Home) --}}
        <div class="group bg-[#E6FF66] rounded-3xl p-7 sm:p-9 flex flex-col justify-between shadow-sm hover:-translate-y-1.5 transition-all duration-300">
            <div>
                <div class="flex items-center justify-between mb-6">
                    <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-gray-900/10 text-gray-900">
                        02 / Misi
                    </span>
                    <div class="w-11 h-11 rounded-full bg-gray-900 text-[#E6FF66] flex items-center justify-center transition-transform duration-300 group-hover:scale-110">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-2xl font-bold tracking-tight text-gray-900 mb-3">Misi</h3>
                <div class="text-gray-900/85 text-sm sm:text-base leading-relaxed">
                    @if(!empty($profile?->mission))
                    {!! $profile->mission !!}
                    @else
                    Menyelenggarakan pendidikan vokasi berbasis proyek nyata, membangun budaya riset dan inovasi digital, serta menjalin kemitraan strategis dengan dunia industri.
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. SAMBUTAN KEPALA PROGRAM KEAHLIAN --}}
<section id="sambutan" class="mb-20 scroll-animate">
    <div class="bg-[#0B0F17] text-white rounded-3xl overflow-hidden shadow-xl border border-white/10">
        <div class="grid grid-cols-1 lg:grid-cols-12 items-stretch">
            {{-- Foto Kepala Program --}}
            <div class="lg:col-span-5 relative min-h-[300px] sm:min-h-[360px] lg:min-h-full">
                @if($kaprogPhoto)
                <img src="{{ $kaprogPhoto }}"
                    alt="{{ $profile?->head_name ?? 'Kepala Program Keahlian PPLG' }}"
                    class="absolute inset-0 w-full h-full object-cover object-top">
                <div class="absolute inset-0 bg-gradient-to-t from-[#0B0F17] via-transparent to-transparent lg:bg-gradient-to-r lg:from-transparent lg:to-[#0B0F17]"></div>
                @else
                <div class="absolute inset-0 flex flex-col items-center justify-center p-8 text-center"
                    style="background: linear-gradient(135deg, #075EA8 0%, #0B0F17 100%);">
                    <div class="w-24 h-24 rounded-full bg-[#E6FF66]/15 border-2 border-[#E6FF66]/40 flex items-center justify-center text-[#E6FF66] text-4xl font-bold mb-4">
                        {{ strtoupper(substr($profile?->head_name ?? 'K', 0, 1)) }}
                    </div>
                    <span class="text-xs font-semibold uppercase tracking-widest text-white/70">
                        Kepala Program Keahlian
                    </span>
                </div>
                @endif
            </div>

            {{-- Teks Sambutan --}}
            <div class="lg:col-span-7 p-7 sm:p-10 lg:p-12 flex flex-col justify-center">
                <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.18em] uppercase text-[#E6FF66] mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#E6FF66]"></span>
                    Sambutan Kepala Program Keahlian
                </span>

                <div class="relative mb-6">
                    <svg class="w-8 h-8 text-[#E6FF66]/25 mb-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                    </svg>
                    <div class="text-white/85 text-sm sm:text-base leading-[1.8]">
                        @if(!empty($profile?->head_message))
                        {!! $profile->head_message !!}
                        @else
                        Selamat datang di portal resmi Jurusan Pengembangan Perangkat Lunak dan Gim (PPLG). Di era transformasi digital saat ini, kami berkomitmen untuk membekali setiap peserta didik dengan keterampilan teknis yang relevan, karakter yang kuat, serta semangat kolaborasi agar mampu menjadi pencipta solusi teknologi di masa depan.
                        @endif
                    </div>
                </div>

                <div class="pt-5 border-t border-white/10">
                    <h3 class="text-lg font-bold text-white m-0">
                        {{ $profile?->head_name ?? 'Kepala Program Keahlian PPLG' }}
                    </h3>
                    <p class="text-xs text-[#E6FF66] font-medium mt-1 m-0">
                        {{ $profile?->head_title ?? 'Kepala Program Keahlian PPLG' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. GURU JURUSAN PPLG --}}
<section id="guru" class="mb-20 scroll-animate">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 mb-8 items-end">
        <div class="lg:col-span-6">
            <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-900 mb-3">
                <span class="w-2 h-2 rounded-full bg-[#075EA8]"></span>
                Tim Pengajar
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-[-0.03em] text-gray-900 m-0">
                {{ $profile?->staff_title ?? 'Guru Jurusan PPLG' }}
            </h2>
        </div>

        <div class="lg:col-span-6 lg:text-right">
            <p class="text-gray-500 text-sm md:text-base m-0">
                {{ $profile?->staff_subtitle ?? 'Kenali tenaga pendidik yang berdedikasi membimbing siswa PPLG.' }}
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($staffs ?? [] as $staff)
        <article class="group relative rounded-3xl overflow-hidden bg-[#0B0F17] aspect-[3/4] min-h-[340px] shadow-sm hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300">
            @if($staff->photo)
            <img src="{{ Storage::url($staff->photo) }}"
                alt="{{ $staff->name }}"
                class="absolute inset-0 w-full h-full object-cover object-top transition-transform duration-700 group-hover:scale-105">
            <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/30 to-transparent"></div>
            @else
            <div class="absolute inset-0 flex items-center justify-center"
                style="background: linear-gradient(135deg, #075EA8 0%, #0B0F17 100%);">
                <span class="text-[#E6FF66] font-bold text-6xl transition-transform duration-500 group-hover:scale-110">
                    {{ strtoupper(substr($staff->name, 0, 1)) }}
                </span>
            </div>
            @endif

            <div class="relative z-10 h-full flex flex-col justify-end p-6 text-white">
                <span class="inline-block w-fit text-[10px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-black/50 backdrop-blur-sm border border-white/15 text-[#E6FF66] mb-2.5">
                    {{ $staff->position ?? 'Guru PPLG' }}
                </span>
                <h3 class="text-lg font-bold tracking-tight leading-snug m-0">
                    {{ $staff->name }}
                </h3>
            </div>
        </article>
        @empty
        <div class="col-span-full bg-white rounded-3xl p-10 text-center border border-gray-100 shadow-sm text-gray-500 text-sm">
            Belum ada data guru. Silakan tambahkan dari halaman admin.
        </div>
        @endforelse
    </div>
</section>

{{-- 5. FASILITAS JURUSAN (Full-Width Auto-Scroll Slider) --}}
@php
$sliderFacilities = ($facilityList && $facilityList->isNotEmpty())
? $facilityList->values()->map(function ($facility) {
$fPhoto = $facility->photo ?? $facility->image ?? null;
$fPhotoUrl = $fPhoto
? (Str::startsWith($fPhoto, ['http://', 'https://']) ? $fPhoto : Storage::url($fPhoto))
: 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1600&q=80&auto=format&fit=crop';

return (object) [
'title' => $facility->name ?? $facility->title ?? 'Fasilitas PPLG',
'desc' => $facility->description ?? 'Fasilitas pendukung kegiatan belajar mengajar dan praktik siswa PPLG.',
'image' => $fPhotoUrl,
];
})
: collect([
(object) [
'title' => 'Laboratorium Komputer',
'desc' => 'Dilengkapi PC spesifikasi modern untuk pemrograman web, mobile, basis data, dan pengembangan gim.',
'image' => 'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=1600&q=80&auto=format&fit=crop',
],
(object) [
'title' => 'Jaringan Internet Cepat',
'desc' => 'Akses internet stabil berkecepatan tinggi di area laboratorium untuk riset dan kolaborasi berbasis cloud.',
'image' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=1600&q=80&auto=format&fit=crop',
],
(object) [
'title' => 'Ruang Studio & Presentasi',
'desc' => 'Ruang diskusi, presentasi proyek siswa, dan kolaborasi tim dengan layar proyektor interaktif.',
'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1600&q=80&auto=format&fit=crop',
],
]);
@endphp

<section id="fasilitas" class="mb-20 scroll-animate">
    {{-- Header Section --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 mb-8 items-end">
        <div class="lg:col-span-6">
            <span class="inline-flex items-center gap-2 text-xs font-bold tracking-[0.18em] uppercase text-gray-900 mb-3">
                <span class="w-2 h-2 rounded-full bg-[#075EA8]"></span>
                Sarana &amp; Prasarana
            </span>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-[-0.03em] text-gray-900 m-0">
                {{ $profile?->facility_title ?? 'Fasilitas Jurusan' }}
            </h2>
        </div>

        <div class="lg:col-span-6 lg:text-right">
            <p class="text-gray-500 text-sm md:text-base m-0">
                {{ $profile?->facility_subtitle ?? 'Ruang praktik dan perangkat modern pendukung pembelajaran siswa.' }}
            </p>
        </div>
    </div>

    {{-- Full-Width Auto-Scroll Slider --}}
    <div class="relative w-full overflow-hidden rounded-3xl shadow-xl bg-[#0B0F17] group"
        id="facility-slider-wrapper">

        {{-- Track Slide (Menyamping) --}}
        <div id="facility-slider-track"
            class="flex transition-transform duration-700 ease-in-out">
            @foreach($sliderFacilities as $index => $f)
            <div class="relative w-full shrink-0 h-[360px] sm:h-[460px] md:h-[540px] lg:h-[600px]">
                <img src="{{ $f->image }}"
                    alt="{{ $f->title }}"
                    class="w-full h-full object-cover object-center">

                {{-- Overlay Gradien agar teks selalu terbaca --}}
                <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/35 to-black/10"></div>

                {{-- Info Fasilitas di Bawah Kiri --}}
                <div class="absolute bottom-0 left-0 right-0 p-6 sm:p-10 md:p-14 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div class="max-w-2xl text-white">
                        <span class="inline-flex items-center gap-2 text-[11px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/45 backdrop-blur-sm border border-white/15 text-[#E6FF66] mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#E6FF66]"></span>
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }} / {{ str_pad($sliderFacilities->count(), 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <h3 class="text-2xl sm:text-3xl md:text-4xl font-bold tracking-tight mb-2 m-0">
                            {{ $f->title }}
                        </h3>
                        <p class="text-sm sm:text-base text-white/85 leading-relaxed m-0">
                            {{ $f->desc }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Tombol Panah Kiri & Kanan (Muncul saat di-hover di desktop) --}}
        @if($sliderFacilities->count() > 1)
        <button type="button"
            onclick="moveFacilitySlide(-1)"
            aria-label="Sebelumnya"
            class="absolute left-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/40 hover:bg-[#E6FF66] text-white hover:text-gray-900 backdrop-blur-md border border-white/20 flex items-center justify-center transition-all duration-300 opacity-100 md:opacity-0 md:group-hover:opacity-100 cursor-pointer">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
        </button>

        <button type="button"
            onclick="moveFacilitySlide(1)"
            aria-label="Berikutnya"
            class="absolute right-4 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/40 hover:bg-[#E6FF66] text-white hover:text-gray-900 backdrop-blur-md border border-white/20 flex items-center justify-center transition-all duration-300 opacity-100 md:opacity-0 md:group-hover:opacity-100 cursor-pointer">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        {{-- Indikator Dots di Bawah Kanan --}}
        <div class="absolute bottom-6 right-6 sm:bottom-10 sm:right-10 md:right-14 flex items-center gap-2 z-10">
            @foreach($sliderFacilities as $index => $f)
            <button type="button"
                onclick="goToFacilitySlide({{ $index }})"
                aria-label="Slide {{ $index + 1 }}"
                class="facility-dot h-2 rounded-full transition-all duration-300 cursor-pointer border-0 {{ $index === 0 ? 'w-8 bg-[#E6FF66]' : 'w-2 bg-white/50 hover:bg-white' }}">
            </button>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- Script Auto-Scroll Slider Fasilitas --}}
<script>
    (function() {
        const track = document.getElementById('facility-slider-track');
        const wrapper = document.getElementById('facility-slider-wrapper');
        const dots = document.querySelectorAll('.facility-dot');
        if (!track || track.children.length <= 1) return;

        const totalSlides = track.children.length;
        let currentIndex = 0;
        let autoScrollTimer = null;
        const intervalMs = 4000; // Otomatis geser setiap 4 detik

        function updateSlider() {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
            dots.forEach((dot, idx) => {
                if (idx === currentIndex) {
                    dot.classList.add('w-8', 'bg-[#E6FF66]');
                    dot.classList.remove('w-2', 'bg-white/50');
                } else {
                    dot.classList.remove('w-8', 'bg-[#E6FF66]');
                    dot.classList.add('w-2', 'bg-white/50');
                }
            });
        }

        window.moveFacilitySlide = function(step) {
            currentIndex = (currentIndex + step + totalSlides) % totalSlides;
            updateSlider();
            resetTimer();
        };

        window.goToFacilitySlide = function(index) {
            currentIndex = index;
            updateSlider();
            resetTimer();
        };

        function startTimer() {
            autoScrollTimer = setInterval(() => {
                currentIndex = (currentIndex + 1) % totalSlides;
                updateSlider();
            }, intervalMs);
        }

        function resetTimer() {
            clearInterval(autoScrollTimer);
            startTimer();
        }

        // Jeda auto-scroll saat mouse diarahkan ke gambar
        if (wrapper) {
            wrapper.addEventListener('mouseenter', () => clearInterval(autoScrollTimer));
            wrapper.addEventListener('mouseleave', startTimer);
        }

        startTimer();
    })();
</script>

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

    .hero-profile {
        min-height: 440px;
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
        background: linear-gradient(180deg,
                rgba(7, 94, 168, 0.92) 0%,
                rgba(14, 116, 194, 0.72) 45%,
                rgba(14, 116, 194, 0.25) 100%);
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
        .hero-profile {
            min-height: 360px;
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