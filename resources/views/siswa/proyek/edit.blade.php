@extends('layouts.siswa')

@section('title', 'Edit Proyek - PPLG')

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
    .animate-scale-in { animation: scale-in 0.25s ease-out; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Perbarui Data
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui data proyek aplikasi, website, atau gim kamu.</p>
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
        <form action="{{ route('siswa.proyek.update', $proyek->slug ?? $proyek->id) }}"
              method="POST" enctype="multipart/form-data" class="space-y-6" id="proyekForm">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div>
                <label for="judul" class="block text-sm font-bold text-[#141414] mb-1.5">
                    Judul Proyek <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="judul" name="judul"
                       class="w-full rounded-xl bg-[#F7F6F2] border border-[#ECEAE4] px-4 py-2.5 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/50 focus:border-[#F5B800] transition"
                       value="{{ old('judul', $proyek->judul) }}" required>
            </div>

            {{-- Nama/Kelas/NIS --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Siswa</label>
                    <input type="text" name="nama_siswa"
                           class="w-full rounded-xl border border-[#ECEAE4] px-4 py-2.5 text-sm bg-[#F7F6F2] text-gray-600"
                           value="{{ old('nama_siswa', $prefill['nama_siswa'] ?? $proyek->nama_siswa) }}" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Kelas</label>
                    <input type="text" name="kelas"
                           class="w-full rounded-xl border border-[#ECEAE4] px-4 py-2.5 text-sm bg-[#F7F6F2] text-gray-600"
                           value="{{ old('kelas', $prefill['kelas'] ?? $proyek->kelas) }}" readonly>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">NIS</label>
                    <input type="text" name="nis"
                           class="w-full rounded-xl border border-[#ECEAE4] px-4 py-2.5 text-sm bg-[#F7F6F2] text-gray-600 tabular-nums"
                           value="{{ old('nis', $prefill['nis'] ?? $proyek->nis) }}" readonly>
                </div>
            </div>

            {{-- Deskripsi Singkat --}}
            <div>
                <label for="deskripsi_singkat" class="block text-sm font-bold text-[#141414] mb-1.5">Deskripsi Singkat</label>
                <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                       class="w-full rounded-xl bg-[#F7F6F2] border border-[#ECEAE4] px-4 py-2.5 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/50 focus:border-[#F5B800] transition"
                       value="{{ old('deskripsi_singkat', $proyek->deskripsi_singkat) }}">
            </div>

            {{-- Deskripsi Lengkap --}}
            <div>
                <label class="block text-sm font-bold text-[#141414] mb-1.5">Deskripsi Lengkap</label>
                <div id="editorDeskripsi" class="bg-white rounded-xl"></div>
                <textarea id="deskripsi" name="deskripsi" class="hidden">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
            </div>

            {{-- Link Demo --}}
            <div>
                <label for="link_demo" class="block text-sm font-bold text-[#141414] mb-1.5">Link Demo</label>
                <input type="url" id="link_demo" name="link_demo"
                       class="w-full rounded-xl bg-[#F7F6F2] border border-[#ECEAE4] px-4 py-2.5 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/50 focus:border-[#F5B800] transition"
                       value="{{ old('link_demo', $proyek->link_demo) }}">
            </div>

            {{-- Thumbnail --}}
            <div>
                <label class="block text-sm font-bold text-[#141414] mb-2">
                    Thumbnail Proyek
                    <span class="text-xs font-normal text-gray-500">(Biarkan kosong jika tidak ingin mengganti)</span>
                </label>

                @if($proyek->thumbnail)
                    <div class="mb-4 p-4 bg-[#F7F6F2] rounded-2xl border border-[#ECEAE4]">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-gray-400 mb-2.5">Thumbnail Saat Ini</p>
                        <div class="flex flex-col sm:flex-row items-start gap-4">
                            <img src="{{ Storage::url($proyek->thumbnail) }}"
                                 alt="Thumbnail Preview"
                                 class="w-36 h-24 object-cover rounded-xl border border-[#ECEAE4] shadow-sm">
                            <div class="flex-1">
                                <p class="text-xs text-gray-600 mb-2 leading-relaxed">
                                    Foto ini akan tetap digunakan jika kamu tidak mengupload foto baru.
                                </p>
                                <a href="{{ Storage::url($proyek->thumbnail) }}"
                                   target="_blank"
                                   class="inline-flex items-center gap-1.5 text-xs text-[#D9A000] hover:text-[#141414] font-bold transition">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                    <span>Lihat Ukuran Penuh</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-dashed border-[#D6D3C9] hover:border-[#F5B800] transition">
                    <input type="file"
                           id="thumbnail"
                           name="thumbnail"
                           accept="image/*"
                           class="block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:transition file:cursor-pointer"
                           onchange="previewNewThumbnail(event)">
                    <p class="text-xs text-gray-500 mt-2">Disarankan rasio 16:9, maksimal 2MB. Format: JPG, PNG, WEBP.</p>
                </div>

                <div id="newThumbnailPreview" class="hidden mt-3 p-4 bg-[#F5B800]/15 rounded-2xl border border-[#F5B800]/30">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#9A6F00] mb-2">Preview Foto Baru</p>
                    <div class="flex flex-col sm:flex-row items-start gap-4">
                        <img id="newThumbnailImage"
                             src=""
                             alt="Preview"
                             class="w-36 h-24 object-cover rounded-xl border border-[#F5B800]/50 shadow-sm">
                        <div class="flex-1">
                            <p class="text-xs text-[#141414]/80 mb-2">
                                Foto ini akan menggantikan thumbnail lama setelah disimpan.
                            </p>
                            <button type="button"
                                    onclick="cancelNewThumbnail()"
                                    class="inline-flex items-center gap-1 text-xs text-rose-600 hover:text-rose-700 font-bold">
                                <i class="bi bi-x-circle"></i>
                                <span>Batalkan Foto Baru</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#ECEAE4] flex flex-col-reverse sm:flex-row justify-end gap-3">
                <a href="{{ route('siswa.proyek.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-[#ECEAE4] text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-6 py-2.5 rounded-xl bg-[#F5B800] text-[#141414] text-sm font-bold hover:bg-[#141414] hover:text-white transition shadow-sm cursor-pointer">
                    <i class="bi bi-check2-circle"></i>
                    <span>Update Proyek</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL PERINGATAN EDIT --}}
<div id="editWarningModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-lg">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4] animate-scale-in">
            <div class="px-6 py-5 bg-[#141414] text-center">
                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-[#F5B800] text-[#141414] flex items-center justify-center">
                    <i class="bi bi-pencil-square text-2xl"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mb-1">Peringatan Edit Proyek</h3>
                <p class="text-xs sm:text-sm text-white/70">Perhatikan informasi penting berikut</p>
            </div>

            <div class="px-6 py-5 space-y-4">
                <div class="p-4 bg-[#F5B800]/15 border-l-4 border-[#F5B800] rounded-xl">
                    <p class="text-sm text-[#141414] font-bold mb-1">
                        Status akan kembali ke <span class="text-[#D9A000]">PENDING</span>
                    </p>
                    <p class="text-xs sm:text-sm text-[#141414]/80 leading-relaxed">
                        Proyek yang sudah <strong>diterima</strong> perlu <strong>verifikasi ulang</strong> dari admin setelah diedit.
                    </p>
                </div>

                <div class="space-y-2.5">
                    <div class="flex items-start gap-3 p-3 bg-[#F7F6F2] rounded-xl border border-[#ECEAE4]">
                        <div class="w-8 h-8 rounded-lg bg-[#141414] text-[#F5B800] flex items-center justify-center shrink-0">
                            <i class="bi bi-check2-circle"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-700">
                            <strong>Yang Bisa Diedit:</strong> Judul, deskripsi, link demo, dan thumbnail proyek.
                        </p>
                    </div>

                    <div class="flex items-start gap-3 p-3 bg-[#F7F6F2] rounded-xl border border-[#ECEAE4]">
                        <div class="w-8 h-8 rounded-lg bg-[#F5B800]/20 text-[#D9A000] flex items-center justify-center shrink-0">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-gray-700">
                            <strong>Proses Review:</strong> Admin akan meninjau ulang perubahan yang kamu buat.
                        </p>
                    </div>
                </div>

                <p class="text-center text-sm font-bold text-[#141414]">Yakin ingin melanjutkan edit?</p>
            </div>

            <div class="px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex gap-3">
                <button type="button" onclick="closeEditWarningModal()" data-no-drag
                        class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-[#ECEAE4] text-gray-700 text-sm font-semibold hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="button" onclick="confirmEdit()" data-no-drag
                        class="flex-1 px-4 py-2.5 rounded-xl bg-[#F5B800] text-[#141414] text-sm font-bold hover:bg-[#141414] hover:text-white transition">
                    Ya, Lanjut Edit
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
            <h3 class="text-xl font-bold text-[#141414] mb-1.5">Berhasil Diupdate!</h3>
            <p class="text-sm text-gray-500 mb-6">Proyek kamu berhasil diperbarui dan menunggu verifikasi ulang dari admin.</p>
            <button type="button" onclick="closeSuccessModal()" data-no-drag
                    class="w-full px-6 py-3 rounded-xl bg-[#141414] text-white text-sm font-bold hover:bg-[#F5B800] hover:text-[#141414] transition">
                Kembali ke Daftar Proyek
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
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

    const editWarningModal = document.getElementById('editWarningModal');
    const proyekForm = document.getElementById('proyekForm');
    let allowSubmit = false;

    window.closeEditWarningModal = function() {
        editWarningModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    };

    window.confirmEdit = function() {
        allowSubmit = true;
        closeEditWarningModal();
        document.getElementById('deskripsi').value = quillDeskripsi.root.innerHTML;
        proyekForm.submit();
    };

    proyekForm.addEventListener('submit', function(e) {
        if (!allowSubmit) {
            e.preventDefault();
            editWarningModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    });

    const successModal = document.getElementById('successModal');
    window.closeSuccessModal = function() {
        successModal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        window.location.href = "{{ route('siswa.proyek.index') }}";
    };

    @if(session('success') && session('action') === 'updated')
        setTimeout(() => {
            successModal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }, 300);
    @endif

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (!editWarningModal.classList.contains('hidden')) closeEditWarningModal();
            if (!successModal.classList.contains('hidden')) closeSuccessModal();
        }
    });

    editWarningModal.addEventListener('click', (e) => { if (e.target === editWarningModal) closeEditWarningModal(); });
    successModal.addEventListener('click', (e) => { if (e.target === successModal) closeSuccessModal(); });
});
</script>
@endpush
@endsection