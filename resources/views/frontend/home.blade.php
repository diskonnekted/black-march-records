@extends('layouts.frontend')

@section('title', $siteName . ' - Extreme Occult Mailorder')

@section('meta_description', $themeConfig['tagline'] . ' - Extreme Metal and Occult Antiques catalog.')

@section('content')
<!-- Hero Section (Drakkar style header banner) -->
<section class="relative bg-black overflow-hidden border-b border-[#111]">
    <!-- High-res background banner -->
    <div class="absolute inset-0 bg-cover bg-top bg-no-repeat opacity-60" style="background-image: url('{{ asset('img/banner_blackmarch_1.jpg') }}')"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#050505] via-[#050505]/40 to-[#050505]/80"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 z-10">
        <div class="grid md:grid-cols-5 gap-8 items-center py-10 md:py-12">
            <!-- Left: tagline -->
            <div class="md:col-span-3 text-center md:text-left">
                <p class="text-xs sm:text-base md:text-xl uppercase tracking-[0.4em] font-esoteric font-semibold text-[#c5a455] glow-text-gold select-none leading-relaxed">
                    "{{ $themeConfig['tagline'] ?? 'Where antiquity meets darkness' }}"
                </p>
            </div>

            @if(isset($featuredProducts) && $featuredProducts->isNotEmpty() && !request()->filled('search') && !request()->filled('category'))
                <!-- Right: Featured spotlight (no box, cover + info only) -->
                <div class="md:col-span-2" x-data="{
                        slide: 0,
                        total: {{ min($featuredProducts->count(), 3) }},
                        timer: null,
                        start() { this.timer = setInterval(() => { this.slide = (this.slide + 1) % this.total; }, 5000) },
                        stop() { clearInterval(this.timer) },
                        go(i) { this.slide = i; this.stop(); this.start(); },
                        init() { this.start() }
                    }"
                    @mouseenter="stop()" @mouseleave="start()">
                    <div class="relative">
                        <!-- dots (floating) -->
                        <div class="absolute -top-5 right-0 flex gap-1.5 z-10">
                            @foreach($featuredProducts->take(3) as $i => $fp)
                                <button @click="go({{ $i }})" class="w-1.5 h-1.5 transition-all duration-300"
                                        :class="slide === {{ $i }} ? 'bg-[#8b0000] scale-125' : 'bg-[#333]'"
                                        aria-label="Featured {{ $i + 1 }}"></button>
                            @endforeach
                        </div>

                        <!-- Slides -->
                        <div class="relative overflow-hidden">
                            <div class="flex transition-transform duration-500 ease-out" :style="'transform: translateX(-' + (slide * 100) + '%)'">
                                @foreach($featuredProducts->take(3) as $product)
                                    @php
                                        $img = !empty($product->media) ? asset($product->media[0]) : '';
                                        $artist = $product->specs['artist'] ?? '';
                                        $album = $product->specs['album'] ?? $product->name;
                                        $year = $product->specs['year'] ?? '';
                                        $fmt = strtoupper(is_array($product->specs['format'] ?? null) ? ($product->specs['format'][0] ?? '') : ($product->specs['format'] ?? ''));
                                    @endphp
                                    <a href="{{ route('product.show', $product->slug) }}" class="w-full flex-shrink-0 group">
                                        <div class="flex gap-5 items-center">
                                            <!-- cover: clean, subtle 3D like a physical record sleeve -->
                                            <div class="relative w-40 h-40 sm:w-48 sm:h-48 md:w-56 md:h-56 flex-shrink-0">
                                                <img src="{{ $img }}" alt="{{ $artist }} - {{ $album }}"
                                                     class="w-full h-full object-cover shadow-[3px_5px_18px_rgba(0,0,0,0.85)] group-hover:shadow-[4px_7px_24px_rgba(0,0,0,0.95)] transition-all duration-500 group-hover:scale-[1.03] group-hover:-rotate-1"
                                                     style="border: 1px solid rgba(255,255,255,0.07);">
                                                <!-- vinyl edge hint -->
                                                <div class="absolute right-0 top-0 h-full w-[3px] bg-gradient-to-l from-black/60 to-transparent"></div>
                                            </div>
                                            <!-- text -->
                                            <div class="min-w-0 flex-grow">
                                                <div class="flex items-center gap-2">
                                                    @if($fmt)
                                                        <span class="text-[8px] font-bold tracking-widest text-[#d4af37] border border-[#d4af37]/30 px-1.5 py-0.5">{{ $fmt }}</span>
                                                    @endif
                                                    @if($year)
                                                        <span class="text-[9px] text-gray-600 font-mono">{{ $year }}</span>
                                                    @endif
                                                </div>
                                                <h3 class="mt-1.5 text-sm md:text-base font-esoteric font-bold text-white uppercase tracking-wide leading-tight truncate group-hover:text-[#c5a455] transition-colors duration-300">{{ $artist }}</h3>
                                                <p class="text-[12px] md:text-sm text-gray-500 uppercase tracking-wider truncate">{{ $album }}</p>
                                                <div class="mt-2 flex items-center justify-between">
                                                    <span class="text-sm md:text-[15px] font-mono text-[#d4af37]">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                                    <span class="text-[9px] uppercase tracking-widest text-[#8b0000] opacity-0 group-hover:opacity-100 transition-opacity duration-300">View →</span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Quick Tabs Navigation (Drakkar style bar: ALL | CD | VINYL | TAPES | ANTIQUES) -->

