@extends('admin.layouts.app')

@section('title', 'Kelola Beranda - PPLG')

@section('content')
<div class="max-w-6xl mx-auto px-2 sm:px-0 py-2 space-y-6">

    {{-- Flash message --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium flex items-center gap-2">
            <i class="bi bi-check-circle-fill text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Kelola Beranda</h1>
            <p class="text-sm text-gray-500 mt-1">
                Atur konten yang tampil di halaman beranda website.
            </p>
        </div>

        <a href="{{ route('admin.beranda.edit', $beranda->id) }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-5 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
            <i class="bi bi-pencil-square"></i>
            <span>Edit Beranda</span>
        </a>
    </div>

    {{-- Card: Petunjuk singkat --}}
    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] p-6 sm:p-8 space-y-5">
        <div>
            <h2 class="text-lg font-bold text-[#141414] flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                Panduan Singkat
            </h2>
            <p class="text-sm text-gray-500 mt-1.5 leading-relaxed">
                Halaman ini dibuat lebih ringkas. Untuk mengubah konten yang tampil di beranda
                (judul, subjudul, dan gambar hero), silakan klik tombol <span class="font-semibold text-[#141414]">Edit Beranda</span>.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-2xl p-5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#D9A000] mb-2 flex items-center gap-1.5">
                    <i class="bi bi-sliders"></i>
                    Yang bisa diubah
                </div>
                <div class="text-sm text-gray-600 leading-relaxed">
                    Hero Title, Hero Subtitle, Hero Image, Navbar, Tentang Kami, dan Footer.
                </div>
            </div>

            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-2xl p-5 flex flex-col">
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#D9A000] mb-2 flex items-center gap-1.5">
                    <i class="bi bi-box-arrow-up-right"></i>
                    Cek tampilan public
                </div>
                <div class="text-sm text-gray-600 leading-relaxed">
                    Setelah update, cek hasilnya di halaman beranda public.
                </div>
                <div class="mt-auto pt-4">
                    <a href="{{ route('home') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-[#ECEAE4] rounded-xl text-xs font-bold text-[#141414] hover:bg-[#F7F6F2] transition-colors">
                        <i class="bi bi-globe2"></i>
                        <span>Lihat Beranda Public</span>
                    </a>
                </div>
            </div>

            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-2xl p-5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-[#D9A000] mb-2 flex items-center gap-1.5">
                    <i class="bi bi-info-circle"></i>
                    Catatan
                </div>
                <div class="text-sm text-gray-600 leading-relaxed">
                    Ringkasan di bawah hanya informasi singkat untuk memastikan konten sudah terisi.
                </div>
            </div>
        </div>
    </div>

    {{-- Card: Ringkasan konten --}}
    @php
        $title = $beranda->hero_title ?? null;
        $subtitle = $beranda->hero_subtitle ?? null;
        $hasHeroImage = (bool) ($beranda->hero_image ?? null);
        $updatedAt = optional($beranda->updated_at);
    @endphp

    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] p-6 sm:p-8 space-y-5">
        <h2 class="text-lg font-bold text-[#141414] flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
            Ringkasan Beranda
        </h2>

        <div class="grid md:grid-cols-3 gap-4">
            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/40 rounded-2xl p-5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Hero Title</div>
                <div class="text-sm font-bold text-[#141414]">
                    {{ $title ? \Illuminate\Support\Str::limit($title, 60) : 'Belum diisi' }}
                </div>
            </div>

            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/40 rounded-2xl p-5">
                <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Hero Subtitle</div>
                <div class="text-sm text-gray-600">
                    {{ $subtitle ? \Illuminate\Support\Str::limit($subtitle, 80) : 'Belum diisi' }}
                </div>
            </div>

            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/40 rounded-2xl p-5 flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-1.5">Hero Image</div>
                    <div class="text-sm font-bold text-[#141414]">
                        {{ $hasHeroImage ? 'Sudah ada' : 'Belum ada' }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1.5">
                        <span class="font-semibold">Diperbarui:</span>
                        {{ $updatedAt ? $updatedAt->format('d M Y H:i') : '-' }}
                    </div>
                </div>

                @if($hasHeroImage)
                    <img src="{{ Storage::url($beranda->hero_image) }}"
                         alt="hero"
                         class="h-16 w-24 object-cover rounded-xl border border-[#ECEAE4] shrink-0">
                @endif
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-[#ECEAE4]">
            <p class="text-xs text-gray-500">
                Untuk detail lengkap, silakan buka halaman edit.
            </p>

            <a href="{{ route('admin.beranda.edit', $beranda->id) }}"
               class="inline-flex items-center justify-center px-6 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
                Edit Sekarang
            </a>
        </div>
    </div>

    {{-- Alert overlay --}}
    @if(session('error'))
        <div class="fixed top-20 right-8 z-50 animate-fade-in">
            <div class="bg-rose-600 text-white px-5 py-3.5 rounded-2xl shadow-xl flex items-center gap-2.5 text-sm font-semibold">
                <i class="bi bi-x-circle-fill"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif
</div>
@endsection

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.3s ease; }
</style>
@endpush

@push('scripts')
<script>
    setTimeout(() => {
        document.querySelectorAll('.animate-fade-in').forEach(alert => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
</script>
@endpush