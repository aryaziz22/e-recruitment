@props(['href' => null, 'type' => 'button', 'variant' => 'filled'])

@php
    $base = 'inline-flex items-center justify-center px-5 py-2.5 font-semibold transition-colors disabled:opacity-50';
    $filled = 'bg-[#48A7BA] text-white hover:bg-[#3990a0]';
    $outline = 'border border-[#48A7BA] text-[#48A7BA] bg-transparent hover:bg-[#48A7BA] hover:text-white';
    $classes = $base . ' ' . ($variant === 'outline' ? $outline : $filled);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }} style="border-radius:20px;">
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} style="border-radius:20px;">
        {{ $slot }}
    </button>
@endif
