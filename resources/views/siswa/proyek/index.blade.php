@extends('layouts.siswa')

@section('title', 'Data Proyek Saya')

@section('content')
{{-- HEADER --}}
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Data Postingan</h1>
        <p class="text-sm text-gray-500">Daftar proyek yang kamu kirim ke jurusan PPLG.</p>
    </div>

    <a href="{{ route('siswa.proyek.create') }}"
       class="inline-flex items-center gap-2 bg-[#48c9b0] hover:bg-[#3db89f] text-white font-medium px-5 py-2.5 rounded-xl transition-all duration-200 shadow-sm hover:shadow-md">
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"></path>
        </svg>
        <span>Tambah Data</span>
    </a>
</div>

{{-- FLASH --}}
@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
        {{ session('error') }}
    </div>
@endif

{{-- CARD TABEL --}}
<div class="bg-white rounded-2xl shadow-sm p-6">

    {{-- Info & Search --}}
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-6">
        <div class="text-sm text-gray-500">
            @if($proyeks->total())
                Menampilkan
                <span class="font-semibold text-gray-700">{{ $proyeks->firstItem() }}–{{ $proyeks->lastItem() }}</span>
                dari
                <span class="font-semibold text-gray-700">{{ $proyeks->total() }}</span>
                data.
            @else
                Tidak ada data.
            @endif
        </div>

        {{-- penting: data-no-drag biar klik input & tombol cari aman --}}
        <form class="flex gap-2" method="GET" action="{{ route('siswa.proyek.index') }}" data-no-drag>
            <input type="text" name="search" value="{{ request('search') }}"
                   class="px-4 py-2 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-[#295A60] focus:border-transparent"
                   placeholder="Cari nama / kelas / NIS / judul">
            <button type="submit"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-sm font-medium transition-colors">
                Cari
            </button>
        </form>
    </div>

    {{-- Mobile hint --}}
    <div class="mb-3 px-4 py-2 bg-teal-50 border border-teal-100 rounded-xl sm:hidden">
        <div class="flex items-center gap-2 text-teal-700">
            <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7"></path>
            </svg>
            <span class="text-xs font-medium">Geser tabel ke samping untuk melihat semua kolom</span>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="overflow-x-auto" id="proyekTableWrapper" style="-webkit-overflow-scrolling: touch;">
        <table class="w-full" id="proyekTable">
            <thead>
                <tr class="border-b border-gray-200">
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">No</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Nama</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Kelas</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">NIS</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Judul</th>
                    <th class="text-left py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Status</th>
                    <th class="text-center py-4 px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($proyeks as $proyek)
                    @php
                        $status = $proyek->status ?? 'pending';

                        $statusConfig = [
                            'diterima' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'label' => 'Diterima'],
                            'ditolak'  => ['bg' => 'bg-rose-50',    'text' => 'text-rose-700',    'label' => 'Ditolak'],
                            'pending'  => ['bg' => 'bg-amber-50',   'text' => 'text-amber-700',   'label' => 'Pending'],
                        ];
                        $config = $statusConfig[$status] ?? $statusConfig['pending'];

                        // route siswa pakai {idOrSlug}
                        $key = $proyek->slug ?: $proyek->id;

                        // tombol mata: public slug
                        $canViewPublic = ($status === 'diterima') && (bool)($proyek->is_published ?? false) && !empty($proyek->slug);
                    @endphp

                    <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyeks->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-4 text-sm text-gray-800 font-medium whitespace-nowrap">{{ $proyek->nama_siswa }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyek->kelas }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyek->nis }}</td>
                        <td class="py-4 px-4 text-sm text-gray-700 whitespace-nowrap">{{ $proyek->judul }}</td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                {{-- Badge Status --}}
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $config['bg'] }} {{ $config['text'] }}">
                                    {{ $config['label'] }}
                                </span>

                                {{-- TOMBOL LIHAT CATATAN (khusus ditolak) --}}
                                @if($status === 'ditolak' && $proyek->catatan_admin)
                                    <button type="button" 
                                            onclick="openCatatanModal('{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->catatan_admin) }}')"
                                            data-no-drag
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-100 border border-rose-300 text-rose-700 text-xs font-medium hover:bg-rose-200 transition-all"
                                            title="Lihat Catatan Admin">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="hidden sm:inline">Catatan</span>
                                    </button>
                                @endif
                            </div>
                        </td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            {{-- penting: data-no-drag biar klik tombol aksi aman --}}
                            <div class="flex items-center justify-center gap-2" data-no-drag>

                                {{-- LIHAT PUBLIK --}}
                                @if($canViewPublic)
                                    <a href="{{ route('proyek.show', $proyek->slug) }}"
                                       class="w-10 h-10 flex items-center justify-center bg-amber-400 hover:bg-amber-500 rounded-xl transition-all duration-200 hover:scale-105"
                                       title="Lihat di Halaman Publik"
                                       target="_blank" rel="noopener">
                                        <i class="bi bi-eye text-white text-base"></i>
                                    </a>
                                @else
                                    <button type="button"
                                            class="w-10 h-10 flex items-center justify-center bg-gray-200 rounded-xl cursor-not-allowed"
                                            title="Belum dipublikasikan / belum diterima admin">
                                        <i class="bi bi-eye-slash text-gray-500 text-base"></i>
                                    </button>
                                @endif

                                {{-- EDIT --}}
                                <button type="button"
                                        onclick="openEditModal('{{ $key }}', '{{ $status }}', '{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->nama_siswa) }}', '{{ $proyek->kelas }}')"
                                        class="w-10 h-10 flex items-center justify-center bg-emerald-500 hover:bg-emerald-600 rounded-xl transition-all duration-200 hover:scale-105"
                                        title="Edit">
                                    <i class="bi bi-pencil text-white text-base"></i>
                                </button>

                                {{-- HAPUS - DENGAN MODAL --}}
                                <button type="button"
                                        onclick="openDeleteModal('{{ addslashes($proyek->judul) }}', '{{ $proyek->nama_siswa }}', '{{ $proyek->kelas }}', '{{ $key }}')"
                                        class="w-10 h-10 flex items-center justify-center bg-rose-500 hover:bg-rose-600 rounded-xl transition-all duration-200 hover:scale-105"
                                        title="Hapus">
                                    <i class="bi bi-trash text-white text-base"></i>
                                </button>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-gray-400">
                            Belum ada proyek yang kamu kirim.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($proyeks->hasPages())
        <div class="flex justify-end items-center gap-2 mt-6">
            {{ $proyeks->links() }}
        </div>
    @endif
</div>

{{-- ========================================
     MODAL EDIT CONFIRMATION
======================================== --}}
<div id="editModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-md">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden border border-amber-200 animate-scale-in">
            
            {{-- Header dengan Warning Icon --}}
            <div class="px-5 sm:px-6 py-4 sm:py-5 bg-gradient-to-r from-amber-500 to-amber-600 text-center">
                <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-3 rounded-full bg-white flex items-center justify-center animate-shake">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mb-1">Konfirmasi Edit Proyek</h3>
                <p class="text-sm text-amber-50" id="editModalSubtitle">Pastikan Anda memahami konsekuensinya</p>
            </div>

            {{-- Content --}}
            <div class="px-5 sm:px-6 py-4 sm:py-5">
                
                {{-- Preview Proyek yang akan diedit --}}
                <div class="mb-4 p-3 sm:p-4 bg-amber-50 border-l-4 border-amber-500 rounded-lg">
                    <p class="text-xs text-amber-600 font-medium mb-1.5">Proyek yang akan diedit:</p>
                    <p class="text-sm font-bold text-gray-900" id="editProyekJudul">-</p>
                    <p class="text-xs text-gray-600 mt-1" id="editProyekInfo">-</p>
                </div>

                {{-- Warning Message - Normal --}}
                <div class="mb-5 p-3 sm:p-4 bg-blue-50 border border-blue-200 rounded-lg" id="editWarningNormal">
                    <div class="flex gap-2.5">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs sm:text-sm text-blue-800 leading-relaxed">
                            Anda akan mengedit proyek ini. Pastikan data yang Anda masukkan sudah benar.
                        </p>
                    </div>
                </div>

                {{-- Warning Message - Diterima --}}
                <div class="mb-5 p-3 sm:p-4 bg-rose-50 border border-rose-200 rounded-lg hidden" id="editWarningDiterima">
                    <div class="flex gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <div class="text-xs sm:text-sm text-rose-800 leading-relaxed">
                            <p class="font-bold mb-2">⚠️ PERHATIAN PENTING!</p>
                            <p>Proyek ini sudah <strong class="text-rose-900">DITERIMA</strong> oleh admin. Jika Anda mengedit:</p>
                            <ul class="mt-2 ml-4 space-y-1 list-disc">
                                <li>Status akan kembali menjadi <strong class="text-amber-700">PENDING</strong></li>
                                <li>Proyek perlu <strong>verifikasi ulang</strong> dari admin</li>
                                <li>Proyek akan <strong>tidak tampil di halaman publik</strong> sampai disetujui kembali</li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Footer Actions --}}
            <div class="px-5 sm:px-6 py-4 border-t border-gray-200 flex gap-3">
                <button type="button" 
                        onclick="closeEditModal()"
                        data-no-drag
                        class="flex-1 px-4 py-3 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="button" 
                        onclick="confirmEdit()"
                        data-no-drag
                        class="flex-1 px-4 py-3 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition hover:shadow-lg">
                    Ya, Lanjut Edit
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ========================================
     MODAL CATATAN ADMIN (UNTUK SISWA)
