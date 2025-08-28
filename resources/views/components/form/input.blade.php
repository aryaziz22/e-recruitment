@php
    /*
    Parameter:
    'model' => $model
    'attr' => 'symbol'
    'id' => 'symbol'
    'labelWidth' => 56 //label
    'required' => true
    'maxlength' => 10 // default unset
    'disabled',
    'readonly',
    'ext' => [] //tambahan ex: ['style' => 'height:20px;']
    */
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
    @if(!isset($nogrouprow) || !$nogrouprow)
    <div id="div-{{$id ?? $attr}}" class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 mb-3 px-5 pt-3" {{isset($hide) || (isset($type) && $type == 'hidden') ? 'style=display:none' : ''}}>
    @endif
    @if(isset($hiddenAttr))
    <input
        type="hidden"
        id="{{ $hiddenAttr }}"
        class="form-control "
        name="{{ $hiddenAttr }}"
        value="{{ $model->{ $hiddenAttr } ?? '' }}">
    @endif
    <label id="label-{{ $id ?? $attr }}" class="{{ 'max-w-'.$labelWidth }} form-label">
        {{ $label ?? ( isset($model) && $model->label($attr) ? $model->label($attr) : '') }} {!! isset($required) && $required ? '<span class="text-danger">*</span>' :  '' !!}
    </label>
@endif
        <input
            @if(isset($type) && $type == 'number')
                @if(isset($numberWidth))
                    style="text-align:right; width:{{ $numberWidth }}px;"
                @else
                    style="text-align:right; width:250px;"
                @endif
            @endif
            {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
            type="{{$type ?? 'text' }}"
            id="{{ $id ?? $attr }}"
            class="input {{ $class ?? '' }}"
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
            @if(isset($maxlength))
                maxlength="{{ $maxlength }}"
            @endif
        />
        @if(!isset($noLabel) || !$noLabel)
@if(!isset($nogrouprow) || !$nogrouprow) </div> @endif
@endif
