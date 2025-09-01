<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-md overflow-hidden']) }}>
    {{-- Header --}}
    @isset($header)
        <div class="border-b">
            {{ $header }}
        </div>
    @endisset

    {{-- Body --}}
    <div>
        {{ $slot }}
    </div>

    {{-- Footer --}}
    @isset($footer)
        <div class="border-t">
            {{ $footer }}
        </div>
    @endisset
</div>
