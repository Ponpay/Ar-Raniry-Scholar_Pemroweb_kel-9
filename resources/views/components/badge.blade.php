@php
    $ikonSvg = [
        'hadir' => 'check', 'disetujui' => 'check', 'terbit' => 'check', 'dinilai' => 'check',
        'izin' => 'clock', 'menunggu' => 'clock', 'terlambat' => 'clock',
        'alpa' => 'close', 'ditolak' => 'close',
        'dikumpulkan' => 'arrow',
    ];
    $ikon = $ikonSvg[$status ?? ''] ?? 'doc';
    $map = [
        'hadir'       => ['bg-hadir-bg text-hadir ring-1 ring-inset ring-emerald-600/20'],
        'disetujui'   => ['bg-hadir-bg text-hadir ring-1 ring-inset ring-emerald-600/20'],
        'terbit'      => ['bg-hadir-bg text-hadir ring-1 ring-inset ring-emerald-600/20'],
        'izin'        => ['bg-izin-bg text-izin ring-1 ring-inset ring-amber-600/20'],
        'menunggu'    => ['bg-izin-bg text-izin ring-1 ring-inset ring-amber-600/20'],
        'alpa'        => ['bg-alpa-bg text-alpa ring-1 ring-inset ring-red-600/20'],
        'ditolak'     => ['bg-alpa-bg text-alpa ring-1 ring-inset ring-red-600/20'],
        'terlambat'   => ['bg-lambat-bg text-lambat ring-1 ring-inset ring-yellow-600/20'],
        'draf'        => ['bg-slate-100 text-ink-mute ring-1 ring-inset ring-slate-500/10'],
        'dikumpulkan' => ['bg-aksen-lembut text-aksen ring-1 ring-inset ring-indigo-600/15'],
        'dinilai'     => ['bg-hadir-bg text-hadir ring-1 ring-inset ring-emerald-600/20'],
    ];
    $kelas = $map[$status ?? 'draf'] ?? ['bg-slate-100 text-ink-mute ring-1 ring-inset ring-slate-500/10'];
    $kelas = is_array($kelas) ? $kelas[0] : $kelas;
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full {{ $kelas }} px-2.5 py-0.5 text-[12px] font-bold">
    <x-icon :name="$ikon" class="w-3.5 h-3.5" />
    {{ ucfirst($status ?? '-') }}
</span>
