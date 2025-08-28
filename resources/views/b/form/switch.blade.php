@php
    /*
    Parameter:
        'model' => $model,
        'attr' => 'asdasd',
        'wrapper' => ['col-md-8 offset-md-4'],
        'value' => 'abcd',
        'label' => 'Integration', left side label
        'options' => 'On/Off', right side label
        'ext' => [] //tambahan ex: ['style' => 'height:20px;']
    */
$wrapper_0_exists = isset($wrapper[0]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_1_exists = isset($wrapper[1]) && (!isset($type) || (isset($type) && $type != 'hidden'));
@endphp

<div class="form-group row mb-5">
    @if(!isset($noLabel) || !$noLabel)
    <label class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} col-form-label">{{ $label ?? ( isset($model) && $model->label($attr) ? $model->label($attr) : '') }}</label>
    @endif
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}">
        <div class="form-check form-switch form-check-custom form-check-solid">
            <input
                    {!! isset($ext) ? \App\Http\Controllers\Util\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                    class="form-check-input" type="checkbox"
                    name="{{ $attr ?? '' }}"
                    id="{{ $id ?? $attr }}"
                    value="{{ $value ?? '' }}"
                    @if ($model->{$attr} == $value)
                    checked
                    @endif
                    {{ isset($disabled) && $disabled ? 'disabled' : '' }}
                    {{ isset($readonly) && $readonly ? 'readonly' : '' }}
            >
            <label class="form-check-label" for="{{ $id ?? $attr }}">
                {{ $option ?? ''}}
            </label>
        </div>
    </div>
</div>
