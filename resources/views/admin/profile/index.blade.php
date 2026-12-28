@extends('admin.layouts.app')

@section('title', 'Kelola Profil Jurusan - PPLG')

@section('content')
<div class="max-w-6xl mx-auto px-2 sm:px-0 py-2 space-y-6">
    {{-- Flash message --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-2xl text-sm font-medium flex items-center gap-2">
        <i class="bi bi-check-circle-fill text-emerald-600"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Kelola Profil Jurusan</h1>
            <p class="text-sm text-gray-500 mt-1">
                Atur konten yang tampil di halaman <span class="font-semibold text-[#141414]">/profile</span>.
            </p>
        </div>
        <a href="{{ route('admin.profile.edit') }}"
            class="self-start sm:self-auto inline-flex items-center gap-2 px-5 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
            <i class="bi bi-pencil-square"></i>
            <span>Edit Profil</span>
        </a>
    </div>

    {{-- Petunjuk singkat --}}
    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] p-6 sm:p-8 space-y-5">
        <div>
            <h2 class="text-lg font-bold text-[#141414] flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                Panduan Singkat
            </h2>
            <p class="text-sm text-gray-500 mt-1.5 leading-relaxed">
                Halaman ini dibuat ringkas. Untuk mengubah konten halaman <span class="font-semibold text-[#141414]">/profile</span>,
                silakan klik tombol <span class="font-semibold text-[#141414]">Edit Profil</span>.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-4 text-sm">
            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-2xl p-5">
                <p class="font-bold text-[#141414] mb-2 flex items-center gap-2">
                    <i class="bi bi-sliders text-[#D9A000]"></i>
                    Yang bisa diubah
                </p>
                <ul class="text-gray-600 list-disc list-inside space-y-1 text-xs leading-relaxed">
                    <li>Deskripsi profil</li>
                    <li>Hero image</li>
                    <li>Visi, misi &amp; sejarah</li>
                    <li>Judul &amp; subjudul section</li>
                </ul>
            </div>

            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-2xl p-5 flex flex-col">
                <p class="font-bold text-[#141414] mb-2 flex items-center gap-2">
                    <i class="bi bi-person-badge text-[#D9A000]"></i>
                    Kelola staf
                </p>
                <p class="text-gray-600 text-xs leading-relaxed">
                    Data staf dikelola lewat menu <span class="font-semibold text-[#141414]">Staff</span> atau tombol di bawah.
                </p>
                <div class="mt-auto pt-4">
                    <a href="{{ route('admin.staffs.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] text-xs font-bold rounded-xl transition-colors">
                        <i class="bi bi-plus-lg"></i>
                        <span>Tambah Staf</span>
                    </a>
                </div>
            </div>

            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-2xl p-5 flex flex-col">
                <p class="font-bold text-[#141414] mb-2 flex items-center gap-2">
                    <i class="bi bi-box-arrow-up-right text-[#D9A000]"></i>
                    Cek hasil di public
                </p>
                <p class="text-gray-600 text-xs leading-relaxed">
                    Setelah update, cek tampilan public di halaman <span class="font-semibold text-[#141414]">/profile</span>.
                </p>
                <div class="mt-auto pt-4">
                    <a href="{{ route('profile') }}" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-[#ECEAE4] hover:bg-[#F7F6F2] text-[#141414] text-xs font-bold rounded-xl transition-colors">
                        <i class="bi bi-globe2"></i>
                        <span>Lihat Halaman Public</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Status ringkas --}}
    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] p-6 sm:p-8 space-y-5">
        <h2 class="text-lg font-bold text-[#141414] flex items-center gap-2.5">
            <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
            Status Konten
        </h2>

        @php
        $hasHero = (bool) optional($profile)->hero_image;
        $hasVision = (bool) optional($profile)->vision;
        $hasMission = (bool) optional($profile)->mission;
        $hasHeadName = (bool) optional($profile)->head_name;
        $hasHeadMessage = (bool) optional($profile)->head_message;
        $hasHeadPhoto = (bool) optional($profile)->head_photo;
        $staffCount = $staffs->count();
        @endphp

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/40 rounded-2xl p-5 space-y-3">
                <p class="font-bold text-[#141414] text-xs uppercase tracking-wider">Profil</p>

                <div class="flex items-center justify-between py-1 border-b border-[#ECEAE4]/60">
                    <span class="text-gray-600 text-xs font-medium">Hero Image</span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $hasHero ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $hasHero ? 'Sudah ada' : 'Belum ada' }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-1 border-b border-[#ECEAE4]/60">
                    <span class="text-gray-600 text-xs font-medium">Visi</span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $hasVision ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $hasVision ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-1 border-b border-[#ECEAE4]/60">
                    <span class="text-gray-600 text-xs font-medium">Sejarah Jurusan</span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ count(optional($profile)->histories ?? []) > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ count(optional($profile)->histories ?? []) }} item
                    </span>
                </div>

                <div class="flex items-center justify-between py-1 border-b border-[#ECEAE4]/60">
                    <span class="text-gray-600 text-xs font-medium">Misi</span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $hasMission ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $hasMission ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-1 border-b border-[#ECEAE4]/60">
                    <span class="text-gray-600 text-xs font-medium">Nama Kepala Program</span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $hasHeadName ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $hasHeadName ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-1 border-b border-[#ECEAE4]/60">
                    <span class="text-gray-600 text-xs font-medium">Sambutan Kaprog</span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $hasHeadMessage ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $hasHeadMessage ? 'Sudah diisi' : 'Belum diisi' }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-1">
                    <span class="text-gray-600 text-xs font-medium">Foto Kaprog</span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $hasHeadPhoto ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $hasHeadPhoto ? 'Sudah ada' : 'Belum ada' }}
                    </span>
                </div>
            </div>

            <div class="border border-[#ECEAE4] bg-[#F7F6F2]/40 rounded-2xl p-5 flex flex-col justify-between gap-4">
                <div class="space-y-3">
                    <p class="font-bold text-[#141414] text-xs uppercase tracking-wider">Staf</p>

                    <div class="flex items-center justify-between py-2 border-b border-[#ECEAE4]/60">
                        <span class="text-gray-600 text-xs font-medium">Total staf terdaftar</span>
                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-[#141414] text-[#F5B800]">
                            {{ $staffCount }} orang
                        </span>
                    </div>

                    <p class="text-xs text-gray-500 leading-relaxed">
                        Untuk edit/hapus staf, gunakan menu <span class="font-semibold text-[#141414]">Staff</span> atau tombol “Tambah Staf”.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-2">
                    <a href="{{ route('admin.staffs.index') }}"
                        class="px-4 py-2.5 bg-white border border-[#ECEAE4] text-[#141414] text-xs font-bold rounded-xl hover:bg-[#F7F6F2] transition-colors">
                        Kelola Staf
                    </a>
                    <a href="{{ route('admin.staffs.create') }}"
                        class="px-4 py-2.5 bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] text-xs font-bold rounded-xl transition-colors">
                        Tambah Staf
                    </a>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-4 border-t border-[#ECEAE4]">
            <p class="text-xs text-gray-500">
                Ringkasannya hanya status. Detail konten bisa diedit di halaman Edit.
            </p>
            <a href="{{ route('admin.profile.edit') }}"
                class="inline-flex items-center justify-center px-6 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold rounded-xl transition-colors shadow-sm">
                Edit Sekarang
            </a>
        </div>
    </div>
</div>
@endsection