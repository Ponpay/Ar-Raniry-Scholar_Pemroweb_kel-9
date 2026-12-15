@extends('layouts.app')
@section('title', 'Unit Saya - SIPRAK')
@section('content')
<h1 class="text-2xl font-bold mb-2">Unit Saya</h1>
<p class="text-slate-500">Halo, {{ auth()->user()->name }} ({{ auth()->user()->role }}).</p>
<div class="mt-6 bg-white rounded-xl border border-slate-200 p-6">
    <p class="text-slate-600">Di sini nanti: kartu tiap unit yang kamu ampu + tombol input kehadiran/nilai.</p>
</div>
@endsection
