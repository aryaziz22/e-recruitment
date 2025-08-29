@php
    /*
    Parameter:
        'model' => $model,
        'attr' => 'asdasd',
        'wrapper' => ['col-md-8 offset-md-4'],
        'value' => [1,2,3],
        'label' => ['A','B','C']
        'ext' => [] //tambahan ex: ['style' => 'height:20px;']
    */
$wrapper_0_exists = isset($wrapper[0]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_1_exists = isset($wrapper[1]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$inline = isset($inline) ? 'form-check-inline' : '';
@endphp

<div class="form-group row mb-5">
    @if(!isset($noLabel) || !$noLabel)
    <label class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} col-form-label">{{ $label ?? ( isset($model) && $model->label($attr) ? $model->label($attr) : '') }}</label>
    @endif
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}">
            @php
            $i = 0;
            @endphp
        @foreach($options as $key => $option)
            <div class="form-check {{$inline}} mt-4">
                <input
                        {!! isset($ext) ? \App\Http\Controllers\Util\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                        class="form-check-input" type="radio"
                        name="{{ $attr ?? '' }}"
                        id="{{ $id ?? $attr }}_{{$i}}"
                        value="{{ $key ?? '' }}"
                        @if ($model->{$attr} == $key)
                        checked
                        @endif
                        {{ isset($disabled) && $disabled ? 'disabled' : '' }}
                        {{ isset($readonly) && $readonly ? 'readonly' : '' }}
                >
                <label class="form-check-label" for="{{ $id ?? $attr }}_{{$i}}">
                    {{ $option ?? ''}}
                </label>
            </div>
            @php
                $i++;
            @endphp
        @endforeach
    </div>
</div>
