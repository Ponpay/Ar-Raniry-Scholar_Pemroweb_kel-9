@extends('layouts.app')

@section('title', 'Dashboard Admin - Ar-Raniry Scholar')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-[26px] font-extrabold tracking-tight">Dashboard</h1>
        <p class="text-[14px] text-ink-mute mt-0.5">Ringkasan beasiswa & mahasiswa terdaftar.</p>
    </div>
    <a href="{{ route('beasiswa.create') }}" class="btn btn-brand">+ Beasiswa Baru</a>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
    <x-stat label="Beasiswa Terbit" :nilai="$stats['terbit']" satuan="program" ikon="award" keterangan="Terlihat mahasiswa" />
    <x-stat label="Draf" :nilai="$stats['draft']" satuan="program" ikon="doc" keterangan="Belum diterbitkan" />
    <x-stat label="Mahasiswa" :nilai="$stats['mahasiswa']" satuan="akun" ikon="user" keterangan="Terdaftar" />
    <x-stat label="Tenggat Mendekat" :nilai="$stats['terdekat']" satuan="program" ikon="clock" keterangan="Masih berjalan" />
</div>

<x-card judul="Beasiswa Terdekat" class="mt-6">
    <x-table>
        @php
            $mapBadge = ['terbit' => 'terbit', 'draft' => 'draf'];
        @endphp
        @foreach ($beasiswas as $b)
            <tr>
                <td class="py-3 pr-4">
                    <a href="{{ route('admin.beasiswa.show', $b) }}" class="font-semibold hover:text-aksen">{{ $b->nama }}</a>
                    <div class="text-[12.5px] text-ink-mute">{{ $b->penyelenggara }}</div>
                </td>
                <td class="py-3 pr-4"><x-badge :status="$mapBadge[$b->status]" /></td>
                <td class="py-3 pr-4 text-ink-soft angka">{{ $b->tenggat->translatedFormat('d M Y') }}</td>
                <td class="py-3 angka text-ink-soft">{{ $b->kuota ? $b->kuota . ' kuota' : '—' }}</td>
            </tr>
        @endforeach
    </x-table>
</x-card>
@endsection
