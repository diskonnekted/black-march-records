<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('MANAGE KATEGORI') }}
        </h2>
        <a href="{{ route('admin.categories.create') }}" class="btn-esoteric-gold text-xs px-4 py-2 rounded font-bold">
            + Tambah Kategori
        </a>
    </x-slot>

    <!-- Categories Table -->
    <div class="border border-[#141414] rounded overflow-hidden text-xs bg-[#090909] max-w-4xl mx-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#141414] border-b border-[#2a2a2a] text-gray-500 font-esoteric">
                    <th class="p-3 uppercase tracking-wider">Nama Kategori</th>
                    <th class="p-3 uppercase tracking-wider">Slug</th>
                    <th class="p-3 uppercase tracking-wider">Tipe</th>
                    <th class="p-3 uppercase tracking-wider">Parent</th>
                    <th class="p-3 uppercase tracking-wider text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $cat)
                    <tr class="border-b border-[#141414] hover:bg-black/40 transition-colors duration-150">
                        <td class="p-3 text-gray-200 font-bold flex items-center">
                            @if($cat->icon)
                                <i class="fa fa-{{ $cat->icon }} mr-2 text-[#c5a455]"></i>
                            @endif
                            {{ $cat->name }}
                        </td>
                        <td class="p-3 text-gray-400 font-mono-detail">{{ $cat->slug }}</td>
                        <td class="p-3 uppercase font-esoteric font-semibold text-[10px] {{ $cat->type === 'record' ? 'text-blue-400' : 'text-[#c5a455]' }}">
                            {{ $cat->type }}
                        </td>
                        <td class="p-3 text-gray-500 font-medium">
                            {{ $cat->parent ? $cat->parent->name : '-' }}
                        </td>
                        <td class="p-3 text-right">
                            <div class="inline-flex space-x-2">
                                <a href="{{ route('admin.categories.edit', $cat->id) }}" class="text-gray-400 hover:text-white border border-[#2a2a2a] hover:border-gray-500 px-2 py-1 rounded">
                                    Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Semua produk yang terikat akan terpengaruh.')">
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
                        <td colspan="5" class="p-8 text-center text-gray-600 italic">Belum ada kategori yang dibuat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 max-w-4xl mx-auto">
        {{ $categories->links() }}
    </div>
</x-app-layout>
