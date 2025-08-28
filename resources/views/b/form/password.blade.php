@push('css')
    <style>
        .{{ $id ?? $attr }}-container {
                position: relative;
            }

                .{{ $id ?? $attr }}-container input {
                    width: 100%;
                    padding-right: 40px;
                }

        .toggle-{{ $id ?? $attr }} {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
        }

            .toggle-{{ $id ?? $attr }} i {
                font-size: 1.2em;
            }
    </style>
@endpush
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
$wrapper_0_exists = isset($wrapper[0]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_1_exists = isset($wrapper[1]) && (!isset($type) || (isset($type) && $type != 'hidden'));
@endphp
@if(!isset($noLabel) || !$noLabel)
@if(!isset($nogrouprow) || !$nogrouprow)
<div id="div-{{$id ?? $attr}}" class="form-group row mb-5 align-items-center" {{isset($hide) || (isset($type) && $type == 'hidden') ? 'style=display:none' : ''}}>
@endif
    <label id="label-{{ $id ?? $attr }}" class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} form-label {{ isset($required) && $required ? 'required' : '' }}">
        {{ $label ?? ( isset($model) && $model->label($attr) ? $model->label($attr) : '') }}
    </label>
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}" >
        @endif
        <div class="{{ $id ?? $attr }}-container position-relative" data-kt-password-meter="true">
            <input
                {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                type="password"
                id="{{ $id ?? $attr }}"
                class="form-control {{ $class ?? '' }}"
                name="{{ $attr ?? ''}}"
                placeholder="{{ $placeholder ?? '' }}"
                autocomplete="off"
                {{ isset($required) && $required ? 'required' : '' }}
                {{ isset($disabled) && $disabled ? 'disabled' : '' }}
                {{ isset($readonly) && $readonly ? 'readonly' : '' }}
            />
            <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2"
                data-kt-password-meter-control="visibility">
                    <i class="ki-duotone ki-eye-slash fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span></i>
                    <i class="ki-duotone ki-eye d-none fs-1"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
            </span>
        </div>
        @if(!isset($noLabel) || !$noLabel)
    </div>
@if(!isset($nogrouprow) || !$nogrouprow) </div> @endif
@endif
