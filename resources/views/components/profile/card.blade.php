<div {{ $attributes->merge(['class' => 'bg-white border border-gray-200 rounded-xl shadow-md overflow-hidden']) }}>
    @isset($header)
        <div class="border-b border-gray-200">
            {{ $header }}
        </div>
    @endisset

    <div class="p-5">
        {{ $slot }}
    </div>
</div>