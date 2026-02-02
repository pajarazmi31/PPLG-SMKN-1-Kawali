@extends('layouts.siswa')

@section('title', 'Edit Proyek - PPLG')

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

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(249, 115, 22, 0.4);
        }
        50% {
            box-shadow: 0 0 30px rgba(249, 115, 22, 0.6);
        }
    }

    .animate-scale-in {
        animation: scale-in 0.3s ease-out;
    }

    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }

    .animate-pulse-glow {
        animation: pulse-glow 2s ease-in-out infinite;
    }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto px-6 py-8">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui data proyek aplikasi / website kamu.</p>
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
        <form action="{{ route('siswa.proyek.update', $proyek->slug ?? $proyek->id) }}"
              method="POST" enctype="multipart/form-data" class="space-y-6" id="proyekForm">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div>
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">
                    Judul Proyek <span class="text-red-500">*</span>
                </label>
                <input type="text" id="judul" name="judul"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('judul', $proyek->judul) }}" required>
            </div>

            {{-- Nama/Kelas/NIS (Auto & readonly) --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Siswa</label>
                    <input type="text" name="nama_siswa"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm bg-gray-50 text-gray-700"
                           value="{{ old('nama_siswa', $prefill['nama_siswa'] ?? $proyek->nama_siswa) }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kelas</label>
                    <input type="text" name="kelas"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm bg-gray-50 text-gray-700"
                           value="{{ old('kelas', $prefill['kelas'] ?? $proyek->kelas) }}" readonly>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">NIS</label>
                    <input type="text" name="nis"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm bg-gray-50 text-gray-700"
                           value="{{ old('nis', $prefill['nis'] ?? $proyek->nis) }}" readonly>
                </div>
            </div>

            {{-- Deskripsi Singkat --}}
            <div>
                <label for="deskripsi_singkat" class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('deskripsi_singkat', $proyek->deskripsi_singkat) }}">
                <p class="text-xs text-gray-400 mt-1">Ditampilkan di card proyek dan hero detail (jika diisi).</p>
            </div>

            {{-- Deskripsi Lengkap (Quill text-only) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi Lengkap</label>
                <div id="editorDeskripsi" class="bg-white rounded-lg border border-gray-300"></div>
                <textarea id="deskripsi" name="deskripsi" class="hidden">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Text saja: tebal / miring / garis bawah.</p>
            </div>

            {{-- Link Demo --}}
            <div>
                <label for="link_demo" class="block text-sm font-semibold text-gray-700 mb-1">Link Demo</label>
                <input type="url" id="link_demo" name="link_demo"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-teal-500"
                       value="{{ old('link_demo', $proyek->link_demo) }}">
            </div>

            {{-- Thumbnail - IMPROVED --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Thumbnail Proyek 
                    <span class="text-xs font-normal text-gray-500">(Opsional - Biarkan kosong jika tidak ingin mengubah)</span>
                </label>
                
                {{-- Preview Foto Lama --}}
                @if($proyek->thumbnail)
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-xs font-semibold text-gray-600 mb-2">📷 Thumbnail Saat Ini:</p>
                        <div class="flex items-start gap-4">
                            <img src="{{ Storage::url($proyek->thumbnail) }}" 
                                 alt="Thumbnail Preview" 
                                 class="w-32 h-20 object-cover rounded-lg border border-gray-300 shadow-sm">
                            <div class="flex-1">
                                <p class="text-xs text-gray-600 mb-2">
                                    Foto ini akan tetap digunakan jika Anda tidak mengupload foto baru.
                                </p>
                                <a href="{{ Storage::url($proyek->thumbnail) }}" 
                                   target="_blank" 
                                   class="inline-flex items-center gap-1.5 text-xs text-teal-600 hover:text-teal-700 font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    Lihat Ukuran Penuh
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Input Upload Foto Baru --}}
                <div class="relative">
                    <input type="file" 
                           id="thumbnail" 
                           name="thumbnail" 
                           accept="image/*"
                           class="block w-full text-sm text-gray-700 file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-teal-700 file:text-white hover:file:bg-teal-800 transition"
                           onchange="previewNewThumbnail(event)">
                </div>

                {{-- Preview Foto Baru (sebelum upload) --}}
                <div id="newThumbnailPreview" class="hidden mt-3 p-4 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="text-xs font-semibold text-blue-700 mb-2">✨ Preview Foto Baru:</p>
                    <div class="flex items-start gap-4">
                        <img id="newThumbnailImage" 
                             src="" 
                             alt="Preview" 
                             class="w-32 h-20 object-cover rounded-lg border border-blue-300 shadow-sm">
                        <div class="flex-1">
                            <p class="text-xs text-blue-700 mb-2">
                                Foto ini akan menggantikan thumbnail lama setelah disimpan.
                            </p>
                            <button type="button" 
                                    onclick="cancelNewThumbnail()"
                                    class="text-xs text-red-600 hover:text-red-700 font-medium">
                                ✕ Batalkan Foto Baru
                            </button>
                        </div>
                    </div>
                </div>

                <p class="text-xs text-gray-500 mt-2">
                    💡 <strong>Tips:</strong> Disarankan rasio 16:9, maksimal 2MB. Format: JPG, PNG, WEBP.
                </p>
            </div>

            <div class="pt-4 flex justify-end gap-3">
                <a href="{{ route('siswa.proyek.index') }}"
                   class="inline-flex items-center px-4 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-lg bg-teal-700 text-white text-sm font-semibold hover:bg-teal-800">
                    Update Proyek
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ========================================
     MODAL PERINGATAN EDIT (ESTETIK)
======================================== --}}
<div id="editWarningModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-lg">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden border-2 border-orange-300 animate-scale-in">
            
            {{-- Header dengan Icon --}}
            <div class="px-5 sm:px-6 py-5 sm:py-6 bg-gradient-to-br from-orange-500 via-orange-600 to-amber-600 text-center relative overflow-hidden">
                {{-- Decorative circles --}}
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -mr-16 -mt-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full -ml-12 -mb-12"></div>
                
                <div class="relative z-10">
                    <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 rounded-full bg-white flex items-center justify-center animate-pulse-glow">
                        <svg class="w-10 h-10 sm:w-12 sm:h-12 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl sm:text-2xl font-bold text-white mb-2 drop-shadow-lg">Peringatan Edit Proyek</h3>
                    <p class="text-sm text-orange-50">Perhatikan informasi penting ini</p>
                </div>
            </div>

            {{-- Content --}}
            <div class="px-5 sm:px-6 py-5 sm:py-6">
                
                {{-- Main Message --}}
                <div class="mb-5 p-4 bg-gradient-to-r from-orange-50 to-amber-50 border-l-4 border-orange-500 rounded-lg">
                    <div class="flex gap-3">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm sm:text-base text-gray-800 font-semibold mb-2">
                                Jika kamu edit proyek, status akan kembali ke <span class="text-orange-600">PENDING</span>
                            </p>
                            <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                                Proyek yang sudah <strong>diterima</strong> akan perlu <strong>verifikasi ulang</strong> dari admin setelah diedit.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Detail Info Cards --}}
                <div class="space-y-3 mb-5">
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs sm:text-sm text-gray-700">
                                <strong>Yang Bisa Diedit:</strong> Judul, deskripsi, link demo, dan thumbnail proyek.
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                        <div class="w-8 h-8 rounded-lg bg-purple-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-xs sm:text-sm text-gray-700">
                                <strong>Proses Review:</strong> Admin akan mereview ulang perubahan yang kamu buat.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Question --}}
                <div class="text-center mb-1">
                    <p class="text-base sm:text-lg font-bold text-gray-900">
                        Yakin ingin melanjutkan edit?
                    </p>
                </div>

            </div>

            {{-- Footer Actions --}}
            <div class="px-5 sm:px-6 py-4 bg-gray-50 border-t border-gray-200 flex gap-3">
                <button type="button" 
                        onclick="closeEditWarningModal()"
                        data-no-drag
                        class="flex-1 px-4 py-3 rounded-lg bg-white border-2 border-gray-300 text-gray-700 text-sm font-semibold hover:bg-gray-50 transition shadow-sm">
                    Batal
                </button>
                <button type="button" 
                        onclick="confirmEdit()"
                        data-no-drag
                        class="flex-1 px-4 py-3 rounded-lg bg-gradient-to-r from-orange-600 to-orange-500 text-white text-sm font-semibold hover:from-orange-700 hover:to-orange-600 transition shadow-lg hover:shadow-xl">
                    Ya, Lanjut Edit
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ========================================
     MODAL SUCCESS - DATA BERHASIL DIUPDATE
