<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ar-Raniry Scholar — Informasi Beasiswa UIN Ar-Raniry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-canvas text-ink min-h-screen font-sans">
    {{-- ===== Navbar ===== --}}
    <header class="sticky top-0 z-30 backdrop-blur-md bg-white/80 border-b border-line">
        <div class="max-w-[1100px] mx-auto px-5 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl flex items-center justify-center text-[15px] font-black text-white shadow-lg shadow-indigo-950/30" style="background: var(--gradient-brand);" aria-hidden="true">S</span>
                <span class="text-[18px] font-extrabold tracking-tight">Ar-Raniry Scholar<span class="text-fuchsia-500">.</span></span>
            </a>
            <nav class="flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="text-[14px] font-semibold text-ink-soft hover:text-aksen px-3 py-2">Masuk</a>
                <a href="{{ route('register') }}" class="text-[14px] font-bold text-white rounded-full px-4 py-2 shadow-lg shadow-indigo-500/25 hover:brightness-110 transition" style="background: var(--gradient-brand);">Daftar Gratis</a>
            </nav>
        </div>
    </header>

    {{-- ===== Hero ===== --}}
    <section class="relative overflow-hidden" style="background: linear-gradient(135deg, #1E1B4B 0%, #3730A3 55%, #4F46E5 100%);">
        <div aria-hidden="true" class="absolute -top-24 -right-16 w-96 h-96 rounded-full bg-fuchsia-400/20 blur-3xl"></div>
        <div aria-hidden="true" class="absolute -bottom-32 -left-16 w-96 h-96 rounded-full bg-indigo-300/20 blur-3xl"></div>
        <div class="relative max-w-[1100px] mx-auto px-5 py-16 md:py-20 text-white">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/12 border border-white/20 px-3.5 py-1.5 text-[12.5px] font-semibold text-indigo-100">
                ✦ Portal Beasiswa Mahasiswa UIN Ar-Raniry
            </span>
            <h1 class="mt-5 text-[34px] md:text-[46px] leading-[1.08] font-extrabold tracking-tight max-w-[640px]" style="text-wrap: balance;">
                Temukan beasiswa yang <span class="text-fuchsia-300">cocok untukmu</span>, jangan lewatkan tenggatnya.
            </h1>
            <p class="mt-4 text-[16px] md:text-[17px] text-indigo-100/90 max-w-[560px] leading-relaxed">
                Semua beasiswa internal & eksternal dalam satu tempat — lengkap dengan syarat semester, prodi, dan IPK. Sistem menghitung kecocokanmu dan merekomendasikan yang paling pas.
            </p>
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="{{ route('register') }}" class="rounded-full bg-white text-indigo-700 font-bold text-[15px] px-6 py-3 shadow-xl hover:scale-[1.02] transition">Mulai — Daftar Sekarang</a>
                <a href="{{ route('login') }}" class="rounded-full bg-white/12 border border-white/25 text-white font-bold text-[15px] px-6 py-3 hover:bg-white/20 transition">Sudah punya akun</a>
            </div>
            <div class="mt-9 grid grid-cols-3 max-w-[520px] gap-3">
                @foreach ([[$terbit, 'beasiswa terbuka'], ['10', 'prodi tercakup'], ['2', 'kategori: internal & eksternal']] as [$n, $l])
                    <div class="rounded-2xl bg-white/10 border border-white/15 px-4 py-3.5">
                        <div class="text-[26px] font-extrabold angka leading-none">{{ $n }}</div>
                        <div class="text-[12px] text-indigo-100/80 mt-1.5">{{ $l }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== Shortcut ===== --}}
    <section class="max-w-[1100px] mx-auto px-5 -mt-8 relative z-10">
        <div class="bg-white rounded-kartu border border-line shadow-angkat p-4 grid grid-cols-2 md:grid-cols-4 gap-3">
            @foreach ([
                ['🎯', 'Rekomendasi untukmu', 'Skor kecocokan otomatis', route('register')],
                ['🗂', 'Semua beasiswa', 'Jelajahi katalog penuh', route('login')],
                ['👤', 'Profil akademik', 'Prodi · semester · IPK', route('register')],
                ['⏰', 'Tenggat terdekat', 'Jangan sampai terlewat', route('login')],
            ] as [$ikon, $judul, $ket, $url])
                <a href="{{ $url }}" class="group rounded-kartu border border-line-soft hover:border-indigo-300 hover:bg-aksen-lembut/40 px-4 py-3.5 transition">
                    <div class="w-10 h-10 rounded-xl bg-aksen-lembut flex items-center justify-center text-[18px] group-hover:scale-110 transition-transform">{{ $ikon }}</div>
                    <div class="mt-2.5 text-[14px] font-bold leading-tight">{{ $judul }}</div>
                    <div class="text-[12px] text-ink-mute mt-0.5">{{ $ket }}</div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ===== Beasiswa yang sedang dibuka ===== --}}
    <section class="max-w-[1100px] mx-auto px-5 py-12">
        <div class="flex items-end justify-between mb-5">
            <div>
                <h2 class="text-[24px] font-extrabold tracking-tight">Beasiswa yang sedang dibuka</h2>
                <p class="text-[14px] text-ink-mute mt-1">Daftar terbaru — masuk untuk melihat skor kecocokanmu.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($terbuka as $b)
                <article class="bg-white rounded-kartu border border-line shadow-kartu hover:shadow-angkat hover:-translate-y-0.5 transition-all p-4 flex flex-col">
                    <div class="flex flex-wrap gap-1.5">
                        <span class="rounded-full px-2.5 py-0.5 text-[11.5px] font-bold {{ $b->jenis === 'internal' ? 'bg-aksen-lembut text-aksen' : 'bg-izin-bg text-izin' }}">{{ ucfirst($b->jenis) }}</span>
                        @if ($b->terbukaSemuaProdi())
                            <span class="rounded-full bg-canvas px-2.5 py-0.5 text-[11.5px] font-semibold text-ink-soft">Semua prodi</span>
                        @else
                            <span class="rounded-full bg-canvas px-2.5 py-0.5 text-[11.5px] font-semibold text-ink-soft">{{ count($b->daftarProdi()) }} prodi</span>
                        @endif
                    </div>
                    <h3 class="mt-2.5 text-[15px] font-bold leading-snug line-clamp-2">{{ $b->nama }}</h3>
                    <p class="text-[12.5px] text-ink-mute mt-1">{{ $b->penyelenggara }}</p>
                    <div class="mt-3 pt-3 border-t border-line-soft text-[12px] space-y-1 text-ink-soft">
                        <div class="flex justify-between"><span class="text-ink-mute">Mulai</span><span class="angka font-semibold">{{ $b->created_at->translatedFormat('d M Y') }}</span></div>
                        <div class="flex justify-between items-center">
                            <span class="text-ink-mute">Deadline</span>
                            <span class="angka font-bold {{ $b->tenggat->diffInDays(now()) <= 7 ? 'text-alpa' : '' }}">{{ $b->tenggat->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>
                </article>
            @empty
                <div class="md:col-span-2 lg:col-span-4"><x-empty judul="Belum ada beasiswa terbuka" /></div>
            @endforelse
        </div>
    </section>

    {{-- ===== Kenapa Ar-Raniry Scholar ===== --}}
    <section class="max-w-[1100px] mx-auto px-5 pb-14">
        <h2 class="text-[24px] font-extrabold tracking-tight text-center">Kenapa lewat Ar-Raniry Scholar?</h2>
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ([
                ['🎯', 'Rekomendasi yang bisa dijelaskan', 'Skor 0–100 dari prodi (40) + semester (30) + IPK (30) — lengkap dengan alasan ✓/✕ per syarat, bukan angka tanpa dasar.'],
                ['⏱', 'Tenggat tidak terlewat', 'Deadline tiap beasiswa tampil jelas; yang mendekat ditandai merah.'],
                ['🎓', 'Khusus UIN Ar-Raniry', 'Prodi, semester, dan syarat disesuaikan konteks kampus — bukan daftar generik.'],
            ] as [$ikon, $judul, $ket])
                <div class="bg-white rounded-kartu border border-line shadow-kartu p-5">
                    <div class="w-11 h-11 rounded-xl bg-aksen-lembut flex items-center justify-center text-[20px]">{{ $ikon }}</div>
                    <h3 class="mt-3 text-[15.5px] font-bold">{{ $judul }}</h3>
                    <p class="mt-1.5 text-[13.5px] text-ink-soft leading-relaxed">{{ $ket }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ===== CTA akhir ===== --}}
    <section class="max-w-[1100px] mx-auto px-5 pb-16">
        <div class="rounded-kartu px-6 py-10 text-center text-white" style="background: var(--gradient-brand);">
            <h2 class="text-[24px] md:text-[28px] font-extrabold tracking-tight">Siap cari beasiswa impianmu?</h2>
            <p class="mt-2 text-[14.5px] text-indigo-100">Daftar gratis dengan email student, lengkapi profil, langsung lihat rekomendasimu.</p>
            <a href="{{ route('register') }}" class="mt-6 inline-block rounded-full bg-white text-indigo-700 font-bold text-[15px] px-7 py-3 shadow-xl hover:scale-[1.02] transition">Daftar Sekarang</a>
        </div>
    </section>

    <footer class="border-t border-line py-8 text-center text-[13px] text-ink-mute">
        Ar-Raniry Scholar · UAS Praktikum Pemrograman Web · Kelompok Naufal, Riyan, Imam, Ulwais, Muttaqin · UIN Ar-Raniry
    </footer>
</body>
</html>
