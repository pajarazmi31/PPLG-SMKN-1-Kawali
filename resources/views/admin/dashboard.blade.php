@extends('admin.layouts.app')

@section('title', 'Dashboard Admin - PPLG')

@section('content')

{{-- HEADER + JAM REALTIME --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
    <div class="min-w-0">
        <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
            Ringkasan Aktivitas
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight truncate">
            Halo, {{ Auth::user()->nama ?? 'Admin' }}
        </h1>
        <p class="text-sm text-gray-500 mt-1">Pantau pengguna, berita, dan verifikasi proyek siswa terbaru.</p>
    </div>

    {{-- JAM REALTIME --}}
    <div class="self-start sm:self-auto shrink-0 bg-[#141414] text-white rounded-2xl px-4 py-3 shadow-md flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-[#F5B800] text-[#141414] flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <div class="leading-tight">
            <div class="text-[11px] text-white/70 whitespace-nowrap" id="adminDate">-</div>
            <div class="text-base sm:text-lg font-bold text-[#F5B800] tracking-wider whitespace-nowrap tabular-nums" id="adminClock">--:--:--</div>
        </div>
    </div>
</div>

{{-- STAT CARDS --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mb-8">

    {{-- Jumlah Pengguna --}}
    <div class="group bg-white rounded-2xl p-5 border border-[#ECEAE4] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#F5B800]">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="w-11 h-11 rounded-xl bg-[#141414] text-[#F5B800] flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-xs font-medium text-gray-500 mb-0.5">Jumlah Pengguna</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#141414] tracking-tight">{{ $totalUsers ?? 0 }}</p>
    </div>

    {{-- Jumlah Berita --}}
    <div class="group bg-white rounded-2xl p-5 border border-[#ECEAE4] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#F5B800]">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="w-11 h-11 rounded-xl bg-[#F5B800]/20 text-[#D9A000] flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                </svg>
            </div>
        </div>
        <p class="text-xs font-medium text-gray-500 mb-0.5">Jumlah Berita</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#141414] tracking-tight">{{ $totalNews ?? 0 }}</p>
    </div>

    {{-- Jumlah Proyek --}}
    <div class="group bg-white rounded-2xl p-5 border border-[#ECEAE4] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md hover:border-[#F5B800]">
        <div class="flex items-start justify-between gap-2 mb-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 transition-transform duration-200 group-hover:scale-105">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                </svg>
            </div>
        </div>
        <p class="text-xs font-medium text-gray-500 mb-0.5">Jumlah Proyek</p>
        <p class="text-2xl sm:text-3xl font-extrabold text-[#141414] tracking-tight">{{ $totalProjects ?? 0 }}</p>
    </div>

</div>

{{-- DAFTAR POSTINGAN MENUNGGU KONFIRMASI --}}
<div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-5 sm:p-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6 pb-4 border-b border-[#ECEAE4]">
        <div class="flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
            <h2 class="text-lg sm:text-xl font-bold text-[#141414]">Postingan Menunggu Konfirmasi</h2>
        </div>
        <a href="{{ route('admin.proyek.index') }}"
           class="text-xs font-bold uppercase tracking-wider text-[#D9A000] hover:text-[#141414] transition-colors">
            Kelola Semua Proyek
        </a>
    </div>

    @if(isset($pendingProjects) && $pendingProjects->count())

        {{-- TAMPILAN MOBILE: STACKED CARDS --}}
        <div class="space-y-3 md:hidden">
            @foreach($pendingProjects as $proyek)
                <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4]">
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-[#141414] truncate">{{ $proyek->nama_siswa }}</p>
                            <p class="text-xs text-gray-500">{{ $proyek->kelas }} · NIS {{ $proyek->nis }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.proyek.preview', $proyek) }}"
                           class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-[#F5B800] text-[#141414] text-xs font-bold hover:bg-[#E0A800] transition">
                            <i class="bi bi-eye"></i>
                            <span>Preview</span>
                        </a>

                        <form action="{{ route('admin.proyek.approve', $proyek) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 transition">
                                <i class="bi bi-check-lg"></i>
                                <span>Setujui</span>
                            </button>
                        </form>

                        <button type="button"
                                onclick="openRejectModal({{ $proyek->id }}, '{{ addslashes($proyek->nama_siswa) }}')"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 transition">
                            <i class="bi bi-x-lg"></i>
                            <span>Tolak</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- TAMPILAN DESKTOP: TABEL --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b border-[#ECEAE4]">
                        <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider w-16">No</th>
                        <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Nama</th>
                        <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">Kelas</th>
                        <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider">NIS</th>
                        <th class="text-right py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECEAE4]/70">
                    @foreach($pendingProjects as $proyek)
                        <tr class="hover:bg-[#F7F6F2]/70 transition-colors">
                            <td class="py-4 px-4 text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="py-4 px-4 text-sm text-[#141414] font-semibold">
                                <div class="max-w-[360px] truncate" title="{{ $proyek->nama_siswa }}">
                                    {{ $proyek->nama_siswa }}
                                </div>
                            </td>
                            <td class="py-4 px-4 text-sm text-gray-600">{{ $proyek->kelas }}</td>
                            <td class="py-4 px-4 text-sm text-gray-600 tabular-nums">{{ $proyek->nis }}</td>
                            <td class="py-4 px-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.proyek.preview', $proyek) }}"
                                       class="w-8 h-8 rounded-lg bg-[#F5B800] hover:bg-[#E0A800] flex items-center justify-center text-[#141414] text-xs transition"
                                       title="Preview Proyek">
                                        <i class="bi bi-eye-fill text-sm"></i>
                                    </a>

                                    <form action="{{ route('admin.proyek.approve', $proyek) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="w-8 h-8 rounded-lg bg-emerald-500 hover:bg-emerald-600 flex items-center justify-center text-white text-xs transition"
                                                title="Approve">
                                            <i class="bi bi-check-lg text-sm"></i>
                                        </button>
                                    </form>

                                    <button type="button"
                                            onclick="openRejectModal({{ $proyek->id }}, '{{ addslashes($proyek->nama_siswa) }}')"
                                            class="w-8 h-8 rounded-lg bg-rose-500 hover:bg-rose-600 flex items-center justify-center text-white text-xs transition"
                                            title="Reject">
                                        <i class="bi bi-x-lg text-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div class="py-12 flex flex-col items-center justify-center text-center">
            <div class="w-16 h-16 rounded-2xl bg-[#F7F6F2] flex items-center justify-center text-gray-300 mb-3">
                <i class="bi bi-inbox text-3xl"></i>
            </div>
            <h3 class="text-sm font-semibold text-gray-500">Tidak Ada Postingan</h3>
            <p class="text-xs text-gray-400 mt-1">Tidak ada postingan yang menunggu konfirmasi saat ini.</p>
        </div>
    @endif
</div>

{{-- MODAL REJECT --}}
<div id="rejectModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-lg">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4]">
            <div class="px-5 sm:px-6 py-4 bg-rose-50 border-b border-rose-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle-fill text-lg"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-rose-900">Tolak Proyek</h3>
                </div>
                <button type="button" onclick="closeRejectModal()" class="w-8 h-8 rounded-lg text-rose-400 hover:bg-rose-100 hover:text-rose-700 flex items-center justify-center transition">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <form id="rejectForm" method="POST" action="">
                @csrf
                <div class="px-5 sm:px-6 py-5 max-h-[60vh] overflow-y-auto space-y-4">
                    <div class="p-3.5 bg-[#F7F6F2] rounded-xl border border-[#ECEAE4]">
                        <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Anda akan menolak proyek dari</p>
                        <p class="text-sm font-bold text-[#141414]" id="rejectNamaSiswa">-</p>
                    </div>

                    <div>
                        <label for="catatan_admin" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                            Alasan Penolakan <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="catatan_admin" name="catatan_admin" rows="4" required
                                  class="w-full rounded-xl border border-[#ECEAE4] bg-[#F7F6F2]/50 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#F5B800] focus:border-[#F5B800] focus:bg-white transition"
                                  placeholder="Contoh: Thumbnail kurang jelas, deskripsi terlalu singkat, mohon perbaiki..."></textarea>
                        <p class="text-xs text-gray-400 mt-1.5">Minimal 5 karakter. Catatan akan dilihat oleh siswa.</p>
                        <p id="catatanError" class="hidden text-xs text-rose-500 mt-1"></p>
                    </div>
                </div>

                <div class="px-5 sm:px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex justify-end gap-2.5">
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

<script>
(function () {
    const clockEl = document.getElementById('adminClock');
    const dateEl  = document.getElementById('adminDate');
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
    if (!modal.classList.contains('hidden') && e.key === 'Escape') {
        closeRejectModal();
    }
});

form.addEventListener('submit', function(e) {
    const catatan = catatanInput.value.trim();
    if (catatan.length < 5) {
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