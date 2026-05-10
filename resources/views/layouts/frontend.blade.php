<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="@yield('description', 'A multi-school assessment, report card, and fee management platform for modern schools.')">

        <title>@yield('title', 'Lollitech SMS')</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white font-sans text-slate-950 antialiased">
        <header class="sticky top-0 z-50 border-b border-slate-200/80 bg-white/90 backdrop-blur">
            <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid h-10 w-10 place-items-center rounded-lg bg-blue-600 text-sm font-bold text-white shadow-sm shadow-blue-600/20">LS</span>
                    <span class="text-base font-semibold tracking-tight">Lollitech SMS</span>
                </a>

                <div class="hidden items-center gap-8 text-sm font-medium text-slate-700 md:flex">
                    <a href="{{ route('features') }}" class="transition hover:text-blue-700">Features</a>
                    <a href="{{ route('pricing') }}" class="transition hover:text-blue-700">Pricing</a>
                    <a href="{{ route('about') }}" class="transition hover:text-blue-700">About</a>
                    <a href="{{ route('contact') }}" class="transition hover:text-blue-700">Contact</a>
                </div>

                <div class="flex items-center gap-2">
                    <a href="/app" class="hidden rounded-lg px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 md:inline-flex">Login</a>
                    <a href="{{ route('contact') }}" class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700">Book demo</a>
                </div>
            </nav>
        </header>

        <main>
            @yield('content')
        </main>

        <footer class="border-t border-slate-200 bg-slate-950 text-white">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 py-12 md:grid-cols-[1.2fr_0.8fr_0.8fr] lg:px-8">
                <div>
                    <div class="flex items-center gap-3">
                        <span class="grid h-10 w-10 place-items-center rounded-lg bg-blue-500 text-sm font-bold">LS</span>
                        <span class="text-base font-semibold">Lollitech SMS</span>
                    </div>
                    <p class="mt-4 max-w-md text-sm leading-6 text-slate-300">Assessment, report card, enrollment, teacher assignment, and fees management for schools that need clarity across every term.</p>
                </div>
                <div>
                    <h2 class="text-sm font-semibold">Website</h2>
                    <div class="mt-4 grid gap-3 text-sm text-slate-300">
                        <a href="{{ route('features') }}" class="hover:text-white">Features</a>
                        <a href="{{ route('pricing') }}" class="hover:text-white">Pricing</a>
                        <a href="{{ route('about') }}" class="hover:text-white">About</a>
                        <a href="{{ route('contact') }}" class="hover:text-white">Contact</a>
                    </div>
                </div>
                <div>
                    <h2 class="text-sm font-semibold">Portal Login</h2>
                    <div class="mt-4 grid gap-3 text-sm text-slate-300">
                        <a href="/app" class="hover:text-white">Headteacher panel</a>
                        <a href="/teacher" class="hover:text-white">Teacher panel</a>
                        <a href="/admin" class="hover:text-white">Owner admin</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/10 px-6 py-5 text-center text-xs text-slate-400">© {{ date('Y') }} Lollitech SMS. Built for modern school assessment workflows.</div>
        </footer>
    </body>
</html>
