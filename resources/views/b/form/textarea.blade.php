@php
if(isset($isChild) && $isChild){
    $className = lcfirst(class_basename($model));
    $attr_child = $className;
    foreach($index as $i){
        $attr_child .= '[' .$i. ']';
    }
    $attr_child .= '['. $attr .']';
    $id = convertAttrToId($attr_child);
}
$wrapper_0_exists = isset($wrapper[0]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_1_exists = isset($wrapper[1]) && (!isset($type) || (isset($type) && $type != 'hidden'));
@endphp
@if(!isset($noLabel) || !$noLabel)
<div class="form-group row mb-5">
    <label for="{{ $id ?? $attr }}" class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4'  }} col-form-label">
        {{ $label ?? ( $model->label($attr) ?? '') }}{!! isset($required) && $required ? '<span class="text-danger">*</span>' :  '' !!}
    </label>
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8'  }}">
        @endif
        <textarea
                {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                class="form-control {{ $class ?? '' }}"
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
</div>
@endif
