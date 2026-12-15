<div class="rounded-kartu border border-dashed border-slate-300 px-6 py-10 text-center">
    <div class="text-[14px] font-semibold text-ink-soft">{{ $judul }}</div>
    @isset($keterangan)<div class="mt-1 text-[13px] text-ink-mute">{{ $keterangan }}</div>@endisset
    @isset($aksi)<div class="mt-4">{{ $aksi }}</div>@endisset
</div>
