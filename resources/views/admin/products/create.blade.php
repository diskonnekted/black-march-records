<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('TAMBAH RELIK PRODUK') }}
        </h2>
        <a href="{{ route('admin.products.index') }}" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-white transition-all duration-300">
            Kembali
        </a>
    </x-slot>

    <!-- Form container -->
    <div class="max-w-4xl mx-auto" x-data="{ 
        categoryType: 'record', 
        categoryMap: {
            @foreach($categories as $cat)
                '{{ $cat->id }}': '{{ $cat->type }}',
            @endforeach
        },
        tracks: [ { position: 'A1', title: '', duration: '' } ],
        addTrack() {
            this.tracks.push({ position: '', title: '', duration: '' });
        },
        removeTrack(index) {
            this.tracks.splice(index, 1);
        }
    }">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- General Info Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Informasi Utama</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                    <!-- Title -->
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Nama Relik / Judul Album</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <!-- Category -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Kategori</label>
                        <select name="category_id" required 
                                @change="categoryType = categoryMap[$event.target.value] || 'record'"
                                class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }} ({{ strtoupper($cat->type) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Harga (IDR)</label>
                        <input type="number" name="price" value="{{ old('price') }}" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>

                    <!-- Stock -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Stok</label>
                        <input type="number" name="stock" value="{{ old('stock', 1) }}" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>

                    <!-- Condition -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Kondisi</label>
                        <select name="condition" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                            <option value="new">New / Mint</option>
                            <option value="used">Used / Secondhand</option>
                            <option value="vintage">Vintage</option>
                            <option value="antique">Antique</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs items-center pt-2">
                    <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                        <input type="checkbox" name="is_featured" value="1" class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                        <span class="font-esoteric uppercase tracking-wider">Highlight Produk (Featured)</span>
                    </label>
                    
                    <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                        <input type="checkbox" name="is_sold" value="1" class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                        <span class="font-esoteric uppercase tracking-wider">Tandai Terjual (Sold)</span>
                    </label>
                </div>

                <div class="space-y-1.5 text-xs">
                    <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Deskripsi Relik</label>
                    <textarea name="description" rows="5" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light"></textarea>
                </div>
            </div>

            <!-- Media / Images Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000] border-b border-[#141414] pb-2 font-bold">Galeri Media</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- File Upload Option -->
                    <div class="space-y-2 text-xs">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Upload File Gambar</label>
                        <input type="file" name="media_files[]" multiple accept="image/*" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2 focus:border-[#8b0000] focus:ring-0">
                        <p class="text-gray-500 text-[10px]">Anda bisa memilih beberapa berkas gambar dari komputer Anda.</p>
                    </div>

                    <!-- URL Inputs Option -->
                    <div class="space-y-3 text-xs" x-data="{ mediaCount: 1 }">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Atau Input URL Gambar</label>
                        <template x-for="i in mediaCount">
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
                    <input type="text" name="tags" placeholder="black-metal, vinyl, rare, antique, bronze" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                </div>
            </div>

            <!-- DYNAMIC CARD 1: Music Record Specifications -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6" x-show="categoryType === 'record'">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Spesifikasi Musik (Discogs Format)</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Artist / Band</label>
                        <input type="text" name="artist" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Album Title</label>
                        <input type="text" name="album" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Record Label</label>
                        <input type="text" name="label" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Catalog Number</label>
                        <input type="text" name="catalog_number" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Released Year</label>
                        <input type="number" name="year" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Release Country</label>
                        <input type="text" name="country" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Media Grading (Goldmine)</label>
                        <input type="text" name="media_grading" placeholder="e.g. Near Mint (NM)" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Sleeve Grading (Goldmine)</label>
                        <input type="text" name="sleeve_grading" placeholder="e.g. Very Good Plus (VG+)" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Matrix / Runout Codes</label>
                        <input type="text" name="matrix_runout" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Formats (Pisahkan dengan koma)</label>
                        <input type="text" name="format" placeholder="Vinyl, LP, Album, Gatefold, Limited Edition" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Genre (Koma)</label>
                        <input type="text" name="genre" placeholder="Black Metal, Rock" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Style / Sub-genre (Koma)</label>
                        <input type="text" name="style" placeholder="Raw Black Metal, Occult Rock" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Catatan Rilisan khusus (Notes)</label>
                        <textarea name="notes" rows="2" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light"></textarea>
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
                        <input type="text" name="era" placeholder="e.g. Abad ke-19, Qing Dynasty" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Asal Negara / Wilayah</label>
                        <input type="text" name="origin" placeholder="e.g. Shanxi, China" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Material (Pisahkan dengan koma)</label>
                        <input type="text" name="material" placeholder="Bronze, Brass, Obsidian" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <!-- Dimensions -->
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Tinggi (cm)</label>
                        <input type="text" name="dimension_height" placeholder="e.g. 24.5 cm" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Lebar (cm)</label>
                        <input type="text" name="dimension_width" placeholder="e.g. 12.0 cm" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Tebal / Kedalaman (cm)</label>
                        <input type="text" name="dimension_depth" placeholder="e.g. 8.5 cm" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Berat Bersih (kg / g)</label>
                        <input type="text" name="dimension_weight" placeholder="e.g. 1.85 kg" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-mono-detail">
                    </div>
                    
                    <div class="space-y-1.5 md:col-span-2 pt-6">
                        <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                            <input type="checkbox" name="authenticity_cert" value="1" class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                            <span class="font-esoteric uppercase tracking-wider">Memiliki Sertifikat Keaslian (Certificate)</span>
                        </label>
                    </div>

                    <!-- Provenance -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Provenance / Garis Asal-usul Kepemilikan</label>
                        <textarea name="provenance" rows="2" placeholder="Didapatkan dari klenteng kuno..." class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light"></textarea>
                    </div>

                    <!-- Lore -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Signifikansi Spiritual / Ritual / Lore Okultisme</label>
                        <textarea name="spiritual_significance" rows="3" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light"></textarea>
                    </div>

                    <!-- Condition details -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Detail Kondisi Fisik & Patina Alami</label>
                        <textarea name="condition_details" rows="2" placeholder="Memiliki patina verdigris alami..." class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light"></textarea>
                    </div>

                    <!-- Care instructions -->
                    <div class="space-y-1.5 md:col-span-3">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Petunjuk Perawatan & Penempatan Altar</label>
                        <textarea name="ritual_care_instructions" rows="2" placeholder="Bersihkan hanya dengan kain halus beludru kering..." class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light"></textarea>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-esoteric-red text-xs px-8 py-3.5 rounded font-bold shadow-[0_0_15px_rgba(139,0,0,0.3)]">
                    DAFTARKAN RELIK BARU
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
