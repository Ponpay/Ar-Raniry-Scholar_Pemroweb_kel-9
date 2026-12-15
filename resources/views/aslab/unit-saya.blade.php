@extends('layouts.app')
@section('title', 'Unit Saya - SIPRAK')
@section('content')
<h1 class="text-2xl font-bold mb-2">Unit Saya</h1>
<p class="text-slate-500">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>
<div class="mt-6 bg-white rounded-xl border border-slate-200 p-6">
    <p class="text-slate-600">@php
    $units = auth()->user()->unitsDiampu()->withCount('praktikans')->get();
@endphp
@if ($units->isEmpty())
    <x-empty judul="Belum ada unit yang kamu ampu" keterangan="Koordinator/dosen yang menugaskan unit." />
@else
    <div class="grid sm:grid-cols-2 gap-3">
        @foreach ($units as $u)
            <div class="bg-white rounded-kartu border border-line px-5 py-4">
                <div class="text-[15px] font-bold">{{ $u->nama }}</div>
                <div class="text-[12px] text-ink-mute mt-0.5">{{ $u->hari }} · {{ $u->jam_mulai }}–{{ $u->jam_selesai }} · {{ $u->ruang }}</div>
                <div class="mt-2 text-[13px] angka">{{ $u->praktikans_count }} praktikan · peran {{ $u->pivot->peran }}</div>
            </div>
        @endforeach
    </div>
@endif</p>
</div>
@endsection
