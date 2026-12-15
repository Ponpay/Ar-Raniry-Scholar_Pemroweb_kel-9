<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPRAK')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="{{ url('/') }}" class="font-bold text-indigo-600">SIPRAK</a>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    <span class="text-slate-500">{{ auth()->user()->name }} · {{ auth()->user()->role }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-slate-600 hover:text-slate-900">Keluar</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>
    <main class="max-w-6xl mx-auto px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-100 text-emerald-800 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
