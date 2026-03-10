<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Galeri Foto')</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|plus-jakarta-sans:500,600,700" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="mx-auto max-w-7xl p-4">
        <nav class="sticky top-3 z-20 box-xl border border-slate-300 bg-white p-4 shadow-md">
            <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <a href="{{ url('/') }}" class="text-lg font-bold tracking-wide text-slate-800">
                Galeri Foto
                </a>

                <div class="flex flex-col gap-2 md:items-end">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ url('/album') }}" class="box-md bg-slate-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Album</a>
                        <a href="{{ url('/foto') }}" class="box-md bg-slate-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">Foto</a>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @guest
                            <a href="{{ route('login') }}" class="box-md bg-cyan-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">Login</a>
                            <a href="{{ route('register') }}" class="box-md bg-cyan-700 px-3 py-2 text-sm font-semibold text-white transition hover:bg-cyan-800">Register</a>
                        @endguest

                        @auth
                            <span class="box-md border border-slate-300 bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-700">
                                Halo, {{ auth()->user()->Username }}
                            </span>
                            <form action="{{ route('logout') }}" method="POST" class="inline-block">
                                @csrf
                                <button type="submit" class="box-md bg-rose-600 px-3 py-2 text-sm font-semibold text-white transition hover:bg-rose-700">
                                    Logout
                                </button>
                            </form>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <main class="mt-5 box-2xl border border-slate-300 bg-white p-5 shadow-sm md:p-6">
            @yield('content')
        </main>
    </div>
</body>
</html>