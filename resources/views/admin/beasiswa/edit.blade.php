@extends('layouts.app')

@section('title', 'Edit Beasiswa - Ar-Raniry Scholar')

@section('content')
<h1 class="text-[26px] font-extrabold tracking-tight mb-6">Edit: {{ $beasiswa->nama }}</h1>

<x-card>
    <form method="POST" action="{{ route('beasiswa.update', $beasiswa) }}">
        @csrf
        @method('PUT')
        @include('admin.beasiswa._form', ['beasiswa' => $beasiswa])
        <div class="mt-6 flex gap-2">
            <button class="btn btn-brand">Simpan Perubahan</button>
            <a href="{{ route('beasiswa.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</x-card>
@endsection