======================================== --}}
<div id="catatanModal" class="hidden fixed inset-0 z-[9999] bg-black/50 px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-lg">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden border border-rose-200">
            
            {{-- Header --}}
            <div class="px-4 sm:px-6 py-3.5 sm:py-4 bg-rose-50 border-b border-rose-200 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 flex items-center justify-center">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-sm sm:text-base font-semibold text-rose-900">Proyek Ditolak</h3>
                </div>
                <button type="button" onclick="closeCatatanModal()" class="text-rose-400 hover:text-rose-600 transition" data-no-drag>
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Content --}}
            <div class="px-4 sm:px-6 py-4 sm:py-5 max-h-[60vh] overflow-y-auto">
                
                {{-- Judul Proyek --}}
                <div class="mb-4 p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <p class="text-xs text-gray-500 mb-1">Proyek:</p>
                    <p class="text-sm font-semibold text-gray-900" id="catatanJudulProyek">-</p>
                </div>

                {{-- Catatan dari Admin --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2 flex items-center gap-2">
                        <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Catatan dari Admin:
                    </label>
                    <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-lg">
                        <p class="text-sm text-gray-800 leading-relaxed whitespace-pre-wrap" id="catatanContent">-</p>
                    </div>
                </div>

                {{-- Info Tambahan --}}
                <div class="mt-4 p-3 bg-blue-50 border border-blue-100 rounded-lg">
                    <div class="flex items-start gap-2">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-xs text-blue-700">
                            <strong>Saran:</strong> Perbaiki proyek sesuai catatan admin, lalu upload ulang atau edit proyek ini.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div class="px-4 sm:px-6 py-3.5 sm:py-4 border-t border-gray-200 flex justify-end gap-3">
                <button type="button" onclick="closeCatatanModal()"
                        data-no-drag
                        class="px-5 py-2.5 rounded-lg bg-gray-900 text-white text-sm font-semibold hover:bg-gray-800 transition">
                    Tutup
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ========================================
     MODAL DELETE CONFIRMATION
======================================== --}}
<div id="deleteModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-md">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden border border-rose-200 animate-scale-in">
            
            {{-- Header dengan Warning Icon --}}
            <div class="px-5 sm:px-6 py-4 sm:py-5 bg-gradient-to-r from-rose-500 to-rose-600 text-center">
                <div class="w-16 h-16 sm:w-20 sm:h-20 mx-auto mb-3 rounded-full bg-white flex items-center justify-center animate-shake">
                    <svg class="w-8 h-8 sm:w-10 sm:h-10 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mb-1">Hapus Proyek?</h3>
                <p class="text-sm text-rose-50">Tindakan ini tidak dapat dibatalkan</p>
            </div>

            {{-- Content --}}
            <div class="px-5 sm:px-6 py-4 sm:py-5">
                
                {{-- Preview Proyek yang akan dihapus --}}
                <div class="mb-4 p-3 sm:p-4 bg-rose-50 border-l-4 border-rose-500 rounded-lg">
                    <p class="text-xs text-rose-600 font-medium mb-1.5">Proyek yang akan dihapus:</p>
                    <p class="text-sm font-bold text-gray-900" id="deleteProyekJudul">-</p>
                    <p class="text-xs text-gray-600 mt-1" id="deleteProyekInfo">-</p>
                </div>

                {{-- Warning Message --}}
                <div class="mb-5 p-3 bg-rose-50 border border-rose-200 rounded-lg">
                    <div class="flex gap-2.5">
                        <svg class="w-5 h-5 text-rose-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        <p class="text-xs sm:text-sm text-rose-800 leading-relaxed">
                            Data yang sudah dihapus <strong>tidak dapat dikembalikan</strong>. Pastikan Anda yakin sebelum melanjutkan.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Footer Actions --}}
            <div class="px-5 sm:px-6 py-4 border-t border-gray-200 flex gap-3">
                <button type="button" 
                        onclick="closeDeleteModal()"
                        data-no-drag
                        class="flex-1 px-4 py-3 rounded-lg bg-gray-100 text-gray-700 text-sm font-semibold hover:bg-gray-200 transition">
                    Batal
                </button>
                <button type="button" 
                        onclick="confirmDelete()"
                        data-no-drag
                        class="flex-1 px-4 py-3 rounded-lg bg-rose-600 text-white text-sm font-semibold hover:bg-rose-700 transition hover:shadow-lg">
                    Ya, Hapus
                </button>
            </div>

        </div>
    </div>
</div>

{{-- ========================================
     MODAL SUCCESS - DELETE
======================================== --}}
<div id="successDeleteModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-sm">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden animate-scale-in text-center p-6 sm:p-8">
            
            {{-- Success Icon --}}
            <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center animate-scale-in">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            {{-- Message --}}
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Berhasil Dihapus!</h3>
            <p class="text-sm text-gray-600 mb-6">Data proyek telah berhasil dihapus dari sistem.</p>

            {{-- Button --}}
            <button type="button" 
                    onclick="closeSuccessDeleteModal()"
                    data-no-drag
                    class="w-full px-6 py-3 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition hover:shadow-lg">
                OK
            </button>

        </div>
    </div>
</div>

{{-- ========================================
     MODAL SUCCESS - CREATE
======================================== --}}
<div id="successCreateModal" class="hidden fixed inset-0 z-[9999] bg-black/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-sm">
        <div class="rounded-2xl bg-white shadow-2xl overflow-hidden animate-scale-in text-center p-6 sm:p-8">
            
            {{-- Success Icon --}}
            <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 rounded-full bg-gradient-to-r from-emerald-500 to-emerald-600 flex items-center justify-center animate-scale-in">
                <svg class="w-10 h-10 sm:w-12 sm:h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            {{-- Message --}}
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900 mb-2">Berhasil Ditambahkan!</h3>
            <p class="text-sm text-gray-600 mb-6">Proyek kamu berhasil ditambahkan dan menunggu verifikasi admin.</p>

            {{-- Button --}}
            <button type="button" 
                    onclick="closeSuccessCreateModal()"
                    data-no-drag
                    class="w-full px-6 py-3 rounded-lg bg-emerald-600 text-white text-sm font-semibold hover:bg-emerald-700 transition hover:shadow-lg">
                OK
            </button>

        </div>
    </div>
