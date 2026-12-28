@extends('layouts.app')

@section('title', ($proyek->judul ?? 'Preview Proyek') . ' - Preview Admin')

@section('content')

{{-- HERO SECTION --}}
<section id="hero-section" class="relative w-full h-[400px] rounded-3xl overflow-hidden mb-12 bg-[#141414] shadow-xl">

    @if($proyek->thumbnail)
        <div class="absolute inset-0">
            <img src="{{ Storage::url($proyek->thumbnail) }}"
                 alt="{{ $proyek->judul }}"
                 class="w-full h-full object-cover"
                 style="animation: kenBurns 20s ease-in-out infinite alternate;">
        </div>
    @else
        <div class="absolute inset-0" style="background: linear-gradient(145deg, #FFC928 0%, #F5B800 50%, #141414 100%);"></div>
    @endif

    <div class="absolute inset-0 bg-gradient-to-t from-[#141414]/95 via-[#141414]/50 to-[#141414]/30"></div>

    <div class="relative z-10 h-full flex flex-col justify-end px-8 md:px-12 pb-10">
        <div class="flex flex-wrap items-center gap-2 mb-3">
            @if(!empty($proyek->kategori))
                <span class="inline-flex items-center px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider {{ $proyek->kategori === 'game' ? 'bg-[#141414] text-[#F5B800] border border-[#F5B800]/40' : 'bg-[#F5B800] text-[#141414]' }}">
                    {{ $proyek->kategori }}
                </span>
            @endif

            @if(!empty($proyek->tanggal))
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[11px] font-semibold bg-white/15 text-white backdrop-blur-sm border border-white/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                    {{ \Carbon\Carbon::parse($proyek->tanggal)->translatedFormat('F Y') }}
                </span>
            @endif

            @php
                $status = $proyek->status ?? '-';
                $isPub  = (bool) ($proyek->is_published ?? false);
                $badge =
                    $status === 'pending'  ? 'bg-[#F5B800]/25 text-[#F5B800] border-[#F5B800]/40' :
                    ($status === 'diterima' ? 'bg-emerald-500/25 text-emerald-300 border-emerald-400/40' :
                    ($status === 'ditolak'  ? 'bg-rose-500/25 text-rose-300 border-rose-400/40' : 'bg-white/15 text-white border-white/20'));
            @endphp

            <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full text-[11px] font-bold border {{ $badge }}">
                Status: {{ strtoupper($status) }} • Publik: {{ $isPub ? 'YA' : 'BELUM' }}
            </span>
        </div>

        <h1 class="text-white text-3xl md:text-5xl font-bold mb-2 leading-tight">
            {{ $proyek->judul }}
        </h1>

        <p class="text-white/90 text-sm md:text-base font-medium">
            Pembuat: <span class="text-[#F5B800] font-semibold">{{ $proyek->nama_siswa }}</span>
            <span class="mx-2 opacity-50">•</span>
            Kelas: {{ $proyek->kelas ?? '-' }}
            <span class="mx-2 opacity-50">•</span>
            NIS: {{ $proyek->nis ?? '-' }}
        </p>

        @if(!empty($proyek->deskripsi_singkat))
            <p class="text-white/80 text-sm md:text-base mt-2.5 max-w-2xl">
                {{ $proyek->deskripsi_singkat }}
            </p>
        @endif
    </div>
</section>

{{-- CATATAN ADMIN (jika ditolak) --}}
@if($proyek->status === 'ditolak' && !empty($proyek->catatan_admin))
<section class="mb-8">
    <div class="bg-rose-50 border border-rose-200 rounded-3xl p-6 shadow-sm">
        <h3 class="text-rose-800 font-bold text-base mb-1.5">Catatan dari Admin</h3>
        <p class="text-rose-700 text-sm leading-relaxed">{{ $proyek->catatan_admin }}</p>
    </div>
</section>
@endif

{{-- DESCRIPTION SECTION --}}
<section class="mb-10">
    <div class="bg-white rounded-3xl p-8 md:p-10 shadow-sm border border-[#ECEAE4]">
        <h2 class="text-xl md:text-2xl font-bold text-[#141414] mb-5 flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
            Deskripsi Lengkap
        </h2>

        <div class="space-y-4 text-gray-700 text-base leading-relaxed">
            @if(!empty($proyek->deskripsi))
                <div class="prose max-w-none">
                    {!! $proyek->deskripsi !!}
                </div>
            @else
                <p class="text-gray-400">Belum ada deskripsi lengkap yang ditambahkan untuk proyek ini.</p>
            @endif

            @if(!empty($proyek->link_demo))
                <p class="pt-4 border-t border-[#ECEAE4] text-sm text-gray-600">
                    Link Demo:
                    <a href="{{ $proyek->link_demo }}" target="_blank"
                       class="text-[#D9A000] hover:text-[#141414] hover:underline font-bold transition-colors">
                        {{ $proyek->link_demo }}
                    </a>
                </p>
            @endif
        </div>
    </div>
