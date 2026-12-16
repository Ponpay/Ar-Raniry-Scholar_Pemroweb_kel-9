@extends('layouts.app')

@section('title', 'Beranda - SIBEKU')

@section('content')
<div class="mb-6">
    <h1 class="text-[26px] font-extrabold tracking-tight">Beasiswa untukmu</h1>
    <p class="text-[14px] text-ink-mute mt-0.5">
        {{ $items->count() }} beasiswa terbit — diurutkan dari yang paling cocok dengan profilmu.
    </p>
</div>

{{-- Banner ajakan isi profil --}}
@if (! $profil)
    <div class="mb-5 rounded-kartu px-4 py-3.5 text-[14px] font-medium border border-amber-200 bg-amber-50 text-amber-800 flex items-center justify-between gap-3">
        <span>Lengkapi data akademikmu (prodi, semester, IPK) untuk melihat skor kecocokan & rekomendasi.</span>
        <a href="{{ route('mahasiswa.profil') }}" class="shrink-0 font-bold underline">Isi Profil</a>
    </div>
@endif

{{-- Filter --}}
<x-card class="mb-5">
    <form method="GET" action="{{ route('mahasiswa.beranda') }}" class="grid grid-cols-2 md:grid-cols-5 gap-3 items-end">
        <div class="col-span-2">
            <label for="cari" class="block text-[13px] font-semibold text-ink-soft mb-1">Cari</label>
            <input id="cari" name="cari" value="{{ $filter['cari'] ?? '' }}" placeholder="Nama atau penyelenggara..."
                   class="w-full rounded-kontrol border border-slate-300 bg-white px-3.5 py-2.5 text-[14px] focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label for="prodi" class="block text-[13px] font-semibold text-ink-soft mb-1">Prodi</label>
            <select id="prodi" name="prodi" class="w-full rounded-kontrol border border-slate-300 bg-white px-3 py-2.5 text-[14px] focus:ring-2 focus:ring-indigo-500/40 focus:outline-none">
                <option value="">Semua</option>
                @foreach ($prodiList as $p)
                    <option value="{{ $p }}" @selected(($filter['prodi'] ?? '') === $p)>{{ $p }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="semester" class="block text-[13px] font-semibold text-ink-soft mb-1">Semester</label>
            <select id="semester" name="semester" class="w-full rounded-kontrol border border-slate-300 bg-white px-3 py-2.5 text-[14px] focus:ring-2 focus:ring-indigo-500/40 focus:outline-none">
                <option value="">Semua</option>
                @for ($s = 1; $s <= 14; $s++)
                    <option value="{{ $s }}" @selected(($filter['semester'] ?? '') == $s)>{{ $s }}</option>
                @endfor
            </select>
        </div>
        <div class="flex gap-2">
            <div class="flex-1">
                <label for="jenis" class="block text-[13px] font-semibold text-ink-soft mb-1">Jenis</label>
                <select id="jenis" name="jenis" class="w-full rounded-kontrol border border-slate-300 bg-white px-3 py-2.5 text-[14px] focus:ring-2 focus:ring-indigo-500/40 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="internal" @selected(($filter['jenis'] ?? '') === 'internal')>Internal</option>
                    <option value="eksternal" @selected(($filter['jenis'] ?? '') === 'eksternal')>Eksternal</option>
                </select>
            </div>
        </div>
        <div class="col-span-2 md:col-span-5 flex gap-2">
            <button class="btn btn-brand">Terapkan Filter</button>
            <a href="{{ route('mahasiswa.beranda') }}" class="btn btn-ghost">Reset</a>
        </div>
    </form>
</x-card>

{{-- Kartu beasiswa --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    @forelse ($items as $item)
        @php
            $b = $item->beasiswa;
            $warnaLabel = match ($item->label[1] ?? '') {
                'emerald' => 'bg-hadir-bg text-hadir ring-1 ring-inset ring-emerald-600/20',
                'amber'   => 'bg-lambat-bg text-lambat ring-1 ring-inset ring-yellow-600/20',
                'slate'   => 'bg-slate-100 text-ink-mute ring-1 ring-inset ring-slate-500/10',
                default   => null,
            };
        @endphp
        <div class="bg-white rounded-kartu border border-line shadow-kartu hover:shadow-angkat transition-shadow aksen-atas p-5 flex flex-col">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <a href="{{ route('mahasiswa.beasiswa.show', $b) }}" class="text-[16.5px] font-bold hover:text-aksen leading-snug">{{ $b->nama }}</a>
                    <div class="text-[13px] text-ink-mute mt-0.5">{{ $b->penyelenggara }}</div>
                </div>
                <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 text-[12px] font-bold {{ $b->jenis === 'internal' ? 'bg-aksen-lembut text-aksen' : 'bg-izin-bg text-izin' }}">{{ ucfirst($b->jenis) }}</span>
            </div>

            <p class="mt-2.5 text-[13.5px] text-ink-soft line-clamp-2">{{ $b->deskripsi }}</p>

            <div class="mt-3 flex flex-wrap gap-1.5 text-[12px] text-ink-soft">
                <span class="bg-canvas rounded-full px-2.5 py-1">{{ $b->tenggat->translatedFormat('d M Y') }}</span>
                @if ($b->kuota)<span class="bg-canvas rounded-full px-2.5 py-1 angka">{{ $b->kuota }} kuota</span>@endif
                @if ($b->ipk_min)<span class="bg-canvas rounded-full px-2.5 py-1 angka">IPK ≥ {{ $b->ipk_min }}</span>@endif
                @if ($b->terbukaSemuaProdi())<span class="bg-canvas rounded-full px-2.5 py-1">Semua prodi</span>@endif
            </div>

            <div class="mt-auto pt-4 flex items-center justify-between border-t border-line-soft mt-4">
                @if ($item->skor !== null)
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-[12px] font-bold {{ $warnaLabel }}">
                        {{ $item->label[0] }} · {{ $item->skor }}
                    </span>
                @else
                    <span class="text-[12.5px] text-ink-mute">Isi profil untuk melihat skor</span>
                @endif
                <a href="{{ route('mahasiswa.beasiswa.show', $b) }}" class="text-[13.5px] font-bold text-aksen hover:underline">Detail →</a>
            </div>
        </div>
    @empty
        <div class="md:col-span-2">
            <x-empty judul="Tidak ada beasiswa yang cocok" keterangan="Coba longgarkan filter atau reset pencarian." />
        </div>
    @endforelse
</div>
@endsection
