<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>SIGUPM</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }</style>
    </head>
    <body class="antialiased">
        <div class="relative flex min-h-screen flex-col overflow-hidden bg-teal-900 text-white"
             style="background-image: linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px); background-size: 44px 44px;">

            <x-application-logo class="pointer-events-none absolute -bottom-32 -right-32 h-[36rem] w-[36rem] fill-current text-white/10" aria-hidden="true" />

            <!-- Top bar -->
            <header class="relative mx-auto flex w-full max-w-5xl items-center justify-between px-6 py-6 lg:px-8">
                <a href="/" class="rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <x-application-logo class="h-9 w-9 fill-current text-white" />
                </a>

                @if (Route::has('login'))
                    <nav class="flex items-center gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-teal-900 hover:bg-teal-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-teal-900 transition">
                                {{ __('Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition">
                                {{ __('Log in') }}
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-xl bg-white px-4 py-2.5 text-sm font-semibold text-teal-900 hover:bg-teal-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-teal-900 transition">
                                    {{ __('Register') }}
                                </a>
                            @endif
                        @endauth
                    </nav>
                @endif
            </header>

            <!-- Hero -->
            <main class="relative mx-auto flex w-full max-w-5xl flex-1 flex-col justify-center px-6 pb-24 lg:px-8">
                <h1 class="max-w-3xl text-5xl font-bold leading-[1.05] tracking-tight sm:text-7xl">
                    SIGUPM
                </h1>

                <p class="mt-6 max-w-md text-lg leading-relaxed text-teal-100">
                    Sistem Informasi Geografis untuk Pemetaan Sosial
                </p>

                @guest
                    @if (Route::has('login'))
                        <div class="mt-10 flex flex-wrap gap-3">
                            <a href="{{ route('login') }}" class="rounded-xl bg-white px-6 py-3 text-sm font-semibold text-teal-900 hover:bg-teal-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-teal-900 transition">
                                {{ __('Log in') }}
                            </a>

                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="rounded-xl border border-white/30 px-6 py-3 text-sm font-semibold text-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white transition">
                                    {{ __('Register') }}
                                </a>
                            @endif
                        </div>
                    @endif
                @endguest
            </main>
        </div>
    </body>
</html>