</div>

{{-- Form hidden untuk submit delete --}}
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
    @media (max-width: 768px){
        #proyekTable{ min-width: 980px !important; }
    }

    #proyekTableWrapper{
        overflow-x: auto !important;
        overflow-y: hidden !important;
        max-width: 100%;
        width: 100%;
        display: block;
        -webkit-overflow-scrolling: touch;
        touch-action: pan-y;
        overscroll-behavior-x: contain;
        cursor: grab;
    }
    #proyekTableWrapper:active{ cursor: grabbing; }

    #proyekTableWrapper::-webkit-scrollbar { height: 6px; }
    #proyekTableWrapper::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
    #proyekTableWrapper::-webkit-scrollbar-thumb { background: #295A60; border-radius: 10px; }

    /* Animasi untuk modal */
    @keyframes scale-in {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-8px); }
        75% { transform: translateX(8px); }
    }

    .animate-scale-in {
        animation: scale-in 0.3s ease-out;
    }

    .animate-shake {
        animation: shake 0.5s ease-in-out;
    }
</style>

<script>
// ==================
// MODAL EDIT
// ==================
const editModal = document.getElementById('editModal');
const editJudulEl = document.getElementById('editProyekJudul');
const editInfoEl = document.getElementById('editProyekInfo');
const editWarningNormal = document.getElementById('editWarningNormal');
const editWarningDiterima = document.getElementById('editWarningDiterima');
const editModalSubtitle = document.getElementById('editModalSubtitle');
let currentEditKey = null;

function openEditModal(key, status, judul, nama, kelas) {
    editJudulEl.textContent = judul;
    editInfoEl.textContent = `${nama} - ${kelas}`;
    currentEditKey = key;
    
    // Sesuaikan warning berdasarkan status
    if (status === 'diterima') {
        editWarningNormal.classList.add('hidden');
        editWarningDiterima.classList.remove('hidden');
        editModalSubtitle.textContent = '⚠️ Proyek sudah DITERIMA - Baca peringatan!';
    } else {
        editWarningNormal.classList.remove('hidden');
        editWarningDiterima.classList.add('hidden');
        editModalSubtitle.textContent = 'Pastikan Anda memahami konsekuensinya';
    }
    
    editModal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeEditModal() {
    editModal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    currentEditKey = null;
}

function confirmEdit() {
    if (currentEditKey) {
        const url = "{{ route('siswa.proyek.edit', ':key') }}".replace(':key', currentEditKey);
        window.location.href = url;
    }
}

// ==================
// MODAL CATATAN
// ==================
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

// ==================
// MODAL DELETE
// ==================
const deleteModal = document.getElementById('deleteModal');
const deleteJudulEl = document.getElementById('deleteProyekJudul');
const deleteInfoEl = document.getElementById('deleteProyekInfo');
const deleteForm = document.getElementById('deleteForm');
let currentDeleteKey = null;

function openDeleteModal(judul, nama, kelas, key) {
    deleteJudulEl.textContent = judul;
    deleteInfoEl.textContent = `${nama} - ${kelas}`;
    currentDeleteKey = key;
    
    deleteModal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeDeleteModal() {
    deleteModal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    currentDeleteKey = null;
}

function confirmDelete() {
    if (currentDeleteKey) {
        deleteForm.action = "{{ route('siswa.proyek.destroy', ':key') }}".replace(':key', currentDeleteKey);
        deleteForm.submit();
    }
}

// ==================
// MODAL SUCCESS
// ==================
const successDeleteModal = document.getElementById('successDeleteModal');
const successCreateModal = document.getElementById('successCreateModal');

function openSuccessDeleteModal() {
    successDeleteModal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeSuccessDeleteModal() {
    successDeleteModal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

window.closeSuccessDeleteModal = closeSuccessDeleteModal;

function openSuccessCreateModal() {
    successCreateModal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeSuccessCreateModal() {
    successCreateModal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

window.closeSuccessCreateModal = closeSuccessCreateModal;

// Cek action dari session untuk tampilkan modal yang sesuai
@if(session('success'))
    setTimeout(() => {
        @if(session('action') === 'deleted')
            openSuccessDeleteModal();
        @elseif(session('action') === 'created')
            openSuccessCreateModal();
        @endif
    }, 300);
@endif

// Close modal dengan ESC
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (!editModal.classList.contains('hidden')) {
            closeEditModal();
        }
        if (!catatanModal.classList.contains('hidden')) {
            closeCatatanModal();
        }
        if (!deleteModal.classList.contains('hidden')) {
            closeDeleteModal();
        }
        if (!successDeleteModal.classList.contains('hidden')) {
            closeSuccessDeleteModal();
        }
        if (!successCreateModal.classList.contains('hidden')) {
            closeSuccessCreateModal();
        }
    }
});

// Close on overlay click
editModal.addEventListener('click', function(e) {
    if (e.target === editModal) {
        closeEditModal();
    }
});

deleteModal.addEventListener('click', function(e) {
    if (e.target === deleteModal) {
        closeDeleteModal();
    }
});

successDeleteModal.addEventListener('click', function(e) {
    if (e.target === successDeleteModal) {
        closeSuccessDeleteModal();
    }
});

successCreateModal.addEventListener('click', function(e) {
    if (e.target === successCreateModal) {
        closeSuccessCreateModal();
    }
});

// ==================
// DRAG SCROLL TABLE
// ==================
document.addEventListener('DOMContentLoaded', () => {
    const wrap = document.getElementById('proyekTableWrapper');
    if (!wrap) return;

    let isDown = false;
    let startX = 0, startY = 0;
    let startScrollLeft = 0;
    let locked = null;
    let pointerId = null;

    const isInteractiveTarget = (el) => {
        if (!el) return false;
        return !!el.closest(
            '[data-no-drag], a, button, input, textarea, select, option, label, form'
        );
    };

    wrap.addEventListener('pointerdown', (e) => {
        // kalau klik elemen interaktif, JANGAN mulai drag
        if (isInteractiveTarget(e.target)) return;

        if (e.isPrimary === false) return;
        isDown = true;
        locked = null;
        pointerId = e.pointerId;
        startX = e.clientX;
        startY = e.clientY;
        startScrollLeft = wrap.scrollLeft;

        try { wrap.setPointerCapture(pointerId); } catch (err) {}
    });

    wrap.addEventListener('pointermove', (e) => {
        if (!isDown) return;

        const dx = e.clientX - startX;
        const dy = e.clientY - startY;

        if (!locked) {
            // threshold biar klik biasa tidak dianggap drag
            if (Math.abs(dx) < 10 && Math.abs(dy) < 10) return;
            locked = Math.abs(dx) > Math.abs(dy) ? 'x' : 'y';
        }

        if (locked === 'x') {
            e.preventDefault();
            wrap.scrollLeft = startScrollLeft - dx;
        }
    }, { passive: false });

    const end = () => {
        if (!isDown) return;
        isDown = false;
        locked = null;
        try {
            if (pointerId !== null) wrap.releasePointerCapture(pointerId);
        } catch (err) {}
        pointerId = null;
    };

    wrap.addEventListener('pointerup', end);
    wrap.addEventListener('pointercancel', end);
    wrap.addEventListener('pointerleave', end);
});
</script>
@endsection