@extends('layouts.auth')
@section('title', 'Daftar - SIPRAK')
@section('content')
<div class="bg-white rounded-kartu border border-line p-7">
    <h1 class="text-2xl font-bold mb-1">Daftar</h1>
    <p class="text-slate-500 text-sm mb-6">Khusus mahasiswa - wajib email @student.ar-raniry.ac.id</p>

    @error('name')  <div class="mb-2 rounded bg-red-100 text-red-800 px-3 py-2 text-sm">{{ $message }}</div> @enderror
    @error('email') <div class="mb-2 rounded bg-red-100 text-red-800 px-3 py-2 text-sm">{{ $message }}</div> @enderror

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email mahasiswa</label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="username" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password (min. 8 karakter)</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium mb-1">Ulangi password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-2.5 font-medium hover:bg-indigo-700">
            Daftar
        </button>
    </form>
</div>
@endsection
