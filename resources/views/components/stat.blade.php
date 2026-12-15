<div class="bg-white rounded-kartu border border-line px-4 py-3.5 {{ $aksen ?? '' }}">
    <div class="text-[12px] font-medium text-ink-mute">{{ $label }}</div>
    <div class="mt-1 flex items-baseline gap-1">
        <span class="text-[26px] leading-8 font-bold text-ink angka">{{ $nilai }}</span>
        @isset($satuan)<span class="text-[13px] font-semibold text-ink-mute">{{ $satuan }}</span>@endisset
    </div>
    @isset($keterangan)
        <div class="mt-1 text-[12px] text-ink-mute">{{ $keterangan }}</div>
    @else
        <div class="mt-1 text-[12px] text-transparent">·</div>
    @endisset
</div>
