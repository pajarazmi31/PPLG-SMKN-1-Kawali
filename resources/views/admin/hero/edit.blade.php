@extends('admin.layouts.app')

@section('title', 'Pengaturan Hero Berita - PPLG')

@section('content')
<div class="max-w-4xl mx-auto px-2 sm:px-0 py-2">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Pengaturan Tampilan
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Pengaturan Hero Berita</h1>
            <p class="text-sm text-gray-500 mt-1">Atur judul, subjudul, dan gambar hero untuk halaman berita.</p>
        </div>

        <a href="{{ route('admin.berita.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#ECEAE4] text-sm font-semibold text-[#141414] hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <div class="font-bold mb-1">Terjadi kesalahan:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-6 md:p-8">
        <form action="{{ route('admin.hero.update', 'berita') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label for="hero_judul" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                    Judul Hero <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="hero_judul" name="hero_judul"
                       class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                       value="{{ old('hero_judul', $pengaturan->hero_judul) }}" required>
            </div>

            <div>
                <label for="hero_subjudul" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                    Subjudul Hero
                </label>
                <textarea id="hero_subjudul" name="hero_subjudul" rows="3"
                          class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                          placeholder="Deskripsi singkat tentang halaman berita.">{{ old('hero_subjudul', $pengaturan->hero_subjudul) }}</textarea>
            </div>

            <div class="grid md:grid-cols-[1fr,auto] gap-5 items-start">
                <div>
                    <label for="hero_background" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Gambar Background Hero
                    </label>
                    <input type="file" id="hero_background" name="hero_background" accept="image/*"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
                    <p class="text-xs text-gray-400 mt-1.5">
                        Opsional. Kosongkan jika tidak ingin mengubah. Disarankan rasio 16:9, maksimal 2MB.
                    </p>
                </div>

                @if($pengaturan->hero_background)
                    <div class="mt-2 md:mt-0">
                        <span class="block text-xs font-semibold text-gray-500 mb-1.5">Preview saat ini:</span>
                        <img src="{{ Storage::url($pengaturan->hero_background) }}"
                             alt="Hero Berita"
                             class="w-48 h-28 md:w-64 md:h-36 rounded-2xl object-cover border border-[#ECEAE4]">
                    </div>
                @endif
            </div>

            <div class="pt-4 border-t border-[#ECEAE4] flex justify-end gap-3">
                <a href="{{ route('admin.berita.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl border border-[#ECEAE4] bg-white text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold transition shadow-sm">
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection