@extends('layouts.siswa')

@section('title', 'Data Proyek Saya')

@section('content')
{{-- HEADER --}}
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
            <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
            Portofolio Siswa
        </span>
        <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Data Postingan</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar proyek yang kamu kirim ke jurusan PPLG.</p>
    </div>

    <a href="{{ route('siswa.proyek.create') }}"
       class="self-start sm:self-auto inline-flex items-center gap-2 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white font-bold text-sm px-5 py-2.5 rounded-full transition-all duration-200 shadow-sm hover:shadow-md">
        <i class="bi bi-plus-circle-fill"></i>
        <span>Tambah Data</span>
    </a>
</div>

{{-- FLASH --}}
@if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm flex items-center gap-2.5">
        <i class="bi bi-check-circle-fill text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if(session('error'))
    <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-2xl text-sm flex items-center gap-2.5">
        <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
        <span>{{ session('error') }}</span>
    </div>
@endif

{{-- CARD DATA --}}
<div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-5 sm:p-6">

    {{-- Info & Search --}}
    <div class="flex flex-col md:flex-row justify-between items-stretch md:items-center gap-4 mb-6 pb-5 border-b border-[#ECEAE4]">
        <div class="text-sm text-gray-500">
            @if($proyeks->total())
                Menampilkan
                <span class="font-bold text-[#141414]">{{ $proyeks->firstItem() }}–{{ $proyeks->lastItem() }}</span>
                dari
                <span class="font-bold text-[#141414]">{{ $proyeks->total() }}</span>
                data.
            @else
                Tidak ada data.
            @endif
        </div>

        <form class="flex gap-2 w-full md:w-auto" method="GET" action="{{ route('siswa.proyek.index') }}" data-no-drag>
            <div class="relative flex-1 md:w-72">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       class="w-full pl-9 pr-4 py-2.5 bg-[#F7F6F2] border border-[#ECEAE4] rounded-xl text-sm text-[#141414] placeholder-gray-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/50 focus:border-[#F5B800] transition"
                       placeholder="Cari nama / kelas / NIS / judul">
            </div>
            <button type="submit"
                    class="px-4 py-2.5 bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] rounded-xl text-sm font-semibold transition-colors shrink-0 cursor-pointer">
                Cari
            </button>
        </form>
    </div>

    {{-- TAMPILAN MOBILE: STACKED CARDS --}}
    <div class="space-y-3 md:hidden">
        @forelse($proyeks as $proyek)
            @php
                $status = $proyek->status ?? 'pending';
                $statusConfig = [
                    'diterima' => ['bg' => 'bg-emerald-50 border-emerald-200', 'text' => 'text-emerald-700', 'label' => 'Diterima'],
                    'ditolak'  => ['bg' => 'bg-rose-50 border-rose-200',       'text' => 'text-rose-700',    'label' => 'Ditolak'],
                    'pending'  => ['bg' => 'bg-[#F5B800]/15 border-[#F5B800]/30', 'text' => 'text-[#9A6F00]', 'label' => 'Pending'],
                ];
                $config = $statusConfig[$status] ?? $statusConfig['pending'];
                $key = $proyek->slug ?: $proyek->id;
                $canViewPublic = ($status === 'diterima') && (bool)($proyek->is_published ?? false) && !empty($proyek->slug);
            @endphp

            <div class="p-4 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4] space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-[#141414] leading-snug">{{ $proyek->judul }}</h3>
                        <p class="text-xs text-gray-500 mt-1">{{ $proyek->nama_siswa }} · {{ $proyek->kelas }} · {{ $proyek->nis }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border shrink-0 {{ $config['bg'] }} {{ $config['text'] }}">
                        {{ $config['label'] }}
                    </span>
                </div>

                @if($status === 'ditolak' && $proyek->catatan_admin)
                    <button type="button"
                            onclick="openCatatanModal('{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->catatan_admin) }}')"
                            class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-white border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-50 transition-all">
                        <i class="bi bi-info-circle"></i>
                        <span>Lihat Catatan Admin</span>
                    </button>
                @endif

                <div class="flex items-center gap-2 pt-2 border-t border-[#ECEAE4]">
                    @if($canViewPublic)
                        <a href="{{ route('proyek.show', $proyek->slug) }}"
                           target="_blank" rel="noopener"
                           class="flex-1 h-9 flex items-center justify-center gap-1.5 bg-[#F5B800] text-[#141414] rounded-xl text-xs font-bold">
                            <i class="bi bi-eye"></i>
                            <span>Lihat</span>
                        </a>
                    @else
                        <button type="button"
                                class="flex-1 h-9 flex items-center justify-center gap-1.5 bg-gray-200 text-gray-500 rounded-xl text-xs font-semibold cursor-not-allowed">
                            <i class="bi bi-eye-slash"></i>
                            <span>Belum Publik</span>
                        </button>
                    @endif

                    <button type="button"
                            onclick="openEditModal('{{ $key }}', '{{ $status }}', '{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->nama_siswa) }}', '{{ $proyek->kelas }}')"
                            class="w-10 h-9 flex items-center justify-center bg-[#141414] text-white rounded-xl hover:bg-[#F5B800] hover:text-[#141414] transition">
                        <i class="bi bi-pencil text-sm"></i>
                    </button>

                    <button type="button"
                            onclick="openDeleteModal('{{ addslashes($proyek->judul) }}', '{{ $proyek->nama_siswa }}', '{{ $proyek->kelas }}', '{{ $key }}')"
                            class="w-10 h-9 flex items-center justify-center bg-rose-500 text-white rounded-xl hover:bg-rose-600 transition">
                        <i class="bi bi-trash text-sm"></i>
                    </button>
                </div>
            </div>
        @empty
            <div class="py-10 text-center text-gray-400 text-sm">
                Belum ada proyek yang kamu kirim.
            </div>
        @endforelse
    </div>

    {{-- TAMPILAN DESKTOP: TABLE --}}
    <div class="hidden md:block overflow-x-auto" id="proyekTableWrapper">
        <table class="w-full" id="proyekTable">
            <thead>
                <tr class="border-b border-[#ECEAE4]">
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">No</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Nama</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Kelas</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">NIS</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Judul</th>
                    <th class="text-left py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Status</th>
                    <th class="text-center py-3.5 px-4 text-[11px] font-bold text-gray-400 uppercase tracking-wider whitespace-nowrap">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-[#ECEAE4]/70">
                @forelse($proyeks as $proyek)
                    @php
                        $status = $proyek->status ?? 'pending';
                        $statusConfig = [
                            'diterima' => ['bg' => 'bg-emerald-50 border-emerald-200', 'text' => 'text-emerald-700', 'label' => 'Diterima'],
                            'ditolak'  => ['bg' => 'bg-rose-50 border-rose-200',       'text' => 'text-rose-700',    'label' => 'Ditolak'],
                            'pending'  => ['bg' => 'bg-[#F5B800]/15 border-[#F5B800]/30', 'text' => 'text-[#9A6F00]', 'label' => 'Pending'],
                        ];
                        $config = $statusConfig[$status] ?? $statusConfig['pending'];
                        $key = $proyek->slug ?: $proyek->id;
                        $canViewPublic = ($status === 'diterima') && (bool)($proyek->is_published ?? false) && !empty($proyek->slug);
                    @endphp

                    <tr class="hover:bg-[#F7F6F2]/70 transition-colors">
                        <td class="py-4 px-4 text-sm text-gray-500 whitespace-nowrap">{{ $proyeks->firstItem() + $loop->index }}</td>
                        <td class="py-4 px-4 text-sm text-[#141414] font-semibold whitespace-nowrap">{{ $proyek->nama_siswa }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 whitespace-nowrap">{{ $proyek->kelas }}</td>
                        <td class="py-4 px-4 text-sm text-gray-600 whitespace-nowrap tabular-nums">{{ $proyek->nis }}</td>
                        <td class="py-4 px-4 text-sm text-[#141414] font-medium whitespace-nowrap">{{ $proyek->judul }}</td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $config['bg'] }} {{ $config['text'] }}">
                                    {{ $config['label'] }}
                                </span>

                                @if($status === 'ditolak' && $proyek->catatan_admin)
                                    <button type="button"
                                            onclick="openCatatanModal('{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->catatan_admin) }}')"
                                            data-no-drag
                                            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold hover:bg-rose-100 transition-all cursor-pointer"
                                            title="Lihat Catatan Admin">
                                        <i class="bi bi-info-circle"></i>
                                        <span>Catatan</span>
                                    </button>
                                @endif
                            </div>
                        </td>

                        <td class="py-4 px-4 whitespace-nowrap">
                            <div class="flex items-center justify-center gap-2" data-no-drag>
                                @if($canViewPublic)
                                    <a href="{{ route('proyek.show', $proyek->slug) }}"
                                       class="w-9 h-9 flex items-center justify-center bg-[#F5B800] hover:bg-[#E0A800] text-[#141414] rounded-xl transition-all duration-200 hover:scale-105"
                                       title="Lihat di Halaman Publik"
                                       target="_blank" rel="noopener">
                                        <i class="bi bi-eye text-base"></i>
                                    </a>
                                @else
                                    <button type="button"
                                            class="w-9 h-9 flex items-center justify-center bg-[#F7F6F2] border border-[#ECEAE4] rounded-xl cursor-not-allowed"
                                            title="Belum dipublikasikan / belum diterima admin">
                                        <i class="bi bi-eye-slash text-gray-400 text-base"></i>
                                    </button>
                                @endif

                                <button type="button"
                                        onclick="openEditModal('{{ $key }}', '{{ $status }}', '{{ addslashes($proyek->judul) }}', '{{ addslashes($proyek->nama_siswa) }}', '{{ $proyek->kelas }}')"
                                        class="w-9 h-9 flex items-center justify-center bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] rounded-xl transition-all duration-200 hover:scale-105 cursor-pointer"
                                        title="Edit">
                                    <i class="bi bi-pencil text-sm"></i>
                                </button>

                                <button type="button"
                                        onclick="openDeleteModal('{{ addslashes($proyek->judul) }}', '{{ $proyek->nama_siswa }}', '{{ $proyek->kelas }}', '{{ $key }}')"
                                        class="w-9 h-9 flex items-center justify-center bg-rose-500 hover:bg-rose-600 text-white rounded-xl transition-all duration-200 hover:scale-105 cursor-pointer"
                                        title="Hapus">
                                    <i class="bi bi-trash text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-gray-400 text-sm">
                            Belum ada proyek yang kamu kirim.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- PAGINATION --}}
    @if($proyeks->hasPages())
        <div class="flex justify-center md:justify-end items-center gap-2 mt-6 pt-4 border-t border-[#ECEAE4]">
            {{ $proyeks->links() }}
        </div>
    @endif
</div>

{{-- MODAL EDIT CONFIRMATION --}}
<div id="editModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-md">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4] animate-scale-in">

            <div class="px-5 sm:px-6 py-5 bg-[#141414] text-center">
                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-[#F5B800] text-[#141414] flex items-center justify-center animate-shake">
                    <i class="bi bi-pencil-square text-2xl"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mb-1">Konfirmasi Edit Proyek</h3>
                <p class="text-xs sm:text-sm text-white/70" id="editModalSubtitle">Pastikan kamu memahami konsekuensinya</p>
            </div>

            <div class="px-5 sm:px-6 py-5 space-y-4">
                <div class="p-3.5 bg-[#F7F6F2] border-l-4 border-[#F5B800] rounded-xl">
                    <p class="text-[11px] text-gray-500 font-semibold uppercase tracking-wider mb-1">Proyek yang akan diedit</p>
                    <p class="text-sm font-bold text-[#141414]" id="editProyekJudul">-</p>
                    <p class="text-xs text-gray-500 mt-0.5" id="editProyekInfo">-</p>
                </div>

                <div class="p-3.5 bg-[#F5B800]/15 border border-[#F5B800]/30 rounded-xl" id="editWarningNormal">
                    <div class="flex gap-2.5">
                        <i class="bi bi-info-circle text-[#D9A000] mt-0.5"></i>
                        <p class="text-xs sm:text-sm text-[#141414]/85 leading-relaxed">
                            Kamu akan mengedit proyek ini. Pastikan data yang dimasukkan sudah benar.
                        </p>
                    </div>
                </div>

                <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl hidden" id="editWarningDiterima">
                    <div class="flex gap-2.5">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600 mt-0.5"></i>
                        <div class="text-xs sm:text-sm text-rose-800 leading-relaxed">
                            <p class="font-bold mb-1.5">PERHATIAN PENTING</p>
                            <p>Proyek ini sudah <strong>DITERIMA</strong> admin. Jika diedit:</p>
                            <ul class="mt-2 ml-4 space-y-1 list-disc">
                                <li>Status kembali menjadi <strong>PENDING</strong></li>
                                <li>Perlu <strong>verifikasi ulang</strong> dari admin</li>
                                <li>Tidak tampil di publik sampai disetujui kembali</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex gap-3">
                <button type="button" onclick="closeEditModal()" data-no-drag
                        class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-[#ECEAE4] text-gray-700 text-sm font-semibold hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="button" onclick="confirmEdit()" data-no-drag
                        class="flex-1 px-4 py-2.5 rounded-xl bg-[#F5B800] text-[#141414] text-sm font-bold hover:bg-[#141414] hover:text-white transition">
                    Ya, Lanjut Edit
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL CATATAN ADMIN --}}
<div id="catatanModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-lg">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4]">
            <div class="px-5 sm:px-6 py-4 bg-rose-50 border-b border-rose-100 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                    <h3 class="text-sm sm:text-base font-bold text-rose-900">Proyek Ditolak</h3>
                </div>
                <button type="button" onclick="closeCatatanModal()" data-no-drag
                        class="w-8 h-8 rounded-lg text-rose-400 hover:bg-rose-100 hover:text-rose-700 flex items-center justify-center transition">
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
                    <p class="text-xs text-[#141414]/80">
                        <strong>Saran:</strong> Perbaiki proyek sesuai catatan admin, lalu upload ulang atau edit proyek ini.
                    </p>
                </div>
            </div>

            <div class="px-5 sm:px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex justify-end">
                <button type="button" onclick="closeCatatanModal()" data-no-drag
                        class="px-5 py-2.5 rounded-xl bg-[#141414] text-white text-sm font-semibold hover:bg-[#F5B800] hover:text-[#141414] transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DELETE CONFIRMATION --}}
