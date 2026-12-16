@php
    $b = $item->beasiswa;
    $sisaHari = (int) $b->tenggat->diffInDays(now(), false) * -1; // positif = masih ada waktu
    $warnaLabel = match ($item->label[1] ?? '') {
        'emerald' => 'bg-hadir-bg text-hadir ring-1 ring-inset ring-emerald-600/20',
        'amber'   => 'bg-lambat-bg text-lambat ring-1 ring-inset ring-yellow-600/20',
        'slate'   => 'bg-slate-100 text-ink-mute ring-1 ring-inset ring-slate-500/10',
        default   => null,
    };
@endphp
<article class="bg-white rounded-kartu border border-line shadow-kartu hover:shadow-angkat hover:-translate-y-0.5 transition-all p-4 flex flex-col aksen-atas">
    <div class="flex flex-wrap gap-1.5">
        <span class="rounded-full px-2.5 py-0.5 text-[11.5px] font-bold {{ $b->jenis === 'internal' ? 'bg-aksen-lembut text-aksen' : 'bg-izin-bg text-izin' }}">{{ ucfirst($b->jenis) }}</span>
        @if ($b->terbukaSemuaProdi())
            <span class="rounded-full bg-canvas px-2.5 py-0.5 text-[11.5px] font-semibold text-ink-soft">Semua prodi</span>
        @else
            <span class="rounded-full bg-canvas px-2.5 py-0.5 text-[11.5px] font-semibold text-ink-soft">{{ count($b->daftarProdi()) }} prodi</span>
        @endif
        @if ($item->skor !== null)
            <span class="rounded-full px-2.5 py-0.5 text-[11.5px] font-bold {{ $warnaLabel }}">{{ $item->label[0] }} · {{ $item->skor }}</span>
        @endif
    </div>

    <h3 class="mt-2.5 text-[15px] font-bold leading-snug line-clamp-2">
        <a href="{{ route('mahasiswa.beasiswa.show', $b) }}" class="hover:text-aksen">{{ $b->nama }}</a>
    </h3>
    <p class="text-[12.5px] text-ink-mute mt-1">{{ $b->penyelenggara }}</p>

    @if ($item->skor !== null && $item->skor < 60)
        <p class="mt-2 text-[12px] text-ink-mute line-clamp-1">
            {{ collect($item->alasan)->firstWhere('ok', false)['teks'] ?? '' }}
        </p>
    @endif

    <div class="mt-3 pt-3 border-t border-line-soft text-[12px] space-y-1 text-ink-soft mt-auto">
        <div class="flex justify-between"><span class="text-ink-mute">Dibuka</span><span class="angka font-semibold">{{ $b->created_at->translatedFormat('d M Y') }}</span></div>
        <div class="flex justify-between items-center">
            <span class="text-ink-mute">Deadline</span>
            <span class="angka font-bold {{ $sisaHari <= 7 ? 'text-alpa' : '' }}">{{ $b->tenggat->translatedFormat('d M Y') }}</span>
        </div>
        @if ($sisaHari >= 0 && $sisaHari <= 14)
            <div class="flex justify-end">
                <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ $sisaHari <= 7 ? 'bg-alpa-bg text-alpa' : 'bg-lambat-bg text-lambat' }}">
                    {{ $sisaHari === 0 ? 'Hari terakhir!' : $sisaHari . ' hari lagi' }}
                </span>
            </div>
        @endif
    </div>
</article>
