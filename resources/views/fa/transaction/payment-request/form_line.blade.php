<tr data-index="{{$i}}" data-payment="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "id",
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "tax_id",
        'required' => true,
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
        @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "res_id_line",
        'noLabel' => true,
        'required' => true,
        'type' => 'hidden'
        ])
        @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "type",
        'required' => true,
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "document_date",
        'required' => false,
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "tax_rate",
        'value' => 0,
        'required' => true,
        'noLabel' => true,
        'value' =>  $model->tax ? $model->tax->tax_rate : '',
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "total_amount",
        'required' => true,
        'noLabel' => true,
        'class' => 'numeric',
        'type' => 'hidden',
    ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "trans_type",
        'required' => true,
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "trans_type_id",
        'required' => true,
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "cost_center_id",
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    {{-- @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "fund_center_id",
        'required' => true,
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent --}}
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "gl_account_id",
        'required' => true,
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "amount",
        'noLabel' => true,
        'class' => 'numeric',
        'type' => 'hidden',
        ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "type_id",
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
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "document_ref",
			'readonly' => true,
            'noLabel' => true,
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "payment_amount_temp",
            'disabled' => true,
            'noLabel' => true,
            'class' => 'numeric',
            'value'=>  $model->payment_amount ?? '',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "payment_amount",
            'required' => true,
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
            'attr' => "tax",
            'readonly' => true,
            'noLabel' => true,
            'value'=>  isset($model->tax) ? $model->tax->code : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "description",
            'noLabel' => true,
            'required' => false,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "gl_account",
            'readonly' => true,
            'noLabel' => true,
            'value'=>  isset($model->account) ? $model->account->code : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "cost_center",
            'readonly' => true,
            'noLabel' => true,
            'value'=>  isset($model->cost) ? $model->cost->code : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>
    {{-- <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "fund_center",
            'readonly' => true,
            'noLabel' => true,
            'value'=>  isset($model->fund) ? $model->fund->code : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td> --}}
    {{-- @if(empty($id)) --}}
    <td>
        @component('b.form.button', ['icon' => 'fa fa-times', 'class'=>'btn-danger', 'onclick'=>"removeLinePayment($i)"])
        @endcomponent
    </td>
    {{-- @endif --}}
</tr>