<!-- Quick Tabs Navigation (Drakkar style bar: ALL | CD | VINYL | TAPES | ANTIQUES) -->
<section class="border-b border-[#111] bg-[#090909]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-center md:justify-between py-4 flex-wrap gap-4 text-xs font-esoteric tracking-[0.15em]">
            <!-- Drakkar Style Filter Tabs -->
            <div class="flex flex-wrap justify-center gap-1">
                <a href="{{ route('home', request()->except(['category', 'page'])) }}" 
                   class="px-4 py-2 border-b-2 transition-all duration-300 {{ !request()->filled('category') ? 'border-[#8b0000] text-white font-bold' : 'border-transparent text-gray-500 hover:text-white' }}">
                    ALL
                </a>
                <a href="{{ route('home', array_merge(request()->query(), ['category' => 'compact-disc', 'page' => 1])) }}" 
                   class="px-4 py-2 border-b-2 transition-all duration-300 {{ request('category') == 'compact-disc' ? 'border-[#8b0000] text-white font-bold' : 'border-transparent text-gray-500 hover:text-white' }}">
                    CDs
                </a>
                <a href="{{ route('home', array_merge(request()->query(), ['category' => 'vinyl-lp', 'page' => 1])) }}" 
                   class="px-4 py-2 border-b-2 transition-all duration-300 {{ request('category') == 'vinyl-lp' ? 'border-[#8b0000] text-white font-bold' : 'border-transparent text-gray-500 hover:text-white' }}">
                    VINYLS
                </a>
                <a href="{{ route('home', array_merge(request()->query(), ['category' => 'cassette-tape', 'page' => 1])) }}" 
                   class="px-4 py-2 border-b-2 transition-all duration-300 {{ request('category') == 'cassette-tape' ? 'border-[#8b0000] text-white font-bold' : 'border-transparent text-gray-500 hover:text-white' }}">
                    TAPES
                </a>
                <a href="{{ route('home', array_merge(request()->query(), ['category' => 'antiques-esoterica', 'page' => 1])) }}" 
                   class="px-4 py-2 border-b-2 transition-all duration-300 {{ request('category') == 'antiques-esoterica' ? 'border-[#8b0000] text-white font-bold' : 'border-transparent text-gray-500 hover:text-white' }}">
                    ANTIQUES
                </a>
            </div>

            <!-- Mobile filter button & Sort -->
            <div class="flex items-center space-x-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden flex items-center space-x-2 text-[10px] uppercase font-esoteric py-1 px-2 border border-[#222] text-gray-400 hover:text-white">
                    <i class="fa-solid fa-sliders text-[#8b0000]"></i>
                    <span>FILTER</span>
                </button>

                <!-- Sorting Form -->
                <form action="{{ route('home') }}" method="GET" id="sortForm" class="flex items-center space-x-2">
                    @foreach(request()->except(['sort', 'page']) as $k => $v)
                        @if(is_array($v))
                            @foreach($v as $arrVal)
                                <input type="hidden" name="{{ $k }}[]" value="{{ $arrVal }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    @endforeach
                    <select name="sort" onchange="document.getElementById('sortForm').submit()" class="bg-black border border-[#1a1a1a] text-gray-500 text-[10px] uppercase tracking-wider py-1 px-3 focus:border-[#8b0000] focus:ring-0">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest Releases</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Alphabetical A-Z</option>
                    </select>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Search Area -->
