<x-app-layout>
    <x-slot name="header">
        <h2 class="font-esoteric text-lg font-bold text-white tracking-widest uppercase">
            {{ __('EDIT KATEGORI') }}
        </h2>
        <a href="{{ route('admin.categories.index') }}" class="text-xs uppercase font-esoteric border border-[#2a2a2a] px-3 py-1.5 rounded text-gray-400 hover:text-white transition-all duration-300">
            Kembali
        </a>
    </x-slot>

    <div class="max-w-xl mx-auto">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="esoteric-card esoteric-border p-6 rounded space-y-6">
            @csrf
            @method('PUT')
            
            <div class="space-y-4 text-xs">
                <!-- Name -->
                <div class="space-y-1.5">
                    <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                </div>

                <!-- Type -->
                <div class="space-y-1.5">
                    <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Tipe Kategori</label>
                    <select name="type" required class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                        <option value="record" {{ $category->type === 'record' ? 'selected' : '' }}>Music Record (Vinyl, CD, Tape)</option>
                        <option value="antique" {{ $category->type === 'antique' ? 'selected' : '' }}>Antiques & Esoterica (Patung, Hiolo, Pusaka)</option>
                    </select>
                </div>

                <!-- Parent Category -->
                <div class="space-y-1.5">
                    <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Induk Kategori (Opsional)</label>
                    <select name="parent_id" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-gray-400 px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                        <option value="">-- Tanpa Induk --</option>
                        @foreach($parentCategories as $parent)
                            <option value="{{ $parent->id }}" {{ $category->parent_id == $parent->id ? 'selected' : '' }}>{{ $parent->name }} ({{ strtoupper($parent->type) }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Icon -->
                <div class="space-y-1.5">
                    <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Ikon Kategori (FontAwesome Class)</label>
                    <input type="text" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="skull" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0">
                </div>

                <!-- Description -->
                <div class="space-y-1.5">
                    <label class="text-gray-400 uppercase tracking-wider block font-esoteric">Deskripsi Kategori</label>
                    <textarea name="description" rows="3" class="w-full bg-[#0d0d0d] border-[#1a1a1a] rounded text-[#e2e2e2] px-3 py-2.5 focus:border-[#8b0000] focus:ring-0 font-sans font-light">{{ old('description', $category->description) }}</textarea>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end pt-2">
                <button type="submit" class="btn-esoteric-red text-xs px-6 py-2.5 rounded font-bold">
                    PERBARUI KATEGORI
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
