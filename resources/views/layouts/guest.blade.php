<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SIGUPM</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }</style>
    </head>
    <body class="antialiased text-slate-900 dark:text-slate-100">
        <div class="min-h-screen bg-white dark:bg-slate-950 lg:grid lg:grid-cols-[5fr_6fr]">

            <!-- Brand panel (desktop only) -->
            <aside class="relative hidden overflow-hidden bg-teal-900 p-12 text-white lg:flex lg:flex-col lg:justify-between"
                   style="background-image: linear-gradient(rgba(255,255,255,.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.06) 1px, transparent 1px); background-size: 44px 44px;">
                <x-application-logo class="pointer-events-none absolute -bottom-24 -right-24 h-[28rem] w-[28rem] fill-current text-white/10" aria-hidden="true" />

                <a href="/" class="relative inline-flex w-fit items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <x-application-logo class="h-9 w-9 fill-current text-white" />
                </a>

                <div class="relative max-w-sm">
                    <p class="text-5xl font-bold leading-[1.1] tracking-tight">SIGUPM</p>
                    <p class="mt-3 text-base leading-relaxed text-teal-100">Sistem Informasi Geografis untuk Pemetaan Sosial</p>
                </div>
            </aside>

            <!-- Form -->
            <main class="flex min-h-screen flex-col items-center justify-center px-6 py-12">
                <a href="/" class="mb-8 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 lg:hidden">
                    <x-application-logo class="h-12 w-12 fill-current text-teal-800 dark:text-teal-400" />
                </a>

                <div class="w-full max-w-sm">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
