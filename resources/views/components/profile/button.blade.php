@props([
    'href' => null,
    'variant' => 'primary',
    'type' => 'submit'
])
@php
    $baseClasses = 'inline-block px-5 py-2 text-sm font-semibold rounded-lg shadow-md 
            focus:outline-none focus:ring-2 focus:ring-offset-2 
            transition-all duration-200';

    $variantClasses = [
        // Tombol Utama (Warna #48A7BA)
        'primary' => 'bg-[#48A7BA] text-white hover:bg-[#3b8e9f] focus:ring-[#48A7BA]',

        // Tombol Sekunder (outline)
        'secondary' => 'bg-white text-[#48A7BA] border border-[#48A7BA] 
                            hover:bg-[#f1f9fa] focus:ring-[#48A7BA]',

        // Tambahan: Danger (merah)
        'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
    ];

    $classes = $baseClasses . ' ' . ($variantClasses[$variant] ?? $variantClasses['primary']);
@endphp
@if($href)
    <a href="{{ $href }}" role="button" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
