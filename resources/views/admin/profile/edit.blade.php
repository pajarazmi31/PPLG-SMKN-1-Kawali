@php
use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Profil Jurusan - PPLG')

@section('content')
<div class="p-6 max-w-6xl mx-auto space-y-6">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-2">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Profil Jurusan</h1>
            <p class="text-sm text-gray-600 mt-1">Perbarui informasi profil yang tampil di halaman /profile</p>
        </div>
        <a href="{{ route('admin.profile.index') }}"
            class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali
        </a>
    </div>

    {{-- Error --}}
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-4">
        <div class="flex items-start">
            <svg class="w-5 h-5 text-red-500 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M18 10A8 8 0 11.001 9.999 8 8 0 0118 10zM9 7a1 1 0 112 0v4a1 1 0 11-2 0V7zm1 8a1.25 1.25 0 100-2.5A1.25 1.25 0 0010 15z"
                    clip-rule="evenodd" />
            </svg>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">Terdapat beberapa kesalahan:</h3>
                <ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    @endif

    {{-- ============================
         FORM UPDATE PROFIL (SINGLE)
         ============================ --}}
    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Hero Image --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Hero Image Halaman Profil</h2>
            </div>

            <div class="p-6 grid md:grid-cols-2 gap-6 items-start">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Upload Hero Image
                    </label>
                    <input type="file" name="hero_image"
                        class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#295A60] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a]">
                    <p class="text-xs text-gray-500 mt-1">
                        Format: JPG/PNG, maks 2MB. Digunakan sebagai background utama bagian atas halaman /profile.
                    </p>
                </div>

                <div>
                    <p class="block text-sm font-semibold text-gray-700 mb-2">
                        Preview Hero Image Saat Ini
                    </p>
                    @php
                    $hero = ($profile && $profile->hero_image)
                    ? Storage::url($profile->hero_image)
                    : 'https://images.unsplash.com/photo-1562774053-701939374585?w=600&q=80&auto=format&fit=crop';
                    @endphp
                    <img src="{{ $hero }}" alt="Hero Image" class="rounded-lg shadow-sm w-full h-44 object-cover">
                </div>
            </div>
        </div>

        {{-- Sejarah Jurusan --}}
        @php
        $historyItems = old('histories', optional($profile)->histories ?? []);
        @endphp
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-white">Sejarah Jurusan</h2>
                    <p class="text-xs text-teal-100 mt-0.5">Tampil sebagai timeline horizontal di halaman /profile</p>
                </div>
                <button type="button" id="add-history-btn"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-white text-[#295A60] text-xs font-semibold rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                    + Tambah Tahun
                </button>
            </div>

            <div class="p-6 space-y-4" id="histories-container">
                @forelse($historyItems as $i => $h)
                <div class="history-item border border-gray-200 rounded-xl p-4 bg-gray-50/60 space-y-3 relative">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#295A60] uppercase tracking-wider">Item Sejarah</span>
                        <button type="button" onclick="this.closest('.history-item').remove()"
                            class="text-xs text-red-600 hover:underline cursor-pointer">Hapus</button>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Tahun</label>
                            <input type="text" name="histories[{{ $i }}][year]"
                                value="{{ $h['year'] ?? '' }}" placeholder="Contoh: 2022"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#295A60] focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Posisi Card</label>
                            <select name="histories[{{ $i }}][offset]"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#295A60] focus:border-transparent">
                                <option value="top" {{ ($h['offset'] ?? 'top') === 'top' ? 'selected' : '' }}>Atas (Top)</option>
                                <option value="bottom" {{ ($h['offset'] ?? '') === 'bottom' ? 'selected' : '' }}>Bawah (Bottom)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Foto (JPG/PNG)</label>
                            <input type="file" name="histories[{{ $i }}][image]"
                                class="block w-full text-xs text-gray-700 border border-gray-300 rounded-lg bg-white file:mr-2 file:py-1.5 file:px-3 file:border-0 file:bg-[#295A60] file:text-white file:cursor-pointer">
                            <input type="hidden" name="histories[{{ $i }}][existing_image]" value="{{ $h['image'] ?? '' }}">
                            @if(!empty($h['image']))
                            <p class="text-[11px] text-green-700 mt-1">Foto tersimpan.</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Poin-poin Sejarah (1 baris = 1 poin)</label>
                        <textarea name="histories[{{ $i }}][points]" rows="3"
                            placeholder="Tulis 1 poin per baris..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#295A60] focus:border-transparent">{{ is_array($h['points'] ?? null) ? implode("\n", $h['points']) : ($h['points'] ?? '') }}</textarea>
                    </div>
                </div>
                @empty
                <p class="text-xs text-gray-500" id="history-empty-note">Belum ada data sejarah. Klik "+ Tambah Tahun" untuk menambahkan.</p>
                @endforelse
            </div>
        </div>

        {{-- Visi & Misi --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Visi &amp; Misi Jurusan</h2>
                <p class="text-xs text-teal-100 mt-0.5">Otomatis tampil di halaman /profile dan tab Visi &amp; Misi di Beranda</p>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Visi</label>
                    <textarea name="vision" rows="3"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all text-sm"
                        placeholder="Masukkan visi jurusan...">{{ old('vision', optional($profile)->vision) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Misi</label>
                    <textarea name="mission" rows="4"
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent transition-all text-sm"
                        placeholder="Masukkan misi jurusan...">{{ old('mission', optional($profile)->mission) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Sambutan Kepala Program Keahlian --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4">
                <h2 class="text-lg font-semibold text-white">Sambutan Kepala Program Keahlian</h2>
            </div>

            <div class="p-6 grid md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kepala Program</label>
                        <input type="text" name="head_name"
                            value="{{ old('head_name', optional($profile)->head_name) }}"
                            placeholder="Contoh: Yanto Supriyanto, S.Kom"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan</label>
                        <input type="text" name="head_title"
                            value="{{ old('head_title', optional($profile)->head_title ?? 'Kepala Program Keahlian PPLG') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Isi Sambutan</label>
                        <textarea name="head_message" rows="5"
                            placeholder="Masukkan sambutan kepala program keahlian..."
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">{{ old('head_message', optional($profile)->head_message) }}</textarea>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Kepala Program</label>
                        <input type="file" name="head_photo"
                            class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#295A60] file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[#295A60] file:text-white hover:file:bg-[#1f454a]">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG/PNG, maks 2MB.</p>
                    </div>

                    @if(optional($profile)->head_photo)
                    <div>
                        <p class="block text-sm font-semibold text-gray-700 mb-2">Foto Saat Ini</p>
                        <img src="{{ Storage::url($profile->head_photo) }}"
                            alt="Foto Kepala Program"
                            class="rounded-lg shadow-sm w-44 h-52 object-cover object-top">
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Staf - Judul & Subjudul (DI FORM) --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-white">Guru Jurusan PPLG</h2>
                    <p class="text-xs text-teal-100 mt-1">
                        Judul &amp; subjudul ini muncul di halaman /profile
                    </p>
                </div>

                <a href="{{ route('admin.staffs.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white text-[#295A60] text-xs rounded-lg hover:bg-gray-100 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Staf
                </a>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Section</label>
                        <input type="text" name="staff_title"
                            value="{{ old('staff_title', optional($profile)->staff_title ?? 'Guru Jurusan PPLG') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subjudul</label>
                        <input type="text" name="staff_subtitle"
                            value="{{ old('staff_subtitle', optional($profile)->staff_subtitle ?? 'Kenali tenaga pendidik yang berdedikasi membimbing siswa PPLG.') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>
                </div>

                <div class="text-xs text-gray-500">
                    Data guru/staf dikelola di bawah (di luar form ini), jadi tombol Simpan Perubahan hanya menyimpan profil.
                </div>
            </div>
        </div>

        {{-- Fasilitas Jurusan (Judul, Subjudul & Daftar Fasilitas) --}}
        @php
        $facilityItems = old('facilities', optional($profile)->facilities ?? []);
        @endphp
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-[#295A60] to-[#3d7078] px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold text-white">Fasilitas Jurusan</h2>
                    <p class="text-xs text-teal-100 mt-0.5">Tampil sebagai slider full-width di halaman /profile</p>
                </div>
                <button type="button" id="add-facility-btn"
                    class="inline-flex items-center gap-1.5 px-3 py-2 bg-white text-[#295A60] text-xs font-semibold rounded-lg hover:bg-gray-100 transition-colors cursor-pointer">
                    + Tambah Fasilitas
                </button>
            </div>

            <div class="p-6 space-y-6">
                {{-- Judul & Subjudul Section --}}
                <div class="grid md:grid-cols-2 gap-4 pb-5 border-b border-gray-200">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Section</label>
                        <input type="text" name="facility_title"
                            value="{{ old('facility_title', optional($profile)->facility_title ?? 'Fasilitas Jurusan') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subjudul</label>
                        <input type="text" name="facility_subtitle"
                            value="{{ old('facility_subtitle', optional($profile)->facility_subtitle ?? 'Ruang praktik dan perangkat modern pendukung pembelajaran siswa.') }}"
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#295A60] focus:border-transparent text-sm">
                    </div>
                </div>

                {{-- Daftar Item Fasilitas --}}
                <div class="space-y-4" id="facilities-container">
                    @forelse($facilityItems as $i => $f)
                    <div class="facility-item border border-gray-200 rounded-xl p-4 bg-gray-50/60 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#295A60] uppercase tracking-wider">Item Fasilitas</span>
                            <button type="button" onclick="this.closest('.facility-item').remove()"
                                class="text-xs text-red-600 hover:underline cursor-pointer">Hapus</button>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Fasilitas</label>
                                <input type="text" name="facilities[{{ $i }}][title]"
                                    value="{{ $f['title'] ?? '' }}" placeholder="Contoh: Laboratorium Komputer"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#295A60] focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Foto Fasilitas (JPG/PNG)</label>
                                <input type="file" name="facilities[{{ $i }}][image]"
                                    class="block w-full text-xs text-gray-700 border border-gray-300 rounded-lg bg-white file:mr-2 file:py-1.5 file:px-3 file:border-0 file:bg-[#295A60] file:text-white file:cursor-pointer">
                                <input type="hidden" name="facilities[{{ $i }}][existing_image]" value="{{ $f['image'] ?? '' }}">
                                @if(!empty($f['image']))
                                <p class="text-[11px] text-green-700 mt-1">Foto tersimpan.</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Fasilitas</label>
                            <textarea name="facilities[{{ $i }}][description]" rows="2"
                                placeholder="Jelaskan fasilitas ini secara singkat..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#295A60] focus:border-transparent">{{ $f['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-gray-500" id="facility-empty-note">Belum ada data fasilitas. Klik "+ Tambah Fasilitas" untuk menambahkan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center justify-between bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <p class="text-xs text-gray-500">
                Pastikan isi profil jelas dan mudah dipahami calon siswa &amp; orang tua.
            </p>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.profile.index') }}"
                    class="px-6 py-2.5 border-2 border-gray-300 rounded-lg text-gray-700 font-medium hover:bg-gray-50 transition-colors">
                    Batal
                </a>

                <button type="submit"
                    class="px-6 py-2.5 bg-[#295A60] text-white rounded-lg font-medium hover:bg-[#1f454a] transition-colors shadow-sm hover:shadow-md cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    {{-- ============================
         LIST STAFF (DI LUAR FORM!)
         ============================ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Daftar Staf Saat Ini</h3>
                <p class="text-xs text-gray-500 mt-1">Edit/Hapus staf tidak akan mengganggu tombol Simpan Perubahan.</p>
            </div>

            <a href="{{ route('admin.staffs.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#295A60] text-white text-xs rounded-lg hover:bg-[#1f454a] transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v16m8-8H4" />
                </svg>
                Tambah Staf
            </a>
        </div>

        <div class="p-6">
            @if($staffs->count())
            <div class="grid md:grid-cols-3 gap-4">
                @foreach($staffs as $staff)
                <div class="border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                    <div class="h-28 bg-gray-100">
                        @if($staff->photo)
                        <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover object-top">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-teal-400 to-teal-600">
                            <span class="text-white text-3xl font-bold">
                                {{ strtoupper(substr($staff->name, 0, 1)) }}
                            </span>
                        </div>
                        @endif
                    </div>

                    <div class="p-3 space-y-1">
                        <h4 class="text-sm font-semibold text-gray-800">{{ $staff->name }}</h4>
                        <p class="text-xs text-gray-500">{{ $staff->position ?? 'Tenaga Pendidik' }}</p>

                        <div class="flex items-center justify-end gap-2 pt-1">
                            <a href="{{ route('admin.staffs.edit', $staff) }}"
                                class="text-xs px-2.5 py-1 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-50">
                                Edit
                            </a>

                            <form action="{{ route('admin.staffs.destroy', $staff) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus staf ini?')" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-xs px-2.5 py-1 rounded-lg border border-red-300 text-red-600 hover:bg-red-50 cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-gray-500 mb-3">
                Belum ada data staf. Di bawah ini adalah contoh dummy yang tampil di halaman profil jika data belum ada.
            </p>

            <div class="grid md:grid-cols-3 gap-4 opacity-70">
                @foreach($defaultStaff as $s)
                <div class="border border-dashed border-gray-300 rounded-xl overflow-hidden">
                    <div class="w-full h-28 flex items-center justify-center bg-gradient-to-br from-slate-300 to-slate-400">
                        <span class="text-white text-3xl font-bold">
                            {{ strtoupper(substr($s['name'], 0, 1)) }}
                        </span>
                    </div>
                    <div class="p-3 text-center">
                        <h4 class="text-sm font-semibold text-gray-700">{{ $s['name'] }}</h4>
                        <p class="text-xs text-gray-500">{{ $s['position'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Script Tambah Item Sejarah --}}
<script>
    (function () {
        const container = document.getElementById('facilities-container');
        const addBtn = document.getElementById('add-facility-btn');
        if (!container || !addBtn) return;

        let index = container.querySelectorAll('.facility-item').length;

        addBtn.addEventListener('click', () => {
            const emptyNote = document.getElementById('facility-empty-note');
            if (emptyNote) emptyNote.remove();

            const html = `
            <div class="facility-item border border-gray-200 rounded-xl p-4 bg-gray-50/60 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#295A60] uppercase tracking-wider">Item Fasilitas</span>
                    <button type="button" onclick="this.closest('.facility-item').remove()"
                            class="text-xs text-red-600 hover:underline cursor-pointer">Hapus</button>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Fasilitas</label>
                        <input type="text" name="facilities[${index}][title]" placeholder="Contoh: Laboratorium Komputer"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#295A60] focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Foto Fasilitas (JPG/PNG)</label>
                        <input type="file" name="facilities[${index}][image]"
                               class="block w-full text-xs text-gray-700 border border-gray-300 rounded-lg bg-white file:mr-2 file:py-1.5 file:px-3 file:border-0 file:bg-[#295A60] file:text-white file:cursor-pointer">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Fasilitas</label>
                    <textarea name="facilities[${index}][description]" rows="2"
                              placeholder="Jelaskan fasilitas ini secara singkat..."
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-[#295A60] focus:border-transparent"></textarea>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', html);
            index++;
        });
    })();
</script>
@endsection