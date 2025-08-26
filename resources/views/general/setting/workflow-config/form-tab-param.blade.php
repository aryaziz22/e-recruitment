<tr data-index="{{$j}}">
    <td>
        @component('b.form.input', [
            'model' => $model,
            'attr' => 'id',
            'index' => [$i, $j],
            'isChild' => true,
            'type' => 'hidden',
        ])
        @endcomponent
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i, $j],
            'attr' => "line_no",
            'noLabel' => true,
            'readonly' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker-select',[
            'model' => $model,
            'attr' => 'column_name',
            'isChild' => true,
            'index' => [$i, $j],
            'noLabel' => true,
            'url' => url('dp/general/md/module/get-attribute'),
            'btnUpdateDisabled' => true,
            'btnCreateDisabled' => true,
            'filterVar'=>'paramColumnFilter',
            'preSelected' => [
                'selected' => true,
                'name' => $model->refName(),
                'value' => $model->column_name,
                'ext' => [
                    'column_name' => $model->refColumn() ?? '',
                    'table_name' => $model->refTable() ?? '',
                    'column_value' => $model->refValue() ?? '',
                ]
            ],
            'required' => true,
            ])
        @endcomponent
    </td>
    <td>
        @component('b.form.select', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i, $j],
            'attr' => "type",
            'noLabel' => true,
            'value'=> ['value','multivalue'],
            'options' => ['Value','Multi Value'],
            'selected' => $model->type,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'index' => [$i, $j],
            'isChild' => true,
            'noLabel' => true,
            'readonly' => true,
            'required' => true,
            'attr' => 'value_name',
            'hiddenAttr' => 'value',
            'btnId' => 'param-to-search',
            'btnOnclick' => 'openParam('.$i.', '.$j.')',
            'value' => $model->value_name ?? '',
        ])
        @endcomponent
        <div class="multi-search input-group" data-id="multi-search" style="display: none;">
            <div class="custom-input border border-1 border-gray-300 border-right-0">
                @if($model->multi)
                    @foreach($model->multi as $param)
                        <span class="badge badge-primary">{{$param->value_name}}&nbsp;<i class="fa fa-times" aria-hidden="true" onclick="(removeMultiParam({{$i}} , {{$j}} ,'{{$param->value}}', '{{$param->value_name}}'));$(this).closest('span').remove()"></i></span>
                    @endforeach
                    @endif
            </div>
            <div class="multi-id-div">
                @if($model->multi)
                    @foreach($model->multi as $param)
                        <input class="multi-id" type="hidden" name="multi-param[{{$i}}][{{$j}}][value][]" value="{{$param->value}}">
                        <input class="multi-id" type="hidden" name="multi-param[{{$i}}][{{$j}}][value_name][]" value="{{$param->value_name}}">
                    @endforeach
                @endif
            </div>
            <button class="btn btn-icon btn-outline" type="button" onclick="openMultiParam({{$i}}, {{$j}})">
                <i class="fa fa-search text-warning"></i>
            </button>
            <button class="btn btn-icon btn-danger clear-multi" type="button" onclick="removeMultiInputParam({{$i}}, {{$j}})">
                <i class="fa fa-times white"></i>
            </button>
        </div>
    </td>
    <td>
        @component('b.form.button', ['icon' => 'fa fa-times', 'class'=>'btn-danger', 'onclick'=>"removeParam($i,$j)"])
        @endcomponent
    </td>
</tr>
