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
        @component('b.form.select', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i, $j],
            'attr' => "column_name",
            'noLabel' => true,
            'value'=> ['user','role'],
            'options' => ['User','By Role'],
            'selected' => $model->column_name,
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
            'btnId' => 'user-value-to-search',
            'btnOnclick' => 'openLine('.$i.', '.$j.')',
            'value' => $model->value_name ?? '',
        ])
        @endcomponent
        <div class="multi-search input-group" data-id="multi-search" style="display: none;">
            <div class="custom-input border border-1 border-gray-300 border-right-0">
                @if($model->multi)
                    @foreach($model->multi as $param)
                        <span class="badge badge-primary">{{$param->value_name}}&nbsp;<i class="fa fa-times" aria-hidden="true" onclick="(removeMulti({{$i}} , {{$j}} ,'{{$param->value}}', '{{$param->value_name}}');$(this).closest('span').remove()"></i></span>
                    @endforeach
                    @endif
            </div>
            <div class="multi-id-div">
                @if($model->multi)
                    @foreach($model->multi as $param)
                        <input class="multi-id" type="hidden" name="multi[{{$i}}][{{$j}}][value][]" value="{{$param->value}}">
                        <input class="multi-id" type="hidden" name="multi[{{$i}}][{{$j}}][value_name][]" value="{{$param->value_name}}">
                    @endforeach
                @endif
            </div>
            <button class="btn btn-icon btn-outline" type="button" onclick="openMulti({{$i}}, {{$j}})">
                <i class="fa fa-search text-warning"></i>
            </button>
            <button class="btn btn-icon btn-danger clear-multi" type="button" onclick="removeMultiInput({{$i}}, {{$j}})">
                <i class="fa fa-times white"></i>
            </button>
        </div>
    </td>
    <td>
        @component('b.form.button', ['icon' => 'fa fa-times', 'class'=>'btn-danger', 'onclick'=>"removeLine($i,$j)"])
        @endcomponent
    </td>
</tr>
