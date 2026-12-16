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
    <style>
        main :focus-visible { outline-color: var(--color-aksen); }
    </style>
</head>
<body class="bg-canvas text-ink min-h-dvh flex flex-col font-sans">
    <main class="flex-1 grid md:grid-cols-[1.15fr_1fr] min-h-dvh">
        <div class="relative overflow-hidden text-white p-10 lg:p-14 flex flex-col justify-between"
             style="background: linear-gradient(160deg, #1E1B4B 0%, #4338CA 55%, #7C3AED 100%);">
            <div aria-hidden="true" class="absolute inset-0 dot-grid opacity-60"></div>
            <div aria-hidden="true" class="absolute -top-28 -right-28 w-[420px] h-[420px] rounded-full bg-fuchsia-400/25 blur-3xl"></div>
            <div aria-hidden="true" class="absolute -bottom-24 -left-16 w-80 h-80 rounded-full bg-indigo-300/20 blur-3xl"></div>

            <div class="relative flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-[15px] font-black text-white" aria-hidden="true">S</span>
                <div>
                    <div class="text-white/70 text-[11px] font-bold uppercase tracking-[0.16em]">Ar-Raniry</div>
                    <div class="text-[20px] font-black tracking-tight leading-none">Scholar<span class="text-fuchsia-300">.</span></div>
                    <div class="text-white/70 text-[13px] mt-1">Portal Beasiswa · UIN Ar-Raniry</div>
                </div>
            </div>

            <div class="relative">
                <h2 class="text-[34px] lg:text-[40px] leading-[1.15] font-black max-w-[560px] text-balance">
                    Temukan beasiswa yang <span class="text-fuchsia-200">cocok untukmu.</span><br>
                    Tanpa <span class="whitespace-nowrap text-fuchsia-200">tenggat terlewat.</span>
                </h2>

                {{-- SIGNATURE: kartu kecocokan melayang --}}
                <div class="mt-8 max-w-[430px] rotate-[-1.5deg] rounded-2xl bg-white/12 backdrop-blur-md border border-white/25 p-4 shadow-2xl shadow-indigo-950/40">
                    <div class="flex items-center justify-between text-[12px] text-white/80">
                        <span class="font-bold text-white">Kecocokanmu</span>
                        <span class="font-semibold">Beasiswa BAZNAS</span>
                    </div>
                    <div class="mt-3 flex items-center gap-3">
                        <div class="text-[30px] font-black angka leading-none">90</div>
                        <div class="text-[11px] text-white/75 leading-tight">skor<br>kecocokan</div>
                        <div class="flex-1"></div>
                        <div class="text-right">
                            <div class="text-[18px] font-extrabold leading-none">✓</div>
                            <div class="text-[11px] text-white/75">Sangat Direkomendasikan</div>
                        </div>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-white/20 overflow-hidden">
                        <div class="h-full w-[90%] rounded-full" style="background: linear-gradient(90deg, #34D399, #A7F3D0);"></div>
                    </div>
                    <div class="mt-2.5 space-y-1 text-[11px] text-white/75">
                        <div>✓ Prodi Sistem Informasi termasuk target</div>
                        <div>✓ Semester 5 ada dalam rentang 3–7</div>
                        <div>✓ IPK 3.75 memenuhi minimal 3.25</div>
                    </div>
                </div>
            </div>

            <div class="relative grid grid-cols-3 gap-3 max-w-[430px]">
                @foreach ([['10', 'beasiswa'], ['8', 'mahasiswa'], ['10', 'prodi']] as [$n, $l])
                    <div class="rounded-kartu bg-white/12 border border-white/20 px-3 py-2.5 text-center">
                        <div class="text-[22px] font-extrabold angka leading-none">{{ $n }}</div>
                        <div class="text-[11px] text-white/75 mt-1">{{ $l }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex items-center justify-center p-6 md:p-12 bg-surface">
            <div class="w-full max-w-[400px]">@yield('content')</div>
        </div>
    </main>
</body>
</html>
