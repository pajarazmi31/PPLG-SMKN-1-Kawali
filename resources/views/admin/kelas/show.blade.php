@extends('admin.layouts.app')

@section('title', 'Detail Kelas ' . $kelas->nama)

@section('content')
<div class="max-w-7xl mx-auto px-2 sm:px-0 py-2">

    {{-- Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Detail Kelas
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">
                {{ $kelas->nama }}
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Total <strong class="text-[#141414]">{{ $siswaList->count() }} siswa</strong> aktif. Lepas centang jika ada siswa yang tinggal kelas atau tidak ikut naik.
            </p>
        </div>

        <a href="{{ route('admin.kelas.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-[#ECEAE4] hover:bg-[#F7F6F2] text-sm font-semibold text-[#141414] transition-colors shrink-0">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Data Kelas</span>
        </a>
    </div>

    @if(session('success'))
    <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div class="mb-5 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm">
        <div class="font-bold mb-1">Terjadi kesalahan:</div>
        <ul class="list-disc pl-5 space-y-1 text-xs">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">

        {{-- Bar Aksi Kenaikan / Kelulusan --}}
        @if($siswaList->isNotEmpty())
        <div class="px-6 py-4 bg-[#141414] text-white flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3 text-sm">
                <span id="selectedCountBadge" class="w-8 h-8 rounded-xl bg-[#F5B800] text-[#141414] font-bold flex items-center justify-center">
                    {{ $siswaList->count() }}
                </span>
                <div>
                    <p class="font-bold leading-tight">siswa dipilih</p>
                    <p class="text-[11px] text-white/60">dari total {{ $siswaList->count() }} siswa di {{ $kelas->nama }}</p>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                @if(!$isKelasXII)
                {{-- Form Naik / Pindah Kelas --}}
                <form action="{{ route('admin.kelas.naikKelas') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    @csrf
                    <div class="hidden bulk-ids-container"></div>
                    <select name="kelas_tujuan" required
                            class="bg-white/10 border border-white/20 text-white text-xs sm:text-sm rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-[#F5B800]">
                        <option value="" class="text-[#141414]">Pilih Kelas Tujuan...</option>
                        @foreach($allKelas as $kls)
                            @if($kls->id !== $kelas->id)
                            <option value="{{ $kls->nama }}" class="text-[#141414]">{{ $kls->nama }}</option>
                            @endif
                        @endforeach
                    </select>
                    <button type="submit"
                            class="px-5 py-2.5 bg-[#F5B800] hover:bg-[#D9A000] text-[#141414] text-xs sm:text-sm font-bold rounded-xl transition cursor-pointer whitespace-nowrap">
                        <i class="bi bi-arrow-up-circle-fill mr-1"></i> Pindahkan Terpilih
                    </button>
                </form>
                @else
                {{-- Form Luluskan Alumni (Khusus Kelas XII) --}}
                <form action="{{ route('admin.kelas.luluskan') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    @csrf
                    <div class="hidden bulk-ids-container"></div>
                    <div class="flex items-center gap-2 bg-white/10 border border-white/20 rounded-xl px-3 py-1.5">
                        <label class="text-xs text-white/70 whitespace-nowrap">Tahun Lulus:</label>
                        <input type="number" name="tahun_lulus" value="{{ date('Y') }}" min="2020" max="2099" required
                               class="w-20 bg-transparent text-white text-sm font-bold focus:outline-none">
                    </div>
                    <button type="submit"
                            class="px-5 py-2.5 bg-[#F5B800] hover:bg-[#D9A000] text-[#141414] text-xs sm:text-sm font-bold rounded-xl transition cursor-pointer whitespace-nowrap">
                        <i class="bi bi-mortarboard-fill mr-1"></i> Luluskan ke Alumni
                    </button>
                </form>
                @endif
            </div>
        </div>
        @endif

        {{-- Daftar Siswa --}}
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#ECEAE4]">
                <thead class="bg-[#F7F6F2]">
                    <tr>
                        <th class="px-6 py-3.5 text-left w-12">
                            <input type="checkbox" id="checkAllSiswa" checked
                                   class="w-4 h-4 rounded border-gray-300 text-[#F5B800] focus:ring-[#F5B800] cursor-pointer"
                                   title="Pilih / Batal pilih semua">
                        </th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500 w-14">No</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Nama Siswa</th>
                        <th class="px-6 py-3.5 text-left text-xs font-bold uppercase tracking-wider text-gray-500">Username / NIS</th>
                        <th class="px-6 py-3.5 text-right text-xs font-bold uppercase tracking-wider text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ECEAE4] bg-white">
                    @forelse($siswaList as $index => $siswa)
                    <tr class="hover:bg-[#F7F6F2]/70 transition-colors">
                        <td class="px-6 py-4">
                            <input type="checkbox" value="{{ $siswa->id }}" checked
                                   class="siswa-checkbox w-4 h-4 rounded border-gray-300 text-[#F5B800] focus:ring-[#F5B800] cursor-pointer">
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 tabular-nums">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-[#141414]">{{ $siswa->nama }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 font-medium">{{ $siswa->username }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.users.edit', $siswa->id) }}"
                               class="inline-flex items-center justify-center w-9 h-9 bg-emerald-100 hover:bg-emerald-600 text-emerald-700 hover:text-white rounded-xl transition-colors"
                               title="Edit Siswa">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-14 text-center text-gray-400 text-sm">
                            <i class="bi bi-people text-3xl mb-2 block opacity-40"></i>
                            Kelas ini sedang kosong (tidak ada siswa aktif).
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(() => {
    const checkAll     = document.getElementById('checkAllSiswa');
    const badge        = document.getElementById('selectedCountBadge');
    const checkboxes   = Array.from(document.querySelectorAll('.siswa-checkbox'));
    const idContainers = document.querySelectorAll('.bulk-ids-container');

    if (checkboxes.length === 0) return;

    const syncSelected = () => {
        const selected = checkboxes.filter(cb => cb.checked);
        const count    = selected.length;

        if (badge) badge.textContent = count;

        idContainers.forEach(container => {
            container.innerHTML = '';
            selected.forEach(cb => {
                const input = document.createElement('input');
                input.type  = 'hidden';
                input.name  = 'user_ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });
        });

        if (checkAll) {
            checkAll.checked       = count === checkboxes.length && count > 0;
            checkAll.indeterminate = count > 0 && count < checkboxes.length;
        }
    };

    checkAll?.addEventListener('change', (e) => {
        checkboxes.forEach(cb => cb.checked = e.target.checked);
        syncSelected();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', syncSelected));

    // Sinkronisasi awal saat halaman pertama kali dibuka (semua tercentang)
    syncSelected();
})();
</script>
@endsection