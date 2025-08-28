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
        'attr' => "rek_bank",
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
        'type' => 'hidden'
        ])
        @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "withholding_amount",
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "profit_center_id",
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
            'attr' => "invoice_amount",
            'readonly' => true,
            'noLabel' => true,
            'class' => 'bg-white numeric',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "withholding_invoice",
            'readonly' => true,
            'noLabel' => true,
            'class' => 'bg-white numeric',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "payment_amount",
            'noLabel' => true,
            'readonly' => true,
            'class' => 'bg-white numeric',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "remaining_amount",
            'noLabel' => true,
            'readonly' => true,
            'class' => 'bg-white numeric',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "total_amount",
            'noLabel' => true,
            'class' => 'numeric'
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "decsription",
            'noLabel' => true,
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
