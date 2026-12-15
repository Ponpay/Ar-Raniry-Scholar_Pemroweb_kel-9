@extends('layouts.app')
@section('title', 'Masuk - SIPRAK')
@section('content')
<div class="max-w-md mx-auto mt-10 bg-white rounded-xl border border-slate-200 p-8">
    <h1 class="text-2xl font-bold mb-1">Masuk</h1>
    <p class="text-slate-500 text-sm mb-6">Gunakan akun SIPRAK-mu (dosen, aslab, atau praktikan).</p>

    @error('email')
        <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-3 text-sm">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-2.5 font-medium hover:bg-indigo-700">
            Masuk
        </button>
    </form>
    <p class="text-sm text-slate-500 mt-4">
        Mahasiswa baru? <a href="{{ route('register') }}" class="text-indigo-600 font-medium">Daftar</a>
    </p>
</div>
@endsection
