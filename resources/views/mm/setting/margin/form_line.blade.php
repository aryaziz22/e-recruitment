<tr data-index="{{$i}}">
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
            'attr' => "qty",
            'noLabel' => true,
            'class' => 'numeric',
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
            'attr' => "base_price",
            'noLabel' => true,
            'class' => 'numeric',
            'readonly' => true
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.checkbox',[
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'is_harga_jual',
            'noLabel' => true,
            'value' => 1,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.select2',[
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'tipe_margin',
            'noLabel' => true,
            'relation' => '',
            'placeholder' => '',
            'value' => $model->tipe_margin ? $model->tipe_margin : '',
            'data' => [
                [
                    'value' => 'Persen',
                    'name' => 'Persen',
                ],
                [
                    'value' => 'Nominal',
                    'name' => 'Nominal',
                ],
            ],
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "nilai_margin",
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
            'attr' => "harga_jual",
            'class' => 'numeric',
            'noLabel' => true,
            'readonly' => true
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "tax",
            'class' => 'numeric',
            'noLabel' => true,
            'readonly' => true
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "harga_final",
            'class' => 'numeric',
            'noLabel' => true,
            'readonly' => true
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