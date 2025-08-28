@foreach($menu as $item)
    <a href="{{ $item['url'] }}" class="text-gray-700 hover:text-sky-600">
        {{ $item['text'] }}
    </a>
@endforeach
