@extends('layouts.app')
@section('title', 'Beranda Praktikan - SIPRAK')
@section('content')
<h1 class="text-2xl font-bold mb-2">Beranda Praktikan</h1>
<p class="text-slate-500">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>
<div class="mt-6 bg-white rounded-xl border border-slate-200 p-6">
    <p class="text-slate-600">Di sini nanti: jadwal unit, materi, nilai & kehadiran milikmu, tugas + tombol kumpul.</p>
</div>
@endsection
