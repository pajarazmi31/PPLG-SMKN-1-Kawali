@extends('admin.layouts.app')

@section('title', 'Tambah Foto Galeri - PPLG')

@section('content')
@php
    $pageTitle = 'Tambah Data Galeri';
    $submitText = 'Tambah Data';
    $formAction = route('admin.gallery.store');
    $defaultCategory = old('category', 'kegiatan');

    $inputId = 'galleryImageInputCreate';
    $previewId = 'galleryImagePreviewCreate';
    $placeholderId = 'galleryUploadPlaceholderCreate';
@endphp

<div class="max-w-4xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header + Kembali --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">{{ $pageTitle }}</h1>
        </div>

        <a href="{{ route('admin.gallery.index', ['category' => $defaultCategory]) }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-[#ECEAE4] text-[#141414] text-sm font-semibold rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Error --}}
    @if ($errors->any())
        <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 text-sm px-4 py-3 rounded-2xl">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-6 sm:p-8">
        <form action="{{ $formAction }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="galleryFormCreate"
              novalidate>
            @csrf

            {{-- Gambar --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto 1 [Landscape]</label>

                <div class="border-2 border-dashed border-[#ECEAE4] hover:border-[#F5B800] rounded-2xl bg-[#F7F6F2] hover:bg-[#F5B800]/5 text-center overflow-hidden transition-colors" style="height: 360px;">
                    <input type="file"
                           name="image"
                           accept="image/*"
                           id="{{ $inputId }}"
                           class="hidden">

                    <label for="{{ $inputId }}" class="cursor-pointer h-full flex items-center justify-center">
                        <div id="{{ $placeholderId }}">
                            <div class="text-gray-400 mb-2">
                                <i class="bi bi-image text-4xl"></i>
                            </div>
                            <p class="text-gray-600 text-sm font-semibold">Klik untuk upload foto</p>
                            <p class="text-gray-400 text-xs mt-1">Rekomendasi orientasi Landscape</p>
                        </div>

                        <div id="{{ $previewId }}" class="hidden h-full w-full">
                            <img src="" alt="Preview" class="h-full w-full object-cover">
                        </div>
                    </label>
                </div>

                <p class="text-xs text-gray-400 mt-2">
                    Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                </p>
            </div>

            {{-- Judul --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Judul</label>
                <input type="text"
                       name="title"
                       id="galleryTitleInput"
                       value="{{ old('title') }}"
                       class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                       placeholder="Masukkan judul foto">
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Deskripsi (opsional)</label>
                <textarea name="description" rows="3"
                          class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                          placeholder="Masukkan deskripsi">{{ old('description') }}</textarea>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Kategori</label>
                <select name="category"
                        id="galleryCategorySelect"
                        class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
                    <option value="kegiatan" {{ $defaultCategory == 'kegiatan' ? 'selected' : '' }}>Kegiatan</option>
                    <option value="prestasi" {{ $defaultCategory == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                </select>
            </div>

            <div class="pt-4">
                <button type="submit"
                        class="w-full py-3.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
                    {{ $submitText }}
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Validasi Form --}}
<div id="galleryInvalidModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-gallery-modal></div>

    <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-[#ECEAE4] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#ECEAE4] bg-[#F7F6F2]">
            <h3 class="text-base font-bold text-[#141414]">Form belum lengkap</h3>
        </div>

        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#F5B800]/20 flex items-center justify-center shrink-0">
                    <i class="bi bi-exclamation-triangle-fill text-[#D9A000] text-lg"></i>
                </div>

                <div class="min-w-0 w-full">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Ada beberapa field yang wajib diisi sebelum submit:
                    </p>

                    <ul id="galleryInvalidList" class="mt-3 space-y-2 text-sm text-gray-700"></ul>

                    <p class="text-xs text-gray-400 mt-4">
                        Isi dulu datanya, baru klik tombol <span class="font-semibold text-[#141414]">Tambah Data</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex justify-end">
            <button type="button"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] transition-colors"
                    data-close-gallery-modal>
                Oke
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const input = document.getElementById(@json($inputId));
    const preview = document.getElementById(@json($previewId));
    const placeholder = document.getElementById(@json($placeholderId));

    if (input && preview && placeholder) {
        input.addEventListener('change', function (e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function (evt) {
                const img = preview.querySelector('img');
                img.src = evt.target.result;
                placeholder.classList.add('hidden');
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        });
    }

    const form = document.getElementById('galleryFormCreate');
    const modal = document.getElementById('galleryInvalidModal');
    const list = document.getElementById('galleryInvalidList');
    const titleInput = document.getElementById('galleryTitleInput');
    const categorySelect = document.getElementById('galleryCategorySelect');

    if (!form || !modal || !list) return;

    const openModal = (missing) => {
        list.innerHTML = '';
        missing.forEach((item) => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-2';
            li.innerHTML = `<span class="mt-0.5 w-5 h-5 rounded-full bg-[#F5B800]/20 text-[#9A6F00] flex items-center justify-center text-xs font-bold">!</span><span>${item}</span>`;
            list.appendChild(li);
        });
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    modal.addEventListener('click', (e) => {
        if (e.target.matches('[data-close-gallery-modal]')) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            e.preventDefault();
            closeModal();
        }
    });

    form.addEventListener('submit', function (e) {
        const missing = [];
        const file = input?.files?.[0] ?? null;
        const title = (titleInput?.value || '').trim();
        const category = (categorySelect?.value || '').trim();

        if (!file) missing.push('Foto wajib diupload.');
        if (!title) missing.push('Judul wajib diisi.');
        if (!category) missing.push('Kategori wajib dipilih.');

        if (missing.length > 0) {
            e.preventDefault();
            openModal(missing);
            if (!file) input?.focus();
            else if (!title) titleInput?.focus();
            else if (!category) categorySelect?.focus();
            return false;
        }
    });
})();
</script>
@endsection