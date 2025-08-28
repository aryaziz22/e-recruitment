<tr data-index="{{$i}}" data-account="{{$i}}">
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
        'attr' => "account_id",
        'required' => true,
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

    {{-- open fund_center_id --}}
    {{-- @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "fund_center_id",
        'noLabel' => true,
        'type' => 'hidden',
        ])
    @endcomponent --}}
    {{-- close fund_center_id --}}

    {{-- @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "trading_partner_id",
        'noLabel' => true,
        'type' => 'hidden',
        ])
    @endcomponent --}}
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "tax_id",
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
        'noLabel' => true,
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
        'attr' => "ref_doc_type",
        'noLabel' => true,
        'type' => 'hidden'
    ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "ref_doc_no",
        'noLabel' => true,
        'type' => 'hidden'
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
        <div class="row">
            <div class="col-md-12">
                @component('b.form.input', [
                       'model' => $model,
                       'isChild' => true,
                       'index' => [$i],
                       'attr' => "bankacc",
                       'readonly' => true,
                       'noLabel' => true,
                       'value' =>  $model->bankacc ? $model->bankacc->no : '',
                       'class' => 'bg-white',
                       'hidden' => true
                   ])
                @endcomponent
            </div>
            <div class="col-md-12">
                @component('b.form.input', [
                    'model' => $model,
                    'isChild' => true,
                    'index' => [$i],
                    'attr' => "account",
                    'readonly' => true,
                    'noLabel' => true,
                    'value'=>  $model->account_id,
                    'class' => 'bg-white',
                    'hidden' => true,
                    'ext'=>['style'=>'width:120px']
                ])
                @endcomponent
            </div>
        </div>
    </td>
    <td>
        <div class="row">
            <div class="col-md-12">
                @component('b.form.input', [
                        'model' => $model,
                        'isChild' => true,
                        'index' => [$i],
                        'attr' => "account_type_bankacc",
                        'readonly' => true,
                        'noLabel' => true,
                        'value' =>  $model->bankacc ? $model->account_id : '',
                        'class' => 'bg-white',
                        'hidden' => true,
                        'ext'=>['style'=>'width:120px']
                   ])
                @endcomponent
            </div>
        </div>
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "debit",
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
            'attr' => "credit",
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
            'value'=>  $model->tax_id,
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "total_amount",
            'readonly' => true,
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
            'attr' => "cost_center",
            'readonly' => true,
            'noLabel' => true,
            'value'=>  isset($model->cost) ? $model->cost->code : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>

        {{-- open fund_center --}}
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
        {{-- end fund_center --}}
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "profit_center",
            'required' => true,
            'readonly' => true,
            'noLabel' => true,
            'value'=>  isset($model->profit) ? $model->profit->code : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>

    {{-- <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "trading_partner",
            'readonly' => true,
            'noLabel' => true,
            'value'=>  isset($model->trading) ? $model->trading->code : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td> --}}
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "reference",
            'noLabel' => true,
            'required' => true,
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
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.button', ['icon' => 'fa fa-times', 'class'=>'btn-danger', 'onclick'=>"removeLineAccount($i)"])
        @endcomponent
    </td>
</tr>
