@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Proyek - PPLG')

@push('styles')
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<style>
    .ql-editor { min-height: 200px; max-height: 400px; overflow-y: auto; }
    .ql-container { font-size: 14px; border-bottom-left-radius: 0.75rem; border-bottom-right-radius: 0.75rem; border-color: #ECEAE4 !important; }
    .ql-toolbar { border-top-left-radius: 0.75rem; border-top-right-radius: 0.75rem; border-color: #ECEAE4 !important; background: #F7F6F2; }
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
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui data proyek website / game siswa PPLG.</p>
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
        <form action="{{ route('admin.proyek.update', $proyek->id) }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6"
              id="proyekForm">
            @csrf
            @method('PUT')

            {{-- SECTION: DATA SISWA (LOCKED) --}}
            <div class="rounded-2xl border border-[#ECEAE4] bg-[#F7F6F2]/70 p-5 space-y-4">
                <div>
                    <h3 class="text-sm font-bold text-[#141414]">Data Siswa</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Data siswa dikunci dan tidak bisa diubah saat edit.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="rounded-xl border border-[#ECEAE4] bg-white p-3">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Nama</div>
                        <input type="text"
                               class="w-full bg-[#F7F6F2] rounded-lg border border-[#ECEAE4] px-3 py-2 text-sm text-[#141414] font-bold"
                               value="{{ old('nama_siswa', $proyek->nama_siswa) }}"
                               readonly>
                    </div>

                    <div class="rounded-xl border border-[#ECEAE4] bg-white p-3">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Kelas</div>
                        <input type="text"
                               class="w-full bg-[#F7F6F2] rounded-lg border border-[#ECEAE4] px-3 py-2 text-sm text-[#141414] font-bold"
                               value="{{ old('kelas', $proyek->kelas) }}"
                               readonly>
                    </div>

                    <div class="rounded-xl border border-[#ECEAE4] bg-white p-3">
                        <div class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">NIS</div>
                        <input type="text"
                               class="w-full bg-[#F7F6F2] rounded-lg border border-[#ECEAE4] px-3 py-2 text-sm text-[#141414] font-bold"
                               value="{{ old('nis', $proyek->nis) }}"
                               readonly>
                    </div>
                </div>

                <input type="hidden" name="user_id" value="{{ old('user_id', $proyek->user_id ?? '') }}">
                <input type="hidden" name="nama_siswa" value="{{ old('nama_siswa', $proyek->nama_siswa) }}">
                <input type="hidden" name="kelas" value="{{ old('kelas', $proyek->kelas) }}">
                <input type="hidden" name="nis" value="{{ old('nis', $proyek->nis) }}">
            </div>

            {{-- SECTION: DETAIL PROYEK --}}
            <div class="rounded-2xl border border-[#ECEAE4] p-5 space-y-6">
                <div>
                    <h3 class="text-sm font-bold text-[#141414]">Detail Proyek</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi proyek di bawah ini.</p>
                </div>

                <div>
                    <label for="judul" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Judul Proyek <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="judul" name="judul"
                           class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                           value="{{ old('judul', $proyek->judul) }}" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="kategori" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Kategori <span class="text-rose-500">*</span>
                        </label>
                        <select id="kategori" name="kategori" required
                                class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="website" {{ old('kategori', $proyek->kategori) == 'website' ? 'selected' : '' }}>Website</option>
                            <option value="game" {{ old('kategori', $proyek->kategori) == 'game' ? 'selected' : '' }}>Game</option>
                        </select>
                    </div>

                    <div>
                        <label for="tanggal" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Tanggal Proyek
                        </label>
                        <input type="date" id="tanggal" name="tanggal"
                               class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                               value="{{ old('tanggal', $proyek->tanggal ? \Carbon\Carbon::parse($proyek->tanggal)->format('Y-m-d') : '') }}">
                    </div>
                </div>

                <div>
                    <label for="deskripsi_singkat" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Deskripsi Singkat
                    </label>
                    <input type="text" id="deskripsi_singkat" name="deskripsi_singkat"
                           class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                           value="{{ old('deskripsi_singkat', $proyek->deskripsi_singkat) }}"
                           placeholder="Ringkas (tanpa HTML)">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Deskripsi Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <div id="editorDeskripsi" class="bg-white rounded-xl"></div>
                    <textarea id="deskripsi" name="deskripsi" class="hidden">{!! old('deskripsi', $proyek->deskripsi) !!}</textarea>
                </div>

                <div class="grid md:grid-cols-[1fr,auto] gap-4 items-start">
                    <div>
                        <label for="link_demo" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Link Demo
                        </label>
                        <input type="url" id="link_demo" name="link_demo"
                               class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                               value="{{ old('link_demo', $proyek->link_demo) }}">
                    </div>

                    <div>
                        <label for="thumbnail" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Thumbnail Proyek
                        </label>
                        <input type="file" id="thumbnail" name="thumbnail" accept="image/*"
                               class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
                        <p class="text-xs text-gray-400 mt-1.5">Kosongkan jika tidak ingin mengubah thumbnail.</p>
                    </div>

                    @if($proyek->thumbnail)
                        <div class="md:col-span-2">
                            <span class="block text-xs font-semibold text-gray-500 mb-1.5">Thumbnail saat ini:</span>
                            <img src="{{ Storage::url($proyek->thumbnail) }}"
                                 alt="{{ $proyek->judul }}"
                                 class="w-36 h-24 rounded-2xl object-cover border border-[#ECEAE4]">
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-3">
                <a href="{{ route('admin.proyek.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl border border-[#ECEAE4] bg-white text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition">
                    Batal
                </a>

                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold transition shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- POPUP VALIDASI FORM --}}
