@php
    $map = [
        'hadir'      => ['✓', 'bg-emerald-50 text-emerald-700 border-emerald-200/70'],
        'disetujui'  => ['✓', 'bg-emerald-50 text-emerald-700 border-emerald-200/70'],
        'terbit'     => ['✓', 'bg-emerald-50 text-emerald-700 border-emerald-200/70'],
        'izin'       => ['◌', 'bg-amber-50 text-amber-700 border-amber-200/70'],
        'menunggu'   => ['◌', 'bg-amber-50 text-amber-700 border-amber-200/70'],
        'alpa'       => ['✕', 'bg-red-50 text-red-700 border-red-200/70'],
        'ditolak'    => ['✕', 'bg-red-50 text-red-700 border-red-200/70'],
        'terlambat'  => ['!', 'bg-yellow-50 text-yellow-800 border-yellow-300/70'],
        'draf'       => ['·', 'bg-slate-100 text-slate-600 border-slate-200'],
        'dikumpulkan'=> ['↑', 'bg-indigo-50 text-indigo-700 border-indigo-200/70'],
        'dinilai'    => ['✓', 'bg-emerald-50 text-emerald-700 border-emerald-200/70'],
    ];
    [$ikon, $warna] = $map[$status ?? 'draf'] ?? ['·', 'bg-slate-100 text-slate-600 border-slate-200'];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full border {{ $warna }} px-2.5 py-0.5 text-[11px] font-semibold leading-5">
    <span aria-hidden="true">{{ $ikon }}</span>{{ ucfirst($status ?? '-') }}
</span>
