<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('MANAGE INQUIRIES & ORDERS') }}
        </h2>
    </x-slot>

    <!-- Orders Table -->
    <div class="border border-[#141414] rounded overflow-hidden text-xs bg-[#090909]">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#141414] border-b border-[#2a2a2a] text-gray-500 font-esoteric">
                    <th class="p-3 uppercase tracking-wider">Order ID</th>
                    <th class="p-3 uppercase tracking-wider">Customer</th>
                    <th class="p-3 uppercase tracking-wider">WhatsApp</th>
                    <th class="p-3 uppercase tracking-wider">Total</th>
                    <th class="p-3 uppercase tracking-wider">Status</th>
                    <th class="p-3 uppercase tracking-wider">Tanggal</th>
                    <th class="p-3 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="border-b border-[#141414] hover:bg-black/40 transition-colors duration-150">
                        <td class="p-3 font-mono-detail text-gray-400 font-bold">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="p-3 text-gray-200 font-bold">{{ $order->customer_name }}</td>
                        <td class="p-3 text-gray-400 font-mono-detail">
                            <a href="https://wa.me/{{ $order->whatsapp }}" target="_blank" class="text-[#c5a455] hover:underline">
                                {{ $order->whatsapp }}
                            </a>
                        </td>
                        <td class="p-3 font-mono-detail text-[#c5a455]">Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                        <td class="p-3">
                            @php
                                $statusColors = [
                                    'inquiry' => 'bg-gray-950 border-gray-800 text-gray-400',
                                    'confirmed' => 'bg-blue-950/70 border-blue-900 text-blue-400',
                                    'sent' => 'bg-amber-955/70 border-amber-900 text-amber-500',
                                    'completed' => 'bg-emerald-950/70 border-emerald-900 text-emerald-400',
                                ];
                            @endphp
                            <span class="border px-2 py-0.5 rounded text-[9px] uppercase tracking-wider font-bold font-esoteric {{ $statusColors[$order->status] ?? '' }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="p-3 text-gray-500 font-mono-detail">{{ $order->created_at->format('d M Y H:i') }}</td>
                        <td class="p-3 text-right">
                            <div class="inline-flex space-x-2">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-gray-400 hover:text-white border border-[#2a2a2a] hover:border-gray-500 px-2 py-1 rounded">
                                    Detail
                                </a>
                                <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-400 border border-[#2a2a2a] hover:border-red-900 px-2 py-1 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-600 italic">Belum ada pesanan masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</x-app-layout>
