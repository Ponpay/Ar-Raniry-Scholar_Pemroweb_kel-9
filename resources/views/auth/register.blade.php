@extends('layouts.auth')
@section('title', 'Daftar - Ar-Raniry Scholar')
@section('content')
<div class="rounded-2xl border border-line shadow-[0_12px_32px_rgb(15_23_42/0.08)] overflow-hidden">
    <div class="h-1.5" style="background: var(--gradient-brand)"></div>
    <div class="p-8 bg-surface">
    <h1 class="text-[26px] font-extrabold mb-1">Daftar ke Scholar</h1>
    <p class="text-slate-500 text-sm mb-6">Khusus mahasiswa - wajib email @student.ar-raniry.ac.id</p>

    @error('name')  <div class="mb-2 rounded bg-red-100 text-red-800 px-3 py-2 text-sm">{{ $message }}</div> @enderror
    @error('email') <div class="mb-2 rounded bg-red-100 text-red-800 px-3 py-2 text-sm">{{ $message }}</div> @enderror

    <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="block text-sm font-medium mb-1">Nama lengkap</label>
            <input id="name" name="name" value="{{ old('name') }}" required placeholder="240705136@student.ar-raniry.ac.id"
                   class="w-full rounded-kontrol border border-slate-300 px-3 py-2">
        </div>
        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email mahasiswa</label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="username" value="{{ old('email') }}" required placeholder="240705136@student.ar-raniry.ac.id"
                   class="w-full rounded-kontrol border border-slate-300 px-3 py-2">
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
        <button class="w-full text-white rounded-kontrol py-2.5 font-bold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:brightness-110 active:scale-[0.98] transition-all duration-150" style="background: var(--gradient-brand)">
            Daftar
        </button>
    </form>
</div>
@endsection
