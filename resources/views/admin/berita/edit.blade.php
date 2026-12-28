@php
use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Data Berita')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 180px; max-height: 360px; overflow-y: auto; }
    .ql-container { font-size: 14px; border-bottom-left-radius: 0.75rem; border-bottom-right-radius: 0.75rem; border-color: #ECEAE4 !important; }
    .ql-toolbar { border-top-left-radius: 0.75rem; border-top-right-radius: 0.75rem; border-color: #ECEAE4 !important; background: #F7F6F2; }

    .content-prose p { margin: 0 0 18px 0; }
    .content-prose strong { font-weight: 700; color: #141414; }
    .content-prose em { font-style: italic; }
    .content-prose ul, .content-prose ol { padding-left: 1.25rem; margin: 0 0 18px 0; }
    .content-prose li { margin: 6px 0; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header + Kembali --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit Data Berita</h1>
        </div>

        <a href="{{ route('admin.berita.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-[#ECEAE4] text-[#141414] text-sm font-semibold rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if(session('error'))
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm font-medium">
        {{ session('error') }}
    </div>
    @endif

    <div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.berita.update', $berita->id) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-6"
            id="beritaEditForm"
            novalidate>
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Judul</label>
                <input type="text"
                    name="title"
                    id="titleInput"
                    value="{{ old('title', $berita->title) }}"
                    class="w-full px-4 py-3 rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 text-[#141414] text-sm focus:outline-none focus:bg-white focus:border-[#F5B800] focus:ring-2 focus:ring-[#F5B800]/30 transition-colors"
                    required>
                @error('title')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Deskripsi Berita</label>
                <div id="editor" class="bg-white rounded-xl"></div>
                <textarea name="description" id="description" class="hidden" aria-hidden="true">{{ old('description', $berita->description) }}</textarea>
                @error('description')
                <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
                <p id="descClientError" class="hidden text-xs text-rose-500 mt-1">Deskripsi wajib diisi.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto 1 [Landscape]</label>
                    @if($berita->photo_landscape)
                    <div class="mb-3">
                        <img src="{{ Storage::url($berita->photo_landscape) }}"
                            class="w-full h-32 object-cover rounded-xl border border-[#ECEAE4]"
                            alt="Current Landscape">
                        <p class="text-xs text-gray-400 mt-1">Foto landscape saat ini</p>
                    </div>
                    @endif
                    <div class="relative">
                        <input type="file" name="photo_landscape" id="photoLandscape" accept="image/*" class="hidden" onchange="handlePickLandscape(this)">
                        <label for="photoLandscape"
                            class="flex flex-col items-center justify-center w-full h-48 bg-[#F7F6F2] border-2 border-dashed border-[#ECEAE4] rounded-2xl cursor-pointer hover:border-[#F5B800] hover:bg-[#F5B800]/5 transition-colors overflow-hidden">
                            <div id="previewLandscape" class="flex flex-col items-center justify-center w-full h-full">
                                <i class="bi bi-image text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-600">Klik untuk upload</p>
                                <p class="text-xs text-gray-400 mt-1">Format: Landscape</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_landscape')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto 2 [Square]</label>
                    @if($berita->photo_square)
                    <div class="mb-3">
                        <img src="{{ Storage::url($berita->photo_square) }}"
                            class="w-full h-32 object-cover rounded-xl border border-[#ECEAE4]"
                            alt="Current Square">
                        <p class="text-xs text-gray-400 mt-1">Foto square saat ini</p>
                    </div>
                    @endif
                    <div class="relative">
                        <input type="file" name="photo_square" id="photoSquare" accept="image/*" class="hidden" onchange="handlePickSquare(this)">
                        <label for="photoSquare"
                            class="flex flex-col items-center justify-center w-full h-48 bg-[#F7F6F2] border-2 border-dashed border-[#ECEAE4] rounded-2xl cursor-pointer hover:border-[#F5B800] hover:bg-[#F5B800]/5 transition-colors overflow-hidden">
                            <div id="previewSquare" class="flex flex-col items-center justify-center w-full h-full">
                                <i class="bi bi-image text-3xl text-gray-400 mb-2"></i>
                                <p class="text-sm font-medium text-gray-600">Klik untuk upload</p>
                                <p class="text-xs text-gray-400 mt-1">Format: Square</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_square')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-6 border-t border-[#ECEAE4]">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-500 mb-3 flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                    Preview Realtime
                </h2>

                <div class="bg-white rounded-2xl overflow-hidden border border-[#ECEAE4]">
                    <div class="relative w-full h-[220px] bg-[#141414]">
                        <img id="previewHero"
                            class="w-full h-full object-cover opacity-50 {{ ($berita->photo_landscape || $berita->thumbnail) ? '' : 'hidden' }}"
                            alt="Preview Hero"
                            @if($berita->photo_landscape) src="{{ Storage::url($berita->photo_landscape) }}"
                            @elseif($berita->thumbnail) src="{{ Storage::url($berita->thumbnail) }}" @endif>

                        <div class="absolute inset-0 flex items-end bg-gradient-to-t from-[#141414]/90 via-[#141414]/40 to-transparent">
                            <div class="px-6 pb-6">
                                <h3 id="previewTitle" class="text-2xl font-bold text-white">{{ old('title', $berita->title) }}</h3>
                                <p class="text-white/80 text-xs mt-1.5 inline-flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                                    {{ $berita->created_at?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div id="previewTop" class="content-prose text-gray-700 leading-relaxed text-justify text-sm"></div>
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-6 items-start">
                            <div id="previewMid" class="content-prose text-gray-700 leading-relaxed text-justify text-sm"></div>
                            <div class="rounded-2xl overflow-hidden border border-[#ECEAE4] bg-[#F7F6F2]">
                                <img id="previewSideImg"
                                    class="w-full h-[240px] object-cover {{ $berita->photo_square || $berita->thumbnail ? '' : 'hidden' }}"
                                    alt="Preview Side"
                                    @if($berita->photo_square) src="{{ Storage::url($berita->photo_square) }}"
                                    @elseif($berita->thumbnail) src="{{ Storage::url($berita->thumbnail) }}" @endif>
                                <div id="previewSideEmpty" class="w-full h-[240px] bg-[#F7F6F2] flex items-center justify-center text-gray-300 {{ $berita->photo_square || $berita->thumbnail ? 'hidden' : '' }}">
                                    <i class="bi bi-image text-3xl"></i>
                                </div>
                            </div>
                        </div>
                        <div id="previewRest" class="content-prose text-gray-700 leading-relaxed text-justify text-sm mt-6"></div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#ECEAE4]">
                <div class="flex items-start gap-3">
                    <input type="checkbox" name="featured" value="1" id="featured"
                        {{ old('featured', $berita->featured) ? 'checked' : '' }}
                        {{ (!$berita->featured && $featuredCount >= 3) ? 'disabled' : '' }}
                        class="mt-1 rounded border-gray-300 text-[#F5B800] focus:ring-[#F5B800]">
                    <div class="flex-1">
                        <label for="featured" class="text-sm font-semibold text-[#141414] cursor-pointer">Tampilkan di halaman utama</label>
                        <p class="text-xs text-gray-500 mt-1">
                            Berita yang ditampilkan:
                            <span class="font-bold {{ $featuredCount >= 3 ? 'text-rose-600' : 'text-[#D9A000]' }}">{{ $featuredCount }}/3</span>
                        </p>
                        @if(!$berita->featured && $featuredCount >= 3)
                        <p class="text-xs text-rose-600 mt-1">Maksimal 3 berita sudah tercapai. Nonaktifkan berita lain terlebih dahulu.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="w-full py-3.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
                    Update Data
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Validasi Form Edit --}}
<div id="beritaEditInvalidModal" class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-berita-edit-modal></div>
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
                    <p class="text-sm text-gray-700 leading-relaxed">Ada beberapa field yang wajib diisi sebelum submit:</p>
                    <ul id="beritaEditInvalidList" class="mt-3 space-y-2 text-sm text-gray-700"></ul>
                    <p class="text-xs text-gray-400 mt-4">Isi dulu datanya, baru klik tombol <span class="font-semibold text-[#141414]">Update Data</span>.</p>
                </div>
            </div>
        </div>
        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex justify-end">
            <button type="button" class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] transition-colors" data-close-berita-edit-modal>Oke</button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
    const toolbarOptions = [[{ header: [1, 2, 3, false] }], ['bold', 'italic', 'underline'], [{ list: 'ordered' }, { list: 'bullet' }], ['link'], ['clean']];
    const quill = new Quill('#editor', { theme: 'snow', modules: { toolbar: toolbarOptions }, placeholder: 'Tulis isi berita...' });
    const initialHtml = document.getElementById('description').value || '';
    if (initialHtml.trim().length) quill.root.innerHTML = initialHtml;

    function splitHtmlIntoParts(html) {
        const wrap = document.createElement('div');
        wrap.innerHTML = (html || '').trim();
        const ps = Array.from(wrap.querySelectorAll('p')).filter(p => {
            const text = (p.textContent || '').replace(/\u00A0/g, ' ').trim();
            const onlyBr = p.innerHTML.replace(/\s/g, '').toLowerCase() === '<br>';
            return text.length > 0 && !onlyBr;
        }).map(p => p.outerHTML);
        return { top: ps[0] || '', mid: (ps[1] || '') + (ps[2] || ''), rest: ps.length > 3 ? ps.slice(3).join('') : '' };
    }

    function updatePreviewFromHtml(html) {
        const { top, mid, rest } = splitHtmlIntoParts(html);
        document.getElementById('previewTop').innerHTML = top || '<p class="text-gray-400 text-sm">Isi berita akan muncul di sini...</p>';
        document.getElementById('previewMid').innerHTML = mid || '';
        document.getElementById('previewRest').innerHTML = rest || '';
    }

    function updatePreviewText() {
        document.getElementById('previewTitle').textContent = document.getElementById('titleInput').value || 'Judul berita...';
        const html = quill.root.innerHTML.trim();
        updatePreviewFromHtml(quill.getText().trim().length > 0 ? html : '');
    }

    document.getElementById('titleInput').addEventListener('input', updatePreviewText);
    quill.on('text-change', updatePreviewText);

    function previewImageBox(input, boxId) {
        const box = document.getElementById(boxId);
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => { box.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" alt="Preview">`; };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function setHeroFromFile(file) {
        const hero = document.getElementById('previewHero');
        if (!file) return;
        const r = new FileReader();
        r.onload = (e) => { hero.src = e.target.result; hero.classList.remove('hidden'); };
        r.readAsDataURL(file);
    }

    function setSideFromFile(file) {
        const img = document.getElementById('previewSideImg');
        const empty = document.getElementById('previewSideEmpty');
        if (!file) return;
        const r = new FileReader();
        r.onload = (e) => { img.src = e.target.result; img.classList.remove('hidden'); empty.classList.add('hidden'); };
        r.readAsDataURL(file);
    }

    window.handlePickLandscape = (input) => { previewImageBox(input, 'previewLandscape'); setHeroFromFile(input.files?.[0] || null); };
    window.handlePickSquare = (input) => { previewImageBox(input, 'previewSquare'); setSideFromFile(input.files?.[0] || null); };

    const beritaEditForm = document.getElementById('beritaEditForm');
    const modalEdit = document.getElementById('beritaEditInvalidModal');
    const listEdit = document.getElementById('beritaEditInvalidList');
    const hasOldLandscape = @json((bool) $berita->photo_landscape);
    const hasOldSquare = @json((bool) $berita->photo_square);

    function openEditModal(missing) {
        listEdit.innerHTML = '';
        missing.forEach(item => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-2';
            li.innerHTML = `<span class="mt-0.5 w-5 h-5 rounded-full bg-[#F5B800]/20 text-[#9A6F00] flex items-center justify-center text-xs font-bold">!</span><span>${item}</span>`;
            listEdit.appendChild(li);
        });
        modalEdit.classList.remove('hidden');
        modalEdit.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeEditModal() {
        modalEdit.classList.add('hidden');
        modalEdit.classList.remove('flex');
        document.body.style.overflow = '';
    }

    modalEdit.addEventListener('click', (e) => { if (e.target.matches('[data-close-berita-edit-modal]')) closeEditModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modalEdit.classList.contains('hidden')) { e.preventDefault(); closeEditModal(); } });

    beritaEditForm.addEventListener('submit', function(e) {
        document.getElementById('description').value = quill.root.innerHTML;
        const missing = [];
        const title = (document.getElementById('titleInput')?.value || '').trim();
        const hasDesc = quill.getText().trim().length > 0;
        const fileLand = document.getElementById('photoLandscape')?.files?.[0] ?? null;
        const fileSq = document.getElementById('photoSquare')?.files?.[0] ?? null;

        if (!title) missing.push('Judul wajib diisi.');
        if (!hasDesc) missing.push('Deskripsi wajib diisi.');
        if (!hasOldLandscape && !fileLand) missing.push('Foto 1 [Landscape] wajib diupload.');
        if (!hasOldSquare && !fileSq) missing.push('Foto 2 [Square] wajib diupload.');

        if (missing.length > 0) {
            e.preventDefault();
            openEditModal(missing);
            if (!title) document.getElementById('titleInput')?.focus();
            else if (!hasDesc) quill.focus();
            return false;
        }
        document.getElementById('descClientError').classList.add('hidden');
    });

    updatePreviewText();
</script>
@endpush
@endsection