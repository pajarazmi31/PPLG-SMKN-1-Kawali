@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Proyek - PPLG')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 200px; max-height: 400px; overflow-y: auto; }
    .ql-container { font-size: 14px; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui data proyek website / game siswa PPLG.</p>
        </div>

        <a href="{{ route('admin.proyek.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
            <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <div class="font-semibold mb-1">Terjadi kesalahan:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 md:p-8">
        <form action="{{ route('admin.proyek.update', $proyek->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="proyekForm">
            @csrf
            @method('PUT')

            {{-- =========================
                 SECTION: DATA SISWA (LOCKED)
               ========================= --}}
            <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-5 space-y-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Data Siswa</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Data siswa dikunci dan tidak bisa diubah saat edit.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500 mb-1">Nama</div>
                        <input type="text"
                               class="w-full bg-gray-50 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 font-semibold"
                               value="{{ old('nama_siswa', $proyek->nama_siswa) }}"
                               readonly>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500 mb-1">Kelas</div>
                        <input type="text"
                               class="w-full bg-gray-50 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 font-semibold"
                               value="{{ old('kelas', $proyek->kelas) }}"
                               readonly>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500 mb-1">NIS</div>
                        <input type="text"
                               class="w-full bg-gray-50 rounded-lg border border-gray-200 px-3 py-2 text-sm text-gray-900 font-semibold"
                               value="{{ old('nis', $proyek->nis) }}"
                               readonly>
                    </div>
                </div>

                {{-- Hidden fields --}}
                <input type="hidden" name="user_id" value="{{ old('user_id', $proyek->user_id ?? '') }}">
                <input type="hidden" name="nama_siswa" value="{{ old('nama_siswa', $proyek->nama_siswa) }}">
                <input type="hidden" name="kelas" value="{{ old('kelas', $proyek->kelas) }}">
                <input type="hidden" name="nis" value="{{ old('nis', $proyek->nis) }}">

                <div class="text-xs text-gray-400">
                    Untuk mengganti siswa, lakukan dari fitur khusus (bukan di halaman edit ini).
                </div>
            </div>

            {{-- =========================
                 SECTION: DETAIL PROYEK
               ========================= --}}
            <div class="rounded-xl border border-gray-200 p-5 space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Detail Proyek</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi proyek di bawah ini.</p>
                    </div>
                </div>

                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">
                        Judul Proyek <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="judul" name="judul"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('judul', $proyek->judul) }}" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-1">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="kategori" name="kategori" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="website" {{ old('kategori', $proyek->kategori) == 'website' ? 'selected' : '' }}>Website</option>
                            <option value="game" {{ old('kategori', $proyek->kategori) == 'game' ? 'selected' : '' }}>Game</option>
                        </select>
                    </div>

                    <div>
                        <label for="tanggal" class="block text-sm font-semibold text-gray-700 mb-1">
                            Tanggal Proyek
                        </label>
                        <input type="date" id="tanggal" name="tanggal"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               value="{{ old('tanggal', $proyek->tanggal ? \Carbon\Carbon::parse($proyek->tanggal)->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-sm font-semibold text-gray-700 mb-1">
                        Deskripsi Singkat
                    </label>
                    <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('deskripsi_singkat', $proyek->deskripsi_singkat) }}"
                           placeholder="Ringkas (tanpa HTML)">
                    <p class="text-xs text-gray-400 mt-1">Plain text (tanpa tag HTML).</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Deskripsi Lengkap <span class="text-red-500">*</span>
                    </label>

                    <div id="editorDeskripsi" class="bg-white rounded-lg border border-gray-300"></div>
                    <textarea id="deskripsi" name="deskripsi" class="hidden">{!! old('deskripsi', $proyek->deskripsi) !!}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Wajib diisi.</p>
                </div>

                <div class="grid md:grid-cols-[1fr,auto] gap-4 items-start">
                    <div>
                        <label for="link_demo" class="block text-sm font-semibold text-gray-700 mb-1">
                            Link Demo
                        </label>
                        <input type="url" id="link_demo" name="link_demo"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               value="{{ old('link_demo', $proyek->link_demo) }}">
                    </div>

                    <div>
                        <label for="thumbnail" class="block text-sm font-semibold text-gray-700 mb-1">
                            Thumbnail Proyek
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-700 file:text-white hover:file:bg-teal-800">
                        <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengubah thumbnail.</p>
                    </div>

                    @if($proyek->thumbnail)
                        <div class="md:col-span-2">
                            <span class="block text-xs font-semibold text-gray-500 mb-1">Thumbnail saat ini:</span>
                            <img src="{{ Storage::url($proyek->thumbnail) }}"
                                 alt="{{ $proyek->judul }}"
                                 class="w-32 h-32 rounded-lg object-cover border border-gray-200">
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.proyek.index') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- POPUP VALIDASI FORM --}}
<div id="validationModal" class="hidden">
    <div class="fixed inset-0 z-[9999] bg-black/30 px-4">
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-xl">
            <div class="rounded-2xl bg-white shadow-2xl overflow-hidden border border-gray-200">

                <div class="px-4 sm:px-6 py-3 sm:py-4 border-b border-gray-200">
                    <h3 class="text-sm sm:text-base md:text-lg font-semibold text-gray-900">Form belum lengkap</h3>
                </div>

                <div class="px-4 sm:px-6 py-4 sm:py-5 max-h-[60vh] overflow-y-auto">
                    <div class="flex gap-3 sm:gap-4 items-start">
                        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-yellow-100 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v4m0 4h.01M10.29 3.86l-8.02 13.89A2 2 0 004 21h16a2 2 0 001.73-3.25L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>

                        <div class="flex-1">
                            <p class="text-xs sm:text-sm text-gray-700 mb-3">
                                Ada beberapa field yang wajib diisi sebelum submit:
                            </p>

                            <ul id="missingFieldsList" class="space-y-2"></ul>

                            <p class="text-[11px] sm:text-xs text-gray-500 mt-3">
                                Isi dulu datanya, baru klik tombol <span class="font-semibold text-gray-600">Simpan Perubahan</span>.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-4 sm:px-6 py-3 sm:py-4 border-t border-gray-200 flex justify-end">
                    <button type="button" id="closeModalBtn"
                            class="px-6 sm:px-7 py-2.5 rounded-xl bg-gray-900 text-white font-semibold text-sm hover:bg-gray-800 transition">
                        Oke
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    const quill = new Quill('#editorDeskripsi', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'image'],
                ['clean']
            ]
        },
        placeholder: 'Jelaskan detail proyek...'
    });

    const form = document.getElementById('proyekForm');
    const textarea = document.getElementById('deskripsi');

    if (textarea.value && textarea.value.trim() !== '') {
        quill.root.innerHTML = textarea.value;
    }

    quill.on('text-change', function () {
        textarea.value = quill.root.innerHTML;
    });

    // MODAL
    const modalRoot = document.getElementById('validationModal');
    document.body.appendChild(modalRoot);

    const missingList = document.getElementById('missingFieldsList');
    const closeModalBtn = document.getElementById('closeModalBtn');

    function openModal(missingFields) {
        missingList.innerHTML = '';

        missingFields.forEach(field => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-2 text-gray-700';

            li.innerHTML = `
                <span class="mt-0.5 w-5 h-5 rounded-full bg-yellow-100 flex items-center justify-center shrink-0">
                    <span class="text-yellow-700 text-xs font-bold">!</span>
                </span>
                <span class="text-xs sm:text-sm">${field}</span>
            `;

            missingList.appendChild(li);
        });

        modalRoot.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal() {
        modalRoot.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    closeModalBtn.addEventListener('click', closeModal);

    modalRoot.addEventListener('click', function (e) {
        if (e.target.classList.contains('fixed')) closeModal();
    });

    document.addEventListener('keydown', function(e){
        if (!modalRoot.classList.contains('hidden') && e.key === 'Escape') closeModal();
    });

    // VALIDATION
    function stripHtml(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return (tmp.textContent || tmp.innerText || '').trim();
    }

    function setErrorState(el, isError) {
        if (!el) return;
        if (isError) el.classList.add('border-red-500', 'ring-2', 'ring-red-200');
        else el.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
    }

    form.addEventListener('submit', function (e) {
        textarea.value = quill.root.innerHTML;

        const missing = [];

        const judul = document.getElementById('judul');
        const judulVal = judul.value.trim();

        if (!judulVal) {
            missing.push('Judul wajib diisi.');
            setErrorState(judul, true);
        } else {
            setErrorState(judul, false);
        }

        const kategori = document.getElementById('kategori');
        const kategoriVal = kategori.value.trim();

        if (!kategoriVal) {
            missing.push('Kategori wajib dipilih.');
            setErrorState(kategori, true);
        } else {
            setErrorState(kategori, false);
        }

        const editorBox = document.querySelector('#editorDeskripsi');
        const deskripsiText = stripHtml(quill.root.innerHTML);

        if (!deskripsiText) {
            missing.push('Deskripsi lengkap wajib diisi.');
            if (editorBox) editorBox.classList.add('border-red-500', 'ring-2', 'ring-red-200');
        } else {
            if (editorBox) editorBox.classList.remove('border-red-500', 'ring-2', 'ring-red-200');
        }

        if (missing.length > 0) {
            e.preventDefault();
            openModal(missing);

            if (!judulVal) {
                judul.scrollIntoView({ behavior: 'smooth', block: 'center' });
                judul.focus();
            } else if (!kategoriVal) {
                kategori.scrollIntoView({ behavior: 'smooth', block: 'center' });
                kategori.focus();
            } else {
                editorBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
});
</script>
@endpush