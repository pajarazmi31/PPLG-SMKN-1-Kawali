@extends('layouts.siswa')

@section('title', 'Tambah Proyek - PPLG')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 200px; max-height: 400px; overflow-y: auto; }
    .ql-container { font-size: 14px; }
    
    /* Animasi untuk modal */
    @keyframes scale-in {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
    }

    .animate-scale-in {
        animation: scale-in 0.3s ease-out;
    }

    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Tambahkan data proyek aplikasi / website kamu.</p>
        </div>

        <a href="{{ route('siswa.proyek.index') }}"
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
        <form action="{{ route('siswa.proyek.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" id="proyekForm" novalidate>
            @csrf

            {{-- Judul --}}
            <div>
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">
                    Judul Proyek <span class="text-red-500">*</span>
                </label>
                <input type="text" id="judul" name="judul"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('judul') }}" required>
            </div>

            {{-- Nama/Kelas/NIS (Auto) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Siswa</label>
                    <input type="text" name="nama_siswa"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm bg-gray-50 text-gray-700"
                           value="{{ old('nama_siswa', $prefill['nama_siswa'] ?? '') }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                    <input type="text" name="kelas"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm bg-gray-50 text-gray-700"
                           value="{{ old('kelas', $prefill['kelas'] ?? '') }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">NIS</label>
                    <input type="text" name="nis"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm bg-gray-50 text-gray-700"
                           value="{{ old('nis', $prefill['nis'] ?? '') }}" readonly>
                </div>
            </div>

            {{-- Deskripsi Singkat --}}
            <div>
                <label for="deskripsi_singkat" class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('deskripsi_singkat') }}">
                <p class="text-xs text-gray-400 mt-1">Ditampilkan di card proyek dan hero detail (jika diisi).</p>
            </div>

            {{-- Deskripsi Lengkap (Quill) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">
                    Deskripsi Lengkap <span class="text-red-500">*</span>
                </label>
                <div id="editorDeskripsi" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea id="deskripsi" name="deskripsi" class="hidden">{{ old('deskripsi') }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Text saja: tebal / miring / garis bawah.</p>
            </div>

            {{-- Link Demo --}}
            <div>
                <label for="link_demo" class="block text-sm font-semibold text-gray-700 mb-1">Link Demo</label>
                <input type="url" id="link_demo" name="link_demo"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('link_demo') }}">
            </div>

            {{-- Thumbnail --}}
            <div>
                <label for="thumbnail" class="block text-sm font-semibold text-gray-700 mb-1">
                    Thumbnail Proyek <span class="text-red-500">*</span>
                </label>
                <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                       class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-700 file:text-white hover:file:bg-teal-800">
                <p class="text-xs text-gray-400 mt-1">Disarankan rasio 16:9, maksimal 2MB.</p>
            </div>

            {{-- Status publish --}}
            <div class="flex items-center gap-2 opacity-70">
                <input type="checkbox" checked disabled class="w-4 h-4 text-teal-600 border-gray-300 rounded">
                <label class="text-sm text-gray-700">
                    Proyek akan tampil publik setelah diterima admin
                </label>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('siswa.proyek.index') }}"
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

{{-- ========================================
     MODAL VALIDASI PERINGATAN
======================================== --}}
<div id="validationModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-md">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden border border-amber-200 animate-scale-in">
            
            {{-- Header dengan Warning Icon --}}
            <div class="px-5 sm:px-6 py-4 sm:py-5 bg-gradient-to-r from-amber-500 to-amber-600 text-center">
                <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-3 rounded-full bg-white flex items-center justify-center animate-shake">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mb-1">Form Belum Lengkap!</h3>
                <p class="text-sm text-amber-50">Ada beberapa field yang wajib diisi</p>
            </div>

            {{-- Content --}}
            <div class="px-5 sm:px-6 py-4 sm:py-5 max-h-[60vh] overflow-y-auto">
                
                {{-- Info Message --}}
                <div class="mb-4 p-3 bg-amber-50 border-l-4 border-amber-500 rounded-lg">
                    <div class="flex gap-2.5">
                        <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs sm:text-sm text-amber-800">
                            Pastikan semua field yang <strong>wajib diisi (*)</strong> sudah terisi sebelum menyimpan proyek.
                        </p>
                    </div>
                </div>

                {{-- List Field yang Kosong --}}
                <div class="mb-4">
                    <p class="text-xs sm:text-sm font-semibold text-gray-700 mb-3">Field yang belum diisi:</p>
                    <ul id="validationList" class="space-y-2"></ul>
                </div>

            </div>

            {{-- Footer Actions --}}
            <div class="px-5 sm:px-6 py-4 border-t border-gray-200 flex justify-end">
                <button type="button" 
                        onclick="closeValidationModal()"
                        data-no-drag
                        class="px-6 py-3 rounded-lg bg-amber-600 text-white text-sm font-semibold hover:bg-amber-700 transition hover:shadow-lg">
                    Oke, Saya Isi Dulu
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ========================================
     MODAL SUCCESS - DATA BERHASIL DITAMBAHKAN
