<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ar-Raniry Scholar')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400;500;600;700;800&family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink min-h-screen font-sans">
    <a href="#konten" class="skip-link">Lewati ke konten utama</a>
    <div class="min-h-screen flex flex-col md:flex-row">
        {{-- ===== Sidebar ===== --}}
        <aside class="md:w-[248px] md:shrink-0 md:min-h-screen px-4 py-5 text-white/85 md:sticky md:top-0 md:self-start"
               style="background: linear-gradient(180deg, #1E1B4B 0%, #3730A3 55%, #4F46E5 100%);">
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                    <span class="w-9 h-9 rounded-xl flex items-center justify-center text-[15px] font-black text-white shadow-lg shadow-indigo-950/40 group-hover:scale-105 transition-transform"
                          style="background: var(--gradient-brand);" aria-hidden="true">S</span>
                    <span class="leading-none">
                        <span class="block text-[10px] font-bold uppercase tracking-[0.16em] text-white/60">Ar-Raniry</span>
                        <span class="text-[17px] font-extrabold tracking-tight text-white font-display">Scholar<span class="text-fuchsia-300">.</span></span>
                    </span>
                </a>
            </div>

            @auth
                @php
                    $menu = match(auth()->user()->role) {
                        App\Models\User::ADMIN => [
                            'Dashboard'       => route('admin.dashboard'),
                            'Kelola Beasiswa' => route('beasiswa.index'),
                            'Mahasiswa'       => route('admin.mahasiswa'),
                        ],
                        default => [
                            'Beranda' => route('mahasiswa.beranda'),
                            'Profil'  => route('mahasiswa.profil'),
                        ],
                    };
                    $roleLabel = auth()->user()->isAdmin() ? 'Admin' : 'Mahasiswa';
                @endphp

                <div class="hidden md:flex items-center gap-2 mt-8 px-3">
                    <span class="text-[10px] font-bold uppercase tracking-[0.14em] text-white/50">{{ $roleLabel }}</span>
                    <span class="h-px flex-1 bg-white/15"></span>
                </div>

                <nav class="hidden md:flex flex-col gap-1 mt-2 text-[14px]">
                    @foreach ($menu as $label => $url)
                        <a href="{{ $url }}"
                           class="px-3 py-2 rounded-xl flex items-center gap-2 transition-all {{ url()->current() === $url
                                ? 'bg-white/15 text-white font-bold shadow-[inset_0_1px_0_rgba(255,255,255,.15)]'
                                : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                            <span aria-hidden="true" class="w-1.5 h-1.5 rounded-full {{ url()->current() === $url ? 'bg-fuchsia-300' : 'bg-white/25' }}"></span>
                            {{ $label }}
                        </a>
                    @endforeach
                </nav>

                <div class="hidden md:block mt-8 pt-4 border-t border-white/15">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-full bg-white/15 border border-white/20 flex items-center justify-center text-[12px] font-bold text-white" aria-hidden="true">
                            {{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-[13px] font-semibold text-white truncate">{{ auth()->user()->name }}</div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="text-[11px] text-white/60 hover:text-white transition-colors">Keluar</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endauth
        </aside>

        {{-- ===== Konten ===== --}}
        <main id="konten" class="flex-1 min-w-0">
            {{-- Topbar mobile --}}
            <div class="md:hidden px-4 py-3 flex items-center justify-between text-white sticky top-0 z-20 backdrop-blur-md"
                 style="background: linear-gradient(90deg, #1E1B4B 0%, #4338CA 100%);">
                <span class="text-sm font-bold">{{ auth()->user()?->name ?? 'Scholar' }}</span>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-xs font-semibold text-white/80 hover:text-white bg-white/15 rounded-kontrol px-2.5 py-1.5">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-white bg-white/20 rounded-kontrol px-3 py-1.5">Masuk</a>
                @endauth
            </div>

            {{-- Navigasi mobile --}}
            @auth
                <nav class="md:hidden flex gap-1.5 overflow-x-auto px-4 py-3 text-[13px] border-b border-line bg-surface">
                    @foreach ($menu as $label => $url)
                        <a href="{{ $url }}"
                           class="whitespace-nowrap px-3 py-1.5 rounded-full font-semibold transition-colors {{ url()->current() === $url
                                ? 'bg-aksen text-white'
                                : 'bg-aksen-lembut text-aksen-700 hover:bg-indigo-100' }}">{{ $label }}</a>
                    @endforeach
                </nav>
            @endauth

            <div class="max-w-[960px] px-5 py-8 md:px-10 md:py-10">
                @if (session('status'))
                    <div class="mb-6 rounded-kartu bg-hadir-bg border border-emerald-200/60 text-hadir px-4 py-3 text-[14px] flex items-center gap-2 shadow-kartu">
                        <span aria-hidden="true" class="w-5 h-5 rounded-full bg-hadir text-white flex items-center justify-center text-[11px] font-bold">✓</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif
                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