<div id="deleteModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-md">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden border border-[#ECEAE4] animate-scale-in">
            <div class="px-5 sm:px-6 py-5 bg-rose-600 text-center">
                <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-white text-rose-600 flex items-center justify-center animate-shake">
                    <i class="bi bi-trash3-fill text-2xl"></i>
                </div>
                <h3 class="text-lg sm:text-xl font-bold text-white mb-1">Hapus Proyek?</h3>
                <p class="text-xs sm:text-sm text-rose-100">Tindakan ini tidak dapat dibatalkan</p>
            </div>

            <div class="px-5 sm:px-6 py-5 space-y-4">
                <div class="p-3.5 bg-rose-50 border-l-4 border-rose-500 rounded-xl">
                    <p class="text-[11px] text-rose-600 font-semibold uppercase tracking-wider mb-1">Proyek yang akan dihapus</p>
                    <p class="text-sm font-bold text-[#141414]" id="deleteProyekJudul">-</p>
                    <p class="text-xs text-gray-600 mt-0.5" id="deleteProyekInfo">-</p>
                </div>

                <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                    Data yang sudah dihapus <strong>tidak dapat dikembalikan</strong>. Pastikan kamu yakin sebelum melanjutkan.
                </p>
            </div>

            <div class="px-5 sm:px-6 py-4 bg-[#F7F6F2] border-t border-[#ECEAE4] flex gap-3">
                <button type="button" onclick="closeDeleteModal()" data-no-drag
                        class="flex-1 px-4 py-2.5 rounded-xl bg-white border border-[#ECEAE4] text-gray-700 text-sm font-semibold hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="button" onclick="confirmDelete()" data-no-drag
                        class="flex-1 px-4 py-2.5 rounded-xl bg-rose-600 text-white text-sm font-bold hover:bg-rose-700 transition">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL SUCCESS - DELETE --}}
<div id="successDeleteModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-sm">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden animate-scale-in text-center p-7">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-emerald-500 text-white flex items-center justify-center">
                <i class="bi bi-check-lg text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-[#141414] mb-1.5">Berhasil Dihapus!</h3>
            <p class="text-sm text-gray-500 mb-6">Data proyek telah berhasil dihapus dari sistem.</p>
            <button type="button" onclick="closeSuccessDeleteModal()" data-no-drag
                    class="w-full px-6 py-3 rounded-xl bg-[#141414] text-white text-sm font-bold hover:bg-[#F5B800] hover:text-[#141414] transition">
                OK
            </button>
        </div>
    </div>
</div>

{{-- MODAL SUCCESS - CREATE --}}
<div id="successCreateModal" class="hidden fixed inset-0 z-[9999] bg-[#141414]/60 backdrop-blur-sm px-3 sm:px-4">
    <div class="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-[92vw] sm:max-w-sm">
        <div class="rounded-3xl bg-white shadow-2xl overflow-hidden animate-scale-in text-center p-7">
            <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#F5B800] text-[#141414] flex items-center justify-center">
                <i class="bi bi-check-lg text-3xl"></i>
            </div>
            <h3 class="text-xl font-bold text-[#141414] mb-1.5">Berhasil Ditambahkan!</h3>
            <p class="text-sm text-gray-500 mb-6">Proyek kamu berhasil ditambahkan dan menunggu verifikasi admin.</p>
            <button type="button" onclick="closeSuccessCreateModal()" data-no-drag
                    class="w-full px-6 py-3 rounded-xl bg-[#141414] text-white text-sm font-bold hover:bg-[#F5B800] hover:text-[#141414] transition">
                OK
            </button>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<style>
    #proyekTableWrapper::-webkit-scrollbar { height: 6px; }
    #proyekTableWrapper::-webkit-scrollbar-track { background: #F7F6F2; border-radius: 10px; }
    #proyekTableWrapper::-webkit-scrollbar-thumb { background: #F5B800; border-radius: 10px; }

    @keyframes scale-in {
        from { opacity: 0; transform: scale(0.92); }
        to { opacity: 1; transform: scale(1); }
    }
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-6px); }
        75% { transform: translateX(6px); }
    }
    .animate-scale-in { animation: scale-in 0.25s ease-out; }
    .animate-shake { animation: shake 0.45s ease-in-out; }
</style>

<script>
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

    if (status === 'diterima') {
        editWarningNormal.classList.add('hidden');
        editWarningDiterima.classList.remove('hidden');
        editModalSubtitle.textContent = 'Proyek sudah DITERIMA — baca peringatan terlebih dahulu';
    } else {
        editWarningNormal.classList.remove('hidden');
        editWarningDiterima.classList.add('hidden');
        editModalSubtitle.textContent = 'Pastikan kamu memahami konsekuensinya';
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

@if(session('success'))
    setTimeout(() => {
        @if(session('action') === 'deleted')
            openSuccessDeleteModal();
        @elseif(session('action') === 'created')
            openSuccessCreateModal();
        @endif
    }, 300);
@endif

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        if (!editModal.classList.contains('hidden')) closeEditModal();
        if (!catatanModal.classList.contains('hidden')) closeCatatanModal();
        if (!deleteModal.classList.contains('hidden')) closeDeleteModal();
        if (!successDeleteModal.classList.contains('hidden')) closeSuccessDeleteModal();
        if (!successCreateModal.classList.contains('hidden')) closeSuccessCreateModal();
    }
});

[editModal, catatanModal, deleteModal, successDeleteModal, successCreateModal].forEach((m) => {
    m?.addEventListener('click', (e) => {
        if (e.target === m) {
            m.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    });
});
</script>
@endsection