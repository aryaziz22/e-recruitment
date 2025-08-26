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
        @component('b.form.select2',[
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'account_type',
            'noLabel' => true,
            'relation' => '',
            'value' => $model->account_type ? $model->account_type : '',
            'placeholder' => 'Select Account Type',
            'data' => [
                [
                    'value' => 'Vendor',
                    'name' => 'Vendor',
                ],
                [
                    'value' => 'Customer',
                    'name' => 'Customer',
                ],
            ],
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.refpicker', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => 'bank',
            'noLabel' => true,
            'hiddenAttr' => 'g_bank_id',
            'btnId' => 'bank-to-search',
            'btnOnclick' => 'openBank()',
            'value' => $model->bank ? $model->bank->name : '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "account_no",
            'noLabel' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "account_name",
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