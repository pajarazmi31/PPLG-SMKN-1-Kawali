@extends('layouts.siswa')

@section('title', 'Dashboard Siswa')

@section('content')

@php
    $activeStatus = $activeStatus ?? request('status', 'pending');

    $titleMap = [
        'all'      => 'Semua Postingan',
        'pending'  => 'Postingan Menunggu Konfirmasi',
        'diterima' => 'Postingan Sudah Dikonfirmasi',
        'ditolak'  => 'Postingan Ditolak',
    ];

    $tableTitle = $titleMap[$activeStatus] ?? 'Postingan Menunggu Konfirmasi';

    $cardBase   = "group bg-white rounded-2xl p-5 border border-[#ECEAE4] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#F5B800]";
    $cardActive = "ring-2 ring-[#F5B800] border-[#F5B800]";
@endphp

{{-- HEADER + JAM REALTIME --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div class="min-w-0">
        <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
            Ringkasan Aktivitas
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight truncate">
            Halo, {{ Auth::user()->nama ?? 'Siswa' }}
        </h1>
        <p class="text-sm text-gray-500 mt-1">Pantau status verifikasi proyek yang sudah kamu kirim.</p>
    </div>

    {{-- JAM REALTIME --}}
    <div class="self-start sm:self-auto shrink-0 bg-[#141414] text-white rounded-2xl px-4 py-3 shadow-md flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#F5B800] text-[#141414] flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="leading-tight">
            <div class="text-[11px] text-white/70 whitespace-nowrap" id="siswaDate">-</div>
            <div class="text-base sm:text-lg font-bold text-[#F5B800] tracking-wider whitespace-nowrap tabular-nums" id="siswaClock">--:--:--</div>
        </div>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-8">

    {{-- Jumlah Proyek (All) --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'all']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'all' ? $cardActive : '' }} no-underline">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="w-11 h-11 rounded-xl bg-[#141414] text-[#F5B800] flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                </svg>
            </div>
            @if($activeStatus === 'all')
                <span class="w-2 h-2 rounded-full bg-[#F5B800] mt-1"></span>
            @endif
        </div>
        <p class="text-xs font-medium text-gray-500 mb-0.5">Jumlah Proyek</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#141414] tracking-tight">{{ $totalProyek ?? 0 }}</p>
    </a>

    {{-- Menunggu --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'pending']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'pending' ? $cardActive : '' }} no-underline">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="w-11 h-11 rounded-xl bg-[#F5B800]/20 text-[#D9A000] flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            @if($activeStatus === 'pending')
                <span class="w-2 h-2 rounded-full bg-[#F5B800] mt-1"></span>
            @endif
        </div>
        <p class="text-xs font-medium text-gray-500 mb-0.5">Menunggu</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#141414] tracking-tight">{{ $menunggu ?? 0 }}</p>
    </a>

    {{-- Dikonfirmasi --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'diterima']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'diterima' ? $cardActive : '' }} no-underline">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            @if($activeStatus === 'diterima')
                <span class="w-2 h-2 rounded-full bg-[#F5B800] mt-1"></span>
            @endif
        </div>
        <p class="text-xs font-medium text-gray-500 mb-0.5">Dikonfirmasi</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#141414] tracking-tight">{{ $disetujui ?? 0 }}</p>
    </a>

    {{-- Ditolak --}}
    <a href="{{ route('siswa.dashboard', ['status' => 'ditolak']) }}"
       class="{{ $cardBase }} {{ $activeStatus === 'ditolak' ? $cardActive : '' }} no-underline">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="w-11 h-11 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            @if($activeStatus === 'ditolak')
                <span class="w-2 h-2 rounded-full bg-[#F5B800] mt-1"></span>
            @endif
        </div>
        <p class="text-xs font-medium text-gray-500 mb-0.5">Ditolak</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#141414] tracking-tight">{{ $ditolak ?? 0 }}</p>
    </a>

</div>

{{-- DAFTAR POSTINGAN --}}
<div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-5 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-[#ECEAE4]">
        <div class="flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
            <h2 class="text-lg sm:text-xl font-bold text-[#141414]">{{ $tableTitle }}</h2>
        </div>

        <div class="flex items-center gap-3">
            @if($activeStatus !== 'pending')
                <a href="{{ route('siswa.dashboard', ['status' => 'pending']) }}"
                   class="text-xs font-bold uppercase tracking-wider text-[#D9A000] hover:text-[#141414] transition-colors">
                    Lihat Pending
                </a>
            @endif
            <a href="{{ route('siswa.proyek.create') }}"
               class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-xs font-bold px-4 py-2 rounded-full transition-all duration-200 shadow-sm">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Proyek</span>
            </a>
        </div>
    </div>

    {{-- TAMPILAN MOBILE: STACKED CARDS --}}
    <div class="space-y-3 md:hidden">
        @forelse($proyeks as $proyek)
            @php
                $status = $proyek->status ?? 'pending';
                $statusConfig = [
                    'diterima' => ['bg' => 'bg-emerald-50 border-emerald-200', 'text' => 'text-emerald-700', 'label' => 'Diterima', 'icon' => 'check-circle-fill'],
                    'ditolak'  => ['bg' => 'bg-rose-50 border-rose-200',       'text' => 'text-rose-700',    'label' => 'Ditolak',  'icon' => 'x-circle-fill'],
                    'pending'  => ['bg' => 'bg-[#F5B800]/15 border-[#F5B800]/30', 'text' => 'text-[#9A6F00]', 'label' => 'Menunggu', 'icon' => 'clock-fill'],
                ];
                $config = $statusConfig[$status] ?? $statusConfig['pending'];
            @endphp

            <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4]">
                <div class="flex items-start justify-between gap-3 mb-2">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-[#141414] truncate">{{ $proyek->nama_siswa }}</p>
                        <p class="text-xs text-gray-500">{{ $proyek->kelas }} · NIS {{ $proyek->nis }}</p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border shrink-0 {{ $config['bg'] }} {{ $config['text'] }}">
                        <i class="bi bi-{{ $config['icon'] }}"></i>
                        {{ $config['label'] }}
                    </span>
                </div>

                @if($status === 'ditolak' && $proyek->catatan_admin)
                    <button type="button"
                            onclick="openCatatanModal('{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->catatan_admin) }}')"
                            class="mt-2 w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-all">
                        <i class="bi bi-info-circle"></i>
                        <span>Lihat Catatan Admin</span>
                    </button>
                @endif
            </div>
        @empty
            <div class="py-10 text-center">
                <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-[#F7F6F2] flex items-center justify-center text-gray-300">
                    <i class="bi bi-inbox text-2xl"></i>
                </div>
                <p class="text-sm font-semibold text-gray-500">Data kosong untuk filter ini</p>
                <p class="text-xs text-gray-400 mt-1">Coba pilih status lain atau tambah proyek baru.</p>
            </div>
        @endforelse
    </div>

    {{-- TAMPILAN DESKTOP: TABEL --}}
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-[#ECEAE4]">
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">No</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Nama</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kelas</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">NIS</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#ECEAE4]/70">
                @forelse($proyeks as $proyek)
                    @php
                        $status = $proyek->status ?? 'pending';
                        $statusConfig = [
                            'diterima' => ['bg' => 'bg-emerald-50 border-emerald-200', 'text' => 'text-emerald-700', 'label' => 'Diterima', 'icon' => 'check-circle-fill'],
                            'ditolak'  => ['bg' => 'bg-rose-50 border-rose-200',       'text' => 'text-rose-700',    'label' => 'Ditolak',  'icon' => 'x-circle-fill'],
                            'pending'  => ['bg' => 'bg-[#F5B800]/15 border-[#F5B800]/30', 'text' => 'text-[#9A6F00]', 'label' => 'Menunggu', 'icon' => 'clock-fill'],
                        ];
                        $config = $statusConfig[$status] ?? $statusConfig['pending'];
                    @endphp

                    <tr class="hover:bg-[#F7F6F2]/70 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-500">{{ $proyeks->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-4 text-sm text-[#141414] font-semibold">{{ $proyek->nama_siswa }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600">{{ $proyek->kelas }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 tabular-nums">{{ $proyek->nis }}</td>
                        <td class="py-4 px-4">
                            <div class="flex items-center gap-2.5">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $config['bg'] }} {{ $config['text'] }}">
                                    <i class="bi bi-{{ $config['icon'] }}"></i>
                                    <span>{{ $config['label'] }}</span>
                                </span>

                                @if($status === 'ditolak' && $proyek->catatan_admin)
                                    <button type="button"
                                            onclick="openCatatanModal('{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->catatan_admin) }}')"
                                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-all cursor-pointer"
                                            title="Lihat Catatan Admin">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Lihat Catatan</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-12 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 rounded-2xl bg-[#F7F6F2] flex items-center justify-center text-gray-300 mb-3">
                                    <i class="bi bi-inbox text-3xl"></i>
                                </div>
                                <p class="text-sm font-semibold text-gray-500">Data kosong untuk filter ini</p>
                                <p class="text-xs text-gray-400 mt-1">Coba pilih status lain.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($proyeks->hasPages())
        <div class="flex justify-center items-center gap-2 mt-6 pt-4 border-t border-[#ECEAE4]">
            {!! $proyeks->onEachSide(1)->links() !!}
        </div>
    @endif
</div>

{{-- MODAL CATATAN ADMIN --}}
<div id="catatanModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-lg">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4]">

            <div class="px-5 sm:px-6 py-4 bg-rose-50 border-b border-rose-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle-fill text-lg"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-rose-900">Proyek Ditolak</h3>
                </div>
                <button type="button" onclick="closeCatatanModal()" class="w-8 h-8 rounded-lg text-rose-400 hover:bg-rose-100 hover:text-rose-700 flex items-center justify-center transition">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <div class="px-5 sm:px-6 py-5 max-h-[60vh] overflow-y-auto space-y-4">
                <div class="p-3.5 bg-[#F7F6F2] rounded-xl border border-[#ECEAE4]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Proyek</p>
                    <p class="text-sm font-bold text-[#141414]" id="catatanJudulProyek">-</p>
                </div>

                <div>
                    <label class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        <i class="bi bi-chat-left-text"></i>
                        <span>Catatan dari Admin</span>
                    </label>
                    <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl">
                        <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap" id="catatanContent">-</p>
                    </div>
                </div>

                <div class="p-3.5 bg-[#F5B800]/15 border border-[#F5B800]/30 rounded-xl flex items-start gap-2.5">
                    <i class="bi bi-lightbulb text-[#D9A000] mt-0.5"></i>
                    <p class="text-xs text-[#141414]/80 leading-relaxed">
                        <strong>Saran:</strong> Perbaiki proyek sesuai catatan admin, lalu perbarui atau upload ulang.
                    </p>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex justify-end">
                <button type="button" onclick="closeCatatanModal()"
                        class="px-5 py-2.5 rounded-xl bg-[#141414] text-white text-sm font-semibold hover:bg-[#F5B800] hover:text-[#141414] transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const clockEl = document.getElementById('siswaClock');
    const dateEl  = document.getElementById('siswaDate');
    if (!clockEl || !dateEl) return;

    const pad = (n) => String(n).padStart(2, '0');

    function render() {
        const now = new Date();
        clockEl.textContent = `${pad(now.getHours())}:${pad(now.getMinutes())}:${pad(now.getSeconds())}`;
        dateEl.textContent = now.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
    }

    render();
    setInterval(render, 1000);
})();

const catatanModal = document.getElementById('catatanModal');
const catatanJudulEl = document.getElementById('catatanJudulProyek');
const catatanContentEl = document.getElementById('catatanContent');

function openCatatanModal(judul, catatan) {
    catatanJudulEl.textContent = judul;
    catatanContentEl.textContent = catatan;
    catatanModal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeCatatanModal() {
    catatanModal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

document.addEventListener('keydown', function(e) {
    if (!catatanModal.classList.contains('hidden') && e.key === 'Escape') {
        closeCatatanModal();
    }
});

catatanModal.addEventListener('click', function(e) {
    if (e.target === catatanModal) {
        closeCatatanModal();
    }
});
</script>

@endsection