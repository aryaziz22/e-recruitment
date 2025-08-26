@php
if(isset($visible) && !$visible)
        return '';
@endphp
<a
        {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
        href="{{ $url ?? '' }}"
        class="btn {{ $class ?? 'btn-default'}}"
        id="{{$id ?? ''}}"
        onclick="{{$onclick ?? ''}}"

>{!! $text ?? '' !!}</a>
