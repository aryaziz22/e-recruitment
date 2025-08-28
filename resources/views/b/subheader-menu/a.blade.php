@php
if(isset($visible) && !$visible)
        return '';
@endphp
<a
    {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
    href="{{ $url ?? 'javascript:void(0)' }}"
    class="btn {{ $class ?? 'btn-default'}}"
    id="{{$id ?? ''}}"
    onclick="{{$onclick ?? ''}}"
>{!! $text ?? '' !!}</a>
