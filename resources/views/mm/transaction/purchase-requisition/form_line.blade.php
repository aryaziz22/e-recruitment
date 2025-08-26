<tr data-index="{{$i}}">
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
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "product_type",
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
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "material_request_no",
            'noLabel' => true,
            'value' => $model->materialRequest ? $model->materialRequest->document_no : '',
            'disabled' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'item_type',
            'noLabel' => true,
            'hiddenAttr' => 'mm_item_type_id',
            'btnId' => 'item_type-to-search',
            'btnOnclick' => 'openItemType()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->itemType ? $model->itemType->name : '',
        ])
        @endcomponent
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "product_type",
            'noLabel' => true,
            'type' => 'hidden',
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
            'class' => 'numeric',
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
            'class' => 'numeric',
            'attr' => "qty_approve",
            'noLabel' => true,
            'readonly' => true,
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
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'class' => 'numeric',
            'attr' => "net_price",
            'noLabel' => true,
            'value' => 0,
            'type' => 'hidden'
        ])
        @endcomponent
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'class' => 'numeric',
            'attr' => "amount",
            'noLabel' => true,
            'readonly' => true,
            'value' => 0,
            'type' => 'hidden'
        ])
        @endcomponent
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'class' => 'numeric',
            'attr' => "qty_mr",
            'noLabel' => true,
            'readonly' => true,
            'type' => 'hidden',
        ])
        @endcomponent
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
