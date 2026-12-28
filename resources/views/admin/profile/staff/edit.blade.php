@extends('admin.layouts.app')

@section('title', 'Edit Staf - PPLG')

@section('content')
<div class="max-w-3xl mx-auto px-2 sm:px-0 py-2">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Profil
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit Staf</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui data staf atau tenaga pendidik.</p>
        </div>

        <a href="{{ route('admin.profile.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#141414] bg-white border border-[#ECEAE4] rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali ke Profil</span>
        </a>
    </div>

    <form action="{{ route('admin.staffs.update', $staff) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-5 bg-white rounded-3xl p-6 sm:p-8 shadow-sm border border-[#ECEAE4]">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Nama</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $staff->name) }}"
                   class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
            @error('name') <p class="text-xs font-semibold text-rose-500 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Jabatan</label>
            <input type="text"
                   name="position"
                   value="{{ old('position', $staff->position) }}"
                   class="w-full px-4 py-3 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
            @error('position') <p class="text-xs font-semibold text-rose-500 mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div class="grid md:grid-cols-2 gap-5 items-start">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto Baru (Opsional)</label>
                <input type="file"
                       name="photo"
                       accept="image/*"
                       class="block w-full text-sm text-gray-600 border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl cursor-pointer file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
                <p class="text-xs text-gray-400 mt-1.5">
                    Jika tidak diganti, biarkan kosong.
                </p>
                @error('photo') <p class="text-xs font-semibold text-rose-500 mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <p class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto Saat Ini</p>
                <div class="w-full h-40 rounded-2xl overflow-hidden border border-[#ECEAE4] bg-[#141414] flex items-center justify-center">
                    @if($staff->photo)
                        <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="w-full h-full object-cover object-top">
                    @else
                        <span class="text-4xl font-bold text-[#F5B800]">
                            {{ strtoupper(substr($staff->name, 0, 1)) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[#ECEAE4]">
            <a href="{{ route('admin.profile.index') }}"
               class="px-5 py-2.5 border border-[#ECEAE4] bg-white rounded-xl text-sm font-semibold text-gray-700 hover:bg-[#F7F6F2] transition-colors">
                Batal
            </a>
            <button type="submit"
                    class="px-6 py-2.5 bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white rounded-xl text-sm font-bold transition-colors shadow-sm cursor-pointer">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection