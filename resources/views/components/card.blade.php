<div {{ $attributes->merge(['class' => 'bg-white rounded-kartu border border-line']) }}>
    @isset($judul)
        <div class="px-5 pt-4 pb-2 flex items-center justify-between">
            <h2 class="text-[15px] font-bold">{{ $judul }}</h2>
            @isset($aksi)<div class="text-sm">{{ $aksi }}</div>@endisset
        </div>
    @endisset
    <div class="px-5 py-4 {{ isset($judul) ? 'pt-1' : '' }}">{{ $slot }}</div>
</div>
