@extends('layouts.app')
@section('title', 'Dashboard Dosen - SIPRAK')
@section('content')
    <h1 class="text-[22px] font-bold">Selamat datang, {{ auth()->user()->name }}</h1>
    <p class="text-[13px] text-ink-soft mt-1">Ringkasan seluruh unit praktikum — tanpa perlu bertanya ke aslab.</p>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mt-6">
        <x-stat label="Kehadiran rata-rata" nilai="{{ $baris->avg('kehadiran') ? (int) $baris->avg('kehadiran') : '—' }}"
                satuan="{{ $baris->avg('kehadiran') ? '%' : '' }}" keterangan="rata-rata antar unit"
                aksen="border-l-4 border-l-aksen" />
        <x-stat label="Total praktikan" nilai="{{ $baris->sum('praktikan') }}" keterangan="di {{ $baris->count() }} unit" />
        <x-stat label="Unit aktif" nilai="{{ $baris->count() }}" keterangan="{{ $baris->pluck('unit.praktikum.kode')->unique()->implode(', ') }}" />
        <div class="bg-white rounded-kartu border border-line px-4 py-3.5 flex flex-col justify-center">
            <x-bar label="Laprak terkumpul" nilai="{{ $baris->sum('laprakKumpul') }}" total="{{ max(1, $baris->sum('laprakTotal')) }}" />
        </div>
    </div>

    <h2 class="text-[15px] font-bold mt-6 mb-3">Per unit</h2>

    @forelse ($baris as $b)
        <div class="bg-white rounded-kartu border border-line px-5 py-4 mb-3">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <div>
                    <span class="text-[15px] font-bold">{{ $b->unit->nama }}</span>
                    <span class="text-[13px] text-ink-mute"> · {{ $b->unit->praktikum->nama }} · {{ $b->unit->hari }} {{ $b->unit->jam_mulai }}–{{ $b->unit->jam_selesai }}</span>
                </div>
                <span class="text-[12px] text-ink-mute angka">{{ $b->praktikan }} praktikan</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-x-6 gap-y-3 mt-3.5 pt-3 border-t border-line-soft">
                <div>
                    <div class="text-[12px] text-ink-mute">Kehadiran</div>
                    <div class="text-[16px] font-bold angka">{{ $b->kehadiran !== null ? $b->kehadiran.'%' : '—' }}</div>
                </div>
                <div>
                    <div class="text-[12px] text-ink-mute">Rata-rata kuis</div>
                    <div class="text-[16px] font-bold angka">{{ $b->rataKuis ?? '—' }}</div>
                </div>
                <div class="sm:col-span-2">
                    <x-bar label="Laprak terkumpul" nilai="{{ $b->laprakKumpul }}" total="{{ max(1, $b->laprakTotal) }}" />
                </div>
                <div>
                    <div class="text-[12px] text-ink-mute">Modul terbit</div>
                    <div class="text-[16px] font-bold angka">{{ $b->progres }}</div>
                </div>
            </div>
        </div>
    @empty
        <x-empty judul="Belum ada unit" keterangan="Buat unit praktikum terlebih dahulu." />
    @endforelse
@endsection
