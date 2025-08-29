<tr data-index="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => 'document_type_id',
        'type' => 'hidden',
        'noLabel' => true,
    ])
    @endcomponent
    @component('b.form.input', [
        'model' => $model,
        'isChild' => true,
        'index' => [$i],
        'attr' => 'account_id',
        'type' => 'hidden',
        'noLabel' => true,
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
        @component('b.form.select', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "type",
            'noLabel' => true,
            'value'=> ['customer','vendor'],
            'options' => ['Customer','Vendor'],
            'selected' => $model->type == 'customer' ? 'Customer' : 'Vendor',
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "doctype_name",
            'readonly' => true,
            'required' => true,
            'noLabel' => true,
            'value' =>  isset($model->documentType) ? $model->documentType->name : '',
            'class' => 'bg-white'
        ])
        @endcomponent
    </td>
    <td>
        @component('b.form.input', [
            'model' => $model,
            'isChild' => true,
            'index' => [$i],
            'attr' => "account_name",
            'readonly' => true,
            'required' => true,
            'noLabel' => true,
            'value' =>  isset($model->account) ? $model->account->name : '',
            'class' => 'bg-white'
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