</section>

{{-- ADMIN ACTIONS --}}
@if($proyek->status === 'pending')
<section class="mb-10">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-[#ECEAE4] flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h3 class="text-base font-bold text-[#141414]">Aksi Admin</h3>
            <p class="text-sm text-gray-500">Approve atau Reject proyek siswa ini.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form action="{{ route('admin.proyek.approve', $proyek) }}" method="POST">
                @csrf
                <button type="submit"
                        onclick="return confirm('Yakin ingin menyetujui proyek ini?')"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition shadow-sm">
                    Approve
                </button>
            </form>

            <button type="button"
                    onclick="openRejectModal({{ $proyek->id }}, '{{ addslashes($proyek->nama_siswa) }}')"
                    class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold transition shadow-sm">
                Reject
            </button>
        </div>
    </div>
</section>
@endif

{{-- Link ke halaman publik --}}
@if(($proyek->status ?? null) === 'diterima' && !empty($proyek->slug) && !empty($proyek->is_published))
<section class="mb-10">
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-[#ECEAE4] text-center">
        <a href="{{ route('proyek.show', $proyek->slug) }}" target="_blank"
           class="inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white px-6 py-2.5 rounded-xl text-sm font-bold transition shadow-sm">
            Lihat Halaman Publik ↗
        </a>
    </div>
</section>
@endif

{{-- BACK BUTTON --}}
<div class="mb-8">
    <a href="{{ route('admin.dashboard') }}"
       class="inline-flex items-center gap-2 bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] px-6 py-3 rounded-xl text-sm font-bold transition-all no-underline shadow-sm">
        ← Kembali ke Dashboard Admin
    </a>
</div>

{{-- MODAL REJECT --}}
<div id="rejectModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4]">
            <div class="px-6 py-4 bg-rose-50 border-b border-rose-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-rose-900">Tolak Proyek</h3>
                <button type="button" onclick="closeRejectModal()" class="text-rose-400 hover:text-rose-700 font-bold">✕</button>
            </div>

            <form id="rejectForm" method="POST" action="">
                @csrf
                <div class="px-6 py-5 space-y-4">
                    <div class="p-3.5 bg-[#F7F6F2] border border-[#ECEAE4] rounded-xl">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-0.5">Anda akan menolak proyek dari</p>
                        <p class="text-sm font-bold text-[#141414]" id="rejectNamaSiswa">-</p>
                    </div>

                    <div>
                        <label for="catatan_admin" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Alasan Penolakan <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="4" required
                                  class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-3.5 py-2.5 text-sm focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800] focus:border-[#F5B800] transition"
                                  placeholder="Contoh: Thumbnail kurang jelas, deskripsi terlalu singkat, mohon perbaiki..."></textarea>
                        <p class="text-xs text-gray-400 mt-1">Minimal 5 karakter. Catatan akan dilihat oleh siswa.</p>
                        <p id="catatanError" class="hidden text-xs text-rose-500 mt-1"></p>
                    </div>
                </div>

                <div class="px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex justify-end gap-3">
                    <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2.5 rounded-xl border border-[#ECEAE4] bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                        Batal
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 transition">
                        Tolak Proyek
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @keyframes kenBurns {
        0% { transform: scale(1); }
        100% { transform: scale(1.08); }
    }
</style>

<script>
const modal = document.getElementById('rejectModal');
const form = document.getElementById('rejectForm');
const namaSiswaEl = document.getElementById('rejectNamaSiswa');
const catatanInput = document.getElementById('catatan_admin');
const catatanError = document.getElementById('catatanError');

function openRejectModal(proyekId, namaSiswa) {
    form.action = `/admin/proyek/${proyekId}/reject`;
    namaSiswaEl.textContent = namaSiswa;
    catatanInput.value = '';
    catatanError.classList.add('hidden');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    setTimeout(() => catatanInput.focus(), 100);
}

function closeRejectModal() {
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

document.addEventListener('keydown', function(e) {
    if (!modal.classList.contains('hidden') && e.key === 'Escape') closeRejectModal();
});

form.addEventListener('submit', function(e) {
    if (catatanInput.value.trim().length < 5) {
        e.preventDefault();
        catatanError.textContent = 'Catatan minimal 5 karakter.';
        catatanError.classList.remove('hidden');
        catatanInput.focus();
        return false;
    }
    catatanError.classList.add('hidden');
    return true;
});
</script>

@endsection