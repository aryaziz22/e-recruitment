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
                    'type' => 'hidden',
                    'noLabel' => true,
                ])
                @endcomponent
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'partner_id',
                    'type' => 'hidden',
                    'noLabel' => true,
                    'value' => $model->partner ? $model->partner->code : null,
                ])
                @endcomponent

                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'document_no',
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.select', [
                            'model' => $model,
                            'attr' => 'type',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'required' => true,
                            'value' => [
                                'invoice',
                                'invoice-non-po',
                                'internal-personal',
                                'internal-non-personal',
                                'kas-kecil',
                            ],
                            'options' => [
                                'Invoice',
                                'Invoice Non Po',
                                'Internal Personal',
                                'Internal Non Personal',
                                'Kas Kecil',
                            ],
                            'selected' => $model->type,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Vendor',
                            'attr' => 'vendor',
                            'hiddenAttr' => 'g_partner_id',
                            'btnId' => 'vendor-to-search',
                            'btnOnclick' => 'openVendor()',
                            'btnCloseId' => 'vendor-delete',
                            'value' => $model->g_partner_id ? $model->partner->code . ' - ' . $model->partner->name : '',
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Employee',
                            'attr' => 'employee',
                            'hiddenAttr' => 'g_employee_id',
                            'btnId' => 'employee-to-search',
                            'btnOnclick' => 'openEmployee()',
                            'btnCloseId' => 'employee-delete',
                            'value' => $model->g_employee_id ? $model->employee->code . ' - ' . $model->employee->name : '',
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'reference',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ]
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'document_date',
                            'type' => 'date',
                            'value' => $model->document_date ? date('Y-m-d', strtotime($model->document_date)) : date('Y-m-d'),
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'posting_date',
                            'type' => 'date',
                            'value' => $model->posting_date ? date('Y-m-d', strtotime($model->posting_date)) : date('Y-m-d'),
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'due_date',
                            'type' => 'date',
                            'value' => $model->due_date ? date('Y-m-d', strtotime($model->due_date)) : null,
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'class' => 'faktur',
                            'attr' => 'faktur_pajak',
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Rekening Bank',
                            'attr' => 'rekening_bank',
                            'hiddenAttr' => 'rek_bank',
                            'btnId' => 'bank-search',
                            'btnOnclick' => 'openRekBank()',
                            'value' =>
                                $model->rek_bank == null
                                    ? ''
                                    : (isset($model->rekeningBank)
                                        ? $model->rekeningBank->bank->name . ' - ' . $model->rek_bank
                                        : $model->rek_bank),
                            // 'required' =>
                            //     $fiSetting->pyr_mandatory_bankacc == null ? false : ($fiSetting->pyr_mandatory_bankacc == 1 ? true : false),
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-12">
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'note',
                            'wrapper' => ['col-md-2', 'col-md-10'],
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ]
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="separator my-md-5"></div>
                <h5>Line</h5>
                <div class="row mb-5">
                    <div class="col-md-12">
                        <template class="tmpl-line-payment">@include('fa.transaction.payment-request.form_line', [
                            'i' => '__INDEX__',
                            'model' => new \App\Models\FA\PaymentRequestLine(),
                        ])
                        </template>
                        <template class="tmpl-line-account">@include('fa.transaction.payment-request.form_line_account', [
                            'i' => '__INDEX__',
                            'model' => new \App\Models\FA\PaymentRequestGLAccount(),
                        ])
                        </template>
                    </div>
                </div>
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" id="nav-payment">
                        <a class="nav-link active" id="payment-tab" data-bs-toggle="tab" href="#payment" role="tab"
                            aria-controls="payment" aria-selected="true">Payment Req Type</a>
                    </li>
                    <li class="nav-item" id="nav-account">
                        <a class="nav-link" id="account-tab" data-bs-toggle="tab" href="#account-panel" role="tab"
                            aria-controls="account" aria-selected="false">GL Account</a>
                    </li>
                    {{-- <li class="nav-item" id="nav-withholding">
                        <a class="nav-link" id="withholding-tab" data-bs-toggle="tab" href="#withholding" role="tab"
                            aria-controls="withholding" aria-selected="false">Withholding Tax</a>
                    </li>
                    <li class="nav-item" id="nav-invoice-dp" style="display:none">
                        <a class="nav-link" id="invoice-dp-tab" data-bs-toggle="tab" href="#invoice-dp" role="tab"
                            aria-controls="invoice-dp" aria-selected="false">Down Payment</a>
                    </li> --}}
                </ul>
                <div class="card border-top-0 shadow-none rounded-0">
                    <div class="card-body">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="payment" role="tabpanel" aria-labelledby="payment-tab">
                                @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addPayment()'])
                                @endcomponent
                                <div class="scroll my-5">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-bordered table-hover" id="line-item-payment">
                                                <thead>
                                                    <tr style="white-space: nowrap">
                                                        <th class="min-w-75px">No</th>
                                                        <th class="min-w-150px">Assignment</th>
                                                        <th class="min-w-150px">Amount</th>
                                                        <th class="min-w-100px">Payment Request Amount</th>
                                                        <th class="min-w-150px">PPN Tax</th>
                                                        <th class="min-w-100px">Note</th>
                                                        <th class="min-w-150px">Gl Acc</th>
                                                        <th class="min-w-100px">Cost Center</th>
                                                        {{-- <th class="min-w-100px">Fund Center</th> --}}
                                                        <th class="w-50px">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($model->paymentRequestLine as $i => $paymentRequestLine)
                                                        @include('fa.transaction.payment-request.form_line', [
                                                            'i' => $i,
                                                            'model' => $paymentRequestLine,
                                                        ])
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="account-panel" role="tabpanel" aria-labelledby="account-tab">
                                @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addGLAccount()'])
                                @endcomponent
                                <div class="scroll my-5">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <table class="table table-bordered table-hover" id="line-item-account">
                                                <thead>
                                                    <tr style="white-space: nowrap">
                                                        <th class="min-w-75px">No</th>
                                                        <th class="min-w-100px">Account Type</th>
                                                        <th class="min-w-100px">GL Account</th>
                                                        <th class="min-w-150px">Debit</th>
                                                        <th class="min-w-150px">Credit</th>
                                                        <th class="min-w-150px">Tax</th>
                                                        <th class="min-w-150px">Total</th>
                                                        <th class="min-w-150px">Cost Center</th>
                                                        <th class="min-w-150px">Profit Center</th>
                                                        <th class="min-w-150px">Assignment</th>
                                                        <th class="min-w-150px">Description</th>
                                                        <th class="w-50px">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($model->paymentRequestGLAccount as $i => $paymentRequestGLAccount)
                                                        @include('fa.transaction.payment-request.form_line_account', [
                                                            'i' => $i,
                                                            'model' => $paymentRequestGLAccount,
                                                        ])
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row my-5">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'label' => 'Total Line Amount',
                            'attr' => "amount",
                            'class' => 'numeric',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => "grand_total",
                            'class' => 'numeric',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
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
    @component('b.modal',['id' => 'modal-gl-tax', 'title' => 'Tax'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Tax(),
            'id' => 'gl-tax-grid',
            'url' => url('dp/fa/masterdata/tax/purchase'),
            'columns' => [
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickGlTax(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-payment-tax', 'title' => 'Tax'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Tax(),
            'id' => 'payment-tax-grid',
            'url' => url('dp/fa/masterdata/tax/purchase'),
            'columns' => [
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickPaymentTax(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-vendor', 'title' => 'Vendor'])
        @component('b.grid',[
            'model' => new \App\Models\General\Partner(),
            'id' => 'vendor-grid',
            'url' => url('dp/general/setting/partner/is-vendor'),
            'columns' => [
                'code',
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickVendor(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-account', 'title' => 'Chart of Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'account-grid',
            'url' => url('dp/fa/masterdata/account/all-notrecount'),
            'columns' => [
                'code',
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickAccount(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-gl-account', 'title' => 'Chart of Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'gl-account-grid',
            'url' => url('dp/fa/masterdata/account/all-notrecount'),
            'columns' => [
                'code',
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickGlAccount(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-bank-partner', 'title' => 'Rekening Bank'])
        @component('b.grid',[
            'model' => new \App\Models\General\PartnerBankLine(),
            'id' => 'bankPartner-grid',
            'url' => url('dp/general/setting/partner/vendor-bank'),
            'columns' => [
                'bank.name',
                'account_no',
                'account_name',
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
    @component('b.modal',['id' => 'modal-gl-cost', 'title' => 'Cost Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\CostCenter(),
            'id' => 'gl-cost-grid',
            'url' => url('dp/fa/masterdata/cost-center/not-group'),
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
                                'onclick' => "pickGlCost(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-payment-cost', 'title' => 'Cost Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\CostCenter(),
            'id' => 'payment-cost-grid',
            'url' => url('dp/fa/masterdata/cost-center/not-group'),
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
                                'onclick' => "pickPaymentCost(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-profit', 'title' => 'Profit Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\ProfitCenter(),
            'id' => 'profit-grid',
            'url' => url('dp/fa/masterdata/profit-center/is-not-group'),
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
                                'onclick' => "pickGlProfit(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-bankacc', 'title' => 'Bank Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\BankAccount(),
            'id' => 'bankacc-grid',
            'url' => url('dp/fa/masterdata/bank-account/all'),
            'columns' => [
                'no_rekening',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickBankAcc(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-bank-accounting', 'title' => 'Bank Accounting'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'bank-accounting-grid',
            'url' => url('dp/fa/masterdata/bank-account/bank-accounting'),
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
                                'onclick' => "pickBankAccounting(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-sa', 'title' => 'Goods Receipt'])
        @component('b.grid',[
            'model' => new \App\Models\FA\OpenItem(),
            'id' => 'sa-grid',
            'url' => url('dp/fa/transaction/payment-request/gr-ir'),
            'columns' => [
                'document_no',
                'line_no',
                'document_date',
                'type_id',
                'grand_total',
                'reference',
                'description_header',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickSa(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
        var clickedLine = clickedLineTr = null;
        var index = {{ $model->paymentRequestLine->count() - 1 }};
        var indexGl = {{ $model->paymentRequestGLAccount->count() - 1 }};

        const hideVendor = (change) => {
            type = $('#type').val();

            if(type == 'invoice')
            {
                $('#form-vendor').show();
                $('#form-employee').hide();
                $('#faktur_pajak').prop('required', true);
                $('#faktur_pajak').parent().parent().find('label').addClass('required');
                $('#vendor').prop('required', true);
                $('#vendor').parent().parent().parent().find('label').addClass('required');
                $('#employee').prop('required', false);
            }
            else if(type == 'invoice-non-po')
            {
                $('#form-vendor').show();
                $('#form-employee').hide();
                $('#nav-payment').hide();
                $('#nav-account a').tab('show');
                $('#faktur_pajak').prop('required', true);
                $('#faktur_pajak').parent().parent().find('label').addClass('required');
                $('#vendor').prop('required', true);
                $('#vendor').parent().parent().parent().find('label').addClass('required');
            }
            else if(type == 'internal-personal')
            {
                $('#form-vendor').hide();
                $('#form-employee').show();
                $('#employee').prop('required', true);
                $('#employee').parent().parent().parent().find('label').addClass('required');
            }
            else if(type == 'internal-non-personal')
            {
                $('#form-vendor').hide();
                $('#form-employee').show();
            }
            else if(type == 'kas-kecil')
            {
                $('#form-vendor').hide();
                $('#form-employee').hide();
                $('#nav-payment a').tab('show');
                $('#faktur_pajak').prop('required', false);
                $('#vendor').prop('required', false);
            }
        }

        $('#type').on('change', function(){
            $('#nav-payment').show();
            $('#nav-account').show();
            $('#faktur_pajak').parent().parent().find('label').removeClass('required');
            $('#vendor').parent().parent().parent().find('label').removeClass('required');
            $('#employee').parent().parent().parent().find('label').removeClass('required');
            $('#employee').prop('required', false);
            hideVendor(true);
            removeAllLinePayments();
            $('#vendor-delete').click();
            $('#employee-delete').click();
            $('#line-item-payment > tbody > tr').remove();
            $('#line-item-account > tbody > tr').remove();
        });

        function removeAllLineAccounts() {
            var iacc = 0;
            $('#line-item-account tbody tr').each(function() {
                removeLineAccount(iacc);
                iacc++;
            });
        }

        function removeAllLinePayments() {
            var i = 0;
            $('#line-item-payment tbody tr').each(function() {
                removeLinePayment(i);
                i++;
            });
        }

        function removeLineAccount(index) {
            var $tr = $('[data-account="' + index + '"]');
            var line_id = $tr.find('[data-id="id"]').val();
            if (line_id !== '') {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteLineAccount[]',
                    value: line_id
                }).appendTo('#delete-account');
            }
            $tr.remove();
            renumberLineAccount();
            sumGrandTotal();
            setNumeric();
        }

        function removeLinePayment(index) {
            var $tr = $('[data-payment="' + index + '"]');
            var line_id = $tr.find('[data-id="id"]').val();
            var type_id = $tr.find('[data-id="trans_type"]').val();
            if (line_id !== '') {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteLinePayment[]',
                    value: line_id
                }).appendTo('#delete-payment');
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteLinePaymentType[]',
                    value: type_id
                }).appendTo('#delete-payment');

            }
            $tr.remove();
            renumberLinePayment();
            sumGrandTotal();
            setNumeric();
        }

        function checkType() {
            var type = $('#type').val();
            $('#line-item-account tbody tr').each(function() {
                if (type == 'kas-kecil') {
                    $('[id$="bankacc"]', this).parent().css('display', '');
                    $('[id$="account"]', this).parent().css('display', 'none');
                    $('[id$="type"]', this).val('bank');
                    $('#line-item-account > tbody').on('click', '[data-id="bankacc"]', function() {
                        clickedLine = $(this).closest('tr').data('index');
                        openBankAcc();
                    });
                } else {
                    $('[id$="bankacc"]', this).parent().css('display', 'none');
                    $('[id$="account"]', this).parent().css('display', '');
                    $('[id$="type"]', this).val('gl');
                }

            });
        }

        function addGLAccount() {
            var tpl = $('template.tmpl-line-account')

            indexGl++;
            var template = tpl.html().replace(/__INDEX__/g, indexGl);

            $('#line-item-account > tbody').append(template);

            clickedLine = indexGl;

            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');
            // $tr.find("[data-id='trading_partner']").val(trading_partner);
            // $tr.find("[data-id='trading_partner_id']").val(trading_partner);

            checkType();
            renumberLineAccount();
            setNumeric();
        }

        function renumberLineAccount() {
            var indexGl = 1;
            $('#line-item-account tbody tr').each(function() {
                $(this).find('[data-id="line_no"]').val(indexGl);
                indexGl++;
            });
        }

        function addPayment() {
            type = $('#type').val();

            if (type == 'invoice') {
                openSa();
            } else if (type == 'um-invoice') {
                // openPo();
            } else if (type == 'kas-kecil') {
                openPetty();
            } else if (type == 'payroll') {
                // openPayroll();
            }
        }

        $('#line-item-account > tbody').on('input', '[data-id="debit"]', function() {
            clickedLine = $(this).closest('tr').data('index');

            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='credit']").val(0);

            sumGrandTotal();
        });

        $('#line-item-account > tbody').on('input', '[data-id="credit"]', function() {
            clickedLine = $(this).closest('tr').data('index');

            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='debit']").val(0);

            sumGrandTotal();
        });

        $('#line-item-payment > tbody').on('change', '[data-id=payment_amount]', function() {

            clickedLine = $(this).closest('tr').data('index');
            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');

            old_payment = $tr.find("[data-id='payment_amount']").val();
            payment = $tr.find("[data-id='amount']").val();

            if (old_payment > payment && payment != "") {
                swal('', 'Payment cant over than ' + payment, 'error');
                $tr.find("[data-id='payment_amount']").val(payment);
            } else {
                sumGrandTotal();
            }
        });

        $('#line-item-account > tbody').on('click', '[data-id="profit_center"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            openGlProfit();
        });

        function openGlProfit() {
            $('#modal-profit').modal('show');
        }

        function pickGlProfit(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='profit_center_id']").val(data.code);
            $tr.find("[data-id='profit_center']").val(data.code);
            $('#modal-profit').modal('hide');
        }

        $('#line-item-account > tbody').on('click', '[data-id="tax"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            openGlTax();
        });

        function openGlTax() {
            if ($('#type').val() !== 'wht-reimburse') $('#modal-gl-tax').modal('show');
        }

        function pickGlTax(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='tax_id']").val(data.code);
            $tr.find("[data-id='tax_rate']").val(data.tax_rate);
            $tr.find("[data-id='tax']").val(data.code);

            $('#modal-gl-tax').modal('hide');

            sumGrandTotal();
        }

        $('#line-item-account > tbody').on('click', '[data-id="cost_center"]', function() {
            // if ($('#type').val() !== 'wht-reimburse') {
                clickedLine = $(this).closest('tr').data('index');
                var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

                $tr.find("[data-id='cost_center_id']").val('');
                $tr.find("[data-id='cost_center']").val('');
                $tr.find("[data-id='profit_center_id']").val('');
                $tr.find("[data-id='profit_center']").val('');
                // $tr.find("[data-id='fund_center_id']").val('');
                // $tr.find("[data-id='fund_center']").val('');

                openGlCost();
            // }
        });

        function openGlCost() {
            $('#modal-gl-cost').modal('show');
        }

        function pickGlCost(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='cost_center_id']").val(data.code);
            $tr.find("[data-id='cost_center']").val(data.code);
            $tr.find("[data-id='profit_center_id']").val(data.profit_center.code);
            $tr.find("[data-id='profit_center']").val(data.profit_center.code);
            // $tr.find("[data-id='fund_center_id']").val(data.fundcenter ? data.fundcenter.code : '');
            // $tr.find("[data-id='fund_center']").val(data.fundcenter ? data.fundcenter.code : '');
            $('#modal-gl-cost').modal('hide');
        }

        $('#line-item-account > tbody').on('click', '[data-id="account"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            openGlAccount();
        });

        function openGlAccount() {
            $('#modal-gl-account').modal('show');
        }

        function pickGlAccount(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='account_id']").val(data.code);
            $tr.find("[data-id='account']").val(data.code);
            $tr.find("[data-id='cost_center']").val('');
            $tr.find("[data-id='profit_center']").val('');

            // if (data.req_trading_partner == 1) $tr.find("[data-id='trading_partner']").prop('required', true);

            if (data.group == "Expense") {
                $tr.find("[data-id='cost_center']").prop('disabled', false);
                $tr.find("[data-id='profit_center']").prop('disabled', true);
            } else {
                $tr.find("[data-id='cost_center']").prop('disabled', true);
                $tr.find("[data-id='profit_center']").prop('disabled', false);
            }
            $('#modal-gl-account').modal('hide');
        }

        function openSa() {
            $('#modal-sa').modal('show');
            saGridData.filter.type_id = $('#partner_id').val();
            saGrid.draw();
        }

        function openPetty() {
            $('#modal-petty').modal('show');
        }

        function addLinePayment() {
            var tpl = $('template.tmpl-line-payment')
            index++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item-payment > tbody').append(template);
            clickedLine = index;
            renumberLinePayment();
        }

        function checkRefdocnoExist(data) {
            var isFound = false;
            $('#line-item-account tbody tr').each(function(i, e) {
                var $tr = $(e);

                if (data.doc_no == $tr.find('[data-id="ref_doc_no"]').val()) {
                    isFound = true;
                    toastr.error('Document has already picked');
                    return;
                }

            });
            return isFound;
        };

        function checkDocLineExist(doc_no) {
            var isFound = false;
            $('#line-item-payment tbody tr').each(function(i, e) {
                var $tr = $(e);
                if (doc_no == $tr.find('[data-id="doc_ref"]').val()) {
                    isFound = true;
                    return false;
                }
            });
            return isFound;
        };

        function checkDocLineExistParam(data) {
            var isFound = false;
            $('#line-item-payment tbody tr').each(function(i, e) {
                var $tr = $(e);

                if (data.doc_no == $tr.find('[data-id="doc_ref"]').val() && data.line_no == $tr.find(
                        '[data-id="res_id_line"]').val()) {
                    isFound = true;
                    toastr.error('Document has already picked');
                    return;
                }

            });
            return isFound;
        };

        function pickSa(data) {
            if (checkDocLineExistParam(data)) {
                return;
            }

            addLinePayment();

            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');

            console.log(data);

            //	Set Value
            $tr.find("[data-id='trans_type']").val(data.type);
            $tr.find("[data-id='trans_type_id']").val(data.id);
            $tr.find("[data-id='payment_amount_temp']").val(data.grand_total);
            $tr.find("[data-id='payment_amount']").val(data.grand_total1);
            $tr.find("[data-id='amount']").val(data.grand_total1);
            $tr.find("[data-id='document_ref']").val(data.document_no);
            $tr.find("[data-id='cost_center_id']").val(data.cost_center_id);
            $tr.find("[data-id='cost_center']").val(data.cost_center_id);
            $tr.find("[data-id='gl_account_id']").val(data.account_id);
            $tr.find("[data-id='gl_account']").val(data.account_id);
            $tr.find("[data-id='document_date']").val(data.document_date);
            $tr.find("[data-id='res_id_line']").val(data.line_no);

            //	Set Tax Code to PPh23
            // if (data.id == '999') {
            //     $tr.find("[data-id='tax_id']").val('W34-54');
            //     $tr.find("[data-id='tax']").val('W34-54');
            //     $tr.find("[data-id='payment_amount']").val(Math.round(data.grand_total * 2 / 100));
            //     $tr.find("[data-id='description']").val(data.reference);
            // }
            //	Set Property

            if (type == 'um-invoice') {
                $tr.find("[data-id='cost_center_id']").prop('required', true);
                $tr.find("[data-id='cost_center']").prop('required', true);
            }
            sumGrandTotal();
            setNumeric();
        }

        $('#line-item-payment > tbody').on('click', '[data-id="cost_center"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='cost_center_id']").val('');
            $tr.find("[data-id='cost_center']").val('');
            $tr.find("[data-id='fund_center_id']").val('');
            $tr.find("[data-id='fund_center']").val('');

            openPaymentCost();
        });

        function openPaymentCost() {
            $('#modal-payment-cost').modal('show');
        }

        function pickPaymentCost(data) {
            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='cost_center_id']").val(data.code);
            $tr.find("[data-id='cost_center']").val(data.code);
            //$tr.find("[data-id='fund_center_id']").val(data.fundcenter.code);
            //$tr.find("[data-id='fund_center']").val(data.fundcenter.code);

            $('#modal-payment-cost').modal('hide');
        }

        $('#line-item-payment > tbody').on('click', '[data-id="tax"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            openPaymentTax();
        });

        function openPaymentTax() {
            $('#modal-payment-tax').modal('show');
        }

        function pickPaymentTax(data) {
            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='tax_id']").val(data.code);
            $tr.find("[data-id='tax_rate']").val(data.tax_rate);
            $tr.find("[data-id='tax']").val(data.code);

            $('#modal-payment-tax').modal('hide');

            sumGrandTotal();
            setNumeric();
        }

        function renumberLinePayment() {
            var index = 1;
            $('#line-item-payment tbody tr').each(function() {
                $(this).find('[data-id="line_no"]').val(index);
                index++;
            });
        }

        function sumGrandTotal() {

            var dpp = 0;
            var nondpp = 0;
            var dpPPnTotal = 0;
            var taxrate = 0;
            var taxamount = 0;
            var grandTotal = 0;

            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');
            payment = $tr.find("[data-id='payment_amount']").val();
            tax_rate = $tr.find("[data-id='tax_rate']").val();

            if (tax_rate == '') {
                $tr.find("[data-id='total_amount']").val(parseFloat(payment));
            } else {
                $tr.find("[data-id='total_amount']").val(parseFloat(payment + (payment * (tax_rate / 100))).toFixed(0));
            }

            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');
            debit = $tr.find("[data-id='debit']").val();
            credit = $tr.find("[data-id='credit']").val();
            tax_rate = $tr.find("[data-id='tax_rate']").val();
            var total_amt = parseFloat((debit - credit) + ((debit - credit) * (tax_rate / 100))).toFixed(0);
            $tr.find("[data-id='total_amount']").val(total_amt);

            totalAccount = 0;
            totalPayment = 0;
            totalDownPayment = 0;
            totalWithholding = 0;
            totalCredit = 0;
            totalDebit = 0;
            totalLine = 0;

            $('#line-item-payment tbody tr').each(function() {
                totalPayment += parseFloat($(this).find('[data-id="total_amount"]').val());
                totalLine += parseFloat($(this).find('[data-id="payment_amount"]').val());

                //	Check Tax Rate
                varrate = $(this).find('[data-id="tax_rate"]').val();
                if (varrate != '' && parseFloat(varrate) != 0) {
                    taxrate = parseFloat($(this).find('[data-id="tax_rate"]').val());
                    dpp += parseFloat($(this).find('[data-id="payment_amount"]').val());
                } else {
                    nondpp += parseFloat($(this).find('[data-id="payment_amount"]').val());
                }
            });

            $('#line-item-account tbody tr').each(function() {
                totalAccount += parseFloat($(this).find('[data-id="total_amount"]').val());
                totalCredit += parseFloat($(this).find('[data-id="credit"]').val());
                totalDebit += parseFloat($(this).find('[data-id="debit"]').val());

                //	Check Tax Rate
                varrate = $(this).find('[data-id="tax_rate"]').val();
                if (varrate != '' && parseFloat(varrate) != 0) {
                    taxrate = parseFloat($(this).find('[data-id="tax_rate"]').val());
                    dpp += parseFloat($(this).find('[data-id="debit"]').val()) - parseFloat($(this).find(
                        '[data-id="credit"]').val());
                } else {
                    nondpp += parseFloat($(this).find('[data-id="debit"]').val()) - parseFloat($(this).find(
                        '[data-id="credit"]').val());
                }
            });

            //	Get Down Payment
            // $('#line-item-invoice-dp tbody tr').each(function() {
            //     totalDownPayment += parseFloat($(this).find('[data-id="amount"]').val());
            //     if (parseFloat($(this).find('[data-id="tax_amount"]').val()) != 0) {
            //         dpPPnTotal += parseFloat($(this).find('[data-id="amount"]').val());
            //     }
            // });

            //	Get Tax Amount
            if (taxrate != 0) {
                taxamount = parseFloat((dpp - dpPPnTotal) * taxrate / 100).toFixed(0);
            }

            //	Calculate Grand Total
            grandTotal = parseFloat(dpp) + parseFloat(nondpp) + parseFloat(taxamount) - parseFloat(totalDownPayment);

            //	Sum Withholding
            // $('#line-item-withholding tbody tr').each(function() {
            //     totalWithholding += parseFloat($(this).find('[data-id="withholding_amount"]').val());
            // });

            var type = $('#type').val();

            // $('#down_payment').val(totalDownPayment);
            $('#amount').val(parseFloat((totalDebit - totalCredit)) + totalLine);
            $('#grand_total').val(grandTotal);
            // $('#grand_total_real').val(parseFloat(grandTotal - totalWithholding));
        }

        function openVendor() {
            $('#modal-vendor').modal('show');
        }

        function pickVendor(data) {
            $('#g_partner_id').val(data.id);
            $('#partner_id').val(data.code);
            $('#vendor').val(data.name);

            // trading_partner = data.trading_partner_id;
            //$('#line-item-payment > tbody > tr').remove();
            //$('#line-item-invoice-dp > tbody > tr').remove();
            //$('#line-item-account > tbody > tr').remove();

            $('#modal-vendor').modal('hide');
            sumGrandTotal();
        }

        function openAccount() {
            $('#modal-account').modal('show');
        }

        function pickAccount(data) {
            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='trans_type']").val('account');
            $tr.find("[data-id='trans_type_id']").val(data.code);
            $tr.find("[data-id='doc_ref']").val(data.code);

            $('#modal-account').modal('hide');
        }

        function openRekBank() {
            bankPartnerGridData.filter.partner_id = $('#partner_id').val();
            bankPartnerGrid.draw();
            $('#modal-bank-partner').modal('show');
        }

        function pickBank(data) {
            $('#rek_bank').val(data.account_no);
            $('#bank').val(data.name);
            $('#rekening_bank').val(data.name + ' - ' + data.account_no);

            $('#modal-bank-partner').modal('hide');
        }

        $('#line-item-account > tbody').on('click', '[data-id="account_type_bankacc"]', function() {
            clickedLineTr = $(this).closest('tr');
            clickedLine = $(this).closest('tr').data('index');
            openBankAccounting();
        });

        function openBankAccounting() {
            $('#modal-bank-accounting').modal('show');
            $(this).closest('tr').data('index');
            bankaccountingGridData.filter.bank_account_id = clickedLineTr.find('[id$="type_id"]').val();

            bankaccountingGrid.draw();
        }

        function pickBankAccounting(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='account_type_id']").val(data.account_id);
            $tr.find("[data-id='account_id']").val(data.account_id);
            $tr.find("[data-id='account_type_bankacc']").val(data.account_id);

            $('#modal-bank-accounting').modal('hide');
        }

        function openBankAcc() {
            $('#modal-bankacc').modal('show');
        }

        function pickBankAcc(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='type_id']").val(data.no);
            $tr.find("[data-id='bankacc']").val(data.no);

            $('#modal-bankacc').modal('hide');
        }

        function setInputMask() {
            Inputmask('999.999-99.99999999').mask('.faktur');
        }

        function setNumeric() {
            Inputmask('decimal').mask('.numeric');
        }

        $(document).ready(function(){
            checkType();
            setInputMask();
            setNumeric();
            hideVendor();
            renumberLineAccount();
            renumberLinePayment();
        })
    </script>
@endpush
