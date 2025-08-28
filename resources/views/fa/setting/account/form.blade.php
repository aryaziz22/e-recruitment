@extends('layout.main')
@section('vendor-css')
    <link rel="stylesheet" href="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.css')}}">
@endsection
@section('vendor-js')
    <script src="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{$pageTitle}}</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', [
                    'errors' => $errors
                ])
                @endcomponent
            @endif
            <form action="{{url()->current()}}" id="form" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_retain',
                            'attr' => 'account_id_retain',
                            'required' => true,
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("retain")',
                            'value' => isset($model->retain) ? $model->retain->code . " - " .$model->retain->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_curryear',
                            'attr' => 'account_id_curryear',
                            'required' => true,
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("curryear")',
                            'value' => isset($model->curryear) ? $model->curryear->code . " - " .$model->curryear->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_comp',
                            'attr' => 'account_id_comp',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("comp")',
                            'value' => isset($model->comp) ? $model->comp->code . " - " .$model->comp->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_movement',
                            'attr' => 'account_id_movement',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("movement")',
                            'value' => isset($model->movement) ? $model->movement->code . " - " .$model->movement->name : '',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'cost_center_movement',
                            'attr' => 'cost_center_id_movement',
                            'btnId' => 'cost_center-search',
                            'btnOnclick' => 'openCostCenter("movement")',
                            'value' => isset($model->cost_movement) ? $model->cost_movement->code . " - " .$model->cost_movement->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_stockinprocess',
                            'attr' => 'account_id_stockinprocess',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("stockinprocess")',
                            'value' => isset($model->stockinprocess) ? $model->stockinprocess->code . " - " .$model->stockinprocess->name : '',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'cost_center_stockinprocess',
                            'attr' => 'cost_center_id_stockinprocess',
                            'btnId' => 'cost_center-search',
                            'btnOnclick' => 'openCostCenter("stockinprocess")',
                            'value' => isset($model->cost_stockinprocess) ? $model->cost_stockinprocess->code . " - " .$model->cost_stockinprocess->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_taxdebt',
                            'attr' => 'account_id_taxdebt',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("taxdebt")',
                            'value' => isset($model->taxdebt) ? $model->taxdebt->code . " - " .$model->taxdebt->name : '',
                            ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'profit_center_taxdebt',
                            'attr' => 'profit_center_id_taxdebt',
                            'btnId' => 'profit_center-search',
                            'btnOnclick' => 'openProfitCenter("taxdebt")',
                            'value' => isset($model->profit_taxdebt) ? $model->profit_taxdebt->code . " - " .$model->profit_taxdebt->name : '',
                            ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_bankfee',
                            'attr' => 'account_id_bankfee',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("bankfee")',
                            'value' => isset($model->bankfee) ? $model->bankfee->code . " - " .$model->bankfee->name : '',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'cost_center_bankfee',
                            'attr' => 'cost_center_id_bankfee',
                            'btnId' => 'cost_center-search',
                            'btnOnclick' => 'openCostCenter("bankfee")',
                            'value' => isset($model->cost_bankfee) ? $model->cost_bankfee->code . " - " .$model->cost_bankfee->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_paymentrequest_internal',
                            'attr' => 'account_id_paymentrequest_internal',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("paymentrequest_internal")',
                            'value' => isset($model->paymentrequest_internal) ? $model->paymentrequest_internal->code . " - " .$model->paymentrequest_internal->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_paymentrequest_external',
                            'attr' => 'account_id_paymentrequest_external',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("paymentrequest_external")',
                            'value' => isset($model->paymentrequest_external) ? $model->paymentrequest_external->code . " - " .$model->paymentrequest_external->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_billing_internal',
                            'attr' => 'account_id_billing_internal',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("billing_internal")',
                            'value' => isset($model->billing_internal) ? $model->billing_internal->code . " - " .$model->billing_internal->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_billing_external',
                            'attr' => 'account_id_billing_external',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("billing_external")',
                            'value' => isset($model->billing_external) ? $model->billing_external->code . " - " .$model->billing_external->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_grir',
                            'attr' => 'account_id_grir',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("grir")',
                            'value' => isset($model->grir) ? $model->grir->code . " - " .$model->grir->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_stockopname',
                            'attr' => 'account_id_stockopname',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("stockopname")',
                            'value' => isset($model->stockopname) ? $model->stockopname->code . " - " .$model->stockopname->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'hiddenAttr' => 'account_materialdispose',
                            'attr' => 'account_id_materialdispose',
                            'btnId' => 'account-search',
                            'btnOnclick' => 'openAccount("materialdispose")',
                            'value' => isset($model->materialdispose) ? $model->materialdispose->code . " - " .$model->materialdispose->name : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-end">
                        @component('b.form.button', ['type' => 'submit', 'text' => 'Save'])
                        @endcomponent
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('modal')
    @component('b.modal', ['id' => 'modal-account-from', 'title' => 'Account' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\Account(),
            'id' => 'account-from-grid',
            'url' => url('dp/fa/masterdata/account/not-summary'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickAccountFrom(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent
    @component('b.modal', ['id' => 'modal-costCenter', 'title' => 'Cost Center' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\CostCenter,
            'id' => 'cost_center-grid',
            'url' => url('dp/fa/masterdata/cost-center/not-group'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickCostCenter(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent
    @component('b.modal', ['id' => 'modal-pc', 'title' => 'Profit Center' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\ProfitCenter,
            'id' => 'profit_center-grid',
            'url' => url('dp/fa/masterdata/profit-center/is-not-group'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickProfitCenter(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent
@endpush
@push('js')
    <script>
        var selected = '';
        var selectedCost = '';
        var selectedPC = '';

        const openAccount = (account) => {
            selected = account;
            $('#modal-account-from').modal('show');
        }

        const pickAccountFrom = (data) => {
            console.log(selected);
            $('#account_id_'+selected).val(data.code + " - " + data.name);
            $('#account_'+selected).val(data.code);
            $('#modal-account-from').modal('hide');
        }

        const openCostCenter = (type) => {
            selectedCost = type;
            $('#modal-costCenter').modal('show');
            console.log(selectedCost)
        }

        const pickCostCenter = (data) => {
            $('#cost_center_id_'+selectedCost).val(data.code + " - " + data.name);
            $('#cost_center_'+selectedCost).val(data.code);
            $('#modal-costCenter').modal('hide');
        }

        const openProfitCenter = (type) => {
            selectedPC = type;
            $('#modal-pc').modal('show');
            console.log(selectedPC)
        }

        const pickProfitCenter = (data) => {
            $('#profit_center_id_'+selectedPC).val(data.code + " - " + data.name);
            $('#profit_center_'+selectedPC).val(data.code);
            $('#modal-pc').modal('hide');
        }
    </script>
@endpush
