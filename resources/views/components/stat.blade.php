<div class="bg-surface rounded-kartu border border-line px-4 py-3.5 shadow-kartu transition-shadow hover:shadow-angkat {{ $aksen ?? '' }}">
    <div class="flex items-start justify-between">
        <div class="text-[13px] font-medium text-ink-mute">{{ $label }}</div>
        @isset($ikon)<div class="w-8 h-8 rounded-kontrol bg-aksen-lembut text-aksen flex items-center justify-center" aria-hidden="true"><x-icon :name="$ikon" class="w-[18px] h-[18px]" /></div>@endisset
    </div>
    <div class="mt-1 flex items-baseline gap-1">
        <span class="text-[28px] leading-9 font-extrabold text-ink angka">{{ $nilai }}</span>
        @isset($satuan)<span class="text-[14px] font-semibold text-ink-mute">{{ $satuan }}</span>@endisset
    </div>
    <div class="mt-1 text-[13px] {{ isset($keteranganWarna) ? $keteranganWarna : 'text-ink-mute' }}">{{ $keterangan ?? ' ' }}</div>
</div>
