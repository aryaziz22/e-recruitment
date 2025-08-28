<tr data-index="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "reference_id",
        'noLabel' => true,
        'type' => 'hidden',
        'value' => $model->reference_id ? $model->reference_id : '',
    ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "reference_line_id",
        'noLabel' => true,
        'type' => 'hidden',
        'value' => $model->reference_line_id ? $model->reference_line_id : '',
    ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "reference",
        'noLabel' => true,
        'type' => 'hidden',
        'value' => $model->reference ? $model->reference : '',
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
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "sales_order_no",
            'noLabel' => true,
            'value' => $model->salesOrder ? $model->salesOrder->document_no : '',
            'disabled' => true,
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
            'btnOnclick' => 'openWarehouse()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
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
            'ext' => [
                'data-kt-autosize' => 'true'
            ]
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
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "req_date",
            'type' => 'date',
            'noLabel' => true,
            'value' => $model->req_date ? date('Y-m-d', strtotime($model->req_date)) : date('Y-m-d'),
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
            'ext' => [
                'data-kt-autosize' => 'true'
            ]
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
