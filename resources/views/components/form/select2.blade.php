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
if(!isset($labelWidth)){
    $labelWidth = 56;
}
@endphp
<div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 mb-3 px-5 pt-3">
    <label class="{{ 'max-w-'.$labelWidth }} form-label">
        {{ $label ?? ( $model->label($attr) ?? '') }}{!! isset($required) && $required ? '<span class="text-danger">*</span>' : '' !!}
    </label>
    <select {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!} id="{{ $id ?? $attr }}"
        class="select"
        name="{{ $attr ?? '' }}"
        {{ isset($required) && $required ? 'required' : '' }}
        {{ isset($disabled) && $disabled ? 'disabled' : '' }}
        {{ isset($readonly) && $readonly ? 'readonly' : '' }} />
        @if (isset($data))
            @foreach ($data as $item)
            <option value="{{$item['value'] ?? ''}}"
            {!! isset($item['disabled']) && $item['disabled'] ? 'disabled' : ''!!}
            {!! isset($item['selected']) && $item['selected'] ? 'selected' : ''!!}>{{$item['name']}}</option>
            @endforeach
        @endif
    </select>
</div>

@push('scripts')
<script>
    $(document).ready(function () {
        $("#{{$attr ?? ''}}").select2({
            placeholder: '{{$placeholder}}',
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
            {{--templateResult: function (dataRow) {--}}
                 {{--if (dataRow.loading) return 'Loading...';--}}
                {{----}}
                 {{--var results = --}}
                 {{--@foreach($value as $v)--}}
                     {{--dataRow.{{$v}}--}}
                     {{--@if ($v != end($value))--}}
                         {{--+ ' - ' +--}}
                     {{--@endif--}}
                 {{--@endforeach--}}
                 {{--;--}}
                 {{--return results;--}}
             {{--},--}}
             {{--templateSelection: function (dataRow) {--}}
                 {{--if (dataRow.id === '') { --}}
                    {{--return '{{$placeholder}}';--}}
                 {{--}--}}

                 {{--var results = --}}
                 {{--@foreach($value as $v)--}}
                     {{--dataRow.{{$v}}--}}
                     {{--@if ($v != end($value))--}}
                         {{--+ ' - ' +--}}
                     {{--@endif--}}
                 {{--@endforeach--}}
                 {{--;--}}
                {{----}}
                 {{--return results;--}}
             {{--},--}}
            @if(!empty($model->id))
            data:[{
                id: '{{\App\Http\Controllers\Util\HashUtil::encode($model->{$relation}->id)}}',
                text: '{{ $value }}',
                selected: true
            }]
            @endif
        });

    });

</script>
@endpush