======================================== --}}
<div id="successModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-md">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden animate-scale-in text-center p-6 sm:p-8">
            
            {{-- Success Icon --}}
            <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center animate-scale-in">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            {{-- Message --}}
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Berhasil Diupdate!</h3>
            <p class="text-sm text-gray-600 mb-6">Proyek kamu berhasil diperbarui dan menunggu verifikasi ulang dari admin.</p>

            {{-- Button --}}
            <button type="button" 
                    onclick="closeSuccessModal()"
                    data-no-drag
                    class="w-full px-6 py-3 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition hover:shadow-lg">
                Kembali ke Daftar Proyek
            </button>

        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    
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

    const oldDeskripsi = document.getElementById('deskripsi').value;
    if (oldDeskripsi) quillDeskripsi.root.innerHTML = oldDeskripsi;

    // =========================
    // THUMBNAIL PREVIEW
    // =========================
    window.previewNewThumbnail = function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('newThumbnailImage').src = e.target.result;
                document.getElementById('newThumbnailPreview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    };

    window.cancelNewThumbnail = function() {
        document.getElementById('thumbnail').value = '';
        document.getElementById('newThumbnailPreview').classList.add('hidden');
    };

    // =========================
    // MODAL EDIT WARNING
    // =========================
    const editWarningModal = document.getElementById('editWarningModal');
    const proyekForm = document.getElementById('proyekForm');
    let allowSubmit = false;

    window.closeEditWarningModal = function() {
        editWarningModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    window.confirmEdit = function() {
        allowSubmit = true;
        closeEditWarningModal();
        // Sync Quill content
        document.getElementById('deskripsi').value = quillDeskripsi.root.innerHTML;
        // Submit form
        proyekForm.submit();
    }

    // Intercept form submit untuk tampilkan modal warning dulu
    proyekForm.addEventListener('submit', function(e) {
        if (!allowSubmit) {
            e.preventDefault();
            editWarningModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    });

    // Close modal on ESC
    document.addEventListener('keydown', function(e) {
        if (!editWarningModal.classList.contains('hidden') && e.key === 'Escape') {
            closeEditWarningModal();
        }
    });

    // Close modal on overlay click
    editWarningModal.addEventListener('click', function(e) {
        if (e.target === editWarningModal) {
            closeEditWarningModal();
        }
    });

    // =========================
    // MODAL SUCCESS
    // =========================
    const successModal = document.getElementById('successModal');

    window.closeSuccessModal = function() {
        successModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        // Redirect ke index
        window.location.href = "{{ route('siswa.proyek.index') }}";
    }

    // Cek apakah ada flash message success dari UPDATE
    @if(session('success') && session('action') === 'updated')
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

});
</script>
@endpush
@endsection