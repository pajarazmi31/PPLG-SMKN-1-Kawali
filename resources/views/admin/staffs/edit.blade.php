@extends('admin.layouts.app')

@section('title', 'Edit Data Guru - PPLG')

@section('content')
<div class="max-w-4xl mx-auto px-2 sm:px-0 py-2">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Data
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit Data Guru</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi guru.</p>
        </div>
        <a href="{{ route('admin.staffs.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#141414] bg-white border border-[#ECEAE4] rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 p-4 rounded-2xl mb-6">
            <h3 class="text-sm font-bold text-rose-800 mb-1">Terdapat beberapa kesalahan:</h3>
            <ul class="text-sm text-rose-700 list-disc list-inside space-y-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.staffs.update', $staff->id) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm p-6 sm:p-8 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">NIP</label>
            <input type="text"
                   name="nip"
                   value="{{ old('nip', $staff->nip) }}"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition"
                   placeholder="Masukkan NIP">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Nama Lengkap</label>
            <input type="text"
                   name="name"
                   value="{{ old('name', $staff->name) }}"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Jabatan</label>
            <input type="text"
                   name="position"
                   value="{{ old('position', $staff->position) }}"
                   class="w-full border border-[#ECEAE4] bg-[#F7F6F2]/50 rounded-xl px-4 py-3 text-sm text-[#141414] focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#F5B800]/30 focus:border-[#F5B800] transition">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Foto</label>
            <input type="file"
                   name="photo"
                   accept="image/*"
                   class="block w-full text-sm text-gray-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#141414] file:text-[#F5B800] hover:file:bg-[#F5B800] hover:file:text-[#141414] file:cursor-pointer file:transition-colors">
            <p class="text-xs text-gray-400 mt-1.5">Kosongkan jika tidak ingin mengubah.</p>

            @if($staff->photo)
                <div class="mt-3">
                    <p class="text-xs font-semibold text-gray-500 mb-1.5">Foto saat ini:</p>
                    <img src="{{ Storage::url($staff->photo) }}" alt="{{ $staff->name }}" class="h-28 w-28 object-cover rounded-2xl border border-[#ECEAE4]">
                </div>
            @endif
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-[#ECEAE4]">
            <a href="{{ route('admin.staffs.index') }}"
               class="px-5 py-2.5 text-sm font-semibold border border-[#ECEAE4] bg-white rounded-xl text-gray-700 hover:bg-[#F7F6F2] transition">
                Batal
            </a>
            <button type="submit"
                    class="px-5 py-2.5 text-sm rounded-xl bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white font-bold transition shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection