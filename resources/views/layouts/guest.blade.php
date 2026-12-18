<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-900 antialiased bg-white selection:bg-purple-600 selection:text-white">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-zinc-50 relative overflow-hidden">
            <!-- Subtle background ambient glow -->
            <div class="absolute -top-40 -left-40 w-96 h-96 bg-purple-200/40 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-indigo-200/40 rounded-full blur-3xl pointer-events-none"></div>

            <div class="z-10 mb-2 text-center">
                <a href="/" class="inline-flex items-center gap-2 group">
                    <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-600 to-indigo-700 p-[1.5px] shadow-md shadow-purple-200 group-hover:scale-105 transition-transform overflow-hidden block">
                        <img src="{{ asset('images/rakha-avatar.jpg') }}" alt="M. Rakha M. Wijaya" class="w-full h-full object-cover rounded-[10px]">
                    </span>
                    <div class="text-left">
                        <span class="text-lg font-bold tracking-tight text-zinc-900 block">M. Rakha M. Wijaya</span>
                        <span class="text-xs text-purple-700 font-mono">Portfolio CMS Portal</span>
                    </div>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-8 bg-white border border-zinc-200 shadow-xl shadow-zinc-200/60 sm:rounded-2xl relative z-10">
                {{ $slot }}
            </div>

            <div class="mt-8 text-center text-xs text-zinc-500 z-10">
                <a href="/" class="hover:text-purple-700 transition-colors inline-flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Beranda Website
                </a>
            </div>
        </div>
    </body>
</html>
