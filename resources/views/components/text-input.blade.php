@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-black border-[#1a1a1a] text-gray-300 rounded-none focus:border-[#8b0000] focus:ring-0 shadow-none placeholder-gray-700 text-sm']) }}>
