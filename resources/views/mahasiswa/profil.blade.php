@extends('layouts.app')

@section('title', 'Profil - Ar-Raniry Scholar')

@section('content')
<h1 class="text-[26px] font-extrabold tracking-tight mb-1">Profil Akademik</h1>
<p class="text-[14px] text-ink-mute mb-6">Data ini dipakai untuk menghitung skor kecocokan beasiswa.</p>

<x-card>
    <form method="POST" action="{{ route('mahasiswa.profil.update') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @csrf
        @method('PUT')
        @php $profil = auth()->user()->profile; @endphp
        <x-input name="nama_lengkap" label="Nama Lengkap" required :value="$profil?->nama_lengkap ?? auth()->user()->name" />
        <x-input name="nim" label="NIM" required :value="$profil?->nim" />

        <div>
            <label for="prodi" class="block text-[14px] font-semibold text-ink-soft mb-1.5">Program Studi</label>
            <select id="prodi" name="prodi" required
                    class="w-full rounded-kontrol border border-slate-300 bg-white px-3.5 py-2.5 text-[15px] shadow-sm focus:ring-2 focus:ring-indigo-500/40 focus:border-indigo-500 focus:outline-none">
                <option value="" disabled @selected(! $profil)>Pilih prodi...</option>
                @foreach (\App\Models\Beasiswa::PRODI_LIST as $p)
                    <option value="{{ $p }}" @selected(old('prodi', $profil?->prodi) === $p)>{{ $p }}</option>
                @endforeach
            </select>
            @error('prodi') <p class="mt-1.5 text-[13px] text-red-600">{{ $message }}</p> @enderror
        </div>

        <x-input name="semester" label="Semester" type="number" min="1" max="14" required :value="$profil?->semester" />
        <x-input name="ipk" label="IPK (0 - 4)" type="number" step="0.01" min="0" max="4" required :value="$profil?->ipk" />
        <x-input name="ips" label="IPS Semester Terakhir (0 - 4)" type="number" step="0.01" min="0" max="4" required :value="$profil?->ips" />

        <div class="md:col-span-2 mt-2">
            <button class="btn btn-brand">Simpan Profil</button>
        </div>
    </form>
</x-card>
@endsection
