@extends('admin.layouts.app')

@section('title', 'Data Guru - PPLG')

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Data
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Data Guru</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola data guru / staf pengajar jurusan PPLG.</p>

            {{-- Excel buttons --}}
            <div class="mt-4 flex flex-col sm:flex-row sm:items-center gap-2.5 w-full md:w-auto">
                <a href="{{ route('admin.staffs.export', ['q' => $search ?? '' ]) }}"
                   class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl transition-colors text-center w-full sm:w-auto shadow-sm">
                    <i class="bi bi-file-earmark-excel"></i>
                    <span>Export Excel</span>
                </a>

                <form id="importStaffForm" action="{{ route('admin.staffs.import') }}" method="POST" enctype="multipart/form-data" class="w-full sm:w-auto">
                    @csrf
                    <input type="hidden" name="q" value="{{ $search ?? '' }}">
                    <input type="file" name="file" id="staffFileInput" accept=".xlsx,.xls" class="hidden">

                    <button type="button"
                            onclick="document.getElementById('staffFileInput').click()"
                            class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-[#ECEAE4] hover:bg-[#F7F6F2] text-[#141414] text-sm font-semibold rounded-xl transition-colors text-center w-full sm:w-auto">
                        <i class="bi bi-upload"></i>
                        <span>Import Excel</span>
                    </button>
                </form>
            </div>
        </div>

        <div class="flex items-center gap-2.5">
            {{-- Search Desktop --}}
            <form method="GET"
                  action="{{ route('admin.staffs.index') }}"
                  class="hidden sm:flex items-center bg-white border border-[#ECEAE4] rounded-xl px-3.5 py-2 focus-within:ring-2 focus-within:ring-[#F5B800]/40 focus-within:border-[#F5B800] min-w-[260px] transition"
                  data-staff-search-form
                  id="staffSearchFormDesktop">
                <i class="bi bi-search text-gray-400 mr-2 text-sm"></i>
                <input type="text"
                       name="q"
                       value="{{ $search ?? '' }}"
                       class="w-full border-0 p-0 focus:ring-0 text-sm text-[#141414] bg-transparent placeholder-gray-400"
                       placeholder="Cari guru / NIP..."
                       data-staff-search-input
                       id="staffSearchInputDesktop">
            </form>

            {{-- Tambah Data --}}
            <a href="{{ route('admin.staffs.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold shadow-sm transition-colors whitespace-nowrap">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Data</span>
            </a>
        </div>
    </div>

    {{-- Search Mobile --}}
    <form method="GET"
          action="{{ route('admin.staffs.index') }}"
          class="sm:hidden mb-4"
          data-staff-search-form
          id="staffSearchFormMobile">
        <div class="flex items-center bg-white border border-[#ECEAE4] rounded-xl px-3.5 py-2.5 focus-within:ring-2 focus-within:ring-[#F5B800]/40 focus-within:border-[#F5B800]">
            <i class="bi bi-search text-gray-400 mr-2 text-sm"></i>
            <input type="text"
                   name="q"
                   value="{{ $search ?? '' }}"
                   class="w-full border-0 p-0 focus:ring-0 text-sm text-[#141414] bg-transparent"
                   placeholder="Cari guru / NIP..."
                   data-staff-search-input
                   id="staffSearchInputMobile">
        </div>
    </form>

    {{-- Success Alert --}}
    @if(session('success'))
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium flex items-center gap-2">
            <i class="bi bi-check-circle-fill text-emerald-600"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- Import duplicates alert --}}
    @if(session('import_duplicates_count'))
        @php
            $dupCount = session('import_duplicates_count');
            $examples = session('import_duplicates_examples', []);
        @endphp

        <div class="mb-4 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm">
            <div class="font-bold">
                Terdapat {{ $dupCount }} data duplikat (NIP sama) — otomatis diupdate.
            </div>
            @if(!empty($examples))
                <div class="mt-1 text-xs text-rose-700">
                    Contoh NIP: {{ implode(', ', $examples) }}{{ $dupCount > count($examples) ? ', ...' : '' }}
                </div>
            @endif
        </div>
    @endif

    @if(session('import_errors'))
        <div class="mb-4 bg-[#F5B800]/15 border border-[#F5B800]/30 text-[#141414] px-4 py-3 rounded-2xl text-sm font-medium">
            Beberapa data tidak diimport (diskip): <span class="font-bold">{{ count(session('import_errors')) }}</span> baris.
        </div>
    @endif

    {{-- Grid Cards --}}
    @if($staffs->isEmpty())
        <div class="bg-white rounded-3xl border border-dashed border-[#ECEAE4] py-14 flex flex-col items-center justify-center text-center shadow-sm">
            <div class="w-14 h-14 mb-3 rounded-2xl bg-[#F7F6F2] flex items-center justify-center text-gray-300">
                <i class="bi bi-person-badge text-2xl"></i>
            </div>
            <p class="text-sm font-semibold text-gray-500">
                Belum ada data guru.
            </p>
            <p class="text-xs text-gray-400 mt-1">
                Klik <b class="text-[#141414]">Tambah Data</b> untuk membuat data baru.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-5 mb-10">
            @foreach($staffs as $staff)
                @php
                    $nameParts = preg_split('/\s+/', trim((string) $staff->name));
                    $initials = collect($nameParts)
                        ->filter()
                        ->take(2)
                        ->map(fn($p) => mb_substr($p, 0, 1))
                        ->implode('');
                    $initials = $initials ?: '??';

                    $photoValue = $staff->photo ?? null;
                    $photo = null;

                    if (!empty($photoValue)) {
                        $photo = \Illuminate\Support\Str::startsWith($photoValue, ['http://', 'https://'])
                            ? $photoValue
                            : \Illuminate\Support\Facades\Storage::url($photoValue);
                    }

                    $hasPhoto = !empty($photo);
                @endphp

                {{-- CARD --}}
                <div class="group bg-white rounded-3xl border border-[#ECEAE4] shadow-sm overflow-hidden flex flex-col hover:shadow-md hover:border-[#F5B800] hover:-translate-y-0.5 transition-all duration-200">
                    {{-- Thumbnail --}}
                    <div class="bg-[#141414] w-full h-44 flex items-center justify-center overflow-hidden">
                        @if($hasPhoto)
                            <img src="{{ $photo }}"
                                 alt="{{ $staff->name }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.closest('.bg-\\[\\#141414\\]').innerHTML=
                                   `<div class='w-full h-full bg-[#141414] flex items-center justify-center text-[#F5B800]'>
                                        <span class='text-3xl font-bold'>{{ $initials }}</span>
                                    </div>`;">
                        @else
                            <div class="w-full h-full bg-[#141414] flex items-center justify-center text-[#F5B800]">
                                <span class="text-3xl font-bold">{{ $initials }}</span>
                            </div>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="p-4 flex flex-col flex-1">
                        <div class="mb-3">
                            <p class="font-bold text-[15px] text-[#141414] leading-snug line-clamp-2">
                                {{ $staff->name }}
                            </p>
                            <p class="text-[12px] font-semibold text-[#D9A000] leading-snug line-clamp-2 mt-0.5">
                                {{ $staff->position }}
                            </p>
                            <p class="text-[11px] text-gray-400 mt-1.5 truncate tabular-nums">
                                NIP: {{ $staff->nip ?? '-' }}
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-auto pt-3 border-t border-[#ECEAE4] flex items-center gap-2">
                            <a href="{{ route('admin.staffs.edit', $staff->id) }}"
                               class="flex-1 h-9 flex items-center justify-center gap-1.5 rounded-xl bg-emerald-100 hover:bg-emerald-600 text-emerald-700 hover:text-white text-xs font-bold transition-colors"
                               title="Edit">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>

                            <button type="button"
                                    class="w-9 h-9 flex items-center justify-center rounded-xl bg-rose-100 hover:bg-rose-600 text-rose-700 hover:text-white transition-colors btn-open-delete-staff-modal"
                                    title="Hapus"
                                    data-action="{{ route('admin.staffs.destroy', $staff->id) }}"
                                    data-name="{{ $staff->name }}">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($staffs->hasPages())
            @php
                $qs = request()->except('page');
                $current = $staffs->currentPage();
                $last    = $staffs->lastPage();
                $range   = 2;
                $start   = max(1, $current - $range);
                $end     = min($last, $current + $range);
            @endphp

            <div class="flex justify-end">
                <div class="flex items-center gap-1.5">
                    @if($staffs->onFirstPage())
                        <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">‹</span>
                    @else
                        <a href="{{ $staffs->appends($qs)->previousPageUrl() }}"
                           class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">‹</a>
                    @endif

                    @if($start > 1)
                        <a href="{{ $staffs->appends($qs)->url(1) }}"
                           class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">1</a>
                        @if($start > 2)
                            <span class="px-2 text-gray-400">...</span>
                        @endif
                    @endif

                    @for($page = $start; $page <= $end; $page++)
                        @if($page == $current)
                            <span class="w-9 h-9 flex items-center justify-center bg-[#141414] text-[#F5B800] rounded-full font-bold text-sm shadow-sm">{{ $page }}</span>
                        @else
                            <a href="{{ $staffs->appends($qs)->url($page) }}"
                               class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $page }}</a>
                        @endif
                    @endfor

                    @if($end < $last)
                        @if($end < $last - 1)
                            <span class="px-2 text-gray-400">...</span>
                        @endif
                        <a href="{{ $staffs->appends($qs)->url($last) }}"
                           class="w-9 h-9 flex items-center justify-center bg-white hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] border border-[#ECEAE4] rounded-full transition-colors text-sm font-semibold">{{ $last }}</a>
                    @endif

                    @if($staffs->hasMorePages())
                        <a href="{{ $staffs->appends($qs)->nextPageUrl() }}"
                           class="w-9 h-9 flex items-center justify-center bg-white border border-[#ECEAE4] hover:bg-[#F5B800] hover:border-[#F5B800] text-[#141414] rounded-full transition-colors font-semibold">›</a>
                    @else
                        <span class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] text-gray-400 rounded-full cursor-not-allowed">›</span>
                    @endif
                </div>
            </div>
        @endif
    @endif
