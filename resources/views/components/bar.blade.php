@php $pct = $total > 0 ? (int) round($nilai * 100 / $total) : 0; @endphp
<div>
    <div class="flex items-baseline justify-between text-[12px] text-ink-mute">
        <span>{{ $label }}</span>
        <span class="angka font-semibold text-ink-soft">{{ $nilai }}/{{ $total }}</span>
    </div>
    <div class="mt-1.5 h-1.5 rounded-full bg-slate-100 overflow-hidden">
        <div class="h-full rounded-full {{ $warna ?? 'bg-aksen' }}" style="width: {{ min(100, $pct) }}%"></div>
    </div>
</div>
