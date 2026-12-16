@extends('layouts.app')

@section('title', 'Tambah Beasiswa - Ar-Raniry Scholar')

@section('content')
<h1 class="text-[26px] font-extrabold tracking-tight mb-6">Tambah Beasiswa</h1>

<x-card>
    <form method="POST" action="{{ route('beasiswa.store') }}">
        @csrf
        @include('admin.beasiswa._form')
        <div class="mt-6 flex gap-2">
            <button class="btn btn-brand">Simpan</button>
            <a href="{{ route('beasiswa.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</x-card>
@endsection
