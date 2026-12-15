@extends('layouts.app')
@section('title', 'Beranda Praktikan - SIPRAK')
@section('content')
<h1 class="text-2xl font-bold mb-2">Beranda Praktikan</h1>
<p class="text-slate-500">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>
<div class="mt-6 bg-white rounded-xl border border-slate-200 p-6">
    <p class="text-slate-600">@php
    $praktikan = auth()->user()->praktikan;
@endphp
@if (! $praktikan || ! $praktikan->unit)
    <x-empty judul="Belum tergabung di unit" keterangan="Hubungi aslab/dosen agar ditempatkan di unit praktikum." />
@else
    <div class="bg-white rounded-kartu border border-line px-5 py-4">
        <div class="text-[15px] font-bold">Unit {{ $praktikan->unit->nama }}</div>
        <div class="text-[12px] text-ink-mute mt-0.5">{{ $praktikan->unit->hari }} · {{ $praktikan->unit->jam_mulai }}–{{ $praktikan->unit->jam_selesai }} · NIM {{ $praktikan->nim }}</div>
    </div>
@endif</p>
</div>
@endsection
