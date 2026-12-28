@extends('admin.layouts.app')

@section('title', 'Tambah Proyek - PPLG')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    .ql-editor { min-height: 200px; max-height: 400px; overflow-y: auto; }
    .ql-container { font-size: 14px; border-bottom-left-radius: 0.75rem; border-bottom-right-radius: 0.75rem; border-color: #ECEAE4 !important; }
    .ql-toolbar { border-top-left-radius: 0.75rem; border-top-right-radius: 0.75rem; border-color: #ECEAE4 !important; background: #F7F6F2; }

    .select2-container .select2-selection--single{
        height: 46px;
        border: 1px solid #ECEAE4;
        border-radius: 0.75rem;
        padding: 6px 12px;
        display: flex;
        align-items: center;
        background: #FFFFFF;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered{
        line-height: 28px;
        padding-left: 0;
        color: #141414;
        font-size: 14px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow{
        height: 46px;
        right: 10px;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-2 sm:px-0 py-2">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Tambah Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Tambahkan data proyek website / game siswa PPLG.</p>
        </div>

        <a href="{{ route('admin.proyek.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#ECEAE4] text-sm font-semibold text-[#141414] hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <div class="font-bold mb-1">Terjadi kesalahan:</div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-6 md:p-8">
        <form action="{{ route('admin.proyek.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="proyekForm">
            @csrf

            {{-- SECTION: DATA SISWA --}}
            <div class="rounded-2xl border border-[#ECEAE4] bg-[#F7F6F2]/70 p-5 space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-[#141414]">Data Siswa</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Pilih siswa dulu. Data akan muncul di kartu.</p>
                </div>

                <div>
                    <label for="user_id" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Siswa <span class="text-rose-500">*</span>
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

                    <p class="text-xs text-gray-400 mt-1.5">Ketik untuk cari berdasarkan nama, kelas, atau NIS.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded-xl border border-[#ECEAE4] bg-white p-3.5">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Nama</div>
                        <div id="previewNama" class="text-sm font-bold text-[#141414] mt-0.5">-</div>
                    </div>

                    <div class="rounded-xl border border-[#ECEAE4] bg-white p-3.5">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">Kelas</div>
                        <div id="previewKelas" class="text-sm font-bold text-[#141414] mt-0.5">-</div>
                    </div>

                    <div class="rounded-xl border border-[#ECEAE4] bg-white p-3.5">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400">NIS</div>
                        <div id="previewNis" class="text-sm font-bold text-[#141414] mt-0.5">-</div>
                    </div>
                </div>

                <input type="hidden" id="nama_siswa" name="nama_siswa" value="{{ old('nama_siswa') }}">
                <input type="hidden" id="kelas" name="kelas" value="{{ old('kelas') }}">
                <input type="hidden" id="nis" name="nis" value="{{ old('nis') }}">
            </div>

            {{-- SECTION: DETAIL PROYEK --}}
            <div class="rounded-2xl border border-[#ECEAE4] p-5 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-[#141414]">Detail Proyek</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Isi informasi proyek setelah memilih siswa.</p>
                </div>

                <div>
                    <label for="judul" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Judul Proyek <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="judul" name="judul"
                           class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                           value="{{ old('judul') }}" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kategori" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Kategori <span class="text-rose-500">*</span>
                        </label>
                        <select id="kategori" name="kategori" required
                                class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="website" {{ old('kategori') == 'website' ? 'selected' : '' }}>Website</option>
                            <option value="game" {{ old('kategori') == 'game' ? 'selected' : '' }}>Game</option>
                        </select>
                    </div>

                    <div>
                        <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Tanggal Proyek
                        </label>
                        <input type="date" id="tanggal" name="tanggal"
                               class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                               value="{{ old('tanggal') }}">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Deskripsi Singkat
                    </label>
                    <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                           class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                           value="{{ old('deskripsi_singkat') }}"
                           placeholder="Ringkas">
                    <p class="text-xs text-gray-400 mt-1">Masukkan deskripsi singkat</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Deskripsi Lengkap <span class="text-rose-500">*</span>
                    </label>

                    <div id="editorDeskripsi" class="bg-white rounded-xl"></div>
                    <textarea id="deskripsi" name="deskripsi" class="hidden">{!! old('deskripsi') !!}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="link_demo" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Link Demo
                        </label>
                        <input type="url" id="link_demo" name="link_demo"
                               class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                               value="{{ old('link_demo') }}">
                    </div>

                    <div>
                        <label for="thumbnail" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Thumbnail Proyek <span class="text-rose-500">*</span>
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
                        <p class="text-xs text-gray-400 mt-1.5">Wajib upload thumbnail saat menambah proyek baru.</p>
                    </div>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.proyek.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl border border-[#ECEAE4] bg-white text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold transition shadow-sm">
                    Simpan Proyek
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL VALIDASI --}}
<div id="formWarningModal" class="hidden">
    <div class="fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-4">
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg">
            <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4]">
                <div class="px-6 py-4 border-b border-[#ECEAE4] bg-[#F7F6F2]">
                    <h3 class="text-base font-bold text-[#141414]">Form belum lengkap</h3>
                </div>

                <div class="px-6 py-5">
                    <div class="flex gap-4 items-start">
                        <div class="w-11 h-11 rounded-xl bg-[#F5B800]/20 flex items-center justify-center shrink-0">
                            <i class="bi bi-exclamation-triangle-fill text-[#D9A000] text-lg"></i>
                        </div>

                        <div class="flex-1 min-w-0">
                            <p class="text-sm text-gray-700 mb-3">Ada data yang belum kamu isi:</p>
                            <ul id="formWarningList" class="space-y-2"></ul>
                            <p class="text-xs text-gray-400 mt-4">
                                Isi dulu datanya, baru klik tombol <span class="font-semibold text-[#141414]">Simpan Proyek</span>.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex justify-end">
                    <button type="button" id="closeWarningModalBtn"
                            class="px-7 py-2.5 rounded-xl bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] font-semibold text-sm transition">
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
            return (nama.includes(term) || kelas.includes(term) || nis.includes(term) || text.includes(term)) ? data : null;
        }
    });

    function fillSiswaFields() {
        const opt = $siswa.find(':selected');
        const nama = opt.data('nama') || '';
        const kelas = opt.data('kelas') || '';
        const nis = opt.data('nis') || '';
        $('#nama_siswa').val(nama);
        $('#kelas').val(kelas);
        $('#nis').val(nis);
        $('#previewNama').text(nama || '-');
        $('#previewKelas').text(kelas || '-');
        $('#previewNis').text(nis || '-');
    }

    $siswa.on('change', fillSiswaFields);
    fillSiswaFields();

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
    if (textarea.value && textarea.value.trim() !== '') quill.root.innerHTML = textarea.value;
    quill.on('text-change', () => { textarea.value = quill.root.innerHTML; });

    const warningModalRoot = document.getElementById('formWarningModal');
    document.body.appendChild(warningModalRoot);
    const warningList = document.getElementById('formWarningList');
    const closeBtn = document.getElementById('closeWarningModalBtn');

    function openWarning(items = []) {
        warningList.innerHTML = '';
        items.forEach(txt => {
            const li = document.createElement('li');
            li.className = 'flex items-center gap-3 text-gray-700';
            li.innerHTML = `<span class="w-5 h-5 rounded-full bg-[#F5B800]/20 flex items-center justify-center shrink-0"><span class="text-[#9A6F00] text-xs font-bold">!</span></span><span class="text-sm">${txt}</span>`;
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
    warningModalRoot.addEventListener('click', (e) => { if (e.target.classList.contains('fixed')) closeWarning(); });
    document.addEventListener('keydown', (e) => { if (!warningModalRoot.classList.contains('hidden') && e.key === 'Escape') closeWarning(); });

    function stripHtml(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return (tmp.textContent || tmp.innerText || '').trim();
    }

    document.getElementById('proyekForm').addEventListener('submit', function (e) {
        textarea.value = quill.root.innerHTML;
        const missing = [];
        if (!$siswa.val()) missing.push('Siswa wajib dipilih.');
        if (!(document.getElementById('judul')?.value || '').trim()) missing.push('Judul proyek wajib diisi.');
        if (!(document.getElementById('kategori')?.value || '').trim()) missing.push('Kategori proyek wajib dipilih.');
        if (!stripHtml(quill.root.innerHTML)) missing.push('Deskripsi lengkap wajib diisi.');
        const thumb = document.getElementById('thumbnail');
        if (!thumb || !thumb.files || thumb.files.length === 0) missing.push('Thumbnail proyek wajib diupload.');
        if ($siswa.val() && (!($('#nis').val() || '').trim() || !($('#kelas').val() || '').trim() || !($('#nama_siswa').val() || '').trim())) {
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