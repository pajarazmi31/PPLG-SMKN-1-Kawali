@extends('admin.layouts.app')

@section('title', 'Data Proyek')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 sm:py-8">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Data Proyek</h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-1">
                Kelola data proyek website dan game siswa PPLG.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-3">
            <a href="{{ route('admin.proyek.pengaturan.edit') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-gray-200 text-xs sm:text-sm font-semibold text-gray-700 hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span class="whitespace-nowrap">Pengaturan Hero Proyek</span>
            </a>

            <a href="{{ route('admin.proyek.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-teal-600 text-white text-xs sm:text-sm font-semibold hover:bg-teal-700 transition-colors">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Tambah Proyek</span>
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

        {{-- Header Card --}}
        <div class="px-4 sm:px-6 py-4 sm:py-5 border-b border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <h2 class="text-lg sm:text-xl font-semibold text-teal-700">Proyek Siswa</h2>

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
                       placeholder="Search"
                       class="w-full sm:w-64 pl-10 pr-4 py-2.5 sm:py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-teal-200 focus:border-teal-500">
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                </svg>
            </form>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">No</th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">Nama</th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">Kelas</th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">NIS</th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">Judul</th>
                        <th class="px-3 sm:px-6 py-3 text-left text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">Kategori</th>
                        <th class="px-3 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">Status</th>
                        <th class="px-3 sm:px-6 py-3 text-center text-xs sm:text-sm font-semibold text-gray-600 whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($proyeks as $index => $proyek)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-700 whitespace-nowrap">
                                {{ $proyeks->firstItem() + $index }}
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-900 font-medium whitespace-nowrap">
                                {{ $proyek->nama_siswa }}
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-700 whitespace-nowrap">
                                {{ $proyek->kelas ?? '-' }}
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-700 whitespace-nowrap">
                                {{ $proyek->nis ?? '-' }}
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-700">
                                <div class="max-w-[150px] sm:max-w-xs truncate" title="{{ $proyek->judul }}">
                                    {{ $proyek->judul }}
                                </div>
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-xs sm:text-sm text-gray-700 whitespace-nowrap">
                                @if($proyek->kategori === 'game')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                        Game
                                    </span>
                                @elseif($proyek->kategori === 'website')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-100 text-teal-700">
                                        Website
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4 text-center">
                                @if($proyek->is_published)
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-green-100 text-green-700 rounded-lg mx-auto">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                @else
                                    <div class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-red-100 text-red-700 rounded-lg mx-auto">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </div>
                                @endif
                            </td>
                            <td class="px-3 sm:px-6 py-3 sm:py-4">
                                <div class="flex items-center justify-center gap-1.5 sm:gap-2">
                                    {{-- View --}}
                                    <a href="{{ route('proyek.show', $proyek) }}"
                                       target="_blank"
                                       class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-yellow-100 hover:bg-yellow-200 text-yellow-700 rounded-lg transition-colors touch-manipulation"
                                       title="Lihat">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('admin.proyek.edit', $proyek->id) }}"
                                       class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg transition-colors touch-manipulation"
                                       title="Edit">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    {{-- Delete --}}
                                    <button type="button"
                                            class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition-colors btn-open-delete-proyek-modal touch-manipulation"
                                            title="Hapus"
                                            data-action="{{ route('admin.proyek.destroy', $proyek->id) }}"
                                            data-name="{{ $proyek->nama_siswa }}">
                                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 sm:px-6 py-8 sm:py-10 text-center text-gray-500 text-sm">
                                Belum ada data proyek. Klik <strong>"Tambah Proyek"</strong> untuk menambahkan proyek baru.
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

            <div class="px-4 sm:px-6 py-4 border-t border-gray-200 flex justify-center sm:justify-end items-center gap-1 overflow-x-auto">
                {{-- Prev --}}
                @if ($proyeks->onFirstPage())
                    <span class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed shrink-0">‹</span>
                @else
                    <a href="{{ $proyeks->appends(request()->except('page'))->previousPageUrl() }}"
                       class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors shrink-0 touch-manipulation">‹</a>
                @endif

                {{-- First --}}
                @if ($start > 1)
                    <a href="{{ $proyeks->appends(request()->except('page'))->url(1) }}"
                       class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors shrink-0 touch-manipulation text-sm">1</a>
                    @if ($start > 2)
                        <span class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center text-gray-400 shrink-0">...</span>
                    @endif
                @endif

                {{-- Pages --}}
                @for ($page = $start; $page <= $end; $page++)
                    @if ($page == $current)
                        <span class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-teal-600 text-white rounded-lg font-semibold shrink-0 text-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $proyeks->appends(request()->except('page'))->url($page) }}"
                           class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors shrink-0 touch-manipulation text-sm">{{ $page }}</a>
                    @endif
                @endfor

                {{-- Last --}}
                @if ($end < $last)
                    @if ($end < $last - 1)
                        <span class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center text-gray-400 shrink-0">...</span>
                    @endif
                    <a href="{{ $proyeks->appends(request()->except('page'))->url($last) }}"
                       class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg transition-colors shrink-0 touch-manipulation text-sm">{{ $last }}</a>
                @endif

                {{-- Next --}}
                @if ($proyeks->hasMorePages())
                    <a href="{{ $proyeks->appends(request()->except('page'))->nextPageUrl() }}"
                       class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-teal-600 hover:bg-teal-700 text-white rounded-lg transition-colors shrink-0 touch-manipulation">›</a>
                @else
                    <span class="w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed shrink-0">›</span>
                @endif
            </div>
        @endif

    </div>
</div>

{{-- Modal Delete Proyek --}}
<div id="deleteProyekModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-black/50" data-close-delete-proyek-modal></div>

    <div class="relative w-full max-w-lg bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-200 bg-gray-50 flex items-center justify-between">
            <h3 class="text-sm sm:text-base font-semibold text-gray-900">Konfirmasi Hapus</h3>
            <button type="button"
                    class="w-9 h-9 rounded-lg hover:bg-gray-100 grid place-items-center transition touch-manipulation"
                    aria-label="Close"
                    data-close-delete-proyek-modal>
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-4 sm:p-6">
            <div class="flex items-start gap-3 sm:gap-4">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-red-100 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01M5.07 19H18.93c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                        Kamu yakin mau hapus proyek milik:
                        <span class="font-semibold text-gray-900" id="deleteProyekName">-</span>?
                    </p>
                    <p class="text-xs text-gray-500 mt-2">
                        Aksi ini <span class="font-semibold">tidak bisa dibatalkan</span>.
                    </p>
                </div>
            </div>
        </div>

        <div class="px-4 sm:px-6 py-4 border-t border-gray-200 bg-white flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-gray-100 hover:bg-gray-200 text-gray-800 transition-colors touch-manipulation"
                    data-close-delete-proyek-modal>
                Batal
            </button>

            <form id="deleteProyekForm" action="#" method="POST" class="w-full sm:w-auto">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-lg text-sm font-medium bg-red-600 hover:bg-red-700 text-white transition-colors touch-manipulation">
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

    openModal({
      action: btn.getAttribute('data-action'),
      name: btn.getAttribute('data-name'),
    });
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