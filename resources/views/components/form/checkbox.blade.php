@php
    /*
    Parameter:
        'model' => $model,
        'attr' => 'is_active',
        'wrapper' => ['col-md-8 offset-md-4'],
        'value' => 1,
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
@endphp

@if(!isset($noLabel) || !$noLabel)
<div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 mb-3 px-5 pt-3">
    <label class="{{ $wrapper_0_exists ? $wrapper[0] : 'form-label max-w-56' }}"></label>
    <div class="flex flex-col items-start gap-4">
@endif
        <label class="form-label flex items-center gap-2.5" for="{{ $id ?? $attr ?? ''}}">
            <input
                {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                id="{{ $id ?? $attr ?? ''}}"
                class="{{$class ?? ''}} checkbox"
                type="checkbox"
                @if(isset($attr_child))
                name="{{ $name ?? $attr_child ?? '' }}"
                @else
                name="{{ $name ?? $attr ?? '' }}"
                @endif
                value="{{ $value ?? '' }}"
                {{ isset($checked) && $checked ? 'checked' : (isset($attr) ? ($model->{$attr} ? 'checked' : '') : '')}}
                {{ isset($disabled) && $disabled ? 'disabled' : '' }}
                {{ isset($readonly) && $readonly ? 'readonly' : '' }}
                {{ isset($isChild) && $isChild ? "data-id=$attr" : '' }}
                {{-- style="opacity:0" --}}
            />
                {{--<input--}}
                        {{--type="hidden"--}}
                        {{--@if(isset($attr_child))--}}
                        {{--name="{{ $attr_child ?? '' }}"--}}
                        {{--@else--}}
                        {{--name="{{ $name ?? $attr ?? '' }}"--}}
                        {{--@endif--}}
                        {{--value="{{ $uncheckValue ?? 0 }}"--}}
                {{--/>--}}

            @if(!isset($noLabel))
                {{ $label ?? ($model->label($attr) ?? $attr) }}
            @endif
            {{-- <span class="checkbox-mark" style="width: 15px; height:15px; border-radius:2px"></span> --}}
        </label>
@if(!isset($noLabel) || !$noLabel)
    </div>
</div>
@endif
