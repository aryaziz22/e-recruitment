@php
if(!isset($labelWidth)){
    $labelWidth = 56;
}
if(isset($isChild) && $isChild){
    $className = lcfirst(class_basename($model));
    $attr_child = $className;
    foreach($index as $i){
        $attr_child .= '[' .$i. ']';
    }
    $attr_child .= '['. $attr .']';
    $id = convertAttrToId($attr_child);
}
@endphp
@if(!isset($noLabel) || !$noLabel)
<div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 mb-3 px-5 pt-3">
    <label class="{{ 'max-w-'.$labelWidth }} form-label">
        {{ $label ?? ( $model->label($attr) ?? '') }}{!! isset($required) && $required ? '<span class="text-danger">*</span>' :  '' !!}
    </label>
@endif
        <textarea
            {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
            class="textarea {{ $class ?? '' }}"
            rows='{{ $rows ?? '' }}'
            id='{{ $id ?? $attr }}'
            @if(isset($attr_child))
            name="{{ $attr_child ?? '' }}"
            @else
            name="{{ $attr ?? '' }}"
            @endif
            {{ isset($required) && $required ? 'required' : '' }}
            {{ isset($disabled) && $disabled ? 'disabled' : '' }}
            {{ isset($readonly) && $readonly ? 'readonly' : '' }}
            {{ isset($isChild) && $isChild ? "data-id=$attr" : '' }}
        >{!! isset($value) ? $value : ($model->{$attr} ?? '' ) !!}</textarea>
@if(!isset($noLabel) || !$noLabel)
</div>
@endif
