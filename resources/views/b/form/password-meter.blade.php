@php
    /*
    Parameter:
    'model' => $model
    'attr' => 'symbol'
    'id' => 'symbol'
    'wrapper' => ['col-md-4','col-md-8'] //label, div
    'required' => true,
    'meter' => true
    'disabled',
    'readonly',
    'ext' => [] //tambahan ex: ['style' => 'height:20px;']
    */
$wrapper_0_exists = isset($wrapper[0]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_1_exists = isset($wrapper[1]) && (!isset($type) || (isset($type) && $type != 'hidden'));
if(!isset($meter)){
    $meter = true;
}
@endphp
@if(!isset($noLabel) || !$noLabel)
@if(!isset($nogrouprow) || !$nogrouprow)
<div id="div-{{$id ?? $attr}}" class="form-group fv-row row mb-5 align-items-center" {{isset($hide) || (isset($type) && $type == 'hidden') ? 'style=display:none' : ''}} data-kt-password-meter="true">
@endif
    <label id="label-{{ $id ?? $attr }}" class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} form-label {{ isset($required) && $required ? 'required' : '' }}">
        {{ $label ?? ( isset($model) && $model->label($attr) ? $model->label($attr) : '') }}
    </label>
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}" >
        @endif
        <div class="position-relative">
            <input
                {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                type="password"
                id="{{ $id ?? $attr }}"
                class="form-control {{ $class ?? '' }}"
                @if(isset($attr_child))
                name="{{ ($attr_child ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
                @else
                name="{{ ($attr ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
                @endif
                placeholder="{{ $placeholder ?? '' }}"
                {{ isset($required) && $required ? 'required' : '' }}
                {{ isset($disabled) && $disabled ? 'disabled' : '' }}
                {{ isset($readonly) && $readonly ? 'readonly' : '' }}
                autocomplete="off"
            />
            <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2"
                data-kt-password-meter-control="visibility">
                    <i class="ki-duotone ki-eye-slash fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                    <i class="ki-duotone ki-eye d-none fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
            </span>
        </div>
        @if ($meter)
        <div class="d-flex align-items-center mb-3" data-kt-password-meter-control="highlight">
            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
            <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
        </div>
        <div class="text-muted">
            Use 8 or more characters with a mix of letters, numbers & symbols.
        </div>
        @endif
    @if(!isset($noLabel) || !$noLabel)
    </div>
@if(!isset($nogrouprow) || !$nogrouprow) </div> @endif
@endif
