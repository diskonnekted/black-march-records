<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>@yield('title', 'Black March - Esoteric Artifacts & Occult Music Catalog')</title>

    <!-- Favicon: vinyl disc -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    
    <!-- SEO Optimization -->
    <meta name="description" content="@yield('meta_description', 'Black March - Premium esoteric artifacts, ritual items, and extreme occult music releases on Vinyl, CD, and Tape.')">
    <meta name="keywords" content="@yield('meta_keywords', 'black metal vinyl, occult antiques, esoteric ritual objects, baphomet statue, dark ambient tape, discogs indonesia')">
    <link rel="canonical" href="{{ url()->current() }}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Black March - Esoteric Artifacts & Occult Music Catalog')">
    <meta property="og:description" content="@yield('meta_description', 'Black March - Premium esoteric artifacts, ritual items, and extreme occult music releases.')">
    <meta property="og:image" content="@yield('meta_image', 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800')">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', 'Black March - Esoteric Artifacts & Occult Music Catalog')">
    <meta property="twitter:description" content="@yield('meta_description', 'Black March - Premium esoteric artifacts, ritual items, and extreme occult music releases.')">
    <meta property="twitter:image" content="@yield('meta_image', 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800')">

    @stack('meta')

    <!-- Tailwind & Custom CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine JS -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Alpine x-cloak support -->
    <style>[x-cloak] { display: none !important; }</style>

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-[#050505] text-[#e2e2e2] selection:bg-[#8b0000] selection:text-white antialiased flex flex-col min-h-screen">

    <!-- Top Glow Effect -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[300px] bg-gradient-to-b from-[#8b0000]/10 to-transparent blur-3xl pointer-events-none z-0"></div>

    <!-- Header Navigation -->
    <header class="border-b border-[#141414] bg-[#050505]/90 backdrop-blur-md sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center gap-6 lg:gap-10">
            <!-- Site Title & Logo (in normal flow, no overlap possible) -->
            <a href="{{ route('home') }}" class="flex items-center flex-shrink-0 group">
                <img src="{{ asset('img/logo.png') }}" alt="black march" class="h-10 w-auto invert object-contain group-hover:opacity-85 transition-all duration-300 drop-shadow-[0_8px_16px_rgba(0,0,0,0.9)] max-w-[180px] sm:max-w-none">
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-5 lg:gap-7 font-esoteric text-sm tracking-wider flex-shrink-0">
                <a href="{{ route('home') }}" class="hover:text-[#c5a455] hover:glow-text-gold transition-all duration-300 {{ request()->routeIs('home') && !request()->filled('category') ? 'text-[#c5a455]' : 'text-gray-400' }}">
                    CATALOG
                </a>
                <a href="{{ route('home', ['category' => 'compact-disc']) }}" class="hover:text-[#c5a455] hover:glow-text-gold transition-all duration-300 {{ request()->input('category') == 'compact-disc' ? 'text-[#c5a455]' : 'text-gray-400' }}">
                    CD
                </a>
                <a href="{{ route('home', ['category' => 'vinyl-lp']) }}" class="hover:text-[#c5a455] hover:glow-text-gold transition-all duration-300 {{ request()->input('category') == 'vinyl-lp' ? 'text-[#c5a455]' : 'text-gray-400' }}">
                    VINYL
                </a>
                <a href="{{ route('home', ['category' => 'cassette-tape']) }}" class="hidden lg:block hover:text-[#c5a455] hover:glow-text-gold transition-all duration-300 {{ request()->input('category') == 'cassette-tape' ? 'text-[#c5a455]' : 'text-gray-400' }}">
                    TAPE
                </a>
                <a href="https://www.discogs.com/user/oksigenhitam/collection" target="_blank" class="hidden lg:flex items-center gap-1.5 hover:text-[#c5a455] transition-all duration-300 text-gray-400">
                    DISCOGS <i class="fas fa-external-link-alt text-[9px] text-[#8b0000]"></i>
                </a>
            </nav>

            <!-- Right Actions (pushed to far right) -->
            <div class="flex items-center ml-auto">
                <a href="{{ route('admin.dashboard') }}" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-white hover:border-[#8b0000] hover:shadow-[0_0_10px_rgba(139,0,0,0.3)] transition-all duration-300">
                    @auth Admin @else Portal @endauth
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-grow z-10">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-[#141414] bg-[#080808] text-gray-500 text-sm py-12 relative z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Branding column -->
                <div class="space-y-4">
                    <img src="{{ asset('img/logo.png') }}" alt="black march" class="h-8 w-auto invert opacity-80 mb-2">
                    <p class="text-xs max-w-sm text-gray-400 leading-relaxed font-light">
                        Where antiquity meets darkness. Curators of underground black metal records — CDs, vinyl LPs, and cassette tapes.
                    </p>
                </div>
                
                <!-- Quick links -->
                <div class="space-y-4">
                    <h4 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455]">Categories</h4>
                    <ul class="space-y-2 text-xs text-gray-400">
                        <li><a href="{{ route('home', ['category' => 'compact-disc']) }}" class="hover:text-white transition-colors duration-200">Compact Discs (CD) <span class="text-gray-600 font-mono">(76)</span></a></li>
                        <li><a href="{{ route('home', ['category' => 'vinyl-lp']) }}" class="hover:text-white transition-colors duration-200">Vinyl (LP) Records <span class="text-gray-600 font-mono">(8)</span></a></li>
                        <li><a href="{{ route('home', ['category' => 'cassette-tape']) }}" class="hover:text-white transition-colors duration-200">Cassette Tapes <span class="text-gray-600 font-mono">(2)</span></a></li>
                        <li><a href="{{ route('home', ['category' => 'music-records']) }}" class="hover:text-white transition-colors duration-200">All Music Records</a></li>
                    </ul>
                </div>

                <!-- Contact & Social column -->
                <div class="space-y-4">
                    <h4 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000]">Inquiries</h4>
                    <p class="text-xs text-gray-400">
                        For custom orders, collection sell-offs, and shipping inquiries, contact us directly:
                    </p>
                    <div class="flex flex-col space-y-2 text-xs">
                        <a href="https://wa.me/6281328128315" target="_blank" class="text-gray-300 hover:text-[#c5a455] transition-colors duration-200">
                            <i class="fab fa-whatsapp text-emerald-500 mr-2"></i> WhatsApp: +62 813-2812-8315
                        </a>
                        <a href="https://www.discogs.com/user/oksigenhitam/collection" target="_blank" class="text-gray-300 hover:text-[#c5a455] transition-colors duration-200">
                            <i class="fas fa-compact-disc text-amber-600 mr-2"></i> Discogs Collection
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="mt-12 pt-6 border-t border-[#141414] text-center text-xs text-gray-600 flex flex-col sm:flex-row justify-between items-center">
                <p>&copy; {{ date('Y') }} Black March. All rites reserved.</p>
                <p class="font-esoteric text-[10px] tracking-widest mt-2 sm:mt-0 text-gray-500 uppercase">Where antiquity meets darkness</p>
            </div>
        </div>
    </footer>

</body>
</html>
