@extends('layouts.app')

@section('title', 'Beranda - Ar-Raniry Scholar')

@section('content')
<div class="mb-5">
    <h1 class="text-[24px] font-extrabold tracking-tight">Halo, {{ explode(' ', auth()->user()->name)[0] }} 👋</h1>
    <p class="text-[14px] text-ink-mute mt-0.5">Mau cari beasiswa apa hari ini?</p>
</div>

{{-- Shortcut --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-7">
    @foreach ([
        ['target', 'Rekomendasi', 'Skor kecocokanmu', '#rekomendasi'],
        ['grid', 'Semua beasiswa', 'Katalog penuh', '#semua'],
        ['user', 'Profil akademik', $profil ? $profil->prodi : 'Belum lengkap', route('mahasiswa.profil')],
        ['clock', 'Tenggat terdekat', $items->count() ? $items->first()->beasiswa->tenggat->translatedFormat('d M Y') : '—', '#semua'],
    ] as [$ikon, $judul, $ket, $url])
        <a href="{{ $url }}" class="group bg-white rounded-kartu border border-line shadow-kartu hover:shadow-angkat px-4 py-3.5 transition-all">
            <div class="w-10 h-10 rounded-xl bg-aksen-lembut text-aksen flex items-center justify-center group-hover:scale-110 transition-transform">
                <x-icon :name="$ikon" class="w-5 h-5" />
            </div>
            <div class="mt-2.5 text-[13.5px] font-bold leading-tight">{{ $judul }}</div>
            <div class="text-[12px] text-ink-mute mt-0.5 truncate">{{ $ket }}</div>
        </a>
    @endforeach
</div>

{{-- Banner ajakan isi profil --}}
@if (! $profil)
    <div class="mb-6 rounded-kartu px-4 py-3.5 text-[14px] font-medium border border-amber-200 bg-amber-50 text-amber-800 flex items-center justify-between gap-3">
        <span>Lengkapi profil akademikmu (prodi, semester, IPK) untuk melihat skor kecocokan & rekomendasi.</span>
        <a href="{{ route('mahasiswa.profil') }}" class="shrink-0 font-bold underline">Isi Profil</a>
    </div>
@endif

{{-- ===== Rekomendasi untukmu ===== --}}
@if ($profil)
    <section id="rekomendasi" class="mb-8">
        <div class="mb-4">
            <h2 class="text-[19px] font-extrabold tracking-tight">Rekomendasi untukmu</h2>
            <p class="text-[13px] text-ink-mute mt-0.5">Skor ≥ 60 — diurutkan dari yang paling cocok.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($items->filter(fn ($i) => ($i->skor ?? 0) >= 60)->take(6) as $item)
                @include('mahasiswa._kartu', ['item' => $item])
            @empty
                <div class="md:col-span-2 lg:col-span-3"><x-empty judul="Belum ada yang cocok" keterangan="Coba lihat semua beasiswa di bawah." /></div>
            @endforelse
        </div>
    </section>
@endif

{{-- ===== Semua beasiswa + filter ===== --}}
<section id="semua">
    <div class="mb-4">
        <h2 class="text-[19px] font-extrabold tracking-tight">Semua beasiswa</h2>
        <p class="text-[13px] text-ink-mute mt-0.5">{{ $items->count() }} program terbit.</p>
    </div>

    <x-card class="mb-5">
        <form method="GET" action="{{ route('mahasiswa.beranda') }}" class="grid grid-cols-2 md:grid-cols-6 gap-3 items-end">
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
            <div>
                <label for="jenis" class="block text-[13px] font-semibold text-ink-soft mb-1">Jenis</label>
                <select id="jenis" name="jenis" class="w-full rounded-kontrol border border-slate-300 bg-white px-3 py-2.5 text-[14px] focus:ring-2 focus:ring-indigo-500/40 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="internal" @selected(($filter['jenis'] ?? '') === 'internal')>Internal</option>
                    <option value="eksternal" @selected(($filter['jenis'] ?? '') === 'eksternal')>Eksternal</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button class="btn btn-brand flex-1">Cari</button>
                <a href="{{ route('mahasiswa.beranda') }}" class="btn btn-ghost">Reset</a>
            </div>
        </form>
    </x-card>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($items as $item)
            @include('mahasiswa._kartu', ['item' => $item])
        @empty
            <div class="md:col-span-2 lg:col-span-3"><x-empty judul="Tidak ada beasiswa yang cocok" keterangan="Coba longgarkan filter atau reset pencarian." /></div>
        @endforelse
    </div>
</section>
@endsection
