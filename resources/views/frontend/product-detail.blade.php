@extends('layouts.frontend')

@section('title', $product->name . ' - ' . $siteName)

@section('meta_description', Str::limit(strip_tags($product->description), 150))
@section('meta_image', $shareImage)

@push('meta')
    <!-- Open Graph: Product specific (link preview on WhatsApp/Telegram/FB/X) -->
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $product->name }}">
    <meta property="og:description" content="{{ Str::limit(strip_tags($product->description), 160) }}
Rp {{ number_format($product->price, 0, ',', '.') }} · {{ $product->condition }} · {{ $product->category->name }}">
    <meta property="og:url" content="{{ $productUrl }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="product:price:amount" content="{{ $product->price }}">
    <meta property="product:price:currency" content="IDR">
    <meta property="product:availability" content="{{ ($product->is_sold || $product->stock == 0) ? 'out of stock' : 'in stock' }}">
    <meta name="twitter:title" content="{{ $product->name }}">
    <meta name="twitter:description" content="{{ Str::limit(strip_tags($product->description), 160) }}">
@endpush

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12" x-data="{ activeImage: 0 }">
    <!-- Breadcrumbs -->
    <nav class="flex text-xs uppercase tracking-wider font-esoteric text-gray-500 mb-8 space-x-2">
        <a href="{{ route('home') }}" class="hover:text-white transition-colors duration-200">Catalog</a>
        <span>/</span>
        <a href="{{ route('home', ['category' => $product->category->slug]) }}" class="hover:text-white transition-colors duration-200">{{ $product->category->name }}</a>
        <span>/</span>
        <span class="text-gray-400 font-bold truncate">{{ $product->name }}</span>
    </nav>

    <!-- Main Detail Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left: Image Gallery (5 cols) -->
        <div class="lg:col-span-5 space-y-4">
            @php
                $media = !empty($product->media) ? $product->media : ['https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800'];
            @endphp
            
            <!-- Main Preview Frame -->
            <div class="relative aspect-square bg-black border border-[#141414] rounded overflow-hidden flex items-center justify-center vintage-frame">
                <img :src="'{{ $media[0] }}'" x-show="activeImage === 0" class="object-cover w-full h-full opacity-90 mix-blend-luminosity hover:mix-blend-normal transition-all duration-300">
                @foreach($media as $idx => $url)
                    @if($idx > 0)
                        <img src="{{ $url }}" x-show="activeImage === {{ $idx }}" class="object-cover w-full h-full opacity-90 mix-blend-luminosity hover:mix-blend-normal transition-all duration-300" style="display: none;">
                    @endif
                @endforeach

                @if($product->is_sold || $product->stock == 0)
                    <div class="absolute inset-0 bg-black/75 flex items-center justify-center backdrop-blur-xs">
                        <span class="border border-[#8b0000] px-6 py-3 font-esoteric text-lg tracking-[0.25em] text-[#8b0000] font-black uppercase rounded shadow-[0_0_15px_rgba(139,0,0,0.5)]">
                            SOLD OUT
                        </span>
                    </div>
                @endif
            </div>

            <!-- Thumbnail Grid -->
            @if(count($media) > 1)
                <div class="grid grid-cols-5 gap-2">
                    @foreach($media as $idx => $url)
                        <button @click="activeImage = {{ $idx }}" 
                                class="aspect-square border rounded overflow-hidden transition-all duration-200 bg-black"
                                :class="activeImage === {{ $idx }} ? 'border-[#8b0000] shadow-[0_0_8px_rgba(139,0,0,0.4)]' : 'border-[#141414] hover:border-gray-500'">
                            <img src="{{ $url }}" class="object-cover w-full h-full opacity-70 hover:opacity-100 mix-blend-luminosity">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Info Panel (7 cols) -->
        <div class="lg:col-span-7 space-y-6">
            <!-- Header metadata -->
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-esoteric text-[#c5a455] font-bold uppercase tracking-wider">
                        {{ $product->category->name }}
                    </span>
                    <span class="text-[10px] text-gray-500 border border-[#1a1a1a] px-2 py-0.5 rounded uppercase">
                        Kondisi: {{ $product->condition }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-esoteric font-bold text-white tracking-wide">
                    {{ $product->name }}
                </h1>
            </div>

            <!-- Pricing & Stock -->
            <div class="flex items-center space-x-6 py-4 border-y border-[#141414]">
                <div>
                    <span class="text-[10px] text-gray-600 block uppercase tracking-wider">PRICE</span>
                    <span class="text-2xl font-mono-detail font-bold text-[#c5a455] glow-text-gold">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </span>
                </div>
                <div class="border-l border-[#141414] pl-6">
                    <span class="text-[10px] text-gray-600 block uppercase tracking-wider">AVAILABILITY</span>
                    @if($product->is_sold || $product->stock == 0)
                        <span class="text-xs text-[#8b0000] font-bold uppercase tracking-wider">Sold Out</span>
                    @else
                        <span class="text-xs text-emerald-500 font-bold uppercase tracking-wider">In Stock ({{ $product->stock }} item)</span>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="space-y-2">
                <h3 class="font-esoteric text-xs uppercase text-gray-400 tracking-wider font-bold">DESKRIPSI</h3>
                <p class="text-sm text-gray-300 leading-relaxed font-light font-sans whitespace-pre-line">
                    {{ $product->description }}
                </p>
            </div>

            <!-- WhatsApp BUY CTA -->
            <div class="pt-4">
                @if($product->is_sold || $product->stock == 0)
                    <button disabled class="w-full sm:w-auto bg-[#141414] border border-[#2a2a2a] text-gray-600 font-esoteric tracking-widest text-sm px-8 py-4 rounded cursor-not-allowed uppercase font-bold">
                        OUT OF STOCK
                    </button>
                @else
                    <a href="{{ $whatsappUrl }}" target="_blank" class="inline-flex items-center justify-center space-x-3 w-full sm:w-auto btn-esoteric-red text-sm px-8 py-4 rounded font-bold shadow-[0_0_20px_rgba(139,0,0,0.25)]">
                        <i class="fab fa-whatsapp text-lg"></i>
                        <span>BELI VIA WHATSAPP</span>
                    </a>
                    <p class="text-[10px] text-gray-500 mt-2 italic">Menghubungi seller diskonnekted via WhatsApp dengan format pesan otomatis lengkap.</p>
                @endif
            </div>

            <!-- Share to Social Media -->
            <div class="pt-2 border-t border-[#141414]" x-data="{
                    shareOpen: false,
                    copied: false,
                    url: '{{ $productUrl }}',
                    net(name) {
                        const u = encodeURIComponent(this.url);
                        const t = encodeURIComponent('{{ $product->name }} — Rp {{ number_format($product->price, 0, ',', '.') }} | Black March');
                        const map = {
                            wa:   'https://wa.me/?text=' + t + '%20' + u,
                            fb:   'https://www.facebook.com/sharer/sharer.php?u=' + u,
                            x:    'https://twitter.com/intent/tweet?text=' + t + '&url=' + u,
                            tg:   'https://t.me/share/url?url=' + u + '&text=' + t,
                            rd:   'https://www.reddit.com/submit?url=' + u + '&title=' + t,
                            pin:  'https://pinterest.com/pin/create/button/?url=' + u + '&media=' + encodeURIComponent('{{ $shareImage }}') + '&description=' + t,
                            em:   'mailto:?subject=' + t + '&body=' + u
                        };
                        window.open(map[name], '_blank', 'width=600,height=550');
                        this.shareOpen = false;
                    },
                    async copyLink() {
                        try { await navigator.clipboard.writeText(this.url); }
                        catch(e) {
                            const ta = document.createElement('textarea');
                            ta.value = this.url; document.body.appendChild(ta);
                            ta.select(); document.execCommand('copy'); ta.remove();
                        }
                        this.copied = true;
                        setTimeout(() => this.copied = false, 2000);
                    }
                }">
                <div class="flex flex-wrap items-center gap-2 mt-4">
                    <span class="text-[10px] text-gray-600 uppercase tracking-wider font-esoteric mr-1">Share:</span>

                    <!-- Quick icons always visible -->
                    <button @click="net('wa')" class="w-8 h-8 flex items-center justify-center border border-[#1a1a1a] text-[#25D366] hover:border-[#25D366] hover:bg-[#25D366]/10 transition-colors rounded" title="Share to WhatsApp">
                        <i class="fab fa-whatsapp text-sm"></i>
                    </button>
                    <button @click="net('fb')" class="w-8 h-8 flex items-center justify-center border border-[#1a1a1a] text-[#1877F2] hover:border-[#1877F2] hover:bg-[#1877F2]/10 transition-colors rounded" title="Share to Facebook">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </button>
                    <button @click="net('x')" class="w-8 h-8 flex items-center justify-center border border-[#1a1a1a] text-gray-300 hover:border-white hover:bg-white/10 transition-colors rounded" title="Share to X / Twitter">
                        <i class="fa-brands fa-x-twitter text-sm"></i>
                    </button>
                    <button @click="net('tg')" class="w-8 h-8 flex items-center justify-center border border-[#1a1a1a] text-[#26A5E4] hover:border-[#26A5E4] hover:bg-[#26A5E4]/10 transition-colors rounded" title="Share to Telegram">
                        <i class="fab fa-telegram-plane text-sm"></i>
                    </button>

                    <!-- More dropdown -->
                    <div class="relative">
                        <button @click="shareOpen = !shareOpen" class="w-8 h-8 flex items-center justify-center border border-[#1a1a1a] text-gray-500 hover:border-[#8b0000] hover:text-white transition-colors rounded" title="More options">
                            <i class="fa-solid fa-ellipsis text-sm"></i>
                        </button>
                        <div x-show="shareOpen" @click.outside="shareOpen = false" x-transition
                             class="absolute left-0 top-9 z-30 w-44 bg-[#0a0a0a] border border-[#2a2a2a] shadow-2xl rounded overflow-hidden">
                            <button @click="net('rd')" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-gray-400 hover:bg-[#8b0000]/20 hover:text-white transition-colors">
                                <i class="fab fa-reddit-alien w-4"></i> Reddit
                            </button>
                            <button @click="net('pin')" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-gray-400 hover:bg-[#8b0000]/20 hover:text-white transition-colors">
                                <i class="fab fa-pinterest w-4"></i> Pinterest
                            </button>
                            <button @click="net('em')" class="w-full flex items-center gap-2 px-3 py-2 text-xs text-gray-400 hover:bg-[#8b0000]/20 hover:text-white transition-colors">
                                <i class="fa-solid fa-envelope w-4"></i> Email
                            </button>
                        </div>
                    </div>

                    <!-- Copy link -->
                    <button @click="copyLink"
                            class="ml-auto inline-flex items-center gap-2 px-3 py-1.5 border text-[11px] font-mono transition-all rounded"
                            :class="copied ? 'border-emerald-600 text-emerald-400 bg-emerald-500/10' : 'border-[#1a1a1a] text-gray-500 hover:border-[#c5a455] hover:text-[#c5a455]'">
                        <i class="text-xs" :class="copied ? 'fa-solid fa-check' : 'fa-solid fa-link'"></i>
                        <span x-text="copied ? 'Link tersalin!' : 'Copy Link'"></span>
                    </button>
                </div>
            </div>

        </div>

    </div>

    <!-- Specifications Detail Tabs Section -->
    <div class="mt-16 border-t border-[#141414] pt-12">
        <h2 class="font-esoteric text-lg uppercase tracking-widest text-white border-b border-[#8b0000] pb-2 mb-8 font-bold inline-block">
            SPESIFIKASI DETAIL
        </h2>

        @if($product->category->type === 'record')
            <!-- MUSIC RECORD SPECIFICATIONS (Discogs Standard) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Metadata table -->
                <div class="space-y-4">
                    <h3 class="font-esoteric text-xs uppercase tracking-wider text-[#c5a455] font-bold">RILIS & IDENTIFIER</h3>
                    
                    <div class="border border-[#141414] rounded overflow-hidden text-xs bg-[#090909]">
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Artist</span>
                            <span class="col-span-2 text-gray-300 font-bold">{{ $product->specs['artist'] ?? '-' }}</span>
                        </div>
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Album Title</span>
                            <span class="col-span-2 text-gray-300 font-bold italic">{{ $product->specs['album'] ?? '-' }}</span>
                        </div>
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Record Label</span>
                            <span class="col-span-2 text-gray-300">{{ $product->specs['label'] ?? '-' }}</span>
                        </div>
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Catalog #</span>
                            <span class="col-span-2 text-gray-300 font-mono-detail">{{ $product->specs['catalog_number'] ?? '-' }}</span>
                        </div>
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Released Year</span>
                            <span class="col-span-2 text-gray-300">{{ $product->specs['year'] ?? '-' }} ({{ $product->specs['country'] ?? '-' }})</span>
                        </div>
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Format</span>
                            <span class="col-span-2 text-gray-300 flex flex-wrap gap-1">
                                @if(!empty($product->specs['format']))
                                    @foreach($product->specs['format'] as $fmt)
                                        <span class="bg-[#141414] border border-[#2a2a2a] px-1.5 py-0.5 rounded text-[10px]">{{ $fmt }}</span>
                                    @endforeach
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Genre & Style</span>
                            <span class="col-span-2 text-gray-300">
                                @if(!empty($product->specs['genre']))
                                    {{ implode(', ', $product->specs['genre']) }}
                                @endif
                                @if(!empty($product->specs['style']))
                                    <span class="text-gray-500">({{ implode(', ', $product->specs['style']) }})</span>
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Grading (Media/Sleeve)</span>
                            <span class="col-span-2 text-gray-300 font-bold">
                                <span class="text-emerald-500">{{ $product->specs['media_grading'] ?? '-' }}</span> / 
                                <span class="text-blue-400">{{ $product->specs['sleeve_grading'] ?? '-' }}</span>
                            </span>
                        </div>
                        @php
                            $identifiers = $product->specs['identifiers'] ?? [];
                            $matrix = $product->specs['matrix_runout'] ?? null;
                        @endphp
                        @if(!empty($identifiers))
                            @foreach($identifiers as $idf)
                                <div class="grid grid-cols-3 border-b border-[#141414] p-3">
                                    <span class="text-gray-500 font-esoteric uppercase tracking-wider">{{ $idf['type'] ?? 'Identifier' }}</span>
                                    <span class="col-span-2 text-gray-400 font-mono-detail">{{ $idf['value'] ?? '-' }}</span>
                                </div>
                            @endforeach
                        @elseif(!empty($matrix))
                            <div class="grid grid-cols-3 p-3">
                                <span class="text-gray-500 font-esoteric uppercase tracking-wider font-mono-detail">Matrix / Runout</span>
                                <span class="col-span-2 text-gray-400 font-mono-detail">{{ $matrix }}</span>
                            </div>
                        @else
                            <div class="grid grid-cols-3 p-3">
                                <span class="text-gray-500 font-esoteric uppercase tracking-wider font-mono-detail">Matrix / Runout</span>
                                <span class="col-span-2 text-gray-400 font-mono-detail">-</span>
                            </div>
                        @endif
                    </div>

                    @if(!empty($product->specs['notes']))
                        <div class="border border-[#141414] rounded p-4 bg-[#090909]">
                            <h4 class="font-esoteric text-[10px] text-gray-500 uppercase tracking-widest mb-1">NOTES</h4>
                            <p class="text-xs text-gray-400 italic font-light leading-relaxed">{{ $product->specs['notes'] }}</p>
                        </div>
                    @endif
                </div>

                <!-- Tracklist Table -->
                <div class="space-y-4">
                    <h3 class="font-esoteric text-xs uppercase tracking-wider text-[#8b0000] font-bold">TRACKLIST</h3>
                    
                    @if(!empty($product->specs['tracklist']))
                        <div class="border border-[#141414] rounded overflow-hidden text-xs bg-[#090909]">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-[#141414] border-b border-[#2a2a2a]">
                                        <th class="p-3 text-[10px] font-esoteric text-gray-500 tracking-wider w-16">POS</th>
                                        <th class="p-3 text-[10px] font-esoteric text-gray-500 tracking-wider">TRACK TITLE</th>
                                        <th class="p-3 text-[10px] font-esoteric text-gray-500 tracking-wider w-20 text-right">TIME</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($product->specs['tracklist'] as $track)
                                        <tr class="border-b border-[#141414] hover:bg-black/40 transition-colors duration-150">
                                            <td class="p-3 font-mono-detail text-gray-500 font-bold">{{ $track['position'] ?? '' }}</td>
                                            <td class="p-3 text-gray-300">{{ $track['title'] ?? '' }}</td>
                                            <td class="p-3 font-mono-detail text-gray-500 text-right">{{ $track['duration'] ?? '' }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-xs text-gray-600 italic">No tracklist available.</p>
                    @endif
                </div>
            </div>
        @else
            <!-- ANTIQUE & ESOTERICA SPECIFICATIONS (Museum Standard) -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Physical details card -->
                <div class="space-y-4 lg:col-span-1">
                    <h3 class="font-esoteric text-xs uppercase tracking-wider text-[#c5a455] font-bold">PROFIL ARTEFAK</h3>
                    
                    <div class="border border-[#141414] rounded overflow-hidden text-xs bg-[#090909]">
                        <div class="grid grid-cols-2 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Era / Abad</span>
                            <span class="text-gray-300 font-bold">{{ $product->specs['era'] ?? '-' }}</span>
                        </div>
                        <div class="grid grid-cols-2 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Asal Wilayah</span>
                            <span class="text-gray-300">{{ $product->specs['origin'] ?? '-' }}</span>
                        </div>
                        <div class="grid grid-cols-2 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Material Utama</span>
                            <span class="text-gray-300">
                                @if(!empty($product->specs['material']))
                                    {{ implode(', ', $product->specs['material']) }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-2 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Dimensi (T x L x T)</span>
                            <span class="text-gray-300 font-mono-detail">
                                @if(!empty($product->specs['dimensions']))
                                    {{ $product->specs['dimensions']['height'] ?? '' }} x {{ $product->specs['dimensions']['width'] ?? '' }} x {{ $product->specs['dimensions']['depth'] ?? '' }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-2 border-b border-[#141414] p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Berat Bersih</span>
                            <span class="text-gray-300 font-mono-detail">
                                @if(!empty($product->specs['dimensions']['weight']))
                                    {{ $product->specs['dimensions']['weight'] }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="grid grid-cols-2 p-3">
                            <span class="text-gray-500 font-esoteric uppercase tracking-wider">Sertifikat Galeri</span>
                            <span class="text-gray-300 font-bold uppercase tracking-wider text-[10px] {{ ($product->specs['authenticity_cert'] ?? false) ? 'text-emerald-500' : 'text-gray-500' }}">
                                {{ ($product->specs['authenticity_cert'] ?? false) ? 'Tersedia' : 'Tidak Ada' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Significance and lore (Col span 2) -->
                <div class="lg:col-span-2 space-y-6">
                    @if(!empty($product->specs['provenance']))
                    <div class="space-y-2">
                        <h3 class="font-esoteric text-xs uppercase tracking-wider text-[#8b0000] font-bold">PROVENANCE / ASAL-USUL</h3>
                        <p class="text-xs text-gray-400 font-light leading-relaxed bg-[#090909] border border-[#141414] p-4 rounded italic">
                            "{{ $product->specs['provenance'] }}"
                        </p>
                    </div>
                    @endif

                    @if(!empty($product->specs['spiritual_significance']))
                    <div class="space-y-2">
                        <h3 class="font-esoteric text-xs uppercase tracking-wider text-[#c5a455] font-bold">SIGNIFIKANSI SPIRITUAL & OKULTISME</h3>
                        <p class="text-sm text-gray-300 font-light leading-relaxed font-sans">
                            {{ $product->specs['spiritual_significance'] }}
                        </p>
                    </div>
                    @endif

                    @if(!empty($product->specs['condition_details']))
                    <div class="space-y-2">
                        <h3 class="font-esoteric text-xs uppercase tracking-wider text-gray-500 font-bold">DETAIL FISIK & PATINA</h3>
                        <p class="text-xs text-gray-400 font-light leading-relaxed">
                            {{ $product->specs['condition_details'] }}
                        </p>
                    </div>
                    @endif

                    @if(!empty($product->specs['ritual_care_instructions']))
                    <div class="space-y-2">
                        <h3 class="font-esoteric text-xs uppercase tracking-wider text-gray-500 font-bold">PETUNJUK PENEMPATAN & PERAWATAN</h3>
                        <p class="text-xs text-gray-400 font-light leading-relaxed bg-[#111] border border-[#2a2a2a]/30 p-4 rounded">
                            <i class="fa fa-info-circle text-[#c5a455] mr-2"></i>{{ $product->specs['ritual_care_instructions'] }}
                        </p>
                    </div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Music Preview (YouTube embeds from Discogs) -->
    @if(!empty($product->specs['videos']))
        <div class="mt-16 border-t border-[#141414] pt-12" x-data="{ playing: false, activeVideo: null, currentSrc: '' }">
            <h2 class="font-esoteric text-lg uppercase tracking-widest text-white border-b border-[#8b0000] pb-2 mb-8 font-bold inline-flex items-center gap-3">
                <i class="fa-solid fa-play text-[#8b0000]"></i> PREVIEW MUSIC
            </h2>

            @php
                $videos = array_slice($product->specs['videos'], 0, 3);
                $first = $videos[0] ?? null;
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Main embed area: full-width landscape -->
                <div class="lg:col-span-12 relative border border-[#1a1a1a] bg-black w-full" style="aspect-ratio: 16 / 9;" x-ref="videobox">
                    @if($first)
                        @php preg_match('/(?:v=|youtu\.be\/)([\w-]{11})/', $first['url'], $m); $fid = $m[1] ?? ''; @endphp
                        {{-- Click-to-play facade: thumbnail only, iframe loads on click (fast page load) --}}
                        <button x-show="!playing" @click="playing = true; currentSrc = 'https://www.youtube-nocookie.com/embed/{{ $fid }}?autoplay=1'" class="absolute inset-0 group/vid w-full">
                            <img src="https://i.ytimg.com/vi/{{ $fid }}/maxresdefault.jpg"
                                 onerror="this.onerror=null;this.src='https://i.ytimg.com/vi/{{ $fid }}/hqdefault.jpg'"
                                 alt="{{ $first['title'] }}" class="w-full h-full object-cover opacity-70 group-hover/vid:opacity-90 transition-opacity duration-300">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-20 h-14 bg-[#8b0000] group-hover/vid:bg-[#c00000] transition-colors flex items-center justify-center shadow-[0_0_25px_rgba(139,0,0,0.5)]">
                                    <i class="fa-solid fa-play text-white text-2xl ml-0.5"></i>
                                </div>
                            </div>
                        </button>
                        {{-- x-if recreates the iframe fresh on every src change -> reliable reload & audio --}}
                        <template x-if="playing && currentSrc">
                            <iframe class="absolute inset-0 w-full h-full"
                                    :src="currentSrc"
                                    frameborder="0" allow="autoplay; encrypted-media; fullscreen" allowfullscreen></iframe>
                        </template>
                        {{-- Stop button overlay --}}
                        <button x-show="playing" x-transition.opacity
                                @click="playing = false; activeVideo = null; currentSrc = ''"
                                class="absolute top-2 right-2 z-10 w-9 h-9 flex items-center justify-center bg-black/80 border border-[#2a2a2a] text-gray-400 hover:text-white hover:border-[#8b0000] hover:bg-[#8b0000]/20 transition-all backdrop-blur-sm"
                                title="Stop preview" aria-label="Stop preview">
                            <i class="fa-solid fa-stop text-xs"></i>
                        </button>
                    @endif
                </div>

                <!-- Track selector / caption -->
                <div class="lg:col-span-12 flex flex-wrap items-center justify-between gap-3">
                    @if(count($videos) > 1)
                        <div class="flex flex-wrap gap-2">
                            @foreach($videos as $i => $vid)
                                @php preg_match('/(?:v=|youtu\.be\/)([\w-]{11})/', $vid['url'], $vm); $yid = $vm[1] ?? ''; @endphp
                                <button @click="playing = true; activeVideo = {{ $i }}; currentSrc = 'https://www.youtube-nocookie.com/embed/{{ $yid }}?autoplay=1'"
                                    class="inline-flex items-center gap-2 px-3 py-2 border text-left text-xs transition-colors"
                                    :class="activeVideo === {{ $i }} ? 'border-[#8b0000] bg-[#8b0000]/10 text-white' : 'border-[#1a1a1a] text-gray-500 hover:border-[#333] hover:text-gray-300'">
                                    <i class="text-[10px] text-[#8b0000]" :class="activeVideo === {{ $i }} && playing ? 'fa-solid fa-volume-high' : 'fa-solid fa-play'"></i>
                                    <span class="truncate">{{ $vid['title'] }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                    <p class="text-[9px] text-gray-700 italic">Preview via YouTube · Full release available on official channels</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Related Products -->
    @if(!$relatedProducts->isEmpty())
        <div class="mt-20 border-t border-[#141414] pt-12">
            <h2 class="font-esoteric text-lg uppercase tracking-widest text-[#c5a455] mb-8 font-bold">
                RELIK TERKAIT
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $rel)
                    @php
                        $relImg = !empty($rel->media) ? $rel->media[0] : 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800';
                    @endphp
                    <div class="esoteric-card esoteric-border rounded overflow-hidden flex flex-col group relative">
                        <div class="relative aspect-square overflow-hidden bg-black vintage-frame">
                            <img src="{{ $relImg }}" class="object-cover w-full h-full opacity-70 group-hover:opacity-100 group-hover:scale-105 transition-all duration-300 mix-blend-luminosity group-hover:mix-blend-normal">
                        </div>
                        <div class="p-4 space-y-3">
                            <h4 class="font-esoteric text-xs font-bold text-gray-300 group-hover:text-white line-clamp-1">
                                <a href="{{ route('product.show', $rel->slug) }}">{{ $rel->name }}</a>
                            </h4>
                            <div class="flex justify-between items-center pt-2 border-t border-[#141414]">
                                <span class="text-xs font-mono-detail text-[#c5a455]">
                                    Rp {{ number_format($rel->price, 0, ',', '.') }}
                                </span>
                                <a href="{{ route('product.show', $rel->slug) }}" class="text-[9px] uppercase font-esoteric border border-[#1a1a1a] hover:border-[#8b0000] px-2 py-1 text-gray-400 hover:text-white rounded">
                                    LIHAT
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</section>
@endsection
