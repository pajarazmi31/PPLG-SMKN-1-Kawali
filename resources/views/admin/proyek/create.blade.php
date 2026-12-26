@extends('admin.layouts.app')

@section('title', 'Tambah Proyek - PPLG')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .ql-editor { min-height: 200px; max-height: 400px; overflow-y: auto; }
    .ql-container { font-size: 14px; }

    .select2-container .select2-selection--single{
        height: 44px;
        border: 1px solid #d1d5db;
        border-radius: 0.5rem;
        padding: 6px 10px;
        display: flex;
        align-items: center;
        background: white;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered{
        line-height: 28px;
        padding-left: 0;
        color: #111827;
        font-size: 14px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{
        height: 44px;
        right: 10px;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Tambahkan data proyek website / game siswa PPLG.</p>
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
        <form action="{{ route('admin.proyek.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="proyekForm">
            @csrf

            {{-- =========================
                 SECTION: DATA SISWA
               ========================= --}}
            <div class="rounded-xl border border-gray-200 bg-gray-50/60 p-5 space-y-4">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Data Siswa</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Pilih siswa dulu. Data akan muncul di kartu.</p>
                    </div>
                </div>

                <div>
                    <label for="user_id" class="block text-sm font-semibold text-gray-700 mb-1">
                        Siswa <span class="text-red-500">*</span>
                    </label>

                    <select id="user_id" name="user_id" class="w-full" required>
                        <option value="">Cari siswa (nama / kelas / NIS)...</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}"
                                    data-nama="{{ $s->nama }}"
                                    data-kelas="{{ $s->kelas }}"
                                    data-nis="{{ $s->username }}"
                                    {{ old('user_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama }} — {{ $s->kelas }} — {{ $s->username }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-xs text-gray-400 mt-1">Ketik untuk cari berdasarkan nama, kelas, atau NIS.</p>
                </div>

                {{-- PREVIEW CARD --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500">Nama</div>
                        <div id="previewNama" class="text-sm font-semibold text-gray-900">-</div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500">Kelas</div>
                        <div id="previewKelas" class="text-sm font-semibold text-gray-900">-</div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-3">
                        <div class="text-[11px] text-gray-500">NIS</div>
                        <div id="previewNis" class="text-sm font-semibold text-gray-900">-</div>
                    </div>
                </div>

                {{-- Hidden fields --}}
                <input type="hidden" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}">
                <input type="hidden" id="kelas" name="kelas" value="{{ old('kelas') }}">
                <input type="hidden" id="nis" name="nis" value="{{ old('nis') }}">
            </div>

            {{-- =========================
                 SECTION: DETAIL PROYEK
               ========================= --}}
            <div class="rounded-xl border border-gray-200 p-5 space-y-6">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900">Detail Proyek</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Isi informasi proyek setelah memilih siswa.</p>
                    </div>
                </div>

                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">
                        Judul Proyek <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="judul" name="judul"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('judul') }}" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-1">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select id="kategori" name="kategori" required
                                class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="website" {{ old('kategori') == 'website' ? 'selected' : '' }}>Website</option>
                            <option value="game" {{ old('kategori') == 'game' ? 'selected' : '' }}>Game</option>
                        </select>
                    </div>

                    <div>
                        <label for="tanggal" class="block text-sm font-semibold text-gray-700 mb-1">
                            Tanggal Proyek
                        </label>
                        <input type="date" id="tanggal" name="tanggal"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               value="{{ old('tanggal') }}">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-sm font-semibold text-gray-700 mb-1">
                        Deskripsi Singkat
                    </label>
                    <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                           value="{{ old('deskripsi_singkat') }}"
                           placeholder="Ringkas">
                    <p class="text-xs text-gray-400 mt-1">Masukkan deskripsi singkat</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                        Deskripsi Lengkap <span class="text-red-500">*</span>
                    </label>

                    <div id="editorDeskripsi" class="bg-white rounded-lg border border-gray-300"></div>
                    <textarea id="deskripsi" name="deskripsi" class="hidden">{!! old('deskripsi') !!}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="link_demo" class="block text-sm font-semibold text-gray-700 mb-1">
                            Link Demo
                        </label>
                        <input type="url" id="link_demo" name="link_demo"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                               value="{{ old('link_demo') }}">
                    </div>

                    <div>
                        <label for="thumbnail" class="block text-sm font-semibold text-gray-700 mb-1">
                            Thumbnail Proyek <span class="text-red-500">*</span>
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-700 file:text-white hover:file:bg-teal-800">
                        <p class="text-xs text-gray-400 mt-1">Wajib upload thumbnail saat menambah proyek baru.</p>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.proyek.index') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800">
                    Simpan Proyek
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =========================
     MODAL VALIDASI (REAL CENTER, TANPA X)
   ========================= --}}
<div id="formWarningModal" class="hidden">
    <div class="fixed inset-0 z-[9999] bg-black/30 px-4">
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg">
            <div class="rounded-2xl bg-white shadow-2xl overflow-hidden border border-gray-200">

                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-base font-semibold text-gray-900">Form belum lengkap</h3>
                </div>

                <div class="px-6 py-5">
                    <div class="flex gap-4 items-start">
                        <div class="w-12 h-12 rounded-2xl bg-yellow-100 flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 9v4m0 4h.01M10.29 3.86l-8.02 13.89A2 2 0 004 21h16a2 2 0 001.73-3.25L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-700 mb-3" id="formWarningMessage">
                                Ada data yang belum kamu isi:
                            </p>

                            <ul id="formWarningList" class="space-y-2"></ul>

                            <p class="text-xs text-gray-500 mt-3">
                                Isi dulu datanya, baru klik tombol <span class="font-semibold text-gray-600">Simpan Proyek</span>.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-gray-200 flex justify-end">
                    <button type="button" id="closeWarningModalBtn"
                            class="px-7 py-2.5 rounded-xl bg-gray-900 text-white font-semibold text-sm hover:bg-gray-800 transition">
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
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const $siswa = $('#user_id');

    $siswa.select2({
        placeholder: 'Cari siswa berdasarkan -> Nama / Kelas / NIS',
        allowClear: true,
        width: '100%',
        minimumResultsForSearch: 0,
        dropdownParent: $siswa.parent(),
        matcher: function (params, data) {
            if ($.trim(params.term) === '') return data;
            if (!data.element) return null;

            const term = params.term.toLowerCase();
            const $opt = $(data.element);

            const nama  = String($opt.data('nama') || '').toLowerCase();
            const kelas = String($opt.data('kelas') || '').toLowerCase();
            const nis   = String($opt.data('nis') || '').toLowerCase();
            const text  = String(data.text || '').toLowerCase();

            return (nama.includes(term) || kelas.includes(term) || nis.includes(term) || text.includes(term))
                ? data : null;
        }
    });

    function fillSiswaFields() {
        const opt = $siswa.find(':selected');

        const nama  = opt.data('nama') || '';
        const kelas = opt.data('kelas') || '';
        const nis   = opt.data('nis') || '';

        $('#nama_siswa').val(nama);
        $('#kelas').val(kelas);
        $('#nis').val(nis);

        $('#previewNama').text(nama || '-');
        $('#previewKelas').text(kelas || '-');
        $('#previewNis').text(nis || '-');
    }

    $siswa.on('change', fillSiswaFields);
    fillSiswaFields();

    // QUILL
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

    const textarea = document.getElementById('deskripsi');
    if (textarea.value && textarea.value.trim() !== '') {
        quill.root.innerHTML = textarea.value;
    }
    quill.on('text-change', function () {
        textarea.value = quill.root.innerHTML;
    });

    // MODAL
    const warningModalRoot = document.getElementById('formWarningModal');
    document.body.appendChild(warningModalRoot);

    const warningList = document.getElementById('formWarningList');
    const closeBtn    = document.getElementById('closeWarningModalBtn');

    function openWarning(items = []) {
        warningList.innerHTML = '';

        items.forEach(txt => {
            const li = document.createElement('li');
            li.className = 'flex items-center gap-3 text-gray-700';
            li.innerHTML = `
                <span class="w-6 h-6 rounded-full bg-yellow-100 flex items-center justify-center shrink-0">
                    <span class="text-yellow-700 text-sm font-bold">!</span>
                </span>
                <span class="text-sm">${txt}</span>
            `;
            warningList.appendChild(li);
        });

        warningModalRoot.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeWarning() {
        warningModalRoot.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    closeBtn.addEventListener('click', closeWarning);

    warningModalRoot.addEventListener('click', function(e){
        if (e.target.classList.contains('fixed')) closeWarning();
    });

    document.addEventListener('keydown', function(e){
        if (!warningModalRoot.classList.contains('hidden') && e.key === 'Escape') closeWarning();
    });

    // VALIDATION SUBMIT
    function stripHtml(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return (tmp.textContent || tmp.innerText || '').trim();
    }

    document.getElementById('proyekForm').addEventListener('submit', function (e) {
        textarea.value = quill.root.innerHTML;

        const missing = [];

        if (!$siswa.val()) missing.push('Siswa wajib dipilih.');

        const judul = (document.getElementById('judul')?.value || '').trim();
        if (!judul) missing.push('Judul proyek wajib diisi.');

        const kategori = (document.getElementById('kategori')?.value || '').trim();
        if (!kategori) missing.push('Kategori proyek wajib dipilih.');

        const descText = stripHtml(quill.root.innerHTML);
        if (!descText) missing.push('Deskripsi lengkap wajib diisi.');

        const thumb = document.getElementById('thumbnail');
        if (!thumb || !thumb.files || thumb.files.length === 0) {
            missing.push('Thumbnail proyek wajib diupload.');
        }

        const nis   = ($('#nis').val() || '').trim();
        const kelas = ($('#kelas').val() || '').trim();
        const nama  = ($('#nama_siswa').val() || '').trim();
        if ($siswa.val() && (!nis || !kelas || !nama)) {
            missing.push('Data siswa belum lengkap (nama/kelas/nis). Pilih ulang siswa.');
        }

        if (missing.length) {
            e.preventDefault();
            openWarning(missing);
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return false;
        }
    });
});
</script>
@endpush