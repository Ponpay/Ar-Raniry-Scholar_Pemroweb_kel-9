<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPRAK')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink:    { DEFAULT: '#0F172A', soft: '#475569', mute: '#94A3B8' },
                        canvas: '#F7F8FA',
                        line:   { DEFAULT: 'rgba(15,23,42,0.08)', soft: 'rgba(15,23,42,0.05)' },
                        aksen:  { DEFAULT: '#4F46E5', lembut: '#EEF2FF' },
                    },
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] },
                    borderRadius: { kontrol: '8px', kartu: '12px' },
                }
            }
        }
    </script>
    <style>
        html { -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { letter-spacing: -0.02em; }
        .angka { font-variant-numeric: tabular-nums; }
        *:focus-visible { outline: 2px solid #4F46E5; outline-offset: 2px; border-radius: 4px; }
        @media (prefers-reduced-motion: reduce) { * { transition: none !important; animation: none !important; } }
    </style>
</head>
<body class="bg-canvas text-ink min-h-screen">
    <div class="min-h-screen flex flex-col md:flex-row">
        <aside class="md:w-[232px] md:border-r border-line md:min-h-screen px-4 py-4">
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}" class="text-[15px] font-extrabold tracking-tight text-aksen">SIPRAK</a>
            </div>

            @auth
                <nav class="hidden md:flex flex-col gap-1 mt-8 text-sm">
                    @php
                        $menu = match(auth()->user()->role) {
                            App\Models\User::DOSEN => [
                                'Dashboard'      => route('dosen.dashboard'),
                                'Unit'           => '#',
                                'Modul & Materi' => '#',
                                'Praktikan'      => '#',
                                'Persetujuan'    => '#',
                            ],
                            App\Models\User::ASLAB => [
                                'Unit Saya'        => route('aslab.unit-saya'),
                                'Input Kehadiran'  => '#',
                                'Input Nilai'      => '#',
                                'Tugas & Laprak'   => '#',
                                'Pengajuan'        => '#',
                            ],
                            default => [
                                'Beranda'         => route('praktikan.beranda'),
                                'Tugas & Laprak'  => '#',
                                'Materi'          => '#',
                                'Nilai Saya'      => '#',
                            ],
                        };
                    @endphp
                    @foreach ($menu as $label => $url)
                        <a href="{{ $url }}"
                           class="px-3 py-2 rounded-kontrol {{ url()->current() === $url
                                ? 'bg-aksen-lembut text-aksen font-semibold'
                                : 'text-ink-soft hover:text-ink hover:bg-black/[0.03]' }}">{{ $label }}</a>
                    @endforeach
                </nav>
            @endauth
        </aside>

        <main class="flex-1 border-t md:border-t-0 border-line">
            <div class="md:hidden bg-white border-b border-line px-4 py-3 flex items-center justify-between">
                <span class="text-sm font-semibold">{{ auth()->user()?->name ?? 'SIPRAK' }}</span>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-xs font-semibold text-ink-soft hover:text-ink border border-line rounded-kontrol px-2.5 py-1.5">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs text-indigo-600 font-medium">Masuk</a>
                @endauth
            </div>

            <div class="max-w-[880px] px-5 py-8 md:px-10">
                @if (session('status'))
                    <div class="mb-6 rounded-kartu bg-emerald-50 border border-emerald-200/60 text-emerald-800 px-4 py-3 text-[13px] flex items-center gap-2">
                        <span aria-hidden="true">✓</span><span>{{ session('status') }}</span>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
