@extends('admin.layouts.app')

@section('title', 'Tambah Data Guru - PPLG')

@section('content')
<div class="max-w-4xl mx-auto px-2 sm:px-0 py-2">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Data
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Tambah Data Guru</h1>
            <p class="text-sm text-gray-500 mt-1">Isi formulir di bawah untuk menambahkan guru baru.</p>
        </div>
        <a href="{{ route('admin.staffs.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#141414] bg-white border border-[#ECEAE4] rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 p-4 rounded-2xl mb-6">
            <h3 class="text-sm font-bold text-rose-800 mb-1">Terdapat beberapa kesalahan:</h3>
            <ul class="text-sm text-rose-700 list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.staffs.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-6 sm:p-8 space-y-5"
          id="staffCreateForm"
          novalidate>
        @csrf

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">NIP</label>
            <input type="text"
                   name="nip"
                   id="staffNipInput"
                   value="{{ old('nip') }}"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                   placeholder="Masukkan NIP">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Nama Lengkap</label>
            <input type="text"
                   name="name"
                   id="staffNameInput"
                   value="{{ old('name') }}"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                   placeholder="Nama guru">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Jabatan</label>
            <input type="text"
                   name="position"
                   id="staffPositionInput"
                   value="{{ old('position') }}"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                   placeholder="Misal: Kepala Jurusan, Wali Kelas, dll">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto</label>
            <input type="file"
                   name="photo"
                   accept="image/*"
                   class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
            <p class="text-xs text-gray-400 mt-1.5">Opsional. Maksimal 2MB.</p>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[#ECEAE4]">
            <a href="{{ route('admin.staffs.index') }}"
               class="px-5 py-2.5 text-sm font-semibold border border-[#ECEAE4] bg-white rounded-xl text-gray-700 hover:bg-[#F7F6F2] transition">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 text-sm rounded-xl bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white font-bold transition shadow-sm">
                Simpan
            </button>
        </div>
    </form>
</div>

{{-- Modal Validasi Form --}}
<div id="staffInvalidModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-staff-modal></div>

    <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-[#ECEAE4] overflow-hidden">
        <div class="px-6 py-4 border-b border-[#ECEAE4] bg-[#F7F6F2] flex items-center justify-between">
            <h3 class="text-base font-bold text-[#141414]">Form belum lengkap</h3>
            <button type="button"
                    class="w-8 h-8 rounded-lg hover:bg-gray-200 text-gray-500 grid place-items-center transition"
                    aria-label="Close"
                    data-close-staff-modal>
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-6">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#F5B800]/20 flex items-center justify-center shrink-0">
                    <i class="bi bi-exclamation-triangle-fill text-[#D9A000] text-lg"></i>
                </div>

                <div class="min-w-0 w-full">
                    <p class="text-sm text-gray-700 leading-relaxed">
                        Ada beberapa field yang wajib diisi sebelum submit:
                    </p>
                    <ul id="staffInvalidList" class="mt-3 space-y-2 text-sm text-gray-700"></ul>
                    <p class="text-xs text-gray-400 mt-4">
                        Isi dulu datanya, baru klik tombol <span class="font-semibold text-[#141414]">Simpan</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex justify-end">
            <button type="button"
                    class="px-5 py-2.5 rounded-xl text-sm font-semibold bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] transition-colors"
                    data-close-staff-modal>
                Oke
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    const form = document.getElementById('staffCreateForm');
    const modal = document.getElementById('staffInvalidModal');
    const list = document.getElementById('staffInvalidList');
    const nipInput = document.getElementById('staffNipInput');
    const nameInput = document.getElementById('staffNameInput');
    const positionInput = document.getElementById('staffPositionInput');
    if (!form || !modal || !list) return;

    const openModal = (missing) => {
        list.innerHTML = '';
        missing.forEach((item) => {
            const li = document.createElement('li');
            li.className = 'flex items-start gap-2';
            li.innerHTML = `<span class="mt-0.5 w-5 h-5 rounded-full bg-[#F5B800]/20 text-[#9A6F00] flex items-center justify-center text-xs font-bold">!</span><span>${item}</span>`;
            list.appendChild(li);
        });
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-close-staff-modal]')) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            e.preventDefault();
            closeModal();
        }
    });

    form.addEventListener('submit', function (e) {
        const missing = [];
        const nip = (nipInput?.value || '').trim();
        const name = (nameInput?.value || '').trim();
        const position = (positionInput?.value || '').trim();

        if (!nip) missing.push('NIP wajib diisi.');
        if (!name) missing.push('Nama Lengkap wajib diisi.');
        if (!position) missing.push('Jabatan wajib diisi.');

        if (missing.length > 0) {
            e.preventDefault();
            openModal(missing);
            if (!nip) nipInput?.focus();
            else if (!name) nameInput?.focus();
            else if (!position) positionInput?.focus();
            return false;
        }
    });
})();
</script>
@endsection