<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('EDIT RELIK PRODUK') }}
        </h2>
        <a href="{{ route('admin.products.index') }}" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-white transition-all duration-300">
            Kembali
        </a>
    </x-slot>

    <!-- Form container -->
    <div class="max-w-4xl mx-auto" x-data="{ 
        categoryType: '{{ $product->category->type }}', 
        categoryMap: {
            @foreach($categories as $cat)
                '{{ $cat->id }}': '{{ $cat->type }}',
            @endforeach
        },
        tracks: [
            @if(!empty($product->specs['tracklist']))
                @foreach($product->specs['tracklist'] as $track)
                    { position: '{{ $track['position'] ?? '' }}', title: '{{ $track['title'] ?? '' }}', duration: '{{ $track['duration'] ?? '' }}' },
                @endforeach
            @else
                { position: 'A1', title: '', duration: '' }
            @endif
        ],
        addTrack() {
            this.tracks.push({ position: '', title: '', duration: '' });
        },
        removeTrack(index) {
            this.tracks.splice(index, 1);
        }
    }">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            @method('PUT')
            
            <!-- General Info Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Informasi Utama</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                    <!-- Title -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Nama Relik / Judul Album</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <!-- Category -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Kategori</label>
                        <select name="category_id" required 
                                @change="categoryType = categoryMap[$event.target.value] || 'record'"
                                class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Harga (IDR)</label>
                        <input type="number" name="price" value="{{ old('price', (int)$product->price) }}" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>

                    <!-- Stock -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>

                    <!-- Condition -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Kondisi</label>
                        <select name="condition" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                            <option value="new" {{ $product->condition === 'new' ? 'selected' : '' }}>New / Mint</option>
                            <option value="used" {{ $product->condition === 'used' ? 'selected' : '' }}>Used / Secondhand</option>
                            <option value="vintage" {{ $product->condition === 'vintage' ? 'selected' : '' }}>Vintage</option>
                            <option value="antique" {{ $product->condition === 'antique' ? 'selected' : '' }}>Antique</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs items-center pt-2">
                    <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                        <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                        <span class="font-esoteric uppercase tracking-wider">Highlight Produk (Featured)</span>
                    </label>
                    
                    <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                        <input type="checkbox" name="is_sold" value="1" {{ $product->is_sold ? 'checked' : '' }} class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                        <span class="font-esoteric uppercase tracking-wider">Tandai Terjual (Sold)</span>
                    </label>
                </div>

                <div class="space-y-1.5 text-xs">
                    <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Deskripsi Relik</label>
                    <textarea name="description" rows="5" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <!-- Media / Images Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000] border-b border-[#141414] pb-2 font-bold">Galeri Media</h3>
                
                @if(!empty($product->media))
                    <div class="space-y-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric text-xs">Gambar Saat Ini</label>
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-4">
                            @foreach($product->media as $mUrl)
                                <div class="relative group aspect-square rounded border border-[#1a1a1a] overflow-hidden bg-[#0d0d0d]">
                                    <img src="{{ $mUrl }}" alt="Media" class="w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-1">
                                        <span class="text-[9px] text-gray-300 break-all text-center">{{ basename($mUrl) }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-[#141414]">
                    <!-- File Upload Option -->
                    <div class="space-y-2 text-xs">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Upload File Gambar Baru</label>
                        <input type="file" name="media_files[]" multiple accept="image/*" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2 focus:border-[#8b0000] focus:ring-0">
                        <p class="text-gray-500 text-[10px]">Anda bisa memilih beberapa berkas gambar baru dari komputer Anda.</p>
                    </div>

                    <!-- URL Inputs Option -->
                    <div class="space-y-3 text-xs" x-data="{ mediaCount: {{ max(1, count($product->media ?? [])) }} }">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Edit / Tambah URL Gambar</label>
                        @foreach($product->media ?? [] as $mIndex => $mUrl)
                            <div class="flex space-x-2">
                                <input type="url" name="media[]" value="{{ $mUrl }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                            </div>
                        @endforeach
                        <template x-for="i in (mediaCount - {{ count($product->media ?? []) }})">
                            <div class="flex space-x-2">
                                <input type="url" name="media[]" placeholder="https://images.unsplash.com/photo-xxx" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                            </div>
                        </template>
                        <button type="button" @click="mediaCount++" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-white transition-colors duration-200">
                            + Tambah Kolom URL Gambar
                        </button>
                    </div>
                </div>
            </div>

            <!-- Tags Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-4">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Tags</h3>
                <div class="space-y-1.5 text-xs">
                    <label class="text-gray-500 uppercase tracking-wider block">Daftar Tags (Pisahkan dengan koma)</label>
                    <input type="text" name="tags" value="{{ old('tags', !empty($product->tags) ? implode(', ', $product->tags) : '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                </div>
            </div>

            <!-- DYNAMIC CARD 1: Music Record Specifications -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6" x-show="categoryType === 'record'">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Spesifikasi Musik (Discogs Format)</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Artist / Band</label>
                        <input type="text" name="artist" value="{{ old('artist', $product->specs['artist'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Album Title</label>
                        <input type="text" name="album" value="{{ old('album', $product->specs['album'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Record Label</label>
                        <input type="text" name="label" value="{{ old('label', $product->specs['label'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Catalog Number</label>
                        <input type="text" name="catalog_number" value="{{ old('catalog_number', $product->specs['catalog_number'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Released Year</label>
                        <input type="number" name="year" value="{{ old('year', $product->specs['year'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Release Country</label>
                        <input type="text" name="country" value="{{ old('country', $product->specs['country'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Media Grading (Goldmine)</label>
                        <input type="text" name="media_grading" value="{{ old('media_grading', $product->specs['media_grading'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Sleeve Grading (Goldmine)</label>
                        <input type="text" name="sleeve_grading" value="{{ old('sleeve_grading', $product->specs['sleeve_grading'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Matrix / Runout Codes</label>
                        <input type="text" name="matrix_runout" value="{{ old('matrix_runout', $product->specs['matrix_runout'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Formats (Pisahkan dengan koma)</label>
                        <input type="text" name="format" value="{{ old('format', !empty($product->specs['format']) ? implode(', ', $product->specs['format']) : '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Genre (Koma)</label>
                        <input type="text" name="genre" value="{{ old('genre', !empty($product->specs['genre']) ? implode(', ', $product->specs['genre']) : '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Style / Sub-genre (Koma)</label>
                        <input type="text" name="style" value="{{ old('style', !empty($product->specs['style']) ? implode(', ', $product->specs['style']) : '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Catatan Rilisan khusus (Notes)</label>
                        <textarea name="notes" rows="2" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('notes', $product->specs['notes'] ?? '') }}</textarea>
                    </div>
                </div>

                <!-- Tracklist Creator -->
                <div class="space-y-4 pt-4 border-t border-[#141414]">
                    <h4 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000] font-bold">Tracklist Lagu</h4>
                    <div class="space-y-3">
                        <template x-for="(track, index) in tracks" :key="index">
                            <div class="flex items-center space-x-2">
                                <input type="text" :name="`tracklist[${index}][position]`" x-model="track.position" placeholder="A1" class="w-16 bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-2 py-1.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail text-center">
                                <input type="text" :name="`tracklist[${index}][title]`" x-model="track.title" placeholder="Judul Track" class="flex-grow bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-1.5 focus:border-[#8b0000] focus:ring-0 text-xs">
                                <input type="text" :name="`tracklist[${index}][duration]`" x-model="track.duration" placeholder="5:47" class="w-20 bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-2 py-1.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail text-center">
                                <button type="button" @click="removeTrack(index)" class="text-red-500 hover:text-red-400 p-2">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </div>
                        </template>
                        <button type="button" @click="addTrack" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-white transition-colors duration-200">
                            + Tambah Track
                        </button>
                    </div>
                </div>
            </div>

            <!-- DYNAMIC CARD 2: Antique & Esotica Specifications -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6" x-show="categoryType === 'antique'">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Spesifikasi Barang Antik (Museum Format)</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Era / Estimasi Umur</label>
                        <input type="text" name="era" value="{{ old('era', $product->specs['era'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Asal Negara / Wilayah</label>
                        <input type="text" name="origin" value="{{ old('origin', $product->specs['origin'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Material (Pisahkan dengan koma)</label>
                        <input type="text" name="material" value="{{ old('material', !empty($product->specs['material']) ? implode(', ', $product->specs['material']) : '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <!-- Dimensions -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Tinggi (cm)</label>
                        <input type="text" name="dimension_height" value="{{ old('dimension_height', $product->specs['dimensions']['height'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Lebar (cm)</label>
                        <input type="text" name="dimension_width" value="{{ old('dimension_width', $product->specs['dimensions']['width'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Tebal / Kedalaman (cm)</label>
                        <input type="text" name="dimension_depth" value="{{ old('dimension_depth', $product->specs['dimensions']['depth'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Berat Bersih (kg / g)</label>
                        <input type="text" name="dimension_weight" value="{{ old('dimension_weight', $product->specs['dimensions']['weight'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    
                    <div class="space-y-1.5 md:col-span-2 pt-6">
                        <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                            <input type="checkbox" name="authenticity_cert" value="1" {{ ($product->specs['authenticity_cert'] ?? false) ? 'checked' : '' }} class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                            <span class="font-esoteric uppercase tracking-wider">Memiliki Sertifikat Keaslian (Certificate)</span>
                        </label>
                    </div>

                    <!-- Provenance -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Provenance / Garis Asal-usul Kepemilikan</label>
                        <textarea name="provenance" rows="2" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('provenance', $product->specs['provenance'] ?? '') }}</textarea>
                    </div>

                    <!-- Lore -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Signifikansi Spiritual / Ritual / Lore Okultisme</label>
                        <textarea name="spiritual_significance" rows="3" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('spiritual_significance', $product->specs['spiritual_significance'] ?? '') }}</textarea>
                    </div>

                    <!-- Condition details -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Detail Kondisi Fisik & Patina Alami</label>
                        <textarea name="condition_details" rows="2" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('condition_details', $product->specs['condition_details'] ?? '') }}</textarea>
                    </div>

                    <!-- Care instructions -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Petunjuk Perawatan & Penempatan Altar</label>
                        <textarea name="ritual_care_instructions" rows="2" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('ritual_care_instructions', $product->specs['ritual_care_instructions'] ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-esoteric-red text-xs px-8 py-3.5 rounded font-bold shadow-[0_0_15px_rgba(139,0,0,0.3)]">
                    PERBARUI RELIK PRODUK
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
