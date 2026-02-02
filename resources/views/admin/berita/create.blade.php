@extends('admin.layouts.app')

@section('title', 'Tambah Data Berita')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 180px; max-height: 360px; overflow-y: auto; }
    .ql-container { font-size: 14px; }

    /* preview typography (samain show) */
    .content-prose p { margin: 0 0 18px 0; }
    .content-prose strong { font-weight: 700; }
    .content-prose em { font-style: italic; }
    .content-prose ul, .content-prose ol { padding-left: 1.25rem; margin: 0 0 18px 0; }
    .content-prose li { margin: 6px 0; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Data Berita</h1>
    </div>

    {{-- Error --}}
    @if(session('error'))
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    {{-- Back --}}
    <div class="mb-6">
        <a href="{{ route('admin.berita.index') }}"
           class="inline-flex items-center px-5 py-2.5 bg-teal-700 text-white text-sm font-medium rounded-lg hover:bg-teal-800 transition-colors">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-8">
        <form action="{{ route('admin.berita.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="beritaForm"
              novalidate>
            @csrf

            {{-- Judul --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Judul</label>
                <input type="text"
                       name="title"
                       id="titleInput"
                       value="{{ old('title') }}"
                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-teal-500 focus:ring-2 focus:ring-teal-200 transition-colors"
                       placeholder="Masukkan judul berita..."
                       required>
                @error('title')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div>
                <label class="block text-sm font-medium text-gray-400 mb-2">Deskripsi Berita</label>
                <div id="editor" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea name="description" id="description" class="hidden" aria-hidden="true">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror

                <p id="descClientError" class="hidden text-xs text-red-500 mt-1">Deskripsi wajib diisi.</p>
            </div>

            {{-- Upload Foto --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Landscape --}}
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Foto 1 [Landscape]</label>
                    <div class="relative">
                        <input type="file"
                               name="photo_landscape"
                               id="photoLandscape"
                               accept="image/*"
                               class="hidden"
                               onchange="handlePickLandscape(this)">
                        <label for="photoLandscape"
                               class="flex flex-col items-center justify-center w-full h-48 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <div id="previewLandscape" class="flex flex-col items-center justify-center w-full h-full">
                                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-sm text-gray-500">Klik untuk upload</p>
                                <p class="text-xs text-gray-400 mt-1">Format: Landscape</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_landscape')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Square --}}
                <div>
                    <label class="block text-sm font-medium text-gray-400 mb-2">Foto 2 [Square]</label>
                    <div class="relative">
                        <input type="file"
                               name="photo_square"
                               id="photoSquare"
                               accept="image/*"
                               class="hidden"
                               onchange="handlePickSquare(this)">
                        <label for="photoSquare"
                               class="flex flex-col items-center justify-center w-full h-48 bg-gray-100 border-2 border-dashed border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50 transition-colors">
                            <div id="previewSquare" class="flex flex-col items-center justify-center w-full h-full">
                                <svg class="w-12 h-12 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <p class="text-sm text-gray-500">Klik untuk upload</p>
                                <p class="text-xs text-gray-400 mt-1">Format: Square</p>
                            </div>
                        </label>
                    </div>
                    @error('photo_square')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- 🔥 PREVIEW REALTIME (SAMA SEPERTI SHOW) --}}
            <div class="pt-6 border-t border-gray-200">
                <h2 class="text-sm font-semibold text-gray-700 mb-3">Preview Realtime</h2>

                <div class="bg-white rounded-xl overflow-hidden border border-gray-200">

                    {{-- HERO --}}
                    <div class="relative w-full h-[220px] bg-gradient-to-b from-gray-900 via-gray-700 to-gray-500">
                        <img id="previewHero"
                             class="w-full h-full object-cover opacity-30 hidden"
                             alt="Preview Hero">

                        <div class="absolute inset-0 flex items-end">
                            <div class="px-6 pb-6">
                                <h3 id="previewTitle" class="text-2xl font-bold text-white">
                                    Judul berita...
                                </h3>
                                <p class="text-gray-100 text-sm mt-1">
                                    {{ now()->translatedFormat('d F Y') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- CONTENT --}}
                    <div class="p-6">
                        <div id="previewTop" class="content-prose text-gray-800 leading-relaxed text-justify"></div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mt-8 items-start">
                            <div id="previewMid" class="content-prose text-gray-800 leading-relaxed text-justify"></div>

                            <div class="rounded-xl overflow-hidden shadow-lg bg-white">
                                <img id="previewSideImg" class="w-full h-[260px] object-cover hidden" alt="Preview Side">
                                <div id="previewSideEmpty" class="w-full h-[260px] bg-gray-200"></div>
                            </div>
                        </div>

                        <div id="previewRest" class="content-prose text-gray-800 leading-relaxed text-justify mt-8"></div>
                    </div>
                </div>
            </div>

            {{-- Featured --}}
            <div class="pt-4 border-t border-gray-200">
                <div class="flex items-start gap-3">
                    <input type="checkbox"
                           name="featured"
                           value="1"
                           id="featured"
                           {{ $featuredCount >= 3 ? 'disabled' : '' }}
                           class="mt-1 rounded border-gray-300 text-teal-600 focus:ring-teal-500">
                    <div class="flex-1">
                        <label for="featured" class="text-sm font-medium text-gray-700 cursor-pointer">
                            Tampilkan di halaman utama
                        </label>
                        <p class="text-xs text-gray-500 mt-1">
                            Berita yang ditampilkan:
                            <span class="font-semibold {{ $featuredCount >= 3 ? 'text-red-600' : 'text-teal-600' }}">
                                {{ $featuredCount }}/3
                            </span>
                        </p>
                        @if($featuredCount >= 3)
                            <p class="text-xs text-red-600 mt-1">
                                Maksimal 3 berita sudah tercapai. Nonaktifkan berita lain terlebih dahulu.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Submit --}}
            <div class="pt-4">
                <button type="submit"
                        class="w-full py-3.5 bg-teal-700 text-white text-sm font-semibold rounded-lg hover:bg-teal-800 transition-colors shadow-sm">
                    Tambah Data
                </button>
            </div>

        </form>
    </div>
