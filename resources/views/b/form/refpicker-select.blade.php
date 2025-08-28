{{--<style>--}}
    {{--span.select2-selection.select2-selection--single{--}}
        {{--height: 36px;--}}
    {{--}--}}
{{--</style>--}}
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

$varName = $varName ?? \App\Http\Controllers\Utils\ViewUtil::dashesToCamelCase(($id ?? $attr) . 'Select');
$existFilterVar = true;
if(!isset($filterVar)){
    $existFilterVar = false;
    $filterVar = $varName. 'Data';
}

$inputGroup = isset($inputGroup) ? $inputGroup : true;
$wrapper_0_exists = isset($wrapper[0]) && (!isset($type) || (isset($type) && $type != 'hidden'));
$wrapper_1_exists = isset($wrapper[1]) && (!isset($type) || (isset($type) && $type != 'hidden'));
@endphp

@if(!isset($noLabel) || !$noLabel)
    @if(!isset($nogrouprow) || !$nogrouprow) <div class="form-group row" id="form-{{ $attr }}" {{isset($hide) ? 'style=display:none' : ''}} > @endif
        <label class="{{ $wrapper_0_exists ? $wrapper[0] : 'col-md-4' }} col-form-label">
            {{ $label ?? ( $model->label($attr) ?? '') }}{!! isset($required) && $required ? '<span class="text-danger">*</span>' :  '' !!}
        </label>
        <div class="refpicker-select-div {{ $wrapper_1_exists ? $wrapper[1] : 'col-md-8' }}">
            @endif
            @if(isset($hiddenAttr))
                <input type="hidden"
                       @if(isset($hiddenAttr_child))
                       name="{{ $hiddenAttr_child }}"
                       @else
                       name="{{$hiddenAttr}}"
                       @endif
                       id="{{$hiddenId ?? $hiddenAttr}}" value="{{ $hiddenValue ?? $model->{$hiddenAttr} }}"
                        {{ isset($isChild) && $isChild ? "data-id=$hiddenAttr" : '' }}
                >
            @endif
            @if($inputGroup)
                <div class="input-group" {!! isset($inputGroupExt) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($inputGroupExt) : '' !!}  {{isset($hide) ? 'style=display:none' : ''}}>
                    @endif
                    <select
                            {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
                            type="{{$type ?? 'text' }}"
                            id="{{ $id ?? $attr }}"
                            class="form-select" onclick=""
                            @if(isset($attr_child))
                            name="{{ ($attr_child ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
                            @else
                            name="{{ ($attr ?? '') . (isset($isArray) && $isArray ? '[]':'' ) }}"
                            @endif
                            {{-- placeholder="{{ $placeholder ?? '' }}" --}}
                            value="{{ isset($value) ? $value : ($model->{$attr} ?? '' )}}"
                            {{ isset($required) && $required ? 'required' : '' }}
                            {{ isset($disabled) && $disabled ? 'disabled' : '' }}
                            {{ isset($readonly) && $readonly ? 'readonly' : '' }}
                            readonly
                            {{--onclick="{{$btnOnclick ?? ''}}"--}}
                            {{ isset($isChild) && $isChild ? "data-id=$attr" : '' }}
                            style={{ isset($setwidth)? "width:$setwidth;" : "width: auto;" }}
                    >
                        @if(isset($preSelected))
                            <option {!! isset($preSelected['ext']) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($preSelected['ext']) : '' !!} selected="{{$preSelected['selected'] ?? true}}" value="{{$preSelected['value']}}">{{$preSelected['name']}}</option>
                            @endif
                    </select>
                    {{-- <div class="input-group-append"> --}}
                        @if(!isset($btnUpdateDisabled))
                            <button class="btn btn-icon btn-sm btn-default bg-blue input-group-text" type="button" id="{{$btnUpdateId ?? ''}}" onclick="{{$btnUpdateOnclick ?? ''}}"><i class="fa fa-pencil-alt white"></i></button>
                        @endif
                        @if(!isset($btnCreateDisabled))
                            <button class="btn btn-icon btn-sm btn-default bg-orange input-group-text" id="{{ $btnCreateId ?? '' }}" onclick="{{$btnCreateOnclick ?? ''}}" type="button"><i class="fa fa-plus white"></i></button>
                        @endif
                    {{-- </div> --}}
                    @if($inputGroup)
                </div>
            @endif
            @if(!isset($noLabel) || !$noLabel)
        </div>
        @if(!isset($nogrouprow) || !$nogrouprow) </div> @endif
@endif

@if (isset($isChild) && $isChild && $index[0] == '__INDEX__')
<script>
    var {{$varName}};
    var {{$varName.'Result'}};
    @if(isset($preSelected))
            {{$varName.'Result'}} = [{
                select2_id: '{{$preSelected['value']}}',
                select2_text: '{{$preSelected['name']}}'
        @if(isset($preSelected['ext'] ))
            @foreach($preSelected['ext'] as $ext_k => $ext)
                {!! ",$ext_k: '$ext'" !!}
            @endforeach
        @endif
    }];
    @endif
    @if(!$existFilterVar)
        var {{$filterVar}};
    @endif
    $(document).ready(function () {
        {{$filterVar}} =
            {
                filter:{
                    @if(isset($filter))
                    @foreach($filter as $key => $f)
                    {{$key .':'. $f . ','}}
                    @endforeach
                    @endif
                }
            }
        ;
        {{$varName}} = $('#{{$id ?? $attr}}').select2({
            theme: 'bootstrap5',
            allowClear: true,
            placeholder: 'Select here',
            ajax: {
                url: '{{$url ?? ''}}',
                delay: 250,
                cache: false,
                data: function (params) {
                    var query = {
                        '_type': 'query',
                        q: params.term,
                        start: ((params.page || 1) - 1) * 10,
                        length: 10
                    }

                    $.extend(query, {{$filterVar}});
                    return query;
                },
                processResults: function (data, params) {
                    params.page = params.page || 1;
                    var res = [];
                    data.data.forEach(function(d){
                        res.push({'id':d.select2_id, 'text':d.select2_text});
                    });
                    {{$varName.'Result'}} = data.data;
                    return {
                        results: res,
                        pagination: {
                            more: (params.page * 10) < data.recordsFiltered
                        }
                    };
                }
            }
        });

        {{--$('#{{$id ?? $attr}}').on("select2:closing", function(e){--}}
            {{--var val = $(this).next().find(".select2-search__field").val().trim();--}}
            {{--var data = $(this).select2('data');--}}
            {{--var alreadySelected = false;--}}

            {{--data.forEach(function(c, i, a ){--}}
                {{--if(c.text == val){--}}
                    {{--alreadySelected = true;--}}
                {{--}--}}
            {{--});--}}
            {{--if(!alreadySelected && val.length > 0){--}}
                {{--var newOption = new Option(val, val, true, true);--}}
                {{--$(this).append(newOption).trigger('change');--}}
            {{--}--}}
        {{--});--}}
    });

</script>
@else
    @push('js')
        <script>
            var {{$varName}};
            var {{$varName.'Result'}};
            @if(isset($preSelected))
                    {{$varName.'Result'}} = [{
                        select2_id: '{{$preSelected['value']}}',
                        select2_text: '{{$preSelected['name']}}'
                @if(isset($preSelected['ext'] ))
                    @foreach($preSelected['ext'] as $ext_k => $ext)
                        {!! ",$ext_k: '$ext'" !!}
                    @endforeach
                @endif
            }];
            @endif
            @if(!$existFilterVar)
                var {{$filterVar}};
            @endif
            $(document).ready(function () {
                {{$filterVar}} =
                    {
                        filter:{
                            @if(isset($filter))
                            @foreach($filter as $key => $f)
                            {{$key .':'. $f . ','}}
                            @endforeach
                            @endif
                        }
                    }
                ;
                {{$varName}} = $('#{{$id ?? $attr}}').select2({
                    theme: 'bootstrap5',
                    allowClear: true,
                    placeholder: 'Select here',
                    ajax: {
                        url: '{{$url ?? ''}}',
                        delay: 250,
                        cache: false,
                        data: function (params) {
                            var query = {
                                '_type': 'query',
                                q: params.term,
                                start: ((params.page || 1) - 1) * 10,
                                length: 10
                            }

                            $.extend(query, {{$filterVar}});
                            return query;
                        },
                        processResults: function (data, params) {
                            params.page = params.page || 1;
                            var res = [];
                            data.data.forEach(function(d){
                                res.push({'id':d.select2_id, 'text':d.select2_text});
                            });
                            {{$varName.'Result'}} = data.data;
                            return {
                                results: res,
                                pagination: {
                                    more: (params.page * 10) < data.recordsFiltered
                                }
                            };
                        }
                    }
                });

                {{--$('#{{$id ?? $attr}}').on("select2:closing", function(e){--}}
                    {{--var val = $(this).next().find(".select2-search__field").val().trim();--}}
                    {{--var data = $(this).select2('data');--}}
                    {{--var alreadySelected = false;--}}

                    {{--data.forEach(function(c, i, a ){--}}
                        {{--if(c.text == val){--}}
                            {{--alreadySelected = true;--}}
                        {{--}--}}
                    {{--});--}}
                    {{--if(!alreadySelected && val.length > 0){--}}
                        {{--var newOption = new Option(val, val, true, true);--}}
                        {{--$(this).append(newOption).trigger('change');--}}
                    {{--}--}}
                {{--});--}}
            });

        </script>
    @endpush
@endif


