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

    if(isset($hiddenAttr))
        $hiddenAttr_child = $className;

    foreach($index as $i){
        $attr_child .= '[' .$i. ']';

        if(isset($hiddenAttr))
            $hiddenAttr_child .= '[' .$i. ']';
    }
    $attr_child .= '['. $attr .']';

    if(isset($hiddenAttr)){
        $hiddenAttr_child .= '['. $hiddenAttr .']';
        $hiddenId = convertAttrToId($hiddenAttr_child);
    }

    $id = convertAttrToId($attr_child);
}
$inputGroup = isset($inputGroup) ? $inputGroup : true;
$wrapper_0_exists = isset($wrapper[0]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_1_exists = isset($wrapper[1]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_2_exists = isset($wrapper[2]) && (!isset($type) || (isset($type) && $type != 'hidden'));
@endphp
@if(!isset($noLabel) || !$noLabel)
    <div class="form-group row mb-5 align-items-center"  id="form-{{ $attr }}" {{isset($hide) ? 'style=display:none' : ''}} >
        <label class="{{ $wrapper_2_exists ? $wrapper[2] : '' }} {{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} form-label">
            {{ $label ?? ( $model->label($attr) ?? '') }}{!! isset($required) && $required ? '<span class="text-danger">*</span>' :  '' !!}
        </label>
        <div class="refpicker-div {{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }} {{ $wrapper_2_exists ?? $wrapper[2]}}">
            @endif
            @if(isset($hiddenAttr))
            <input type="hidden"
                    @if(isset($hiddenAttr_child))
                    name="{{ $hiddenAttr_child }}"
                    @else
                    name="{{$hiddenAttr}}"
                    @endif
                    @if(isset($relation))
                        id="{{$hiddenId ?? $hiddenAttr}}" value="{{ $hiddenValue ?? (isset($model) && $model->{$relation} ? $model->{$relation}->{$hiddenAttr} : '')  }}"
                    @else
                        id="{{$hiddenId ?? $hiddenAttr}}" value="{{ $hiddenValue ?? (isset($model) ? $model->{$hiddenAttr} : '') }}"
                    @endif
                {{ isset($isChild) && $isChild ? "data-id=$hiddenAttr" : '' }}
            >
            @endif
            @if($inputGroup)
            <div class="input-group {{ $wrapper_2_exists ? $wrapper[2] : '' }}" {!! isset($inputGroupExt) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($inputGroupExt) : '' !!}  {{isset($hide) ? 'style=display:none' : ''}}>
            @endif
                <input
                        {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                        type="{{$type ?? 'text' }}"
                        id="{{ $id ?? $attr }}"
                        class="form-control {{isset($disabled) && $disabled ? '' : 'bg-white'}}"
                        @if(isset($attr_child))
                        name="{{ $attr_child ?? '' }}"
                        @else
                        name="{{ $attr ?? '' }}"
                        @endif
                        placeholder="{{ $placeholder ?? '' }}"
                        value="{{ isset($value) ? $value : ($model->{$attr} ?? '' )}}"
                        {{ isset($required) && $required ? 'required' : '' }}
                        {{ isset($disabled) && $disabled ? 'disabled' : '' }}
                        {{ isset($readonly) && $readonly ? 'readonly' : '' }}
                        readonly
                        onclick="{{$btnOnclick ?? ''}}"
                        {{ isset($isChild) && $isChild ? "data-id=$attr" : '' }}
                />
                @if(!isset($btnOnclickDisabled) || (isset($btnOnclickDisabled) && !$btnOnclickDisabled))
                <button class="btn btn-icon btn-outline border--gray" type="button" id="{{$btnId ?? ''}}" onclick="{{$btnOnclick ?? ''}}"><i class="fa fa-search text-warning m-0"></i></button>
                @endif
                @if(!isset($btnCloseDisabled) || (isset($btnCloseDisabled) && !$btnCloseDisabled))
                <button class="btn btn-icon btn-danger" id="{{ $btnCloseId ?? '' }}" type="button" onclick="$(this).closest('.input-group').find('input').val('').trigger('change');$(this).closest('.input-group').prev('input').val('').trigger('change');"><i class="fa fa-times m-0"></i></button>
                @endif
            @if($inputGroup)
            </div>
            @endif
            @if(!isset($noLabel) || !$noLabel)
        </div>
    </div>
@endif