<div id="validationModal" class="hidden">
    <div class="fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-4">
        <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg">
            <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4]">
                <div class="px-6 py-4 border-b border-[#ECEAE4] bg-[#F7F6F2]">
                    <h3 class="text-base font-bold text-[#141414]">Form belum lengkap</h3>
                </div>

                <div class="px-6 py-5 max-h-[60vh] overflow-y-auto">
                    <div class="flex gap-4 items-start">
                        <div class="w-11 h-11 rounded-xl bg-[#F5B800]/20 flex items-center justify-center shrink-0">
                            <i class="bi bi-exclamation-triangle-fill text-[#D9A000] text-lg"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-700 mb-3">Ada beberapa field yang wajib diisi sebelum submit:</p>
                            <ul id="missingFieldsList" class="space-y-2"></ul>
                            <p class="text-xs text-gray-400 mt-4">
                                Isi dulu datanya, baru klik tombol <span class="font-semibold text-[#141414]">Simpan Perubahan</span>.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex justify-end">
                    <button type="button" id="closeModalBtn"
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
    if (textarea.value && textarea.value.trim() !== '') quill.root.innerHTML = textarea.value;
    quill.on('text-change', () => { textarea.value = quill.root.innerHTML; });

    const modalRoot = document.getElementById('validationModal');
    document.body.appendChild(modalRoot);
    const missingList = document.getElementById('missingFieldsList');
    const closeModalBtn = document.getElementById('closeModalBtn');

    function openModal(missingFields) {
        missingList.innerHTML = '';
        missingFields.forEach(field => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-2 text-gray-700';
            li.innerHTML = `<span class="mt-0.5 w-5 h-5 rounded-full bg-[#F5B800]/20 flex items-center justify-center shrink-0"><span class="text-[#9A6F00] text-xs font-bold">!</span></span><span class="text-sm">${field}</span>`;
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
    modalRoot.addEventListener('click', (e) => { if (e.target.classList.contains('fixed')) closeModal(); });
    document.addEventListener('keydown', (e) => { if (!modalRoot.classList.contains('hidden') && e.key === 'Escape') closeModal(); });

    function stripHtml(html) {
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        return (tmp.textContent || tmp.innerText || '').trim();
    }

    form.addEventListener('submit', function (e) {
        textarea.value = quill.root.innerHTML;
        const missing = [];
        if (!document.getElementById('judul').value.trim()) missing.push('Judul wajib diisi.');
        if (!document.getElementById('kategori').value.trim()) missing.push('Kategori wajib dipilih.');
        if (!stripHtml(quill.root.innerHTML)) missing.push('Deskripsi lengkap wajib diisi.');
        if (missing.length > 0) {
            e.preventDefault();
            openModal(missing);
        }
    });
});
</script>
@endpush