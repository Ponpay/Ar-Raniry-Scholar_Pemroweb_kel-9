@extends('layouts.auth')
@section('title', 'Masuk - Ar-Raniry Scholar')
@section('content')
<div class="rounded-2xl border border-line shadow-[0_12px_32px_rgb(15_23_42/0.08)] overflow-hidden">
    <div class="h-1.5" style="background: var(--gradient-brand)"></div>
    <div class="p-8 bg-surface">
    <h1 class="text-[26px] font-extrabold mb-1">Masuk ke Scholar</h1>
    <p class="text-slate-500 text-sm mb-6">Informasi beasiswa UIN Ar-Raniry — gunakan akunmu (admin atau mahasiswa).</p>

    @error('email')
        <div class="mb-4 rounded-lg bg-red-100 text-red-800 px-4 py-3 text-sm">{{ $message }}</div>
    @enderror

    <form method="POST" action="{{ route('login.post') }}" class="space-y-4 pt-1">
        @csrf
        <div>
            <label for="email" class="block text-sm font-medium mb-1">Email</label>
            <input id="email" name="email" type="email" inputmode="email" autocomplete="username" value="{{ old('email') }}" placeholder="nama@student.ar-raniry.ac.id" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-indigo-500 focus:outline-none">
        </div>
        <div>
            <label for="password" class="block text-sm font-medium mb-1">Password</label>
            <div class="relative">
                <input id="password" name="password" type="password" required autocomplete="current-password"
                       class="w-full rounded-kontrol border border-slate-300 px-3 py-2 pr-11 focus:ring-2 focus:ring-indigo-500/40 focus:outline-none">
                <button type="button" id="tampil-pw" aria-label="Tampilkan password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-kontrol flex items-center justify-center text-ink-mute hover:text-ink hover:bg-slate-100">
                    <svg id="mata" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>
        </div>
        <label class="flex items-center gap-2 text-[13px] text-ink-soft select-none">
            <input type="checkbox" name="ingat" class="rounded border-slate-300 text-aksen focus:ring-indigo-500/40">
            Ingat saya di perangkat ini
        </label>
        <button class="w-full text-white rounded-kontrol py-2.5 font-bold shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 hover:brightness-110 active:scale-[0.98] transition-all duration-150" style="background: var(--gradient-brand)">
            Masuk
        </button>
    </form>
    <script>
        var pw = document.getElementById('password');
        var tombol = document.getElementById('tampil-pw');
        var mata = document.getElementById('mata');
        tombol.addEventListener('click', function () {
            var terlihat = pw.type === 'text';
            pw.type = terlihat ? 'password' : 'text';
            tombol.setAttribute('aria-label', terlihat ? 'Tampilkan password' : 'Sembunyikan password');
            mata.innerHTML = terlihat
                ? '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>'
                : '<path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" x2="22" y1="2" y2="22"/>';
        });
    </script>
    <p class="text-[13px] text-ink-mute mt-5 text-center">
        Mahasiswa baru? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold">Daftar</a>
    </p>
</div>
</div>
@endsection
