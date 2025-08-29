<div {{ $attributes->merge([
    'class' => 'p-0'
]) }}>
    <p class="text-left text-sm text-gray-700 leading-relaxed">
        {{ $slot }}
    </p>
</div>