</div>

{{-- Modal Delete Staff --}}
<div id="deleteStaffModal"
     class="fixed inset-0 z-[9999] hidden items-center justify-center px-4">
    <div class="absolute inset-0 bg-[#141414]/60 backdrop-blur-sm" data-close-delete-staff-modal></div>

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
                    data-close-delete-staff-modal>
                <i class="bi bi-x-lg text-sm"></i>
            </button>
        </div>

        <div class="p-6">
            <p class="text-sm text-gray-700 leading-relaxed">
                Kamu yakin mau hapus data guru:
                <span class="font-bold text-[#141414]" id="deleteStaffName">-</span>?
            </p>
            <p class="text-xs text-gray-500 mt-2">
                Aksi ini <span class="font-semibold text-rose-600">tidak bisa dibatalkan</span>.
            </p>
        </div>

        <div class="px-6 py-4 border-t border-[#ECEAE4] bg-[#F7F6F2] flex flex-col sm:flex-row gap-2 sm:gap-3 sm:justify-end">
            <button type="button"
                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl text-sm font-semibold bg-white border border-[#ECEAE4] hover:bg-gray-50 text-gray-700 transition-colors"
                    data-close-delete-staff-modal>
                Batal
            </button>

            <form id="deleteStaffForm" action="#" method="POST" class="w-full sm:w-auto">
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
    const forms = document.querySelectorAll('[data-staff-search-form]');
    forms.forEach(function (form) {
        const input = form.querySelector('[data-staff-search-input]');
        if (!input) return;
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
});

document.getElementById('staffFileInput')?.addEventListener('change', () => {
    document.getElementById('importStaffForm')?.submit();
});

(() => {
    const modal = document.getElementById('deleteStaffModal');
    const form = document.getElementById('deleteStaffForm');
    const nameEl = document.getElementById('deleteStaffName');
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
        const btn = e.target.closest('.btn-open-delete-staff-modal');
        if (!btn) return;
        openModal({ action: btn.getAttribute('data-action'), name: btn.getAttribute('data-name') });
    });

    modal.addEventListener('click', (e) => {
        if (e.target.closest('[data-close-delete-staff-modal]')) closeModal();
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