<tr data-index="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "type",
        'noLabel' => true,
        'type' => 'hidden',
        ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "reference_line_id",
        'noLabel' => true,
        'type' => 'hidden',
        ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "reference_id",
        'noLabel' => true,
        'type' => 'hidden',
        ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "reference",
        'noLabel' => true,
        'type' => 'hidden',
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
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "material_type",
            'noLabel' => true,
            'disabled' => true,
            'value' => $model->materialItem ? $model->materialItem->materialType->name : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.textarea',[
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'material_description',
            'noLabel' => true,
            'readonly' => true,
            'rows' => 1,
            'value' => $model->materialItem ? $model->materialItem->description : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "qty_left",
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
            'attr' => "qty",
            'noLabel' => true,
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
            'btnOnclick' => 'openUom()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->uom ? $model->uom->symbol : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'warehouse',
            'noLabel' => true,
            'hiddenAttr' => 'mm_warehouse_id',
            'btnId' => 'warehouse-to-search',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'disabled' => true,
            'value' => $model->warehouse ? $model->warehouse->name : '',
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
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'disabled' => true,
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
            'attr' => 'note',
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
