@extends('admin.layouts.app')

@section('title', 'Edit Foto Galeri - PPLG')

@section('content')
@php
    $imgValue = $gallery->image ?? null;
    $oldImageUrl = null;

    if (!empty($imgValue)) {
        $oldImageUrl = \Illuminate\Support\Str::startsWith($imgValue, ['http://', 'https://'])
            ? $imgValue
            : \Illuminate\Support\Facades\Storage::url($imgValue);
    }

    $pageTitle = 'Edit Data Galeri';
    $submitText = 'Update Data';
    $formAction = route('admin.gallery.update', $gallery);
    $defaultCategory = old('category', $gallery->category);

    $inputId = 'galleryImageInputEdit';
    $previewId = 'galleryImagePreviewEdit';
    $placeholderId = 'galleryUploadPlaceholderEdit';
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
        <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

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
                        <div id="{{ $placeholderId }}" class="{{ $oldImageUrl ? 'hidden' : '' }}">
                            <div class="text-gray-400 mb-2">
                                <i class="bi bi-image text-4xl"></i>
                            </div>
                            <p class="text-gray-600 text-sm font-semibold">Klik untuk upload foto</p>
                        </div>

                        <div id="{{ $previewId }}" class="{{ $oldImageUrl ? '' : 'hidden' }} h-full w-full">
                            <img src="{{ $oldImageUrl ?? '' }}" alt="Preview" class="h-full w-full object-cover">
                        </div>
                    </label>
                </div>

                <p class="text-xs text-gray-400 mt-2">
                    Kosongkan jika tidak ingin mengganti gambar. Format: JPG, JPEG, PNG, WEBP. Maksimal 2MB.
                </p>
            </div>

            {{-- Judul --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Judul</label>
                <input type="text" name="title" value="{{ old('title', $gallery->title) }}"
                       class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                       placeholder="Masukkan judul foto"
                       required>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Deskripsi (opsional)</label>
                <textarea name="description" rows="3"
                          class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                          placeholder="Masukkan deskripsi">{{ old('description', $gallery->description) }}</textarea>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Kategori</label>
                <select name="category"
                        class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                        required>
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

<script>
(function () {
    const input = document.getElementById(@json($inputId));
    const preview = document.getElementById(@json($previewId));
    const placeholder = document.getElementById(@json($placeholderId));

    if (!input || !preview || !placeholder) return;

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
})();
</script>
@endsection