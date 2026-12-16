@extends('layouts.app')

@section('title', $beasiswa->nama . ' - Ar-Raniry Scholar')

@section('content')
<a href="{{ auth()->user()->isAdmin() ? route('beasiswa.index') : route('mahasiswa.beranda') }}"
   class="text-[13.5px] font-semibold text-ink-mute hover:text-aksen">← Kembali</a>

<div class="mt-3 grid grid-cols-1 lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-kartu border border-line shadow-kartu p-6">
            <div class="flex items-start justify-between gap-3">
                <h1 class="text-[24px] font-extrabold tracking-tight leading-snug">{{ $beasiswa->nama }}</h1>
                <span class="shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 text-[12px] font-bold {{ $beasiswa->jenis === 'internal' ? 'bg-aksen-lembut text-aksen' : 'bg-izin-bg text-izin' }}">{{ ucfirst($beasiswa->jenis) }}</span>
            </div>
            <p class="mt-1 text-[14px] text-ink-mute">{{ $beasiswa->penyelenggara }}</p>

            <p class="mt-4 text-[15px] text-ink-soft leading-relaxed">{{ $beasiswa->deskripsi }}</p>

            <div class="mt-5 grid grid-cols-2 gap-3 text-[14px]">
                <div class="rounded-kartu bg-canvas px-4 py-3">
                    <div class="text-[12px] font-bold uppercase tracking-wide text-ink-mute">Tenggat</div>
                    <div class="mt-0.5 font-bold angka">{{ $beasiswa->tenggat->translatedFormat('d F Y') }}</div>
                </div>
                <div class="rounded-kartu bg-canvas px-4 py-3">
                    <div class="text-[12px] font-bold uppercase tracking-wide text-ink-mute">Kuota</div>
                    <div class="mt-0.5 font-bold angka">{{ $beasiswa->kuota ?? 'Tidak dibatasi' }}</div>
                </div>
                <div class="rounded-kartu bg-canvas px-4 py-3">
                    <div class="text-[12px] font-bold uppercase tracking-wide text-ink-mute">Semester</div>
                    <div class="mt-0.5 font-bold">
                        {{ ($beasiswa->semester_min === null && $beasiswa->semester_max === null)
                            ? 'Semua semester'
                            : ($beasiswa->semester_min ?? 1) . ' – ' . ($beasiswa->semester_max ?? 14) }}
                    </div>
                </div>
                <div class="rounded-kartu bg-canvas px-4 py-3">
                    <div class="text-[12px] font-bold uppercase tracking-wide text-ink-mute">IPK Minimal</div>
                    <div class="mt-0.5 font-bold angka">{{ $beasiswa->ipk_min ?? 'Tanpa syarat' }}</div>
                </div>
            </div>

            <div class="mt-4 text-[14px]">
                <span class="font-bold">Prodi relevan:</span>
                {{ $beasiswa->terbukaSemuaProdi() ? 'Semua prodi' : implode(', ', $beasiswa->daftarProdi()) }}
            </div>

            @if ($beasiswa->sumber_url)
                <a href="{{ $beasiswa->sumber_url }}" target="_blank" rel="noopener"
                   class="mt-5 inline-flex btn btn-brand">Buka Halaman Resmi →</a>
            @endif
        </div>
    </div>

    {{-- Panel kecocokan --}}
    <div>
        <div class="bg-white rounded-kartu border border-line shadow-kartu p-5 aksen-atas">
            <h2 class="text-[16px] font-bold">Kecocokanmu</h2>

            @if (! $profil)
                <p class="mt-2 text-[13.5px] text-ink-soft">Lengkapi profilmu untuk melihat skor kecocokan dan alasan per syarat.</p>
                <a href="{{ route('mahasiswa.profil') }}" class="btn btn-brand mt-3 inline-flex">Isi Profil</a>
            @elseif ($skor === null)
                <p class="mt-2 text-[13.5px] text-ink-soft">—</p>
            @else
                <div class="mt-3 flex items-baseline gap-2">
                    <span class="text-[42px] leading-none font-extrabold angka">{{ $skor }}</span>
                    <span class="text-[14px] font-semibold text-ink-mute">/ 100</span>
                </div>
                @if ($label)
                    <span class="mt-2 inline-flex items-center rounded-full px-2.5 py-0.5 text-[12px] font-bold {{ match($label[1]) { 'emerald' => 'bg-hadir-bg text-hadir', 'amber' => 'bg-lambat-bg text-lambat', default => 'bg-slate-100 text-ink-mute' } }}">{{ $label[0] }}</span>
                @endif

                <div class="mt-3 h-2 rounded-full bg-slate-100 overflow-hidden">
                    <div class="h-full rounded-full" style="width: {{ $skor }}%; background: var(--gradient-brand);"></div>
                </div>

                <ul class="mt-4 space-y-2 text-[13.5px]">
                    @foreach ($alasan as $a)
                        <li class="flex items-start gap-2">
                            <span class="mt-0.5 w-4 h-4 shrink-0 rounded-full flex items-center justify-center text-[9px] font-bold {{ $a['ok'] ? 'bg-hadir-bg text-hadir' : 'bg-alpa-bg text-alpa' }}">{{ $a['ok'] ? '✓' : '✕' }}</span>
                            <span class="{{ $a['ok'] ? 'text-ink-soft' : 'text-alpa' }}">{{ $a['teks'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>
@endsection
