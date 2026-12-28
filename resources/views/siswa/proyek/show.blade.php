@extends('layouts.siswa')

@section('title', 'Detail Proyek')

@section('content')
@php
    $status = $proyek->status ?? 'pending';
    $statusConfig = [
        'diterima' => ['bg' => 'bg-emerald-50 border-emerald-200', 'text' => 'text-emerald-700', 'label' => 'Diterima', 'icon' => 'check-circle-fill'],
        'ditolak'  => ['bg' => 'bg-rose-50 border-rose-200',       'text' => 'text-rose-700',    'label' => 'Ditolak',  'icon' => 'x-circle-fill'],
        'pending'  => ['bg' => 'bg-[#F5B800]/15 border-[#F5B800]/30', 'text' => 'text-[#9A6F00]', 'label' => 'Menunggu', 'icon' => 'clock-fill'],
    ];
    $config = $statusConfig[$status] ?? $statusConfig['pending'];
@endphp

<div class="max-w-4xl mx-auto">
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <span class="inline-flex items-center gap-2 text-[11px] font-bold tracking-[0.16em] uppercase text-[#D9A000] mb-1">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F5B800]"></span>
                Detail Pengajuan
            </span>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#141414] tracking-tight">
                {{ $proyek->judul ?? '-' }}
            </h1>
        </div>

        <a href="{{ route('siswa.proyek.index') }}"
           class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-white border border-[#ECEAE4] text-sm font-semibold text-[#141414] hover:border-[#F5B800] hover:bg-[#F5B800]/10 transition-colors">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    {{-- Card Detail --}}
    <div class="bg-white rounded-3xl border border-[#ECEAE4] shadow-sm overflow-hidden">
        @if(!empty($proyek->thumbnail))
            <div class="aspect-[16/9] max-h-[360px] w-full bg-[#141414] overflow-hidden">
                <img src="{{ Storage::url($proyek->thumbnail) }}"
                     alt="{{ $proyek->judul }}"
                     class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 sm:p-8 space-y-6">
            {{-- Meta Info Grid --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="p-3.5 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Nama Siswa</p>
                    <p class="text-sm font-bold text-[#141414]">{{ $proyek->nama_siswa ?? '-' }}</p>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Kelas</p>
                    <p class="text-sm font-bold text-[#141414]">{{ $proyek->kelas ?? '-' }}</p>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">NIS</p>
                    <p class="text-sm font-bold text-[#141414] tabular-nums">{{ $proyek->nis ?? '-' }}</p>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#F7F6F2] border border-[#ECEAE4]">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-400 mb-1">Status</p>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $config['bg'] }} {{ $config['text'] }}">
                        <i class="bi bi-{{ $config['icon'] }}"></i>
                        {{ $config['label'] }}
                    </span>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div class="pt-4 border-t border-[#ECEAE4]">
                <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Deskripsi Proyek</h2>
                <div class="text-sm sm:text-base text-gray-700 leading-relaxed whitespace-pre-line">
                    {!! $proyek->deskripsi ?: '-' !!}
                </div>
            </div>

            {{-- Link Demo --}}
            @if(!empty($proyek->link_demo))
                <div class="pt-4 border-t border-[#ECEAE4]">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2.5">Link Demo</h2>
                    <a href="{{ $proyek->link_demo }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#F5B800] hover:bg-[#141414] text-[#141414] hover:text-white text-sm font-bold transition break-all">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Buka Demo Proyek</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection