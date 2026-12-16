<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Black March - Esoteric Artifacts & Occult Music Catalog')</title>

        <!-- Favicon: vinyl disc -->
        <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

        <!-- FontAwesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
            .font-esoteric { font-family: 'Cinzel', serif; }
            .font-mono { font-family: 'JetBrains Mono', monospace; }
        </style>
    </head>
    <body class="font-sans text-gray-300 antialiased bg-black min-h-screen">
        <!-- Occult background texture -->
        <div class="fixed inset-0 z-0 pointer-events-none opacity-40" style="background-image: radial-gradient(circle at 20% 30%, rgba(139,0,0,0.08) 0%, transparent 50%), radial-gradient(circle at 80% 70%, rgba(139,0,0,0.06) 0%, transparent 50%);"></div>

        <div class="relative z-10 min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-black/80">
            <div class="flex flex-col items-center">
                <a href="/" class="mb-2">
                    <img src="{{ asset('img/logo.png') }}" alt="black march" class="h-16 w-auto invert object-contain drop-shadow-[0_8px_16px_rgba(0,0,0,0.9)] hover:opacity-85 transition-opacity duration-300">
                </a>
                <p class="font-esoteric text-[9px] tracking-[0.35em] text-[#8b0000] uppercase">Esoteric Records</p>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-[#050505]/90 border border-[#1a1a1a] shadow-[0_8px_30px_rgba(0,0,0,0.9)] sm:rounded-sm">
                {{ $slot }}
            </div>

            <p class="mt-6 text-[9px] font-esoteric tracking-[0.25em] text-gray-700 uppercase">© {{ date('Y') }} Black March — Underground Black Metal Records</p>
        </div>
    </body>
</html>
