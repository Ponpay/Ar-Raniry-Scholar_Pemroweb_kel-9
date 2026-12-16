@extends('layouts.app')

@section('title', 'Mahasiswa - Ar-Raniry Scholar')

@section('content')
<h1 class="text-[26px] font-extrabold tracking-tight mb-1">Mahasiswa Terdaftar</h1>
<p class="text-[14px] text-ink-mute mb-6">{{ $mahasiswas->count() }} akun mahasiswa beserta data akademiknya.</p>

<x-card>
    <x-table>
        @foreach ($mahasiswas as $m)
            <tr>
                <td class="py-3 pr-4">
                    <div class="font-semibold">{{ $m->name }}</div>
                    <div class="text-[12.5px] text-ink-mute">{{ $m->email }}</div>
                </td>
                <td class="py-3 pr-4 angka text-ink-soft">{{ $m->profile?->nim ?? '—' }}</td>
                <td class="py-3 pr-4 text-ink-soft">{{ $m->profile?->prodi ?? '—' }}</td>
                <td class="py-3 pr-4 angka text-ink-soft">{{ $m->profile?->semester ?? '—' }}</td>
                <td class="py-3 angka font-bold">{{ $m->profile?->ipk ?? '—' }}</td>
            </tr>
        @endforeach
    </x-table>
</x-card>
@endsection