<section class="bg-[#050505] py-4 border-b border-[#111]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('home') }}" method="GET" class="max-w-3xl mx-auto">
            @if(request()->filled('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <div class="relative flex items-center border border-[#1a1a1a] bg-black focus-within:border-[#8b0000] transition-colors duration-200">
                <i class="fa fa-search text-gray-600 pl-4"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="SEARCH BAND, ALBUM, RITUAL OBJECT..." class="w-full bg-transparent border-none text-white text-xs uppercase tracking-wider py-2.5 px-4 focus:ring-0 focus:outline-none placeholder-gray-700">
                <button type="submit" class="bg-transparent text-gray-500 hover:text-white font-esoteric text-[10px] tracking-wider px-5 py-3 transition-colors duration-200">
                    FIND
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Main Store Body -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ sidebarOpen: false }">
    <div class="flex gap-8">
        <!-- Sidebar Filter (Drakkar style minimalist list) -->
        <aside class="w-56 shrink-0 hidden md:block" :class="sidebarOpen ? '!block fixed inset-0 z-40 bg-black p-6 overflow-y-auto md:relative md:bg-transparent md:p-0' : ''">
            <!-- Mobile header close -->
            <div class="flex justify-between items-center md:hidden mb-6 border-b border-[#111] pb-4">
                <span class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455]">Refine</span>
                <button @click="sidebarOpen = false" class="text-gray-500 hover:text-white">
                    <i class="fa fa-times text-lg"></i>
                </button>
            </div>

            <form action="{{ route('home') }}" method="GET" class="space-y-6 text-xs uppercase tracking-wider">
                @if(request()->filled('sort'))
                    <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif
                @if(request()->filled('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                @if(request()->filled('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                <!-- Subgroups listing -->
                @if(request()->filled('category'))
                    @php 
                        $selectedCat = $allCategories->where('slug', request('category'))->first();
                    @endphp
                    @if($selectedCat && $selectedCat->children->count() > 0)
                    <div class="space-y-2">
                        <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold">Sub-Categories</h4>
                        <div class="flex flex-col space-y-1.5 text-[10px] text-gray-500">
                            @foreach($selectedCat->children as $child)
                            <a href="{{ route('home', ['category' => $child->slug]) }}" class="hover:text-white transition-colors duration-150 py-0.5 flex justify-between items-center">
                                <span>{{ $child->name }}</span>
                                <i class="fa-solid fa-chevron-right text-[6px] text-gray-800"></i>
                            </a>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @endif

                @php
                    $activeFilters = collect();
                    if (request()->filled('search')) $activeFilters->push(['label' => '"'.request('search').'"', 'url' => route('home', request()->except(['search','page']))]);
                    foreach ((array) request('genre', []) as $g) $activeFilters->push(['label' => $g, 'url' => route('home', array_merge(request()->except(['page','genre']), ['genre' => array_values(array_diff((array) request('genre', []), [$g]))]))]);
                    foreach ((array) request('format', []) as $f) $activeFilters->push(['label' => $f, 'url' => route('home', array_merge(request()->except(['page','format']), ['format' => array_values(array_diff((array) request('format', []), [$f]))]))]);
                    foreach ((array) request('era', []) as $e) $activeFilters->push(['label' => $e.'s', 'url' => route('home', array_merge(request()->except(['page','era']), ['era' => array_values(array_diff((array) request('era', []), [$e]))]))]);
                    foreach ((array) request('label', []) as $l) $activeFilters->push(['label' => $l, 'url' => route('home', array_merge(request()->except(['page','label']), ['label' => array_values(array_diff((array) request('label', []), [$l]))]))]);
                    foreach ((array) request('condition', []) as $c) $activeFilters->push(['label' => ucfirst($c), 'url' => route('home', array_merge(request()->except(['page','condition']), ['condition' => array_values(array_diff((array) request('condition', []), [$c]))]))]);
                    if (request()->filled('min_price') || request()->filled('max_price')) $activeFilters->push(['label' => 'Rp'.number_format(request('min_price', 0),0,',','.').' - '.(request('max_price') ? number_format(request('max_price'),0,',','.') : '~'), 'url' => route('home', request()->except(['page','min_price','max_price']))]);
                    if (request()->boolean('in_stock')) $activeFilters->push(['label' => 'In Stock', 'url' => route('home', request()->except(['page','in_stock']))]);
                @endphp

                @if($activeFilters->isNotEmpty())
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold flex-1">Active ({{ $activeFilters->count() }})</h4>
                        <a href="{{ route('home', request()->only('sort')) }}" title="Clear all" class="text-[8px] text-[#8b0000] hover:text-white ml-2 transition-colors"><i class="fa fa-times"></i> CLEAR</a>
                    </div>
                    <div class="flex flex-wrap gap-1">
                        @foreach($activeFilters as $af)
                        <a href="{{ $af['url'] }}" class="group inline-flex items-center gap-1 bg-[#1a0d0d] border border-[#8b0000]/40 text-[#d4af37] text-[8px] px-1.5 py-0.5 hover:border-[#8b0000] hover:bg-[#2a0d0d] transition-colors">
                            {{ $af['label'] }}
                            <i class="fa fa-times text-[7px] text-gray-600 group-hover:text-[#8b0000]"></i>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Format Filter (facet counts) -->
                <div class="space-y-2">
                    <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold">Format</h4>
                    <div class="space-y-1 text-[10px] text-gray-500">
                        @foreach($formatCounts as $fmt => $count)
                        @php $isSel = in_array($fmt, (array) request('format', [])); @endphp
                        <label class="flex items-center justify-between cursor-pointer hover:text-white select-none py-0.5 {{ $isSel ? 'text-[#d4af37]' : '' }}">
                            <span class="flex items-center space-x-2.5">
                                <input type="checkbox" name="format[]" value="{{ $fmt }}" {{ $isSel ? 'checked' : '' }} onchange="this.closest('form').submit()"
                                       class="bg-black border-[#1a1a1a] rounded-none text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-black w-3 h-3">
                                <span>{{ $fmt }}</span>
                            </span>
                            <span class="text-[8px] font-mono {{ $isSel ? 'text-[#8b0000]' : 'text-gray-800' }}">{{ $count }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Condition Filter -->
                <div class="space-y-2">
                    <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold">Condition</h4>
                    <div class="space-y-1 text-[10px] text-gray-500">
                        @foreach(['new' => 'Mint / New', 'used' => 'Used', 'vintage' => 'Vintage'] as $key => $lbl)
                        <label class="flex items-center space-x-2.5 cursor-pointer hover:text-white select-none py-0.5">
                            <input type="checkbox" name="condition[]" value="{{ $key }}"
                                   {{ is_array(request('condition')) && in_array($key, request('condition')) ? 'checked' : '' }}
                                   onchange="this.closest('form').submit()"
                                   class="bg-black border-[#1a1a1a] rounded-none text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-black w-3 h-3">
                            <span>{{ $lbl }}</span>
                        </label>
                        @endforeach
                        <label class="flex items-center space-x-2.5 cursor-pointer select-none py-0.5 text-[#d4af37]">
                            <input type="checkbox" name="in_stock" value="1" {{ request()->boolean('in_stock') ? 'checked' : '' }} onchange="this.closest('form').submit()"
                                   class="bg-black border-[#1a1a1a] rounded-none text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-black w-3 h-3">
                            <span>In Stock Only <span class="text-[8px] font-mono text-gray-800">({{ $inStockCount }})</span></span>
                        </label>
                    </div>
                </div>

                <!-- Price: quick presets + manual range -->
                <div class="space-y-2">
                    <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold">Price</h4>
                    <div class="flex flex-wrap gap-1">
                        @foreach([['min'=>'0','max'=>'150000','lbl'=>'< 150rb'],['min'=>'150000','max'=>'350000','lbl'=>'150-350rb'],['min'=>'350000','max'=>'600000','lbl'=>'350-600rb'],['min'=>'600000','max'=>'','lbl'=>'600rb+']] as $pr)
                        @php $prActive = request('min_price') == $pr['min'] && request('max_price') == $pr['max']; @endphp
                        @php
                            $prParams = request()->except(['page','min_price','max_price']);
                            $prParams['min_price'] = $pr['min'];
                            if ($pr['max'] !== '') $prParams['max_price'] = $pr['max'];
                            $prUrl = $prActive ? route('home', request()->except(['page','min_price','max_price'])) : route('home', $prParams);
                        @endphp
                        <a href="{{ $prUrl }}"
                           class="text-[8px] px-1.5 py-0.5 border transition-colors {{ $prActive ? 'border-[#8b0000] bg-[#1a0d0d] text-[#d4af37]' : 'border-[#1a1a1a] text-gray-500 hover:text-white hover:border-[#333]' }}">{{ $pr['lbl'] }}</a>
                        @endforeach
                    </div>
                    <div class="grid grid-cols-2 gap-1">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="bg-black border-[#1a1a1a] text-[10px] rounded-none text-white px-2 py-1 focus:border-[#8b0000] focus:ring-0">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="bg-black border-[#1a1a1a] text-[10px] rounded-none text-white px-2 py-1 focus:border-[#8b0000] focus:ring-0">
                    </div>
                </div>

                <!-- Era (decade) filter -->
                @if($eraCounts->isNotEmpty())
                <div class="space-y-2" x-data="{ eraOpen: {{ (array) request('era', []) ? 'true' : 'false' }} }">
                    <button type="button" @click="eraOpen = !eraOpen" class="w-full flex items-center justify-between">
                        <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold flex-1 text-left">Era</h4>
                        <i class="fa-solid fa-chevron-down text-[8px] text-[#8b0000] ml-2 transition-transform duration-200" :class="eraOpen ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="eraOpen" x-transition.opacity.duration.150ms x-cloak class="space-y-1 text-[10px] text-gray-500">
                        @foreach($eraCounts as $decade => $count)
                        @php $isSel = in_array($decade, (array) request('era', [])); @endphp
                        <label class="flex items-center justify-between cursor-pointer hover:text-white select-none py-0.5 {{ $isSel ? 'text-[#d4af37]' : '' }}">
                            <span class="flex items-center space-x-2.5">
                                <input type="checkbox" name="era[]" value="{{ $decade }}" {{ $isSel ? 'checked' : '' }} onchange="this.closest('form').submit()"
                                       class="bg-black border-[#1a1a1a] rounded-none text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-black w-3 h-3">
                                <span>{{ $decade }}s</span>
                            </span>
                            <span class="text-[8px] font-mono {{ $isSel ? 'text-[#8b0000]' : 'text-gray-800' }}">{{ $count }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Genre (collapsible list with counts) -->
                <div class="space-y-2" x-data="{ genreOpen: {{ (array) request('genre', []) ? 'true' : 'false' }} }">
                    <button type="button" @click="genreOpen = !genreOpen" class="w-full flex items-center justify-between">
                        <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold flex-1 text-left">Genre</h4>
                        @if(count((array) request('genre', [])))
                            <span class="text-[8px] font-mono text-[#8b0000] mr-1">{{ count((array) request('genre')) }}</span>
                        @endif
                        <i class="fa-solid fa-chevron-down text-[8px] text-[#8b0000] transition-transform duration-200" :class="genreOpen ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="genreOpen" x-transition.opacity.duration.150ms x-cloak class="space-y-1 text-[10px] text-gray-500 max-h-56 overflow-y-auto pr-1">
                        @php
                            $genreCounts = $facetProducts
                                ->flatMap(fn($p) => array_merge($p->specs['style'] ?? [], $p->specs['genre'] ?? []))
                                ->countBy()->sortDesc();
                        @endphp
                        @foreach($genreCounts as $genreName => $count)
                        <label class="flex items-center justify-between cursor-pointer hover:text-white select-none py-0.5 {{ in_array($genreName, (array) request('genre', [])) ? 'text-[#d4af37]' : '' }}">
                            <span class="flex items-center space-x-2.5">
                                <input type="checkbox" name="genre[]" value="{{ $genreName }}"
                                       {{ in_array($genreName, (array) request('genre', [])) ? 'checked' : '' }}
                                       onchange="this.closest('form').submit()"
                                       class="bg-black border-[#1a1a1a] rounded-none text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-black w-3 h-3">
                                <span>{{ $genreName }}</span>
                            </span>
                            <span class="text-[8px] font-mono text-gray-800">{{ $count }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <!-- Top Labels -->
                @if($labelCounts->isNotEmpty())
                <div class="space-y-2" x-data="{ labelOpen: false }">
                    <button type="button" @click="labelOpen = !labelOpen" class="w-full flex items-center justify-between">
                        <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold flex-1 text-left">Labels</h4>
                        <i class="fa-solid fa-chevron-down text-[8px] text-[#8b0000] transition-transform duration-200" :class="labelOpen ? 'rotate-180' : ''"></i>
                    </button>
                    <div x-show="labelOpen" x-transition.opacity.duration.150ms x-cloak class="space-y-1 text-[10px] text-gray-500">
                        @foreach($labelCounts as $labelName => $count)
                        <a href="{{ route('home', array_merge(request()->except(['page','label']), ['label' => $labelName])) }}"
                           class="flex items-center justify-between hover:text-white py-0.5 transition-colors {{ in_array($labelName, (array) request('label', [])) ? 'text-[#d4af37]' : '' }}">
                            <span class="truncate">{{ $labelName }}</span>
                            <span class="text-[8px] font-mono text-gray-800">{{ $count }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Action Button -->
                <div class="pt-2 flex gap-1">
                    <button type="submit" class="w-full bg-[#8b0000] hover:bg-[#b30000] text-white py-2 font-bold tracking-widest text-[9px] transition-colors duration-200">
                        APPLY
                    </button>
                    <a href="{{ route('home', request()->only('category')) }}" class="px-2.5 py-2 border border-[#222] text-gray-500 hover:text-white transition-colors duration-200">
                        <i class="fa fa-undo text-[9px]"></i>
                    </a>
                </div>
            </form>

            <!-- Sidebar Banner CTA (Portrait) -->
            @if(!empty($sidebarBanner) && ($sidebarBanner['is_active'] ?? false) && !empty($sidebarBanner['image']))
                <div class="mt-8 border border-[#1a1a1a] hover:border-[#8b0000]/60 shadow-[0_0_15px_rgba(0,0,0,0.5)] transition-all duration-300">
                    @if(!empty($sidebarBanner['link']))
                        <a href="{{ $sidebarBanner['link'] }}" target="_blank" class="block">
                    @endif
                        <img src="{{ $sidebarBanner['image'] }}" alt="{{ $sidebarBanner['alt'] ?? 'Sidebar Banner' }}" class="w-full h-auto object-cover aspect-[3/4]">
                    @if(!empty($sidebarBanner['link']))
                        </a>
                    @endif
                </div>
            @endif

            <!-- Instagram Feed (official embed, individual post) -->
            @if(!empty($igShortcodes))
            <div class="mt-8">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="font-esoteric text-[10px] tracking-[0.2em] text-[#c5a455] border-b border-[#111] pb-1 font-bold flex-1">Latest on IG</h4>
                    <a href="https://www.instagram.com/blackmarch1990/" target="_blank" class="ml-2 text-gray-600 hover:text-white transition-colors" title="@blackmarch1990">
                        <i class="fa-brands fa-instagram text-sm"></i>
                    </a>
                </div>
                <div class="space-y-3">
                    @foreach($igShortcodes as $sc)
                    <div class="overflow-hidden border border-[#1a1a1a] rounded bg-black">
                        <a href="https://www.instagram.com/p/{{ $sc }}/" target="_blank" rel="noopener" title="View on Instagram" class="block">
                            <img src="https://www.instagram.com/p/{{ $sc }}/media/?size=l" alt="Instagram post" loading="lazy" class="w-full aspect-square object-cover block hover:opacity-90 transition-opacity">
                        </a>
                        <a href="https://www.instagram.com/p/{{ $sc }}/" target="_blank" rel="noopener" class="flex items-center gap-2 px-3 py-2 text-[10px] text-gray-500 hover:text-[#c5a455] transition-colors">
                            <i class="fa-brands fa-instagram"></i>
                            <span>View on Instagram</span>
                        </a>
                    </div>
                    @endforeach
                </div>
                <a href="https://www.instagram.com/blackmarch1990/" target="_blank" class="block mt-2 text-center text-[8px] font-esoteric tracking-[0.25em] text-gray-600 hover:text-[#c5a455] transition-colors uppercase">
                    Follow @blackmarch1990
                </a>
            </div>
            @endif

            <!-- Support Original Records banner -->
            <div class="mt-8 relative overflow-hidden border border-[#1a1a1a] bg-gradient-to-b from-[#0a0a0a] to-[#050505] p-4 text-center select-none">
                <div class="absolute inset-0 opacity-[0.04] pointer-events-none" style="background-image: radial-gradient(circle at 50% 40%, #8b0000 0%, transparent 60%);"></div>
                <img src="{{ asset('img/cassette-original.png') }}" alt="Vintage cassette tape"
                     class="relative w-32 mx-auto drop-shadow-[0_10px_20px_rgba(0,0,0,0.8)] hover:scale-105 hover:-rotate-2 transition-transform duration-300"
                     loading="lazy">
                <p class="relative mt-3 font-esoteric text-[9px] tracking-[0.2em] text-gray-500 uppercase leading-relaxed">
                    Tape usang mudah diputar —<br>
                    <span class="text-[#c5a455]">rekaman original tak tergantikan.</span>
                </p>
                <p class="relative mt-1.5 text-[7px] tracking-[0.3em] text-[#8b0000] uppercase font-bold">
                    Buy Original Records
                </p>
            </div>
        </aside>

        <!-- Product Grid (Drakkar style card lists) -->
        <div class="flex-grow">
            <!-- Inline Banner CTA -->
            @if(!empty($inlineBanner) && ($inlineBanner['is_active'] ?? false) && !empty($inlineBanner['image']))
                <div class="mb-8 border border-[#1a1a1a] hover:border-[#8b0000]/60 shadow-[0_0_15px_rgba(0,0,0,0.5)] transition-all duration-300">
                    @if(!empty($inlineBanner['link']))
                        <a href="{{ $inlineBanner['link'] }}" target="_blank" class="block">
                    @endif
                        <img src="{{ $inlineBanner['image'] }}" alt="{{ $inlineBanner['alt'] ?? 'Call to Action' }}" class="w-full object-cover max-h-[160px] md:max-h-[220px]">
                    @if(!empty($inlineBanner['link']))
                        </a>
                    @endif
                </div>
            @endif

            @if(!empty($inlineBanner) && ($inlineBanner['is_active'] ?? false) && !empty($inlineBanner['image']))
                <div class="mb-8 border border-[#1a1a1a] hover:border-[#8b0000]/60 shadow-[0_0_15px_rgba(0,0,0,0.5)] transition-all duration-300">
                    @if(!empty($inlineBanner['link']))
                        <a href="{{ $inlineBanner['link'] }}" target="_blank" class="block">
                    @endif
                        <img src="{{ $inlineBanner['image'] }}" alt="{{ $inlineBanner['alt'] ?? 'Call to Action' }}" class="w-full object-cover max-h-[160px] md:max-h-[220px]">
                    @if(!empty($inlineBanner['link']))
                        </a>
                    @endif
                </div>
            @endif


            @if($products->isEmpty())
                <div class="border border-[#111] bg-black py-20 px-4 text-center">
                    <i class="fa-solid fa-skull text-3xl text-gray-700 mb-3"></i>
                    <h3 class="font-esoteric text-sm tracking-widest text-gray-400 mb-1">NO RELEASES FOUND</h3>
                    <p class="text-[10px] text-gray-600">Modify search filters to discover other items.</p>
                </div>
            @else
                <!-- Drakkar style 4 columns grid on large screens -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
                    @foreach($products as $product)
                        @php
                            $isRecord = $product->category->type === 'record';
                            $primaryImg = !empty($product->media) ? $product->media[0] : 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800';
                            
                            // Format Title inside Drakkar Productions style: ARTIST – Album – FORMAT
                            if ($isRecord && !empty($product->specs['artist'])) {
                                $album = $product->specs['album'] ?? $product->name;
                                $displayTitle = strtoupper($product->specs['artist']) . ' – ' . $album;
                                // Append format
                                $formatStr = $product->specs['format'] ?? '';
                                if (!empty($formatStr)) {
                                    $displayTitle .= ' – ' . strtoupper(is_array($formatStr) ? ($formatStr[0] ?? '') : $formatStr);
                                }
                            } else {
                                $displayTitle = strtoupper($product->name);
                            }
                        @endphp
                        
                        <article class="bg-black border border-[#161616] hover:border-[#8b0000] flex flex-col justify-between group transition-colors duration-300 relative">
                            <div>
                                <!-- Image Frame (Sharp Corners, Square aspect) -->
                                <div class="relative aspect-square overflow-hidden bg-[#020202]">
                                    <img src="{{ $primaryImg }}" alt="{{ $product->name }}" class="object-cover w-full h-full opacity-80 group-hover:opacity-100 transition-opacity duration-300 mix-blend-luminosity group-hover:mix-blend-normal">
                                    
                                    <!-- Badges -->
                                    @if($product->is_sold || $product->stock == 0)
                                        <div class="absolute inset-0 bg-black/85 flex items-center justify-center">
                                            <span class="border border-[#8b0000] px-3 py-1 font-esoteric text-[10px] tracking-[0.2em] text-[#8b0000] font-black uppercase">
                                                SOLD OUT
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                <!-- Product Info -->
                                <div class="p-3 space-y-1.5">
                                    <!-- Category badge -->
                                    <span class="text-[8px] tracking-[0.15em] text-gray-600 uppercase font-esoteric block">
                                        {{ $product->category->name }}
                                    </span>
                                    
                                    <!-- Drakkar style Title: Bold, Uppercase, Sans-Serif/Serif structure -->
                                    <h3 class="text-[10px] tracking-wider text-gray-300 font-bold group-hover:text-white uppercase leading-relaxed line-clamp-3">
                                        <a href="{{ route('product.show', $product->slug) }}">
                                            {{ $displayTitle }}
                                        </a>
                                    </h3>
                                </div>
                            </div>

                            <!-- Lower Pricing Info -->
                            <div class="p-3 pt-0 flex flex-col gap-2">
                                <div class="border-t border-[#111] pt-2 flex justify-between items-center text-[10px]">
                                    <!-- Price -->
                                    <span class="font-mono-detail font-bold text-[#c5a455] glow-text-gold">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>

                                    <!-- Condition badge -->
                                    <span class="text-[8px] text-gray-500 uppercase">{{ $product->condition }}</span>
                                </div>

                                <!-- Flat Add to Cart style WhatsApp Action -->
                                @if($product->is_sold || $product->stock == 0)
                                    <span class="w-full bg-[#111] text-gray-600 text-center py-1.5 text-[8px] uppercase tracking-widest font-bold">
                                        OUT OF STOCK
                                    </span>
                                @else
                                    <a href="{{ route('product.show', $product->slug) }}" class="w-full border border-[#222] group-hover:border-[#8b0000] hover:bg-[#8b0000] hover:text-white text-gray-400 text-center py-1.5 text-[8px] uppercase tracking-widest font-bold transition-all duration-200">
                                        BUY RELIC
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div class="mt-12 border-t border-[#111] pt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</section>
@endsection
