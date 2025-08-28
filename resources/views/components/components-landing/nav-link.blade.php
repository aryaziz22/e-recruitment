@props([
    'href' => '#',
    'active' => false
])

@php
    $classes = 'font-medium transition-colors ' . ($active ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900');
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
