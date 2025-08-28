<div class="tab-pane {{$model->exists && $i == 0 ? 'active' : ''}}" id="workflow-tab-{{$i}}" role="tabpanel" data-index="{{$i}}">
    @component('b.form.input', [
        'model' => $model,
        'attr' => 'id',
        'index' => [$i],
        'isChild' => true,
        'type' => 'hidden',
    ])
    @endcomponent

    <div class="row">
        <div class="col-md-4">
            @component('b.form.input', [
                'model' => $model,
                'attr' => 'order_no',
                'index' => [$i],
                'isChild' => true,
                'readonly' => true,
            ])
            @endcomponent
        </div>
    </div>

        <div class="row">
            <div class="col-md-4">
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'name',
                    'index' => [$i],
                    'isChild' => true,
                ])
                @endcomponent
            </div>
        </div>

    <div class="row">
        <div class="col-md-12">
            <h6>Parameter</h6>
            @component('b.form.button', [
                'id' => 'add',
                'text' => 'Add',
                'class'=>'btn-default btn-sm add-item mb-1',
                'onclick'=>'addParam('.$i.')',
            ])
            @endcomponent

            <table id="param-tab-line-{{$i}}" class="table table-bordered table-hover table-sm">
                <thead>
                <tr style="word-wrap: break-word;">
                    <th width="5%">No</th>
                    <th width="30%">Attribute</th>
                    <th width="15">Type</th>
                    <th width="45%">Value</th>
                    <th width="5%">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($model->param as $j => $approvalLineParam)
                    @include('general.setting.workflow-config.form-tab-param', ['i' => $i, 'j' => $j, 'model' => $approvalLineParam])
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <h6>Approver</h6>
            @component('b.form.button', [
                'id' => 'add',
                'text' => 'Add',
                'class'=>'btn-default btn-sm add-item mb-1',
                'onclick'=>'addLine('.$i.')',
            ])
            @endcomponent

            <table id="workflow-tab-line-{{$i}}" class="table table-bordered table-hover table-sm">
                <thead>
                <tr style="word-wrap: break-word;">
                    <th width="5%">No</th>
                    <th width="30%">Attribute</th>
                    <th width="15">Type</th>
                    <th width="45%">Value</th>
                    <th width="5%">Action</th>
                </tr>
                </thead>
                <tbody>
                @foreach($model->detail as $j => $approvalLineDetail)
                    @include('general.setting.workflow-config.form-tab-line', ['i' => $i, 'j' => $j, 'model' => $approvalLineDetail])
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
