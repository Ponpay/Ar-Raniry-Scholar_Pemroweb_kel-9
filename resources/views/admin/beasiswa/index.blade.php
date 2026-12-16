@extends('layouts.app')

@section('title', 'Kelola Beasiswa - Ar-Raniry Scholar')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-[26px] font-extrabold tracking-tight">Kelola Beasiswa</h1>
        <p class="text-[14px] text-ink-mute mt-0.5">Tambah, ubah, terbitkan, dan hapus informasi beasiswa.</p>
    </div>
    <a href="{{ route('beasiswa.create') }}" class="btn btn-brand">+ Beasiswa Baru</a>
</div>

<x-card>
    <x-table>
        @php
            $mapBadge = ['terbit' => 'terbit', 'draft' => 'draf'];
            $mapJenis = ['internal' => 'izin', 'eksternal' => 'dikumpulkan'];
        @endphp
        @foreach ($beasiswas as $b)
            <tr>
                <td class="py-3 pr-4">
                    <a href="{{ route('admin.beasiswa.show', $b) }}" class="font-semibold hover:text-aksen">{{ $b->nama }}</a>
                    <div class="text-[12.5px] text-ink-mute">{{ $b->penyelenggara }} · {{ $b->kuota ? $b->kuota . ' kuota' : 'kuota bebas' }}</div>
                </td>
                <td class="py-3 pr-4"><x-badge :status="$mapJenis[$b->jenis]" /></td>
                <td class="py-3 pr-4"><x-badge :status="$mapBadge[$b->status]" /></td>
                <td class="py-3 pr-4 text-ink-soft angka">{{ $b->tenggat->translatedFormat('d M Y') }}</td>
                <td class="py-3">
                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('beasiswa.toggle', $b) }}">
                            @csrf
                            <button class="text-[13px] font-semibold px-3 py-1.5 rounded-full {{ $b->status === 'terbit' ? 'bg-slate-100 text-ink-soft hover:bg-slate-200' : 'bg-aksen-lembut text-aksen hover:bg-indigo-100' }}">
                                {{ $b->status === 'terbit' ? 'Jadikan Draf' : 'Terbitkan' }}
                            </button>
                        </form>
                        <a href="{{ route('beasiswa.edit', $b) }}" class="text-[13px] font-semibold text-aksen hover:underline">Edit</a>
                        <x-confirm :pesan="'Hapus beasiswa ' . $b->nama . '?'" method="DELETE" :action="route('beasiswa.destroy', $b)">
                            <button class="text-[13px] font-semibold text-alpa hover:underline">Hapus</button>
                        </x-confirm>
                    </div>
                </td>
            </tr>
        @endforeach
    </x-table>
    @if ($beasiswas->isEmpty())
        <x-empty judul="Belum ada beasiswa" keterangan="Mulai dengan menambahkan beasiswa pertama." />
    @endif
</x-card>
@endsection
