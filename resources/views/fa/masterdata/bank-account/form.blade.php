@extends('layout.main')
@section('subheader-menu')
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl),
        'class' => 'btn-secondary',
        'text'=>'<i class="fa fa-angle-left"></i> Back',
    ])
    @endcomponent
@endsection
@section('vendor-css')
    <link rel="stylesheet" href="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.css')}}">
@endsection
@section('vendor-js')
    <script src="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
@endsection
@section('css')
    <style>
        .image-input-placeholder {
            background-image: url('{{asset('demo39/assets/media/svg/avatars/blank.svg')}}');
        }

        [data-bs-theme="dark"] .image-input-placeholder {
            background-image: url('{{asset('demo39/assets/media/svg/avatars/blank-dark.svg')}}');
        }
    </style>
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{$pageTitle}} - {{!$model->exists ? 'Create New' : 'Edit'}}</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', [
                    'errors' => $errors
                ])
                @endcomponent
            @endif
            <form action="{{url()->current()}}" method="POST" id="user-form" enctype="multipart/form-data" data-parsley-validate
                data-parsley-excluded="[disabled]">
                @csrf
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'id',
                    'wrapper' => ['col-md-4', 'col-md-8'],
                    'type' => 'hidden',
                    'noLabel' => true,
                ])
                @endcomponent
                <div class="row">
                    <div class="col-md-6">
                        @if (auth()->user()->g_company_id == null)
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'Company',
                                'attr' => 'company',
                                'hiddenAttr' => 'g_company_id',
                                'value' => $model->g_company_id ? $model->company->name : '',
                                'btnOnclick' => 'openCompany()',
                                'btnId' => 'company-to-search',
                            ])
                            @endcomponent
                        @endif
                    </div>
                    <div class="col-md-6"></div>
                    <div class="col-md-6" id="left-side">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Bank',
                            'attr' => 'bank',
                            'hiddenAttr' => 'g_bank_id',
                            'btnId' => 'bank-to-search',
                            'btnOnclick' => 'openBank()',
                            'value' => $model->bank ? $model->bank->name : '',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'no_rekening',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Profit Center',
                            'attr' => 'profit_center',
                            'hiddenAttr' => 'fa_profit_center_id',
                            'btnId' => 'profit_center-to-search',
                            'btnOnclick' => 'openProfitCenter()',
                            'value' => $model->profit_center ? $model->profit_center->name : '',
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="right-side">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Bank Asset Account',
                            'attr' => 'asset_account_name',
                            'hiddenAttr' => 'asset_account',
                            'btnId' => 'asset_account-to-search',
                            'btnOnclick' => 'openAssetAccount()',
                            'value' => $model->asset_account ? $model->account->name : '',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Clearing',
                            'attr' => 'clearingName',
                            'hiddenAttr' => 'clearing',
                            'btnId' => 'clearing-to-search',
                            'btnOnclick' => 'openClearing()',
                            'value' => $model->clearing ? $model->clearingAccount->name : '',
                            'required' => true,
                        ])
                        @endcomponent
                        
                    </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.button', [
                            'text' => 'Save',
                            'class' => 'btn-success',
                            'type' => 'submit',
                            'id' => 'btn-submit'
                        ])
                        @endcomponent
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('modal')

    {{-- Modal Bank --}}
    @component('b.modal',['id' => 'modal-bank', 'title' => 'Bank'])
        @component('b.grid',[
            'model' => new \App\Models\General\Bank(),
            'id' => 'bank-grid',
            'url' => url('dp/general/md/bank/all'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickBank(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Profit Center --}}
    @component('b.modal',['id' => 'modal-profit_center', 'title' => 'Profit Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\ProfitCenter(),
            'id' => 'profit_center-grid',
            'url' => url('dp/fa/masterdata/profit-center/all'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickProfitCenter(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Asset Account --}}
    @component('b.modal',['id' => 'modal-asset_account', 'title' => 'Asset Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'asset_account-grid',
            'url' => url('dp/fa/masterdata/account/all'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickAssetAccount(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Clearing --}}
    @component('b.modal',['id' => 'modal-clearing', 'title' => 'Clearing'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'clearing-grid',
            'url' => url('dp/fa/masterdata/account/all'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickClearing(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Company --}}
    @component('b.modal',['id' => 'modal-company', 'title' => 'Company'])
        @component('b.grid',[
            'model' => new \App\Models\General\Company(),
            'id' => 'company-grid',
            'url' => url('dp/general/setting/company/all'),
            'columns' => [
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickCompany(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

@endpush
@push('js')
    <script>
        // Bank
        const openBank = () =>{
            $('#modal-bank').modal('show');
        }

        const pickBank = (data) => {
            $("[name='g_bank_id']").val(data.id);
            $("[name='bank']").val(data.name);

            $('#modal-bank').modal('hide');
        }

        // Profit Center
        const openProfitCenter = () =>{
            $('#modal-profit_center').modal('show');
        }

        const pickProfitCenter = (data) => {
            $("[name='fa_profit_center_id']").val(data.id);
            $("[name='profit_center']").val(data.name);

            $('#modal-profit_center').modal('hide');
        }

        // Asset Account
        const openAssetAccount = () =>{
            $('#modal-asset_account').modal('show');
        }

        const pickAssetAccount = (data) => {
            $("[name='asset_account']").val(data.id);
            $("[name='asset_account_name']").val(data.name);

            $('#modal-asset_account').modal('hide');
        }

        // Clearing
        const openClearing = () =>{
            $('#modal-clearing').modal('show');
        }

        const pickClearing = (data) => {
            $("[name='clearing']").val(data.id);
            $("[name='clearingName']").val(data.name);

            $('#modal-clearing').modal('hide');
        }

        // Company
        const openCompany = () =>{
            $('#modal-company').modal('show');
        }

        const pickCompany = (data) => {
            $("[name='g_company_id']").val(data.id);
            $("[name='company']").val(data.name);

            $('#modal-company').modal('hide');
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();
    </script>
@endpush
