@extends('layouts.siswa')

@section('title', 'Tambah Proyek - PPLG')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-toolbar.ql-snow {
        border-color: #ECEAE4 !important;
        border-top-left-radius: 0.75rem;
        border-top-right-radius: 0.75rem;
        background: #F7F6F2;
    }
    .ql-container.ql-snow {
        border-color: #ECEAE4 !important;
        border-bottom-left-radius: 0.75rem;
        border-bottom-right-radius: 0.75rem;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 14px;
    }
    .ql-editor { min-height: 200px; max-height: 400px; overflow-y: auto; }

    @keyframes scale-in {
        from { opacity: 0; transform: scale(0.92); }
        to { opacity: 1; transform: scale(1); }
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-6px); }
        75% { transform: translateX(6px); }
    }
    .animate-scale-in { animation: scale-in 0.25s ease-out; }
    .animate-shake { animation: shake 0.45s ease-in-out; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Formulir Pengajuan
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Tambah Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Tambahkan data proyek aplikasi, website, atau gim kamu.</p>
        </div>

        <a href="{{ route('siswa.proyek.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-[#ECEAE4] text-sm font-semibold text-[#141414] hover:border-[#F5B800] hover:bg-[#F5B800]/10 transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800">
            <div class="font-bold mb-1.5 flex items-center gap-2">
                <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                <span>Terjadi kesalahan:</span>
            </div>
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-6 md:p-8">
        <form action="{{ route('siswa.proyek.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="proyekForm" novalidate>
            @csrf

            {{-- Judul --}}
            <div>
                <label for="judul" class="block text-sm font-bold text-[#141414] mb-1.5">
                    Judul Proyek <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="judul" name="judul"
                       placeholder="Contoh: Aplikasi Manajemen Perpustakaan"
                       class="w-full rounded-xl bg-[#F7F6F2] border border-[#ECEAE4] px-4 py-2.5 text-sm text-[#141414] placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/50 focus:border-[#F5B800] transition"
                       value="{{ old('judul') }}" required>
            </div>

            {{-- Nama/Kelas/NIS (Auto) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Siswa</label>
                    <input type="text" name="nama_siswa"
                           class="w-full rounded-xl border border-[#ECEAE4] px-4 py-2.5 text-sm bg-[#F7F6F2] text-gray-600"
                           value="{{ old('nama_siswa', $prefill['nama_siswa'] ?? '') }}" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Kelas</label>
                    <input type="text" name="kelas"
                           class="w-full rounded-xl border border-[#ECEAE4] px-4 py-2.5 text-sm bg-[#F7F6F2] text-gray-600"
                           value="{{ old('kelas', $prefill['kelas'] ?? '') }}" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">NIS</label>
                    <input type="text" name="nis"
                           class="w-full rounded-xl border border-[#ECEAE4] px-4 py-2.5 text-sm bg-[#F7F6F2] text-gray-600 tabular-nums"
                           value="{{ old('nis', $prefill['nis'] ?? '') }}" readonly>
                </div>
            </div>

            {{-- Deskripsi Singkat --}}
            <div>
                <label for="deskripsi_singkat" class="block text-sm font-bold text-[#141414] mb-1.5">Deskripsi Singkat</label>
                <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                       placeholder="Ringkasan satu kalimat tentang proyek kamu"
                       class="w-full rounded-xl bg-[#F7F6F2] border border-[#ECEAE4] px-4 py-2.5 text-sm text-[#141414] placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/50 focus:border-[#F5B800] transition"
                       value="{{ old('deskripsi_singkat') }}">
            </div>

            {{-- Deskripsi Lengkap --}}
            <div>
                <label class="block text-sm font-bold text-[#141414] mb-1.5">
                    Deskripsi Lengkap <span class="text-rose-500">*</span>
                </label>
                <div id="editorDeskripsi" class="bg-white rounded-xl"></div>
                <textarea id="deskripsi" name="deskripsi" class="hidden">{{ old('deskripsi') }}</textarea>
            </div>

            {{-- Link Demo --}}
            <div>
                <label for="link_demo" class="block text-sm font-bold text-[#141414] mb-1.5">Link Demo</label>
                <input type="url" id="link_demo" name="link_demo"
                       placeholder="https://contoh-proyek.com"
                       class="w-full rounded-xl bg-[#F7F6F2] border border-[#ECEAE4] px-4 py-2.5 text-sm text-[#141414] placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/50 focus:border-[#F5B800] transition"
                       value="{{ old('link_demo') }}">
            </div>

            {{-- Thumbnail --}}
            <div>
                <label for="thumbnail" class="block text-sm font-bold text-[#141414] mb-1.5">
                    Thumbnail Proyek <span class="text-rose-500">*</span>
                </label>
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-dashed border-[#D6D3C9] hover:border-[#F5B800] transition">
                    <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:transition file:cursor-pointer">
                    <p class="text-xs text-gray-500 mt-2">Disarankan rasio 16:9, format JPG/PNG/WEBP, maksimal 2MB.</p>
                </div>
            </div>

            {{-- Status publish info --}}
            <div class="flex items-center gap-2.5 p-3.5 rounded-xl bg-[#F5B800]/15 border border-[#F5B800]/30">
                <input type="checkbox" checked disabled class="w-4 h-4 accent-[#141414] rounded">
                <label class="text-xs sm:text-sm font-medium text-[#141414]">
                    Proyek akan tampil di halaman publik setelah diterima admin.
                </label>
            </div>

            <div class="pt-4 border-t border-[#ECEAE4] flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a href="{{ route('siswa.proyek.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-[#ECEAE4] text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-[#F5B800] text-[#141414] text-sm font-bold hover:bg-[#141414] hover:text-white transition shadow-sm cursor-pointer">
                    <i class="bi bi-check2-circle"></i>
                    <span>Simpan Proyek</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL VALIDASI PERINGATAN --}}
<div id="validationModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-md">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4] animate-scale-in">
            <div class="px-6 py-5 bg-[#141414] text-center">
                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-[#F5B800] text-[#141414] flex items-center justify-center animate-shake">
                    <i class="bi bi-exclamation-triangle-fill text-2xl"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mb-1">Form Belum Lengkap!</h3>
                <p class="text-xs sm:text-sm text-white/70">Ada beberapa kolom yang wajib diisi</p>
            </div>

            <div class="px-6 py-5 max-h-[60vh] overflow-y-auto space-y-4">
                <div class="p-3.5 bg-[#F5B800]/15 border-l-4 border-[#F5B800] rounded-xl">
                    <p class="text-xs sm:text-sm text-[#141414]/85">
                        Pastikan semua field yang <strong>wajib diisi (*)</strong> sudah terisi sebelum menyimpan proyek.
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2.5">Field yang belum diisi:</p>
                    <ul id="validationList" class="space-y-2"></ul>
                </div>
            </div>

            <div class="px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex justify-end">
                <button type="button" onclick="closeValidationModal()" data-no-drag
                        class="px-6 py-2.5 rounded-xl bg-[#F5B800] text-[#141414] text-sm font-bold hover:bg-[#141414] hover:text-white transition">
                    Oke, Saya Isi Dulu
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL SUCCESS --}}
<div id="successModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-sm">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden animate-scale-in text-center p-7">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#F5B800] text-[#141414] flex items-center justify-center">
                <i class="bi bi-check-lg text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-[#141414] mb-1.5">Berhasil Ditambahkan!</h3>
            <p class="text-sm text-gray-500 mb-6">Proyek kamu berhasil ditambahkan dan menunggu verifikasi admin.</p>
            <button type="button" onclick="closeSuccessModal()" data-no-drag
                    class="w-full px-6 py-3 rounded-xl bg-[#141414] text-white text-sm font-bold hover:bg-[#F5B800] hover:text-[#141414] transition">
                Lihat Daftar Proyek
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
        ['clean']
    ];

    const quillDeskripsi = new Quill('#editorDeskripsi', {
        theme: 'snow',
        modules: { toolbar: toolbarOptions },
        placeholder: 'Tulis deskripsi proyek dengan bahasa yang sopan dan mudah dipahami...'
    });

    const textarea = document.getElementById('deskripsi');
    if (textarea.value) quillDeskripsi.root.innerHTML = textarea.value;

    const validationModal = document.getElementById('validationModal');
    const validationList = document.getElementById('validationList');

    function openValidationModal(missingFields) {
        validationList.innerHTML = '';
        missingFields.forEach((field) => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-3 text-gray-700 bg-[#F7F6F2] p-3 rounded-xl border border-[#ECEAE4]';
            li.innerHTML = `
                <div class="mt-0.5 w-6 h-6 rounded-full bg-[#F5B800]/20 text-[#D9A000] flex items-center justify-center shrink-0">
                    <i class="bi bi-x text-base"></i>
                </div>
                <div class="flex-1">
                    <p class="text-xs sm:text-sm font-bold text-[#141414]">${field.label}</p>
                    <p class="text-xs text-gray-500 mt-0.5">${field.message}</p>
                </div>
            `;
            validationList.appendChild(li);
        });
        validationModal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    window.closeValidationModal = function() {
        validationModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    const successModal = document.getElementById('successModal');
    window.closeSuccessModal = function() {
        successModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        window.location.href = "{{ route('siswa.proyek.index') }}";
    };

    @if(session('success') && session('action') === 'created')
        setTimeout(() => {
            successModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }, 300);
    @endif

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!validationModal.classList.contains('hidden')) closeValidationModal();
            if (!successModal.classList.contains('hidden')) closeSuccessModal();
        }
    });

    validationModal.addEventListener('click', (e) => { if (e.target === validationModal) closeValidationModal(); });
    successModal.addEventListener('click', (e) => { if (e.target === successModal) closeSuccessModal(); });

    document.getElementById('proyekForm').addEventListener('submit', function (e) {
        textarea.value = quillDeskripsi.root.innerHTML;
        const missingFields = [];

        const judulEl = document.getElementById('judul');
        const judul = (judulEl.value || '').trim();
        if (!judul) {
            missingFields.push({ label: 'Judul Proyek', message: 'Judul proyek harus diisi' });
        }

        const descText = (quillDeskripsi.getText() || '').trim();
        if (!descText) {
            missingFields.push({ label: 'Deskripsi Lengkap', message: 'Deskripsi lengkap proyek harus diisi' });
        }

        const thumbEl = document.getElementById('thumbnail');
        if (!thumbEl || !thumbEl.files || thumbEl.files.length === 0) {
            missingFields.push({ label: 'Thumbnail Proyek', message: 'Thumbnail proyek harus diupload (format gambar, maks 2MB)' });
        }

        if (missingFields.length > 0) {
            e.preventDefault();
            openValidationModal(missingFields);
            setTimeout(() => {
                if (!judul) {
                    judulEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    judulEl.focus();
                } else if (!descText) {
                    quillDeskripsi.focus();
                } else {
                    thumbEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 400);
            return false;
        }
    });
});
</script>
@endpush
@endsection