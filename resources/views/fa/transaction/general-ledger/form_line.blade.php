<tr data-index="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "g_partner_type_id",
        'noLabel' => true,
        'type' => 'hidden',
       ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => "account_id",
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
        @component('b.form.select', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "type",
            'noLabel' => true,
            'value'=> ['gl','customer','vendor','bank',],//'asset'],
            'options' => ['GL','Customer','Vendor','Bank',],//'Asset'],
            'selected' => $model->type,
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
                    'attr' => "customer",
                    'readonly' => true,
                    'noLabel' => true,
                    'hidden' => true,
                    'value' => $model->customer ? $model->customer->name : '',
                    'class' => 'bg-white',
                ])
                @endcomponent
            </div>
            <div class="col-md-12">
                @component('b.form.input', [
                    'model' => $model,
                    'isChild' => true,
                    'index' => [$i],
                    'attr' => "vendor",
                    'noLabel' => true,
                    'readonly' => true,
                    'hidden' => true,
                    'value' => $model->type_id ?? '',
                    'class' => 'bg-white',
                ])
                @endcomponent
            </div>
            <div class="col-md-12">
                @component('b.form.input', [
                    'model' => $model,
                    'isChild' => true,
                    'index' => [$i],
                    'attr' => "bankacc",
                    'noLabel' => true,
                    'readonly' => true,
                    'hidden' => true,
                    'value' => $model->type_id ?? '',
                    'class' => 'bg-white',
                ])
                @endcomponent
            </div>
            <div class="col-md-12">
                @component('b.form.input', [
                    'model' => $model,
                    'isChild' => true,
                    'index' => [$i],
                    'attr' => "account",
                    'noLabel' => true,
                    'readonly' => true,
                    'value' => $model->account ? $model->account->name : '',
                    'class' => 'bg-white',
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
                    'attr' => "account_type_customer",
                    'readonly' => true,
                    'noLabel' => true,
                    'hidden' => true,
                    'value' => ucfirst($model->doc_account_type) ?? '',
                    'class' => 'bg-white',
                ])
                @endcomponent
            </div>
            <div class="col-md-12">
                @component('b.form.input', [
                    'model' => $model,
                    'isChild' => true,
                    'index' => [$i],
                    'attr' => "account_type_vendor",
                    'noLabel' => true,
                    'readonly' => true,
                    'hidden' => true,
                    'value' => ucfirst($model->doc_account_type) ?? '',
                    'class' => 'bg-white',
                ])
                @endcomponent
            </div>
            <div class="col-md-12">
                @component('b.form.input', [
                    'model' => $model,
                    'isChild' => true,
                    'index' => [$i],
                    'attr' => "account_type_bankacc",
                    'noLabel' => true,
                    'readonly' => true,
                    'hidden' => true,
                    'value' => ucfirst($model->doc_account_type) ?? '',
                    'class' => 'bg-white',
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
            'class' => 'numeric',
            'required' => true,
            'noLabel' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "credit",
            'class' => 'numeric',
            'required' => true,
            'noLabel' => true,
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "cost_name",
            'noLabel' => true,
            'readonly' => true,
            'value' => $model->costCenter ? $model->costCenter->name : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "profit_name",
            'noLabel' => true,
            'readonly' => true,
            'value' => $model->profitCenter ? $model->profitCenter->name : '',
            'class' => 'bg-white',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "reference",
            'noLabel' => true,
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
        @component('b.form.button', [
            'icon' => 'fa fa-trash',
            'class'=>'btn-danger',
            'onclick'=>"removeLine($i)"
        ])
        @endcomponent
    </td>
</tr>
