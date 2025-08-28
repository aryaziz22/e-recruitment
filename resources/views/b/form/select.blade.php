@php
/*
Parameter:
'model' => $model,
'attr' => 'address',
'wrapper' => ['col-md-4', 'col-md-8'],
'required' => true,
'value'=> [0,1,2,3,4],
'options' => ['A','B','C','D','E']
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

<div class="form-group mb-5 row" id="form-{{ $id ?? $attr }}" {{isset($hide) ? 'style=display:none' : ''}}>
    <label class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} col-form-label">
        {{ $label ?? ( $model->label($attr) ?? '') }}{!! isset($required) && $required ? '<span class="text-danger">*</span>'
        : '' !!}
    </label>
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}">
    @endif
        <select {!! isset($ext) ? \App\Http\Controllers\Util\ViewUtil::HtmlAttrExtra($ext) : '' !!}
            id="{{ $id ?? $attr }}"
            class="form-select {{ $class ?? '' }}"
            @if(isset($attr_child))
            name="{{ $attr_child ?? '' }}"
            @else
            name="{{ $attr ?? '' }}"
            @endif
            {{ isset($required) && $required ? 'required' : '' }}
            {{ isset($disabled) && $disabled ? 'disabled' : '' }}
            {{ isset($readonly) && $readonly ? 'readonly' : '' }}
            {{ isset($isChild) && $isChild ? "data-id=$attr" : '' }}
            {{ isset($addAttr) && $addAttr ? $addAttr[0].'='.$addAttr[1] : '' }}
             />

            @for ($i = 0; $i < count($options); $i++)
                <option value="{{ $value[$i] }}"
                {{ isset($selected) && $selected == $value[$i] ? 'selected' : (isset($model) && $value[$i] == $model->{$attr} ? 'selected' : '') }}
                >{{ $options[$i] }}</option>
            @endfor
        </select>
        @if(!isset($noLabel) || !$noLabel)
    </div>
</div>
@endif




