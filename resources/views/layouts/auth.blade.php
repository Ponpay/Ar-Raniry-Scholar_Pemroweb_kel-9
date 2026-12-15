<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPRAK')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { -webkit-font-smoothing: antialiased; }
        h1, h2, h3 { letter-spacing: -0.02em; }
        *:focus-visible { outline: 2px solid #4F46E5; outline-offset: 2px; border-radius: 4px; }
    </style>
</head>
<body class="bg-canvas text-ink min-h-dvh flex flex-col">
    <header class="px-6 h-14 flex items-center border-b border-line">
        <span class="text-[15px] font-extrabold tracking-tight text-aksen">SIPRAK</span>
        <span class="ml-2 text-[12px] text-ink-mute">Portal praktikum</span>
    </header>
    <main class="flex-1 flex items-center justify-center px-4 py-8">
        <div class="w-full max-w-[400px]">@yield('content')</div>
    </main>
</body>
</html>
