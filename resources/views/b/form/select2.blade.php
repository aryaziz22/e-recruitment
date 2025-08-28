<style>
    span.select2-selection.select2-selection--single{
        height: 36px;
    }
</style>
@php
/*
Parameter:
'model' => $model,
'attr' => 'address',
'wrapper' => ['col-md-4', 'col-md-8'],
'required' => true,
'value'=> [0,1,2,3,4],
'option' => ['A','B','C','D','E']
'url' => 'url('api/dp/base/product/select2')'
*/
$varname = $varName ?? \App\Http\Controllers\Utils\ViewUtil::dashesToCamelCase($id ?? 'select');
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
@if (!isset($noLabel) || !$noLabel)
@if (!isset($nogroupRow) || !$nogroupRow)
<div class="form-group row mb-5">
@endif
<label id="label-{{ $id ?? $attr }}" class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} col-form-label">
    {{ $label ?? ( $model->label($attr) ?? '') }}{!! isset($required) && $required ? '<span class="text-danger">*</span>'
        : '' !!}
    </label>
    <div class="{{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}">
@endif
        <select {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!} id="{{ $id ?? $attr }}"
            class="form-select"
            @if(isset($attr_child))
            name="{{ ($attr_child ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
            @else
            name="{{ ($attr ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
            @endif
            {{ isset($required) && $required ? 'required' : '' }}
            {{ isset($disabled) && $disabled ? 'disabled' : '' }}
            {{ isset($readonly) && $readonly ? 'readonly' : '' }}
            {{ isset($isChild) && $isChild ? 'data-id='.$attr : '' }}>
            @if (isset($data))
                @foreach ($data as $item)
            <option value="{{$item['value'] ?? ''}}"
            {!! isset($item['disabled']) && $item['disabled'] ? 'disabled' : ''!!}
            {!! isset($item['selected']) && $item['selected'] ? 'selected' : ''!!}>{{$item['name']}}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
@push('js')
<script>
    @if (isset($isChild) && $isChild)
    @if(is_array($index) && $index[0] != '__INDEX__')
    const {{$varname.$index[0]}} = () => {
    @else
    const {{$varname}} = () => {
    @endif
    @else
    const {{$varname}} = () => {
    @endif
        @if (isset($isChild) && $isChild)
        @if(is_array($index) && $index[0] != '__INDEX__')
        $('#{{ $id ?? $attr }}').select2({
        @else
        $('[data-id="{{ $attr }}"]').select2({
        @endif
        @else
        $("#{{ $id ?? $attr }}").select2({
        @endif
            placeholder: '{{$placeholder}}',
            allowClear: true,
            @if (isset($url))
            ajax: {
                url: '{{url($url)}}',
                processResults: function (results) {
                    return {"results":results.data};
                },
                dataType: 'json',
                delay: 250,
                cache: true,
            },
            @endif
            @if(!empty($model->id))
                @if(isset($model->$relation))
                data:[{
                    id: '{{$model->{$relation}->id}}',
                    text: '{{ $value }}',
                    selected: true
                }]
                @else
                data:[{
                    id: '{{ $value }}',
                    text: '{{ $value }}',
                    selected: true
                }]
                @endif
            @endif
        });
    }
    $(document).ready(function () {
        @if (isset($isChild) && $isChild)
            @if(is_array($index) && $index[0] != '__INDEX__')
            {{$varname.$index[0]}}()
            @else
        {{$varname}}()
        @endif
        @else
        {{$varname}}()
        @endif
        @if(!empty($model->id))
            @if(!isset($model->$relation))
            @if (isset($isChild) && $isChild)
            @if(is_array($index) && $index[0] != '__INDEX__')
                $('#{{ $id ?? $attr }}').val('{{$value}}').trigger('change')
            @endif
            @else
                $('#{{ $id ?? $attr }}').val('{{$value}}').trigger('change');
            @endif
            @endif
        @endif
    });
</script>
@endpush
