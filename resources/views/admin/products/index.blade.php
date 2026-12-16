<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('MANAGE RELIK PRODUK') }}
        </h2>
        <a href="{{ route('admin.products.create') }}" class="btn-esoteric-gold text-xs px-4 py-2 rounded font-bold">
            + Tambah Relik
        </a>
    </x-slot>

    <!-- Products Table -->
    <div class="border border-[#141414] rounded overflow-hidden text-xs bg-[#090909]">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#141414] border-b border-[#2a2a2a] text-gray-500 font-esoteric">
                    <th class="p-3 uppercase tracking-wider w-16">Preview</th>
                    <th class="p-3 uppercase tracking-wider">Nama Relik</th>
                    <th class="p-3 uppercase tracking-wider">Kategori</th>
                    <th class="p-3 uppercase tracking-wider">Harga</th>
                    <th class="p-3 uppercase tracking-wider">Stok</th>
                    <th class="p-3 uppercase tracking-wider">Kondisi</th>
                    <th class="p-3 uppercase tracking-wider">Status</th>
                    <th class="p-3 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $prod)
                    @php
                        $primaryImg = !empty($prod->media) ? $prod->media[0] : 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?q=80&w=800';
                    @endphp
                    <tr class="border-b border-[#141414] hover:bg-black/40 transition-colors duration-150">
                        <td class="p-3">
                            <div class="w-10 h-10 rounded overflow-hidden bg-black border border-[#1a1a1a]">
                                <img src="{{ $primaryImg }}" class="object-cover w-full h-full opacity-80 mix-blend-luminosity">
                            </div>
                        </td>
                        <td class="p-3 text-gray-200 font-bold">
                            <span class="block">{{ $prod->name }}</span>
                            <span class="text-[9px] text-gray-600 block truncate max-w-xs">{{ $prod->slug }}</span>
                        </td>
                        <td class="p-3 text-gray-400 uppercase font-esoteric">{{ $prod->category->name }}</td>
                        <td class="p-3 font-mono-detail text-[#c5a455] font-bold">Rp {{ number_format($prod->price, 0, ',', '.') }}</td>
                        <td class="p-3 font-mono-detail text-gray-300">{{ $prod->stock }}</td>
                        <td class="p-3 text-gray-400 capitalize">{{ $prod->condition }}</td>
                        <td class="p-3">
                            @if($prod->is_sold || $prod->stock == 0)
                                <span class="bg-red-950/70 border border-red-900 text-red-400 text-[9px] uppercase tracking-wider px-2 py-0.5 rounded font-bold font-esoteric">SOLD OUT</span>
                            @else
                                <span class="bg-emerald-950/70 border border-emerald-900 text-emerald-400 text-[9px] uppercase tracking-wider px-2 py-0.5 rounded font-bold font-esoteric">ACTIVE</span>
                            @endif
                            
                            @if($prod->is_featured)
                                <span class="bg-[#c5a455]/20 border border-[#c5a455]/50 text-[#c5a455] text-[9px] uppercase tracking-wider px-2 py-0.5 rounded font-bold font-esoteric ml-1">HOT</span>
                            @endif
                        </td>
                        <td class="p-3 text-right">
                            <div class="inline-flex space-x-2">
                                <a href="{{ route('product.show', $prod->slug) }}" target="_blank" class="text-gray-400 hover:text-white border border-[#2a2a2a] hover:border-gray-500 px-2 py-1 rounded">
                                    Lihat
                                </a>
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="text-gray-400 hover:text-white border border-[#2a2a2a] hover:border-gray-500 px-2 py-1 rounded">
                                    Edit
                                </a>
                                <form action="{{ route('admin.products.destroy', $prod->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin melenyapkan relik ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-400 border border-[#2a2a2a] hover:border-red-900 px-2 py-1 rounded">
                                        Lenyapkan
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-600 italic">Belum ada relik yang didaftarkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $products->links() }}
    </div>
</x-app-layout>
