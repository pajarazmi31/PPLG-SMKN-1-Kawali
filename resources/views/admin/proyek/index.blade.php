@extends('admin.layouts.app')

@section('title', 'Data Proyek')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Data Proyek</h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola data proyek website dan game siswa PPLG.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            <a href="{{ route('admin.proyek.pengaturan.edit') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-[#ECEAE4] bg-white text-sm font-semibold text-[#141414] hover:bg-[#F7F6F2] transition-colors whitespace-nowrap">
                <i class="bi bi-gear"></i>
                <span>Pengaturan Hero Proyek</span>
            </a>

            <a href="{{ route('admin.proyek.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold transition-colors whitespace-nowrap shadow-sm">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Proyek</span>
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">

        {{-- Header Card --}}
        <div class="px-5 sm:px-6 py-5 border-b border-[#ECEAE4] flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <h2 class="text-lg sm:text-xl font-bold text-[#141414] flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                Proyek Siswa
            </h2>

            <form method="GET" action="{{ route('admin.proyek.index') }}" class="relative w-full sm:w-auto" id="proyekSearchForm">
                @if(request()->filled('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                @if(request()->filled('kategori'))
                    <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                @endif

                <input type="text"
                       id="proyekSearchInput"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari proyek atau siswa..."
                       class="w-full sm:w-72 pl-10 pr-4 py-2.5 bg-[#F7F6F2]/60 border border-[#ECEAE4] rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/40 focus:border-[#F5B800] transition">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                </svg>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#ECEAE4]">
                <thead>
                    <tr class="border-b border-[#ECEAE4]">
                        <th class="px-4 sm:px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">No</th>
                        <th class="px-4 sm:px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Nama</th>
                        <th class="px-4 sm:px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Kelas</th>
                        <th class="px-4 sm:px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">NIS</th>
                        <th class="px-4 sm:px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Judul</th>
                        <th class="px-4 sm:px-6 py-3.5 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Kategori</th>
                        <th class="px-4 sm:px-6 py-3.5 text-center text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Status</th>
                        <th class="px-4 sm:px-6 py-3.5 text-center text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECEAE4]/70 bg-white">
                    @forelse($proyeks as $index => $proyek)
                        <tr class="hover:bg-[#F7F6F2]/70 transition-colors">
                            <td class="px-4 sm:px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                {{ $proyeks->firstItem() + $index }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm text-[#141414] font-semibold whitespace-nowrap">
                                {{ $proyek->nama_siswa }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                {{ $proyek->kelas ?? '-' }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm text-gray-600 tabular-nums whitespace-nowrap">
                                {{ $proyek->nis ?? '-' }}
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm text-[#141414]">
                                <div class="max-w-[160px] sm:max-w-xs truncate" title="{{ $proyek->judul }}">
                                    {{ $proyek->judul }}
                                </div>
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-sm whitespace-nowrap">
                                @if($proyek->kategori === 'game')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#141414] text-[#F5B800]">
                                        Game
                                    </span>
                                @elseif($proyek->kategori === 'website')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold bg-[#F5B800]/15 text-[#9A6F00] border border-[#F5B800]/30">
                                        Website
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-4 text-center">
                                @if($proyek->is_published)
                                    <div class="w-9 h-9 flex items-center justify-center bg-emerald-100 text-emerald-700 rounded-xl mx-auto" title="Dipublikasikan">
                                        <i class="bi bi-check-lg text-base"></i>
                                    </div>
                                @else
                                    <div class="w-9 h-9 flex items-center justify-center bg-rose-100 text-rose-700 rounded-xl mx-auto" title="Belum Dipublikasikan">
                                        <i class="bi bi-x-lg text-sm"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 sm:px-6 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    {{-- View --}}
                                    <a href="{{ route('proyek.show', $proyek) }}"
                                       target="_blank"
                                       class="w-9 h-9 flex items-center justify-center bg-[#F5B800]/20 hover:bg-[#F5B800] text-[#9A6F00] hover:text-[#141414] rounded-xl transition-colors"
                                       title="Lihat">
                                        <i class="bi bi-eye text-base"></i>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.proyek.edit', $proyek->id) }}"
                                       class="w-9 h-9 flex items-center justify-center bg-emerald-100 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl transition-colors"
                                       title="Edit">
                                        <i class="bi bi-pencil-square text-base"></i>
                                    </a>

                                    {{-- Delete --}}
                                    <button type="button"
                                            class="w-9 h-9 flex items-center justify-center bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white rounded-xl transition-colors btn-open-delete-proyek-modal"
                                            title="Hapus"
                                            data-action="{{ route('admin.proyek.destroy', $proyek->id) }}"
                                            data-name="{{ $proyek->nama_siswa }}">
                                        <i class="bi bi-trash text-base"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-[#F7F6F2] flex items-center justify-center text-gray-300">
                                    <i class="bi bi-folder2-open text-2xl"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-500">Belum ada data proyek.</p>
                                <p class="text-xs text-gray-400 mt-1">Klik <strong>"+ Tambah Proyek"</strong> untuk menambahkan proyek baru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination custom --}}
        @if($proyeks instanceof \Illuminate\Pagination\LengthAwarePaginator && $proyeks->hasPages())
            @php
                $current = $proyeks->currentPage();
                $last    = $proyeks->lastPage();
                $range   = 1;
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="px-6 py-4 border-t border-[#ECEAE4] flex justify-center sm:justify-end items-center gap-1.5 overflow-x-auto">
                @if ($proyeks->onFirstPage())
                    <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed shrink-0">‹</span>
                @else
                    <a href="{{ $proyeks->appends(request()->except('page'))->previousPageUrl() }}"
                       class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors shrink-0 font-semibold">‹</a>
                @endif

                @if ($start > 1)
                    <a href="{{ $proyeks->appends(request()->except('page'))->url(1) }}"
                       class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors shrink-0 text-sm font-semibold">1</a>
                    @if ($start > 2)
                        <span class="w-9 h-9 flex items-center justify-center text-gray-400 shrink-0">...</span>
                    @endif
                @endif

                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="w-9 h-9 flex items-center justify-center bg-[#141414] text-[#F5B800] rounded-full font-bold shrink-0 text-sm shadow-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $proyeks->appends(request()->except('page'))->url($page) }}"
                           class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors shrink-0 text-sm font-semibold">{{ $page }}</a>
                    @endif
                @endfor

                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="w-9 h-9 flex items-center justify-center text-gray-400 shrink-0">...</span>
                    @endif
                    <a href="{{ $proyeks->appends(request()->except('page'))->url($last) }}"
                       class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors shrink-0 text-sm font-semibold">{{ $last }}</a>
                @endif

                @if ($proyeks->hasMorePages())
                    <a href="{{ $proyeks->appends(request()->except('page'))->nextPageUrl() }}"
                       class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors shrink-0 font-semibold">›</a>
                @else
                    <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed shrink-0">›</span>
                @endif
            </div>
        @endif

    </div>
</div>

{{-- Modal Delete Proyek --}}
<div id="deleteProyekModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-delete-proyek-modal></div>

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
                    data-close-delete-proyek-modal>
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-6">
            <p class="text-sm text-gray-700 leading-relaxed">
                Kamu yakin mau hapus proyek milik:
                <span class="font-bold text-[#141414]" id="deleteProyekName">-</span>?
            </p>
            <p class="text-xs text-gray-500 mt-2">
                Aksi ini <span class="font-semibold text-rose-600">tidak bisa dibatalkan</span>.
            </p>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-white border border-[#ECEAE4] hover:bg-gray-50 text-gray-700 transition-colors"
                    data-close-delete-proyek-modal>
                Batal
            </button>

            <form id="deleteProyekForm" action="#" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white transition-colors">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('proyekSearchInput');
    const form  = document.getElementById('proyekSearchForm');

    if (!input || !form) return;

    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            form.submit();
        }
        if (e.key === 'Escape') {
            e.preventDefault();
            input.value = '';
            window.location.href = form.action;
        }
    });
});

(() => {
    const modal = document.getElementById('deleteProyekModal');
    const form = document.getElementById('deleteProyekForm');
    const nameEl = document.getElementById('deleteProyekName');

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
        const btn = e.target.closest('.btn-open-delete-proyek-modal');
        if (!btn) return;
        openModal({ action: btn.getAttribute('data-action'), name: btn.getAttribute('data-name') });
    });

    modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-close-delete-proyek-modal]')) closeModal();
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