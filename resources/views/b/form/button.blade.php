@php
    /*
    Parameter:
        'text' => '',
        'btnSize' => 'btn-lg',
        'class' => 'custom class',
        'type' => 'submit'
    */
@endphp
<button
        {{(isset($type) && $type == 'hidden') ? 'style=display:none' : ''}}
        {{(isset($hidden) == true) ? 'style=display:none' : ''}}
        {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
        type="{{$type ?? 'button'}}"
        class="btn  {{$btnClass ?? 'btn-primary'}} {{ $class ?? ''}} {{isset($icon) && !isset($text) ? 'btn-icon' : ''}}"
        id="{{$id ?? ''}}"
        style="{{$style ?? ''}}"
        {!! isset($onclick) ? 'onclick="'.$onclick.'"' : '' !!}
>
@if (isset($icon))
    <i class="{{$icon ?? ''}} m-0"></i>
@endif
{!! $text ?? '' !!}
</button>
