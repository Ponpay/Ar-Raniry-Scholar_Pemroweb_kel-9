<div class="rounded-kartu border border-dashed border-slate-300 bg-white/60 px-6 py-12 text-center">
    <div class="mx-auto w-11 h-11 rounded-full bg-aksen-lembut text-aksen flex items-center justify-center text-[18px] font-bold" aria-hidden="true">◌</div>
    <div class="mt-3 text-[15px] font-semibold text-ink-soft">{{ $judul }}</div>
    @isset($keterangan)<div class="mt-1 text-[14px] text-ink-mute">{{ $keterangan }}</div>@endisset
    @isset($aksi)<div class="mt-4">{{ $aksi }}</div>@endisset
</div>
