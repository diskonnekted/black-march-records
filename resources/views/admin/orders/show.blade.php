<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('DETAIL PESANAN') }} #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
        </h2>
        <a href="{{ route('admin.orders.index') }}" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-white transition-all duration-300">
            Kembali
        </a>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 max-w-5xl mx-auto">
        <!-- Left: Customer and Items Detail (Col Span 2) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Customer Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-4">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Informasi Pelanggan</h3>
                
                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-500 block uppercase font-esoteric tracking-wider mb-0.5">Nama</span>
                        <strong class="text-gray-200 text-sm">{{ $order->customer_name }}</strong>
                    </div>
                    <div>
                        <span class="text-gray-500 block uppercase font-esoteric tracking-wider mb-0.5">WhatsApp</span>
                        <a href="https://wa.me/{{ $order->whatsapp }}" target="_blank" class="text-[#c5a455] hover:underline font-mono-detail text-sm">
                            <i class="fab fa-whatsapp mr-1 text-emerald-500"></i>{{ $order->whatsapp }}
                        </a>
                    </div>
                    @if($order->notes)
                        <div class="col-span-2 border-t border-[#141414] pt-3 mt-1">
                            <span class="text-gray-500 block uppercase font-esoteric tracking-wider mb-1">Catatan</span>
                            <p class="text-gray-400 font-light leading-relaxed italic">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Items Card -->
            <div class="esoteric-card esoteric-border p-6 rounded space-y-4">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#8b0000] border-b border-[#141414] pb-2 font-bold">Item Dipesan</h3>
                
                <div class="space-y-4">
                    @foreach($order->items ?? [] as $item)
                        <div class="flex justify-between items-center text-xs pb-3 border-b border-[#141414] last:border-0 last:pb-0">
                            <div>
                                <span class="font-esoteric font-bold text-gray-200 block mb-0.5">{{ $item['name'] ?? 'Relik Produk' }}</span>
                                <span class="text-gray-500 font-mono-detail">Harga Unit: Rp {{ number_format($item['price'] ?? 0, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-gray-400 block font-mono-detail">x {{ $item['qty'] ?? 1 }}</span>
                                <strong class="text-[#c5a455] font-mono-detail">Rp {{ number_format(($item['price'] ?? 0) * ($item['qty'] ?? 1), 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-[#2a2a2a] text-sm">
                    <span class="font-esoteric text-gray-400 font-bold uppercase tracking-wider">TOTAL INQUIRY</span>
                    <strong class="text-lg font-mono-detail text-[#c5a455] glow-text-gold">Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <!-- Right: Status Update Sidebar -->
        <div class="space-y-6">
            <div class="esoteric-card esoteric-border p-6 rounded space-y-6">
                <h3 class="font-esoteric text-xs uppercase tracking-widest text-[#c5a455] border-b border-[#141414] pb-2 font-bold">Status Inquiry</h3>
                
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="space-y-4 text-xs">
                    @csrf
                    @method('PATCH')
                    
                    <div class="space-y-1.5">
                        <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Pilih Status</label>
                        <select name="status" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2 focus:border-[#8b0000] focus:ring-0">
                            <option value="inquiry" {{ $order->status === 'inquiry' ? 'selected' : '' }}>Inquiry (Masuk)</option>
                            <option value="confirmed" {{ $order->status === 'confirmed' ? 'selected' : '' }}>Confirmed (Dikonfirmasi)</option>
                            <option value="sent" {{ $order->status === 'sent' ? 'selected' : '' }}>Sent (Dikirim)</option>
                            <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full btn-esoteric-red text-xs py-2 rounded font-bold shadow-[0_0_10px_rgba(139,0,0,0.25)]">
                        UPDATE STATUS
                    </button>
                </form>

                <div class="text-[10px] text-gray-500 border-t border-[#141414] pt-4 leading-relaxed font-light">
                    <strong class="text-gray-400 block mb-1">Panduan Alur Status:</strong>
                    <ul class="space-y-1 list-disc pl-3">
                        <li><strong>Inquiry:</strong> Pelanggan mengirimkan ketertarikan lewat WA.</li>
                        <li><strong>Confirmed:</strong> Pembayaran dikonfirmasi oleh Anda.</li>
                        <li><strong>Sent:</strong> Nomor resi pengiriman diserahkan.</li>
                        <li><strong>Completed:</strong> Transaksi selesai sepenuhnya.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
