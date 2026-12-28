@extends('admin.layouts.app')

@section('title', 'Edit Beranda - PPLG')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">
    {{-- Header Section --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit Beranda</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui konten halaman beranda.</p>
        </div>
        <a href="{{ route('admin.beranda.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#141414] bg-white border border-[#ECEAE4] rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('admin.beranda.update', $beranda->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 p-4 rounded-2xl">
                <h3 class="text-sm font-bold text-rose-800 mb-1">Terdapat beberapa kesalahan:</h3>
                <ul class="text-sm text-rose-700 list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- NAVBAR CARD --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                <h2 class="text-base font-bold text-white">Navbar</h2>
            </div>

            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Judul Singkat <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           name="title"
                           class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                           value="{{ old('title', $beranda->title ?? '') }}"
                           placeholder="Jurusan Pengembangan Perangkat Lunak dan Gim">
                    <p class="text-xs text-gray-400 mt-1.5">
                        Judul singkat yang tampil di <strong class="text-gray-600">navbar (teks di samping logo)</strong>.
                    </p>
                </div>

                <div class="border border-[#ECEAE4] rounded-2xl p-5 bg-[#F7F6F2]/50">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Logo Navbar</label>
                    <input type="file"
                           name="logo_navbar"
                           accept="image/*"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors cursor-pointer">
                    @if($beranda->logo_navbar)
                        <div class="mt-4 p-4 bg-white rounded-xl border border-[#ECEAE4] inline-block">
                            <p class="text-xs font-semibold text-gray-400 mb-2">Preview saat ini:</p>
                            <img src="{{ Storage::url($beranda->logo_navbar) }}"
                                 alt="logo navbar"
                                 class="h-16 object-contain">
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- HERO SECTION CARD --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                <h2 class="text-base font-bold text-white">Hero Section</h2>
            </div>

            <div class="p-6 space-y-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-3">Hero Image</label>
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <div class="border-2 border-dashed border-[#ECEAE4] bg-[#F7F6F2]/40 rounded-2xl p-6 hover:border-[#F5B800] transition-colors">
                                <input type="file"
                                       name="hero_image"
                                       accept="image/*"
                                       class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors cursor-pointer">
                                <p class="text-xs text-gray-400 mt-2">Format: JPG, PNG, GIF (Maksimal 5MB)</p>
                            </div>
                        </div>

                        <div class="flex-shrink-0">
                            <div class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Preview</div>
                            @if($beranda->hero_image)
                                <img id="heroPreview"
                                     src="{{ Storage::url($beranda->hero_image) }}"
                                     alt="hero preview"
                                     class="h-32 w-56 object-cover rounded-2xl border border-[#ECEAE4] shadow-sm">
                            @else
                                <img id="heroPreview"
                                     src="{{ asset('image/heroimage.png') }}"
                                     alt="hero preview"
                                     class="h-32 w-56 object-cover rounded-2xl border border-[#ECEAE4] shadow-sm">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="border-t border-[#ECEAE4] pt-6 grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Hero Title</label>
                        <input type="text"
                               name="hero_title"
                               value="{{ old('hero_title', $beranda->hero_title ?? '') }}"
                               class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                               placeholder="Masukkan judul hero">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Hero Subtitle</label>
                        <input type="text"
                               name="hero_subtitle"
                               value="{{ old('hero_subtitle', $beranda->hero_subtitle ?? '') }}"
                               class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                               placeholder="Masukkan subjudul hero">
                    </div>
                </div>
            </div>
        </div>

        {{-- ABOUT SECTION CARD --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                <h2 class="text-base font-bold text-white">Tentang Kami</h2>
            </div>
            <div class="p-6">
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Deskripsi</label>
                <textarea name="about"
                          rows="8"
                          class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition font-mono text-sm text-[#141414]"
                          placeholder="Masukkan deskripsi tentang jurusan...">{{ old('about', $beranda->about ?? '') }}</textarea>
                <p class="text-xs text-gray-400 mt-2">HTML diperbolehkan. Server-side sanitasi direkomendasikan untuk keamanan.</p>
            </div>
        </div>

        {{-- FOOTER SECTION CARD --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                <h2 class="text-base font-bold text-white">Footer</h2>
            </div>

            <div class="p-6 space-y-6">
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#D9A000] mb-4">Kontak</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Alamat</label>
                            <textarea name="footer_address"
                                      rows="3"
                                      class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition resize-none"
                                      placeholder="Jl. Contoh No. 123">{{ old('footer_address', $beranda->footer_address ?? '') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Email</label>
                            <input type="email"
                                   name="footer_email"
                                   value="{{ old('footer_email', $beranda->footer_email ?? '') }}"
                                   class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                                   placeholder="email@example.com">
                        </div>
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Telepon</label>
                            <input type="text"
                                   name="footer_phone"
                                   value="{{ old('footer_phone', $beranda->footer_phone ?? '') }}"
                                   class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                                   placeholder="(021) 1234-5678">
                        </div>
                    </div>
                </div>

                <div class="border-t border-[#ECEAE4] pt-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#D9A000] mb-4">Media Sosial</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2 flex items-center gap-2">
                                <i class="bi bi-instagram text-[#D9A000]"></i> Instagram
                            </label>
                            <input type="text"
                                   name="socials[instagram]"
                                   value="{{ old('socials.instagram', $beranda->socials['instagram'] ?? '') }}"
                                   class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                                   placeholder="@username">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2 flex items-center gap-2">
                                <i class="bi bi-tiktok text-[#D9A000]"></i> TikTok
                            </label>
                            <input type="text"
                                   name="socials[tiktok]"
                                   value="{{ old('socials.tiktok', $beranda->socials['tiktok'] ?? '') }}"
                                   class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                                   placeholder="@username">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2 flex items-center gap-2">
                                <i class="bi bi-youtube text-[#D9A000]"></i> YouTube
                            </label>
                            <input type="text"
                                   name="socials[youtube]"
                                   value="{{ old('socials.youtube', $beranda->socials['youtube'] ?? '') }}"
                                   class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                                   placeholder="channel name">
                        </div>
                    </div>
                </div>

                <div class="border-t border-[#ECEAE4] pt-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-[#D9A000] mb-4">Logo Footer</h3>
                    <div class="border border-[#ECEAE4] rounded-2xl p-5 bg-[#F7F6F2]/50">
                        <input type="file"
                               name="logo_footer"
                               accept="image/*"
                               class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors cursor-pointer">
                        @if($beranda->logo_footer)
                            <div class="mt-4 p-4 bg-white rounded-xl border border-[#ECEAE4] inline-block">
                                <p class="text-xs font-semibold text-gray-400 mb-2">Preview saat ini:</p>
                                <img src="{{ Storage::url($beranda->logo_footer) }}"
                                     alt="logo footer"
                                     class="h-20 object-contain">
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl shadow-sm border border-[#ECEAE4] p-6">
            <p class="text-xs text-gray-500">
                <span class="text-rose-500 font-bold">*</span> Wajib diisi
            </p>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.beranda.index') }}"
                   class="px-5 py-2.5 border border-[#ECEAE4] bg-white rounded-xl text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white rounded-xl text-sm font-bold transition-colors shadow-sm cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const heroInput = document.querySelector('input[name="hero_image"]');
    const heroPreview = document.getElementById('heroPreview');

    if (heroInput && heroPreview) {
        heroInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('File harus berupa gambar!');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file maksimal 5MB!');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(ev) {
                heroPreview.src = ev.target.result;
                heroPreview.classList.add('ring-2', 'ring-[#F5B800]');
            }
            reader.readAsDataURL(file);
        });
    }
</script>
@endpush