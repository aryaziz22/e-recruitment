<tr data-index="{{$j}}">
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$j],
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
            'index' => [$j],
            'attr' => 'branch',
            'noLabel' => true,
            'hiddenAttr' => 'g_branch_id',
            'btnId' => 'branch-to-search',
            'btnOnclick' => 'openBranch()',
            'btnOnclickDisabled' => true,
            'btnCloseDisabled' => true,
            'value' => $model->branch ? $model->branch->name : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.button', [
            'icon' => 'fa fa-trash', 
            'class'=>'btn-danger', 
            'onclick'=>"removeLineExtend($j)"
        ])
        @endcomponent
    </td>
</tr>