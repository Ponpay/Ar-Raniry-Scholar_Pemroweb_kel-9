@extends('layouts.auth')
@section('title', 'Masuk - SIPRAK')
@section('content')
<div class="bg-white rounded-kartu border border-line p-7">
    <h1 class="text-2xl font-bold mb-1">Masuk</h1>
    <p class="text-slate-500 text-sm mb-6">Gunakan akun SIPRAK-mu (dosen, aslab, atau praktikan).</p>

    @error('email')
        <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-3 text-sm">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4 pt-1">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="username" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-2.5 font-medium hover:bg-indigo-700">
            Masuk
        </button>
    </form>
    <p class="text-[13px] text-ink-mute mt-5 text-center">
        Mahasiswa baru? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold">Daftar</a>
    </p>
</div>
@endsection
