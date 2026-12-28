@extends('admin.layouts.app')

@section('title', 'Data Kelas - PPLG')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Kelas
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Data Kelas</h1>
            <p class="text-sm text-gray-500 mt-1">
                Pilih kartu kelas untuk melihat daftar siswa, menaikkan kelas, atau meluluskan angkatan.
            </p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#ECEAE4] hover:bg-[#F7F6F2] text-sm font-semibold text-[#141414] transition-colors shrink-0">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Data Pengguna</span>
        </a>
    </div>

    @if(session('success'))
    <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- Toolbar: Search & Tambah --}}
    <div class="bg-white rounded-3xl border border-[#ECEAE4] p-4 sm:p-5 mb-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form method="GET" action="{{ route('admin.kelas.index') }}" class="relative flex-1 max-w-md">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Cari kelas (misal: RPL 1, GIM)..."
                       class="w-full pl-10 pr-4 py-2.5 bg-[#F7F6F2]/60 border border-[#ECEAE4] rounded-xl text-sm text-[#141414] focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
                <i class="bi bi-search text-gray-400 absolute left-3.5 top-3 text-sm"></i>
            </form>

            <a href="{{ route('admin.kelas.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors shadow-sm shrink-0">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Kelas</span>
            </a>
        </div>
    </div>

    {{-- Tips Urutan Kenaikan Kelas --}}
    <div class="mb-6 bg-[#141414] text-white rounded-2xl px-5 py-3.5 flex items-start sm:items-center gap-3 text-xs sm:text-sm">
        <div class="w-8 h-8 rounded-xl bg-[#F5B800] text-[#141414] flex items-center justify-center shrink-0">
            <i class="bi bi-lightbulb-fill"></i>
        </div>
        <p class="text-white/90 leading-relaxed">
            <strong class="text-[#F5B800]">Urutan aman saat kenaikan kelas:</strong>
            Luluskan <strong>Kelas XII</strong> ke Alumni terlebih dahulu, lalu naikkan <strong>Kelas XI → XII</strong>, dan terakhir <strong>Kelas X → XI</strong> agar siswa tidak tercampur.
        </p>
    </div>

    {{-- Grid Card Kelas per Angkatan --}}
    @php $hasAny = false; @endphp
    <div class="space-y-8">
        @foreach($groupedKelas as $label => $items)
            @if($items->isEmpty()) @continue @endif
            @php $hasAny = true; @endphp

            <div>
                <div class="flex items-center gap-2.5 mb-3.5">
                    <span class="px-3 py-1 rounded-lg bg-[#141414] text-[#F5B800] text-xs font-bold tracking-wide">
                        {{ $label === 'Lainnya' ? 'Kelas Lainnya' : 'Tingkat ' . $label }}
                    </span>
                    <span class="text-xs font-medium text-gray-500">{{ $items->count() }} kelas</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($items as $k)
                        <div class="group bg-white rounded-3xl border border-[#ECEAE4] hover:border-[#F5B800] shadow-sm hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col">
                            {{-- Area Utama Card (Klik ke Detail Kelas) --}}
                            <a href="{{ route('admin.kelas.show', $k->id) }}" class="p-6 flex-1 block no-underline">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-[#F7F6F2] group-hover:bg-[#F5B800]/20 border border-[#ECEAE4] flex items-center justify-center transition-colors shrink-0">
                                        <i class="bi bi-door-open-fill text-xl text-[#141414]"></i>
                                    </div>

                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                                 {{ $k->siswa_count > 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-[#F7F6F2] text-gray-500 border border-[#ECEAE4]' }}">
                                        <i class="bi bi-people-fill"></i>
                                        {{ $k->siswa_count }} Siswa
                                    </span>
                                </div>

                                <h3 class="mt-4 text-xl font-bold text-[#141414] group-hover:text-[#D9A000] transition-colors">
                                    {{ $k->nama }}
                                </h3>
                                <p class="text-xs text-gray-500 mt-1 flex items-center gap-1.5">
                                    <span>Lihat daftar siswa &amp; kelola kenaikan</span>
                                    <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                                </p>
                            </a>

                            {{-- Footer Aksi Edit & Hapus --}}
                            <div class="px-6 py-3 bg-[#F7F6F2]/60 border-t border-[#ECEAE4] flex items-center justify-between">
                                <a href="{{ route('admin.kelas.show', $k->id) }}"
                                   class="text-xs font-bold text-[#141414] hover:text-[#D9A000] transition-colors">
                                    Buka Kelas
                                </a>

                                <div class="flex items-center gap-1.5">
                                    <a href="{{ route('admin.kelas.edit', $k->id) }}"
                                       class="w-8 h-8 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-emerald-600 hover:border-emerald-600 text-emerald-700 hover:text-white rounded-xl transition-colors"
                                       title="Edit Nama Kelas">
                                        <i class="bi bi-pencil-square text-xs"></i>
                                    </a>

                                    <button type="button"
                                            class="w-8 h-8 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-rose-600 hover:border-rose-600 text-rose-600 hover:text-white rounded-xl transition-colors btn-open-delete-kelas-modal cursor-pointer"
                                            title="Hapus Kelas"
                                            data-action="{{ route('admin.kelas.destroy', $k->id) }}"
                                            data-name="{{ $k->nama }}">
                                        <i class="bi bi-trash text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        @if(!$hasAny)
            <div class="bg-white rounded-3xl border border-[#ECEAE4] p-12 text-center">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-[#F7F6F2] text-gray-400 flex items-center justify-center mb-3">
                    <i class="bi bi-building text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-600">Belum ada data kelas.</p>
                <a href="{{ route('admin.kelas.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-[#F5B800] text-[#141414] font-bold text-sm rounded-xl hover:bg-[#141414] hover:text-white transition">
                    <i class="bi bi-plus-lg"></i> Tambah Kelas Pertama
                </a>
            </div>
        @endif
    </div>
</div>

{{-- Modal Delete Kelas --}}
<div id="deleteKelasModal" class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-delete-kelas-modal></div>

    <div class="relative w-full max-w-lg bg-white rounded-3xl shadow-2xl border border-[#ECEAE4] overflow-hidden">
        <div class="px-6 py-4 border-b border-rose-100 bg-rose-50 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
                <h3 class="text-base font-bold text-rose-900">Konfirmasi Hapus</h3>
            </div>
            <button type="button"
                    class="w-8 h-8 rounded-lg hover:bg-rose-100 text-rose-400 hover:text-rose-700 grid place-items-center transition"
                    aria-label="Close"
                    data-close-delete-kelas-modal>
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-6">
            <p class="text-sm text-gray-700 leading-relaxed">
                Kamu yakin mau hapus kelas:
                <span class="font-bold text-[#141414]" id="deleteKelasName">-</span>?
            </p>
            <p class="text-xs text-gray-500 mt-2">
                Aksi ini <span class="font-semibold text-rose-600">tidak bisa dibatalkan</span>.
            </p>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-white border border-[#ECEAE4] hover:bg-gray-50 text-gray-700 transition-colors"
                    data-close-delete-kelas-modal>
                Batal
            </button>

            <form id="deleteKelasForm" action="#" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white transition-colors cursor-pointer">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
(() => {
    const modal  = document.getElementById('deleteKelasModal');
    const form   = document.getElementById('deleteKelasForm');
    const nameEl = document.getElementById('deleteKelasName');
    if (!modal || !form || !nameEl) return;

    const openModal = ({ action, name }) => {
        form.setAttribute('action', action || '#');
        nameEl.textContent = name || '-';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        form.setAttribute('action', '#');
        nameEl.textContent = '-';
        document.body.style.overflow = '';
    };

    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.btn-open-delete-kelas-modal');
        if (!btn) return;
        openModal({
            action: btn.getAttribute('data-action'),
            name: btn.getAttribute('data-name'),
        });
    });

    modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-close-delete-kelas-modal]')) closeModal();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            e.preventDefault();
            closeModal();
        }
    });
})();
</script>
@endsection