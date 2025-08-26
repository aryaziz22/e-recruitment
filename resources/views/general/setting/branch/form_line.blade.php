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
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'cost_center',
            'noLabel' => true,
            'hiddenAttr' => 'fa_cost_center_id',
            'btnId' => 'costCenter-to-search',
            'btnOnclick' => 'openCostCenter()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->costCenter ? $model->costCenter->code . ' - ' . $model->costCenter->name : '',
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