======================================== --}}
<div id="successModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-sm">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden animate-scale-in text-center p-6 sm:p-8">
            
            {{-- Success Icon --}}
            <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center animate-scale-in">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            {{-- Message --}}
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Berhasil Ditambahkan!</h3>
            <p class="text-sm text-gray-600 mb-6">Proyek kamu berhasil ditambahkan dan menunggu verifikasi admin.</p>

            {{-- Button --}}
            <button type="button" 
                    onclick="closeSuccessModal()"
                    data-no-drag
                    class="w-full px-6 py-3 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition hover:shadow-lg">
                Lihat Daftar Proyek
            </button>

        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================
    // QUILL EDITOR
    // =========================
    const toolbarOptions = [
        ['bold', 'italic', 'underline', 'strike'],
        [{ 'list': 'ordered' }, { 'list': 'bullet' }],
        ['clean']
    ];

    const quillDeskripsi = new Quill('#editorDeskripsi', {
        theme: 'snow',
        modules: { toolbar: toolbarOptions },
        placeholder: 'Tulis deskripsi proyek (text saja)...'
    });

    const textarea = document.getElementById('deskripsi');
    if (textarea.value) quillDeskripsi.root.innerHTML = textarea.value;

    // =========================
    // MODAL VALIDATION
    // =========================
    const validationModal = document.getElementById('validationModal');
    const validationList = document.getElementById('validationList');

    function openValidationModal(missingFields) {
        // Clear list
        validationList.innerHTML = '';

        // Add missing fields to list
        missingFields.forEach((field, index) => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-3 text-gray-700 bg-gray-50 p-3 rounded-lg border border-gray-200';
            li.innerHTML = `
                <div class="mt-0.5 w-6 h-6 rounded-full bg-amber-100 flex items-center justify-center shrink-0">
                    <svg class="w-3.5 h-3.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-xs sm:text-sm font-medium text-gray-900">${field.label}</p>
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
    }

    // Close on ESC
    document.addEventListener('keydown', function(e) {
        if (!validationModal.classList.contains('hidden') && e.key === 'Escape') {
            closeValidationModal();
        }
    });

    // Close on overlay click
    validationModal.addEventListener('click', function(e) {
        if (e.target === validationModal) {
            closeValidationModal();
        }
    });

    // =========================
    // MODAL SUCCESS (untuk CREATE)
    // =========================
    const successModal = document.getElementById('successModal');

    window.closeSuccessModal = function() {
        successModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        // Redirect ke halaman index setelah tutup modal
        window.location.href = "{{ route('siswa.proyek.index') }}";
    }

    // Cek apakah ada flash message success HANYA dari CREATE (bukan dari delete)
    @if(session('success') && session('action') === 'created')
        setTimeout(() => {
            successModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }, 300);
    @endif

    // Close success modal on ESC
    document.addEventListener('keydown', function(e) {
        if (!successModal.classList.contains('hidden') && e.key === 'Escape') {
            closeSuccessModal();
        }
    });

    // Close success modal on overlay click
    successModal.addEventListener('click', function(e) {
        if (e.target === successModal) {
            closeSuccessModal();
        }
    });

    // =========================
    // FORM VALIDATION & SUBMIT
    // =========================
    document.getElementById('proyekForm').addEventListener('submit', function (e) {
        // Sync Quill content to textarea
        textarea.value = quillDeskripsi.root.innerHTML;

        const missingFields = [];

        // Validasi Judul
        const judulEl = document.getElementById('judul');
        const judul = (judulEl.value || '').trim();
        if (!judul) {
            missingFields.push({
                label: 'Judul Proyek',
                message: 'Judul proyek harus diisi'
            });
        }

        // Validasi Deskripsi Lengkap
        const descText = (quillDeskripsi.getText() || '').trim();
        if (!descText) {
            missingFields.push({
                label: 'Deskripsi Lengkap',
                message: 'Deskripsi lengkap proyek harus diisi'
            });
        }

        // Validasi Thumbnail
        const thumbEl = document.getElementById('thumbnail');
        if (!thumbEl || !thumbEl.files || thumbEl.files.length === 0) {
            missingFields.push({
                label: 'Thumbnail Proyek',
                message: 'Thumbnail proyek harus diupload (format gambar, maks 2MB)'
            });
        }

        // Jika ada field yang kosong
        if (missingFields.length > 0) {
            e.preventDefault();
            openValidationModal(missingFields);

            // Auto focus ke field pertama yang kosong
            setTimeout(() => {
                if (!judul) {
                    judulEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    judulEl.focus();
                } else if (!descText) {
                    quillDeskripsi.focus();
                } else {
                    thumbEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 500);

            return false;
        }

        // Jika semua valid, form akan disubmit
    });
});
</script>
@endpush
@endsection