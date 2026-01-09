<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>{{ $title ?? 'Zovich & Asociados' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="min-h-screen bg-zinc-950 text-zinc-200 antialiased font-sans selection:bg-amber-500 selection:text-white flex flex-col justify-center py-12 sm:px-6 lg:px-8">

        <div class="fixed inset-0 z-0 pointer-events-none">
            <div class="absolute inset-0 bg-gradient-to-b from-zinc-900/50 to-zinc-950"></div>
            <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-3xl h-64 bg-amber-500/5 blur-[100px] rounded-full"></div>
        </div>

        <div class="relative z-10 sm:mx-auto sm:w-full sm:max-w-md">
            <div class="bg-zinc-900/30 py-8 px-4 shadow-2xl shadow-black/50 sm:rounded-xl sm:px-10 border border-white/5 backdrop-blur-sm">
                {{ $slot }}
            </div>
        </div>

        @fluxScripts
        @livewireScripts
    </body>
</html>
