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
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'type' => 'hidden',
        'attr' => "type",
        'noLabel' => true,
        ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'type' => 'hidden',
        'isChild' => true,
        'index' => [$i],
        'attr' => "product_price",
        'noLabel' => true,
        'class' => 'numeric',
        'readonly' => true,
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
            'attr' => 'material',
            'noLabel' => true,
            'hiddenAttr' => 'mm_material_item_id',
            'btnId' => 'material-to-search',
            'btnOnclick' => 'openMaterial()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->materialItem ? $model->materialItem->code . ' - ' . $model->materialItem->name : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input',[
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'material_type',
            'noLabel' => true,
            'readonly' => true,
            'value' => $model->materialItem ? $model->materialItem->materialType->name : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "saldo_stock",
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
            'attr' => "satuan",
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
            'attr' => "qty_stock",
            'noLabel' => true,
            'class' => 'numeric',
            'readonly' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "qty_real",
            'noLabel' => true,
            'class' => 'numeric',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "qty_difference",
            'noLabel' => true,
            'class' => 'numeric',
            'readonly' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "unit_price",
            'class' => 'numeric',
            'noLabel' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'storage',
            'noLabel' => true,
            'hiddenAttr' => 'mm_storage_id',
            'btnId' => 'storage-to-search',
            'btnOnclick' => 'openStorage()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->storage ? $model->storage->name : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'cost_center',
            'noLabel' => true,
            'hiddenAttr' => 'fa_cost_center_id',
            'btnId' => 'cost_center-to-search',
            'btnOnclick' => 'openCostCenter()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->fa_cost_center_id ? $model->costCenter->code . ' - ' . $model->costCenter->name : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.textarea',[
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'description',
            'noLabel' => true,
            'rows' => 1,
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