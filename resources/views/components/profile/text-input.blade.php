@props([
    'disabled' => false,
    'type' => 'text'
])

<input type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} 
    {!! $attributes->merge([
        'class' => 'w-full rounded-lg border-gray-300 focus:border-teal-500 focus:ring-teal-500 shadow-sm'
    ]) !!}>
