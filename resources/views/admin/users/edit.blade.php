@extends('admin.layouts.app')

@section('title', 'Edit User - PPLG')

@section('content')
<div class="max-w-5xl mx-auto px-2 sm:px-0 py-2">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Manajemen Data
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">Edit User</h1>
            <p class="text-sm text-gray-500 mt-1">
                Perbarui data akun: <span class="font-semibold text-[#141414]">{{ $user->username }}</span> - {{ $user->nama }}
            </p>
        </div>

        <a href="{{ route('admin.users.index', ['role' => $user->role]) }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 text-sm font-semibold text-[#141414] bg-white border border-[#ECEAE4] rounded-xl hover:bg-[#F7F6F2] transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="bg-white border border-[#ECEAE4] rounded-3xl p-6 sm:p-8 shadow-sm">
        @if ($errors->any())
            <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-700 text-sm px-4 py-3 rounded-2xl">
                <p class="font-bold mb-1">Terdapat beberapa kesalahan:</p>
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user) }}" method="POST">
            @method('PUT')
            @include('admin.users._form', ['submitLabel' => 'Update'])
        </form>
    </div>
</div>
@endsection