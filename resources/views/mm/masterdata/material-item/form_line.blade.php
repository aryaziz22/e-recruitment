<tr data-index="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "mm_material_request_id",
        'noLabel' => true,
        'type' => 'hidden',
        'value' => $model->materialRequest ? $model->materialRequest->id : '',
        ])
    @endcomponent
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "line_no",
            'noLabel' => true,
            'readonly' => true,
            'value' => ''.$no.'',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'uom',
            'noLabel' => true,
            'hiddenAttr' => 'mm_uom_id',
            'btnId' => 'uom-to-search',
            'btnOnclick' => 'openUomLine()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->uom ? $model->uom->symbol : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "qty",
            'class' => 'numeric',
            'noLabel' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "uom_parent",
            'noLabel' => true,
            'readonly' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "barcode",
            'noLabel' => true,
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