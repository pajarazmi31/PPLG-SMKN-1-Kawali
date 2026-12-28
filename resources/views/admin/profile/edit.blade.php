@php
use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Edit Profil Jurusan - PPLG')

@section('content')
<div class="max-w-6xl mx-auto px-2 sm:px-0 py-2 space-y-6">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Konten
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit Profil Jurusan</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi profil yang tampil di halaman <span class="font-semibold text-[#141414]">/profile</span>.</p>
        </div>
        <a href="{{ route('admin.profile.index') }}"
            class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#141414] bg-white border border-[#ECEAE4] rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Error --}}
    @if($errors->any())
    <div class="bg-rose-50 border border-rose-200 p-4 rounded-2xl">
        <h3 class="text-sm font-bold text-rose-800 mb-1">Terdapat beberapa kesalahan:</h3>
        <ul class="text-sm text-rose-700 list-disc list-inside space-y-1">
            @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- FORM UPDATE PROFIL --}}
    <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-6" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Hero Image --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                <h2 class="text-base font-bold text-white">Hero Image Halaman Profil</h2>
            </div>

            <div class="p-6 grid md:grid-cols-2 gap-6 items-start">
                <div class="space-y-2">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Upload Hero Image
                    </label>
                    <input type="file" name="hero_image"
                        class="block w-full text-sm text-gray-600 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl cursor-pointer file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
                    <p class="text-xs text-gray-400 mt-1">
                        Format: JPG/PNG, maks 2MB. Digunakan sebagai background utama bagian atas halaman /profile.
                    </p>
                </div>

                <div>
                    <p class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                        Preview Hero Image Saat Ini
                    </p>
                    @php
                    $hero = ($profile && $profile->hero_image)
                    ? Storage::url($profile->hero_image)
                    : 'https://images.unsplash.com/photo-1562774053-701939374585?w=600&q=80&auto=format&fit=crop';
                    @endphp
                    <img src="{{ $hero }}" alt="Hero Image" class="rounded-2xl border border-[#ECEAE4] shadow-sm w-full h-44 object-cover">
                </div>
            </div>
        </div>

        {{-- Sejarah Jurusan --}}
        @php
        $historyItems = old('histories', optional($profile)->histories ?? []);
        @endphp
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                        Sejarah Jurusan
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">Tampil sebagai timeline horizontal di halaman /profile</p>
                </div>
                <button type="button" id="add-history-btn"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#F5B800] hover:bg-white text-[#141414] text-xs font-bold rounded-xl transition-colors cursor-pointer whitespace-nowrap">
                    + Tambah Tahun
                </button>
            </div>

            <div class="p-6 space-y-4" id="histories-container">
                @forelse($historyItems as $i => $h)
                <div class="history-item border border-[#ECEAE4] rounded-2xl p-4 bg-[#F7F6F2]/60 space-y-3 relative">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-[#D9A000] uppercase tracking-wider">Item Sejarah</span>
                        <button type="button" onclick="this.closest('.history-item').remove()"
                            class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                    </div>

                    <div class="grid md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Tahun</label>
                            <input type="text" name="histories[{{ $i }}][year]"
                                value="{{ $h['year'] ?? '' }}" placeholder="Contoh: 2022"
                                class="w-full px-3.5 py-2.5 border border-[#ECEAE4] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Posisi Card</label>
                            <select name="histories[{{ $i }}][offset]"
                                class="w-full px-3.5 py-2.5 border border-[#ECEAE4] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800]">
                                <option value="top" {{ ($h['offset'] ?? 'top') === 'top' ? 'selected' : '' }}>Atas (Top)</option>
                                <option value="bottom" {{ ($h['offset'] ?? '') === 'bottom' ? 'selected' : '' }}>Bawah (Bottom)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Foto (JPG/PNG)</label>
                            <input type="file" name="histories[{{ $i }}][image]"
                                class="block w-full text-xs text-gray-600 border border-[#ECEAE4] rounded-xl bg-white file:mr-2 file:py-2 file:px-3 file:border-0 file:font-bold file:bg-[#141414] file:text-[#F5B800] file:cursor-pointer">
                            <input type="hidden" name="histories[{{ $i }}][existing_image]" value="{{ $h['image'] ?? '' }}">
                            @if(!empty($h['image']))
                            <p class="text-[11px] font-semibold text-emerald-700 mt-1">Foto tersimpan.</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Poin-poin Sejarah (1 baris = 1 poin)</label>
                        <textarea name="histories[{{ $i }}][points]" rows="3"
                            placeholder="Tulis 1 poin per baris..."
                            class="w-full px-3.5 py-2.5 border border-[#ECEAE4] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800]">{{ is_array($h['points'] ?? null) ? implode("\n", $h['points']) : ($h['points'] ?? '') }}</textarea>
                    </div>
                </div>
                @empty
                <p class="text-xs text-gray-500" id="history-empty-note">Belum ada data sejarah. Klik "+ Tambah Tahun" untuk menambahkan.</p>
                @endforelse
            </div>
        </div>

        {{-- Visi & Misi --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4">
                <h2 class="text-base font-bold text-white flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                    Visi &amp; Misi Jurusan
                </h2>
                <p class="text-xs text-gray-400 mt-0.5">Otomatis tampil di halaman /profile dan tab Visi &amp; Misi di Beranda</p>
            </div>

            <div class="p-6 space-y-5">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Visi</label>
                    <textarea name="vision" rows="3"
                        class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition text-sm"
                        placeholder="Masukkan visi jurusan...">{{ old('vision', optional($profile)->vision) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Misi</label>
                    <textarea name="mission" rows="4"
                        class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition text-sm"
                        placeholder="Masukkan misi jurusan...">{{ old('mission', optional($profile)->mission) }}</textarea>
                </div>
            </div>
        </div>

        {{-- Sambutan Kepala Program Keahlian --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center gap-2.5">
                <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                <h2 class="text-base font-bold text-white">Sambutan Kepala Program Keahlian</h2>
            </div>

            <div class="p-6 grid md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Nama Kepala Program</label>
                        <input type="text" name="head_name"
                            value="{{ old('head_name', optional($profile)->head_name) }}"
                            placeholder="Contoh: Yanto Supriyanto, S.Kom"
                            class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] text-sm transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Jabatan</label>
                        <input type="text" name="head_title"
                            value="{{ old('head_title', optional($profile)->head_title ?? 'Kepala Program Keahlian PPLG') }}"
                            class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] text-sm transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Isi Sambutan</label>
                        <textarea name="head_message" rows="5"
                            placeholder="Masukkan sambutan kepala program keahlian..."
                            class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] text-sm transition">{{ old('head_message', optional($profile)->head_message) }}</textarea>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto Kepala Program</label>
                        <input type="file" name="head_photo"
                            class="block w-full text-sm text-gray-600 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl cursor-pointer file:mr-4 file:py-2.5 file:px-4 file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
                        <p class="text-xs text-gray-400 mt-1">Format: JPG/PNG, maks 2MB.</p>
                    </div>

                    @if(optional($profile)->head_photo)
                    <div>
                        <p class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto Saat Ini</p>
                        <img src="{{ Storage::url($profile->head_photo) }}"
                            alt="Foto Kepala Program"
                            class="rounded-2xl border border-[#ECEAE4] shadow-sm w-44 h-52 object-cover object-top">
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Staf - Judul & Subjudul --}}
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                        Guru Jurusan PPLG
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">Judul &amp; subjudul ini muncul di halaman /profile</p>
                </div>

                <a href="{{ route('admin.staffs.create') }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#F5B800] hover:bg-white text-[#141414] text-xs font-bold rounded-xl transition-colors whitespace-nowrap">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Staf</span>
                </a>
            </div>

            <div class="p-6 space-y-5">
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Judul Section</label>
                        <input type="text" name="staff_title"
                            value="{{ old('staff_title', optional($profile)->staff_title ?? 'Guru Jurusan PPLG') }}"
                            class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] text-sm transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Subjudul</label>
                        <input type="text" name="staff_subtitle"
                            value="{{ old('staff_subtitle', optional($profile)->staff_subtitle ?? 'Kenali tenaga pendidik yang berdedikasi membimbing siswa PPLG.') }}"
                            class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] text-sm transition">
                    </div>
                </div>

                <p class="text-xs text-gray-500">
                    Data guru/staf dikelola di bawah (di luar form ini), jadi tombol Simpan Perubahan hanya menyimpan profil.
                </p>
            </div>
        </div>

        {{-- Fasilitas Jurusan --}}
        @php
        $facilityItems = old('facilities', optional($profile)->facilities ?? []);
        @endphp
        <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
            <div class="bg-[#141414] px-6 py-4 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-white flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                        Fasilitas Jurusan
                    </h2>
                    <p class="text-xs text-gray-400 mt-0.5">Tampil sebagai slider full-width di halaman /profile</p>
                </div>
                <button type="button" id="add-facility-btn"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#F5B800] hover:bg-white text-[#141414] text-xs font-bold rounded-xl transition-colors cursor-pointer whitespace-nowrap">
                    + Tambah Fasilitas
                </button>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid md:grid-cols-2 gap-4 pb-5 border-b border-[#ECEAE4]">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Judul Section</label>
                        <input type="text" name="facility_title"
                            value="{{ old('facility_title', optional($profile)->facility_title ?? 'Fasilitas Jurusan') }}"
                            class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] text-sm transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Subjudul</label>
                        <input type="text" name="facility_subtitle"
                            value="{{ old('facility_subtitle', optional($profile)->facility_subtitle ?? 'Ruang praktik dan perangkat modern pendukung pembelajaran siswa.') }}"
                            class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] text-sm transition">
                    </div>
                </div>

                <div class="space-y-4" id="facilities-container">
                    @forelse($facilityItems as $i => $f)
                    <div class="facility-item border border-[#ECEAE4] rounded-2xl p-4 bg-[#F7F6F2]/60 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#D9A000] uppercase tracking-wider">Item Fasilitas</span>
                            <button type="button" onclick="this.closest('.facility-item').remove()"
                                class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                        </div>

                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Fasilitas</label>
                                <input type="text" name="facilities[{{ $i }}][title]"
                                    value="{{ $f['title'] ?? '' }}" placeholder="Contoh: Laboratorium Komputer"
                                    class="w-full px-3.5 py-2.5 border border-[#ECEAE4] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800]">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Foto Fasilitas (JPG/PNG)</label>
                                <input type="file" name="facilities[{{ $i }}][image]"
                                    class="block w-full text-xs text-gray-600 border border-[#ECEAE4] rounded-xl bg-white file:mr-2 file:py-2 file:px-3 file:border-0 file:font-bold file:bg-[#141414] file:text-[#F5B800] file:cursor-pointer">
                                <input type="hidden" name="facilities[{{ $i }}][existing_image]" value="{{ $f['image'] ?? '' }}">
                                @if(!empty($f['image']))
                                <p class="text-[11px] font-semibold text-emerald-700 mt-1">Foto tersimpan.</p>
                                @endif
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Deskripsi Fasilitas</label>
                            <textarea name="facilities[{{ $i }}][description]" rows="2"
                                placeholder="Jelaskan fasilitas ini secara singkat..."
                                class="w-full px-3.5 py-2.5 border border-[#ECEAE4] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800]">{{ $f['description'] ?? '' }}</textarea>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-gray-500" id="facility-empty-note">Belum ada data fasilitas. Klik "+ Tambah Fasilitas" untuk menambahkan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl shadow-sm border border-[#ECEAE4] p-6">
            <p class="text-xs text-gray-500">
                Pastikan isi profil jelas dan mudah dipahami calon siswa &amp; orang tua.
            </p>

            <div class="flex items-center gap-3">
                <a href="{{ route('admin.profile.index') }}"
                    class="px-5 py-2.5 border border-[#ECEAE4] bg-white rounded-xl text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition-colors">
                    Batal
                </a>

                <button type="submit"
                    class="px-6 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white rounded-xl text-sm font-bold transition-colors shadow-sm cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </form>

    {{-- LIST STAFF (DI LUAR FORM!) --}}
    <div class="bg-white rounded-3xl shadow-sm border border-[#ECEAE4] overflow-hidden">
        <div class="px-6 py-5 border-b border-[#ECEAE4] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-[#141414] flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-[#F5B800]"></span>
                    Daftar Staf Saat Ini
                </h3>
                <p class="text-xs text-gray-500 mt-1">Edit/Hapus staf tidak akan mengganggu tombol Simpan Perubahan.</p>
            </div>

            <a href="{{ route('admin.staffs.create') }}"
                class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 bg-[#141414] hover:bg-[#F5B800] text-white hover:text-[#141414] text-xs font-bold rounded-xl transition-colors">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Staf</span>
            </a>
        </div>

        <div class="p-6">
            @if($staffs->count())
            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($staffs as $staff)
                <div class="border border-[#ECEAE4] rounded-2xl overflow-hidden shadow-sm hover:border-[#F5B800] transition-colors">
                    <div class="h-32 bg-[#141414]">
                        @if($staff->photo)
                        <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover object-top">
                        @else
                        <div class="w-full h-full flex items-center justify-center bg-[#141414]">
                            <span class="text-[#F5B800] text-3xl font-bold">
                                {{ strtoupper(substr($staff->name, 0, 1)) }}
                            </span>
                        </div>
                        @endif
                    </div>

                    <div class="p-4 space-y-1">
                        <h4 class="text-sm font-bold text-[#141414]">{{ $staff->name }}</h4>
                        <p class="text-xs font-semibold text-[#D9A000]">{{ $staff->position ?? 'Tenaga Pendidik' }}</p>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-[#ECEAE4] mt-3">
                            <a href="{{ route('admin.staffs.edit', $staff) }}"
                                class="text-xs font-bold px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-700 hover:bg-emerald-600 hover:text-white transition-colors">
                                Edit
                            </a>

                            <form action="{{ route('admin.staffs.destroy', $staff) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus staf ini?')" class="m-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-xs font-bold px-3 py-1.5 rounded-lg bg-rose-100 text-rose-700 hover:bg-rose-600 hover:text-white transition-colors cursor-pointer">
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

            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-4 opacity-70">
                @foreach($defaultStaff as $s)
                <div class="border border-dashed border-[#ECEAE4] rounded-2xl overflow-hidden">
                    <div class="w-full h-28 flex items-center justify-center bg-[#141414]">
                        <span class="text-[#F5B800] text-3xl font-bold">
                            {{ strtoupper(substr($s['name'], 0, 1)) }}
                        </span>
                    </div>
                    <div class="p-3 text-center">
                        <h4 class="text-sm font-bold text-[#141414]">{{ $s['name'] }}</h4>
                        <p class="text-xs text-gray-500">{{ $s['position'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>

{{-- Script Tambah Item Fasilitas --}}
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
            <div class="facility-item border border-[#ECEAE4] rounded-2xl p-4 bg-[#F7F6F2]/60 space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold text-[#D9A000] uppercase tracking-wider">Item Fasilitas</span>
                    <button type="button" onclick="this.closest('.facility-item').remove()"
                            class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                </div>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Nama Fasilitas</label>
                        <input type="text" name="facilities[${index}][title]" placeholder="Contoh: Laboratorium Komputer"
                               class="w-full px-3.5 py-2.5 border border-[#ECEAE4] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Foto Fasilitas (JPG/PNG)</label>
                        <input type="file" name="facilities[${index}][image]"
                               class="block w-full text-xs text-gray-600 border border-[#ECEAE4] rounded-xl bg-white file:mr-2 file:py-2 file:px-3 file:border-0 file:font-bold file:bg-[#141414] file:text-[#F5B800] file:cursor-pointer">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">Deskripsi Fasilitas</label>
                    <textarea name="facilities[${index}][description]" rows="2"
                              placeholder="Jelaskan fasilitas ini secara singkat..."
                              class="w-full px-3.5 py-2.5 border border-[#ECEAE4] rounded-xl text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800]"></textarea>
                </div>
            </div>`;
            container.insertAdjacentHTML('beforeend', html);
            index++;
        });
    })();
</script>
@endsection