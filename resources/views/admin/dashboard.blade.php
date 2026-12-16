<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('DASHBOARD UTAMA') }}
        </h2>
        <a href="{{ route('home') }}" target="_blank" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-[#c5a455] hover:border-[#c5a455] transition-all duration-300">
            <i class="fa fa-external-link mr-1"></i> Lihat Toko
        </a>
    </x-slot>

    <!-- Stats Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 text-xs font-esoteric">
        <!-- Card 1 -->
        <div class="esoteric-card esoteric-border p-6 rounded flex items-center justify-between">
            <div>
                <span class="text-gray-500 block uppercase tracking-wider">Total Relik</span>
                <span class="text-2xl font-mono-detail font-bold text-white block mt-1">{{ $totalProducts }}</span>
            </div>
            <i class="fa fa-boxes text-2xl text-[#8b0000]"></i>
        </div>

        <!-- Card 2 -->
        <div class="esoteric-card esoteric-border p-6 rounded flex items-center justify-between">
            <div>
                <span class="text-gray-500 block uppercase tracking-wider">Terjual / Out</span>
                <span class="text-2xl font-mono-detail font-bold text-white block mt-1">{{ $soldProducts }}</span>
            </div>
            <i class="fa fa-hand-holding-usd text-2xl text-[#c5a455]"></i>
        </div>

        <!-- Card 3 -->
        <div class="esoteric-card esoteric-border p-6 rounded flex items-center justify-between">
            <div>
                <span class="text-gray-500 block uppercase tracking-wider">Stok Menipis</span>
                <span class="text-2xl font-mono-detail font-bold text-[#8b0000] block mt-1">{{ count($lowStockProducts) }}</span>
            </div>
            <i class="fa fa-exclamation-triangle text-2xl text-[#8b0000]"></i>
        </div>

        <!-- Card 4 -->
        <div class="esoteric-card esoteric-border p-6 rounded flex items-center justify-between">
            <div>
                <span class="text-gray-500 block uppercase tracking-wider">Kategori</span>
                <span class="text-2xl font-mono-detail font-bold text-white block mt-1">{{ $totalCategories }}</span>
            </div>
            <i class="fa fa-folder text-2xl text-[#c5a455]"></i>
        </div>
    </div>

    <!-- Main Grid: Recent Products & Low Stock Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Recent Products (Col Span 2) -->
        <div class="lg:col-span-2 space-y-4">
            <h3 class="font-esoteric text-sm uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 mb-4 font-bold">
                PRODUK TERBARU
            </h3>
            
            <div class="border border-[#141414] rounded overflow-hidden text-xs bg-[#090909]">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#141414] border-b border-[#2a2a2a] text-gray-500 font-esoteric">
                            <th class="p-3 uppercase tracking-wider">Nama Produk</th>
                            <th class="p-3 uppercase tracking-wider">Kategori</th>
                            <th class="p-3 uppercase tracking-wider">Harga</th>
                            <th class="p-3 uppercase tracking-wider">Stok</th>
                            <th class="p-3 uppercase tracking-wider text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentProducts as $prod)
                            <tr class="border-b border-[#141414] hover:bg-black/40 transition-colors duration-150">
                                <td class="p-3 text-gray-300 font-medium">{{ $prod->name }}</td>
                                <td class="p-3 text-gray-500 uppercase font-esoteric">{{ $prod->category->name }}</td>
                                <td class="p-3 font-mono-detail text-[#c5a455]">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                                <td class="p-3 font-mono-detail text-gray-400">{{ $prod->stock }}</td>
                                <td class="p-3 text-right">
                                    <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-gray-400 hover:text-white border border-[#2a2a2a] hover:border-gray-500 px-2.5 py-1 rounded">
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Right: Low Stock Alert Sidebar -->
        <div class="space-y-4">
            <h3 class="font-esoteric text-sm uppercase tracking-widest text-[#8b0000] border-b border-[#141414] pb-2 mb-4 font-bold">
                ALARM RE-STOCK
            </h3>
            
            @if($lowStockProducts->isEmpty())
                <div class="border border-[#141414] bg-[#0c0c0c] rounded p-6 text-center text-xs text-gray-500 italic">
                    Semua stok dalam kondisi aman.
                </div>
            @else
                <div class="space-y-3">
                    @foreach($lowStockProducts as $prod)
                        <div class="border border-[#8b0000]/30 bg-[#0c0c0c] rounded p-4 flex justify-between items-center text-xs hover:border-[#8b0000] transition-colors duration-300">
                            <div>
                                <span class="font-esoteric font-bold text-gray-300 block mb-0.5">{{ $prod->name }}</span>
                                <span class="text-gray-500 uppercase font-esoteric">Sisa Stok: <strong class="text-red-500 font-mono-detail">{{ $prod->stock }}</strong></span>
                            </div>
                            <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-xs uppercase font-esoteric border border-[#2a2a2a] hover:border-[#8b0000] px-2 py-1 text-gray-400 hover:text-white rounded">
                                Update
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
