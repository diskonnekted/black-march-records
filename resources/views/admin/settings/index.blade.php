<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('PENGATURAN TOKO') }}
        </h2>
    </x-slot>

    <div class="max-w-4xl mx-auto">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- Site Identity Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Identitas Toko</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Nama Toko</label>
                        <input type="text" name="site_name" value="{{ old('site_name', $siteName) }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Nomor WhatsApp (Format Kode Negara: 62xxxx)</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $whatsappNumber) }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Tagline Toko</label>
                        <input type="text" name="theme_config[tagline]" value="{{ old('theme_config.tagline', $themeConfig['tagline'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                </div>
            </div>

            <!-- Social Links Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000] border-b border-[#141414] pb-2 font-bold">Link Media Sosial & Katalog External</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric"><i class="fab fa-instagram mr-1.5"></i> Instagram Link</label>
                        <input type="text" name="social_links[instagram]" value="{{ old('social_links.instagram', $socialLinks['instagram'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric"><i class="fas fa-compact-disc mr-1.5"></i> Discogs Profile Link</label>
                        <input type="text" name="social_links[discogs]" value="{{ old('social_links.discogs', $socialLinks['discogs'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric"><i class="fa fa-shopping-bag mr-1.5"></i> Tokopedia Link</label>
                        <input type="text" name="social_links[tokopedia]" value="{{ old('social_links.tokopedia', $socialLinks['tokopedia'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                </div>
            </div>

            <!-- Inline Banner CTA Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000] border-b border-[#141414] pb-2 font-bold">Inline Banner CTA (Landscape)</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">URL Gambar Banner (Format Lanskap)</label>
                        <input type="text" name="inline_banner[image]" value="{{ old('inline_banner.image', $inlineBanner['image'] ?? '') }}" placeholder="e.g. /img/custom_cta_banner.jpg" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 mb-2">
                        <label class="text-gray-500 block mb-1">ATAU Upload File Gambar Baru:</label>
                        <input type="file" name="inline_banner_file" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Link Target Klik Banner</label>
                        <input type="text" name="inline_banner[link]" value="{{ old('inline_banner.link', $inlineBanner['link'] ?? '') }}" placeholder="https://..." class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Alt Teks / Deskripsi Singkat</label>
                        <input type="text" name="inline_banner[alt]" value="{{ old('inline_banner.alt', $inlineBanner['alt'] ?? '') }}" placeholder="Promo rilis vinyl terbaru..." class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5 md:col-span-2 pt-2">
                        <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                            <input type="checkbox" name="inline_banner[is_active]" value="1" {{ ($inlineBanner['is_active'] ?? false) ? 'checked' : '' }} class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                            <span class="font-esoteric uppercase tracking-wider">Aktifkan Banner Ini di Halaman Utama</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Sidebar Banner CTA Card (Portrait) -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000] border-b border-[#141414] pb-2 font-bold">Sidebar Banner CTA (Portrait)</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-xs">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">URL Gambar Banner (Format Potret / Portrait)</label>
                        <input type="text" name="sidebar_banner[image]" value="{{ old('sidebar_banner.image', $sidebarBanner['image'] ?? '') }}" placeholder="e.g. /img/sidebar_cta_banner.jpg" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 mb-2">
                        <label class="text-gray-500 block mb-1">ATAU Upload File Gambar Baru:</label>
                        <input type="file" name="sidebar_banner_file" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Link Target Klik Banner</label>
                        <input type="text" name="sidebar_banner[link]" value="{{ old('sidebar_banner.link', $sidebarBanner['link'] ?? '') }}" placeholder="https://..." class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Alt Teks / Deskripsi Singkat</label>
                        <input type="text" name="sidebar_banner[alt]" value="{{ old('sidebar_banner.alt', $sidebarBanner['alt'] ?? '') }}" placeholder="Promo rilis merchandise..." class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>

                    <div class="space-y-1.5 md:col-span-2 pt-2">
                        <label class="flex items-center space-x-3 text-gray-400 hover:text-white cursor-pointer select-none">
                            <input type="checkbox" name="sidebar_banner[is_active]" value="1" {{ ($sidebarBanner['is_active'] ?? false) ? 'checked' : '' }} class="bg-[#0c0c0c] border-[#1a1a1a] rounded text-[#8b0000] focus:ring-[#8b0000] focus:ring-offset-[#050505] w-4 h-4">
                            <span class="font-esoteric uppercase tracking-wider">Aktifkan Banner Ini di Sidebar</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- SEO Optimization Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold font-bold">Optimasi Mesin Pencari (SEO)</h3>
                
                <div class="space-y-4 text-xs">
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Meta Deskripsi Global</label>
                        <textarea name="seo_meta[description]" rows="3" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('seo_meta.description', $seoMeta['description'] ?? '') }}</textarea>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Kata Kunci (Pisahkan dengan koma)</label>
                        <input type="text" name="seo_meta[keywords]" value="{{ old('seo_meta.keywords', $seoMeta['keywords'] ?? '') }}" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                    </div>
                </div>
            </div>

            <!-- Action buttons -->
            <div class="flex justify-end pt-4">
                <button type="submit" class="btn-esoteric-red text-xs px-8 py-3 rounded font-bold shadow-[0_0_15px_rgba(139,0,0,0.3)]">
                    SIMPAN PERUBAHAN
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
