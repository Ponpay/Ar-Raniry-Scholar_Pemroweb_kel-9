<div class="overflow-x-auto -mx-5 px-5 md:mx-0 md:px-0">
    <table class="w-full text-[14px]">
        <thead>
            <tr class="text-left text-[12px] font-bold uppercase tracking-wide text-ink-mute border-b border-line">
                {{ $head ?? '' }}
            </tr>
        </thead>
        <tbody class="divide-y divide-line-soft">
            {{ $slot }}
        </tbody>
    </table>
</div>
