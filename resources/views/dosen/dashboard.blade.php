@extends('layouts.app')
@section('title', 'Dashboard Dosen - SIPRAK')
@section('content')
<h1 class="text-2xl font-bold mb-2">Dashboard Dosen</h1>
<p class="text-slate-500">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>
<div class="mt-6 bg-white rounded-xl border border-slate-200 p-6">
    <p class="text-slate-600">Di sini nanti: kartu per unit (kehadiran %, rata-rata kuis, laporan x/y, progres modul).</p>
</div>
@endsection