</div>

{{-- =========================
     ✅ MODAL VALIDASI FORM (NO X)
========================= --}}
<div id="beritaInvalidModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    {{-- backdrop --}}
    <div class="absolute inset-0 bg-black/50" data-close-berita-modal></div>

    {{-- modal box --}}
    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h3 class="text-base font-semibold text-gray-900">Form belum lengkap</h3>
        </div>

        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-yellow-100 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M5.07 19H18.93c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                    </svg>
                </div>

                <div class="min-w-0 w-full">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Ada beberapa field yang wajib diisi sebelum submit:
                    </p>

                    <ul id="beritaInvalidList" class="mt-3 space-y-2 text-sm text-gray-700">
                        {{-- diisi via JS --}}
                    </ul>

                    <p class="text-xs text-gray-500 mt-4">
                        Isi dulu datanya, baru klik tombol <span class="font-semibold">Tambah Data</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-200 bg-white flex justify-end">
            <button type="button"
                    class="px-5 py-2.5 rounded-lg text-sm font-medium bg-gray-900 hover:bg-gray-800 text-white transition-colors"
                    data-close-berita-modal>
                Oke
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>

<script>
const toolbarOptions = [
  [{ header: [1, 2, 3, false] }],
  ['bold', 'italic', 'underline'],
  [{ list: 'ordered'}, { list: 'bullet' }],
  ['link'],
  ['clean']
];

const quill = new Quill('#editor', {
  theme: 'snow',
  modules: { toolbar: toolbarOptions },
  placeholder: 'Tulis isi berita...'
});

// ===== split paragraf untuk preview (samain show) =====
function splitHtmlIntoParts(html) {
  const wrap = document.createElement('div');
  wrap.innerHTML = (html || '').trim();

  const ps = Array.from(wrap.querySelectorAll('p'))
    .filter(p => {
      const text = (p.textContent || '').replace(/\u00A0/g,' ').trim();
      const onlyBr = p.innerHTML.replace(/\s/g,'').toLowerCase() === '<br>';
      return text.length > 0 && !onlyBr;
    })
    .map(p => p.outerHTML);

  const top  = ps[0] || '';
  const mid  = (ps[1] || '') + (ps[2] || '');
  const rest = ps.length > 3 ? ps.slice(3).join('') : '';

  return { top, mid, rest };
}

function updatePreviewFromHtml(html) {
  const { top, mid, rest } = splitHtmlIntoParts(html);

  document.getElementById('previewTop').innerHTML =
    top || '<p class="text-gray-400 text-sm">Isi berita akan muncul di sini...</p>';

  document.getElementById('previewMid').innerHTML = mid || '';
  document.getElementById('previewRest').innerHTML = rest || '';
}

function updatePreviewText() {
  const title = document.getElementById('titleInput').value || 'Judul berita...';
  document.getElementById('previewTitle').textContent = title;

  const html = quill.root.innerHTML.trim();
  const hasText = quill.getText().trim().length > 0;

  updatePreviewFromHtml(hasText ? html : '');
}

document.getElementById('titleInput').addEventListener('input', updatePreviewText);
quill.on('text-change', updatePreviewText);

// ===== preview dropzone kecil (UI upload awal) =====
function previewImageBox(input, boxId) {
  const box = document.getElementById(boxId);
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = (e) => {
      box.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover rounded-lg" alt="Preview">`;
    };
    reader.readAsDataURL(input.files[0]);
  }
}

// ===== preview hero/side (SAMAIN show) =====
function setHeroFromFile(file) {
  const hero = document.getElementById('previewHero');
  if (!file) return;

  const r = new FileReader();
  r.onload = (e) => {
    hero.src = e.target.result;
    hero.classList.remove('hidden');
  };
  r.readAsDataURL(file);
}

function setSideFromFile(file) {
  const img = document.getElementById('previewSideImg');
  const empty = document.getElementById('previewSideEmpty');
  if (!file) return;

  const r = new FileReader();
  r.onload = (e) => {
    img.src = e.target.result;
    img.classList.remove('hidden');
    empty.classList.add('hidden');
  };
  r.readAsDataURL(file);
}

function handlePickLandscape(input) {
  previewImageBox(input, 'previewLandscape');
  const file = input.files && input.files[0] ? input.files[0] : null;
  setHeroFromFile(file);
}

function handlePickSquare(input) {
  previewImageBox(input, 'previewSquare');
  const file = input.files && input.files[0] ? input.files[0] : null;
  setSideFromFile(file);
}

// ============================
// ✅ MODAL VALIDATION (NO ALERT)
// ============================
const beritaForm = document.getElementById('beritaForm');
const modal = document.getElementById('beritaInvalidModal');
const list = document.getElementById('beritaInvalidList');

function openModal(missing) {
  list.innerHTML = '';
  missing.forEach(item => {
    const li = document.createElement('li');
    li.className = 'flex items-start gap-2';
    li.innerHTML = `
      <span class="mt-0.5 w-5 h-5 rounded-full bg-yellow-100 text-yellow-700 flex items-center justify-center text-xs font-bold">!</span>
      <span>${item}</span>
    `;
    list.appendChild(li);
  });

  modal.classList.remove('hidden');
  modal.classList.add('flex');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  modal.classList.add('hidden');
  modal.classList.remove('flex');
  document.body.style.overflow = '';
}

modal.addEventListener('click', (e) => {
  if (e.target.matches('[data-close-berita-modal]')) closeModal();
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
    e.preventDefault();
    closeModal();
  }
});

// ===== SUBMIT SYNC + VALIDATION =====
beritaForm.addEventListener('submit', function(e) {
  document.getElementById('description').value = quill.root.innerHTML;

  const missing = [];

  const title = (document.getElementById('titleInput')?.value || '').trim();
  const hasDesc = quill.getText().trim().length > 0;

  const photoLandscape = document.getElementById('photoLandscape');
  const photoSquare = document.getElementById('photoSquare');

  const fileLand = photoLandscape?.files?.[0] ?? null;
  const fileSq = photoSquare?.files?.[0] ?? null;

  if (!title) missing.push('Judul wajib diisi.');
  if (!hasDesc) missing.push('Deskripsi wajib diisi.');
  if (!fileLand) missing.push('Foto 1 [Landscape] wajib diupload.');
  if (!fileSq) missing.push('Foto 2 [Square] wajib diupload.');

  if (missing.length > 0) {
    e.preventDefault();
    openModal(missing);

    // optional: fokus otomatis ke yg pertama kosong
    if (!title) document.getElementById('titleInput')?.focus();
    else if (!hasDesc) quill.focus();
    else if (!fileLand) photoLandscape?.focus();
    else if (!fileSq) photoSquare?.focus();

    return false;
  }

  // client error desc label (kalau masih dipake)
  document.getElementById('descClientError').classList.add('hidden');
});

updatePreviewText();
</script>
@endpush
@endsection
