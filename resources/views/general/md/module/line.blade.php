<tr data-index="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => 'g_module_id',
        'noLabel' => true,
        'type' => 'hidden',
    ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => 'id',
        'noLabel' => true,
        'type' => 'hidden',
    ])
    @endcomponent
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'name',
            'noLabel' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'column_ref',
            'hiddenAttr' => 'column_reference',
            'noLabel' => true,
            'value' => $model->column_reference ?? '',
            'readonly' => true,
            'btnOnclickDisabled' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.select2',[
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'table_name',
            'relation' => '',
            'url' => 'dp/general/table/get-table',
            'noLabel' => true,
            'value' => $model->exists ? $model->table_name : '',
            'placeholder' => 'Select Table Name',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'column',
            'hiddenAttr' => 'column_name',
            'noLabel' => true,
            'value' => $model->column_name ?? '',
            'readonly' => true,
            'btnOnclickDisabled' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'value',
            'hiddenAttr' => 'column_value',
            'noLabel' => true,
            'value' => $model->column_value ?? '',
            'readonly' => true,
            'btnOnclickDisabled' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.button', [
            'icon' => 'fa fa-trash',
            'class'=>'btn-danger',
            'onclick'=>"removeLine($i)"
        ])
        @endcomponent
    </td>
</tr>
