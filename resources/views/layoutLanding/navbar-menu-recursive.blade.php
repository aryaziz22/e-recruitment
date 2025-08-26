@foreach($menu as $item)
    <a href="{{ $item['url'] }}" class="text-gray-900 hover:text-sky-600 font-semibold text-base px-4">
        {{ $item['text'] }}
    </a>
@endforeach
