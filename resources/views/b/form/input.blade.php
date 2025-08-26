@php
    /*
    Parameter:
    'model' => $model
    'attr' => 'symbol'
    'id' => 'symbol'
    'wrapper' => ['col-md-4','col-md-8'] //label, div
    'required' => true
    'disabled',
    'readonly',
    'ext' => [] //tambahan ex: ['style' => 'height:20px;']
    */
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
@if(!isset($nogrouprow) || !$nogrouprow)
<div id="div-{{$id ?? $attr}}" class="form-group row mb-5 align-items-center" {{isset($hide) || (isset($type) && $type == 'hidden') ? 'style=display:none' : ''}}>
@endif
    @if(isset($hiddenAttr))
    <input
        type="hidden"
        id="{{ $hiddenAttr }}"
        class="form-control "
        name="{{ $hiddenAttr }}"
        value="{{ $model->{ $hiddenAttr } ?? '' }}">
    @endif
    <label for="{{ $id ?? $attr }}" id="label-{{ $id ?? $attr }}" class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} form-label {{ isset($required) && $required ? 'required' : '' }}">
        {{ $label ?? ( isset($model) && $model->label($attr) ? $model->label($attr) : '') }}
    </label>
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}" >
        @endif
        <input
            {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
            type="{{$type ?? 'text' }}"
            id="{{ $id ?? $attr }}"
            class="form-control {{ $class ?? '' }}"
            @if(isset($attr_child))
            name="{{ ($attr_child ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
            @else
            name="{{ ($attr ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
            @endif
            placeholder="{{ $placeholder ?? '' }}"
            value="{{ isset($value) ? $value : ($model->{$attr} ?? '' ) }}"
            {{ isset($required) && $required ? 'required' : '' }}
            {{ isset($disabled) && $disabled ? 'disabled' : '' }}
            {{ isset($readonly) && $readonly ? 'readonly' : '' }}
            {{ isset($isChild) && $isChild ? 'data-id='.$attr : '' }}
            {{ isset($addAttr) && $addAttr ? $addAttr[0].'='.$addAttr[1] : '' }}
        />
        @if(!isset($noLabel) || !$noLabel)
    </div>
@if(!isset($nogrouprow) || !$nogrouprow) </div> @endif
@endif
