@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'text-xs text-[#c5a455] bg-[#0d0d0d] border border-[#1a1a1a] px-3 py-2 rounded-none font-mono']) }}>
        {{ $status }}
    </div>
@endif
