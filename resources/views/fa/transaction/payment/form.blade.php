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
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'employee_id',
                    'type' => 'hidden',
                    'noLabel' => true,
                    'value' => $model->employee ? $model->employee->ktp : null,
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
                                'vendor',
                                'bank',
                                'gl',
                                'internal-non-personal',
                            ],
                            'options' => [
                                'Vendor',
                                'Bank',
                                'GL',
                                'Pegawai',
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
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'attr' => 'bank_account_id',
                            'btnId' => 'bank-search',
                            'btnOnclick' => 'openRekBank()',
                            // 'required' =>
                            //     $fiSetting->pyr_mandatory_bankacc == null ? false : ($fiSetting->pyr_mandatory_bankacc == 1 ? true : false),
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'reference',
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="separator my-md-5"></div>
                <h5>Line</h5>
                <div class="row mb-5">
                    <div class="col-md-12">
                        <template class="tmpl-line-payment">@include('fa.transaction.payment.form_line', [
                            'i' => '__INDEX__',
                            'model' => new \App\Models\FA\PaymentLine(),
                        ])
                        </template>
                        <template class="tmpl-line-account">@include('fa.transaction.payment.form_line_account', [
                            'i' => '__INDEX__',
                            'model' => new \App\Models\FA\PaymentRequestGLAccount(),
                        ])
                        </template>
                    </div>
                </div>
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" id="nav-payment">
                        <a class="nav-link active" id="payment-tab" data-bs-toggle="tab" href="#payment" role="tab"
                            aria-controls="payment" aria-selected="true">Payment Line</a>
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
                                                        <th class="min-w-150px">Invoice</th>
                                                        <th class="min-w-150px">Amount</th>
                                                        <th class="min-w-150px">Withholding</th>
                                                        <th class="min-w-100px">Payment Amount</th>
                                                        <th class="min-w-150px">Remaining Amount</th>
                                                        <th class="min-w-100px">Amount</th>
                                                        <th class="min-w-100px">Note</th>
                                                        {{-- <th class="min-w-100px">Fund Center</th> --}}
                                                        <th class="w-50px">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($model->paymentLine as $i => $paymentLine)
                                                        @include('fa.transaction.payment.form_line', [
                                                            'i' => $i,
                                                            'model' => $paymentLine,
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
                                                        @include('fa.transaction.payment.form_line_account', [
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
                            'attr' => "doc_status",
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'readonly' => true,
                            'value' => $model->doc_status ?? 'Draft',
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
    @component('b.modal',['id' => 'modal-tax', 'title' => 'Tax'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Tax(),
            'id' => 'tax-grid',
            'url' => url('dp/fa/masterdata/tax/sales'),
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
    @component('b.modal',['id' => 'modal-employee', 'title' => 'Employee'])
        @component('b.grid',[
            'model' => new \App\Models\General\Employee(),
            'id' => 'employee-grid',
            'url' => url('dp/general/md/employee/all'),
            'columns' => [
                'full_name',
                'nik',
                'phone',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickEmployee(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
    @component('b.modal',['id' => 'modal-cost', 'title' => 'Cost Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\CostCenter(),
            'id' => 'cost-grid',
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
    @component('b.modal',['id' => 'modal-invoice', 'title' => 'Goods Receipt'])
        @component('b.grid',[
            'model' => new \App\Models\FA\OpenItem(),
            'id' => 'invoice-grid',
            'url' => url('dp/fa/open-item/payment'),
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
                                'onclick' => "pickInvoice(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
        var index = {{ $model->paymentLine->count() - 1 }};
        var indexGl = {{ $model->paymentRequestGLAccount->count() - 1 }};

        $('#type').on('change', function(){
            checkType();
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
            if(type == 'vendor'){
                $('#form-vendor').show();
                $('#form-employee').hide();
                $('#vendor').prop('required', true);
                $('#vendor').parent().parent().parent().find('label').addClass('required');
                $('#employee').prop('required', false);
                $('#employee').parent().parent().parent().find('label').removeClass('required');
            } else if(type == 'employee'){
                $('#form-vendor').hide();
                $('#form-employee').show();
                $('#vendor').prop('required', false);
                $('#vendor').parent().parent().parent().find('label').removeClass('required');
                $('#employee').prop('required', true);
                $('#employee').parent().parent().parent().find('label').addClass('required');
            } else {
                $('#form-vendor').hide();
                $('#form-employee').hide();
                $('#vendor').prop('required', false);
                $('#vendor').parent().parent().parent().find('label').removeClass('required');
                $('#employee').prop('required', false);
                $('#employee').parent().parent().parent().find('label').removeClass('required');
            }
            removeAllLineAccounts();
            removeAllLinePayments();
        }

        function addGLAccount() {
            var tpl = $('template.tmpl-line-account')

            indexGl++;
            var template = tpl.html().replace(/__INDEX__/g, indexGl);

            $('#line-item-account > tbody').append(template);

            clickedLine = indexGl;

            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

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
            if(type == 'vendor'){
                if($('#partner_id').val() == ""){
                    swal.fire('', 'Choose Vendor First', 'error');
                    return false;
                }
                invoiceGridData.filter = {
                    type_id: $('#partner_id').val()
                }
            } else if(type == 'employee'){
                invoiceGridData.filter = {
                    type_id: $('#employee_id').val()
                }
            } else {
                invoiceGridData.filter = {
                    type: 'bank'
                }
            }
            invoiceGrid.draw();
            $('#modal-invoice').modal('show');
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
                swal.fire('', 'Payment cant over than ' + payment, 'error');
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
            $('#modal-tax').modal('show');
        }

        function pickGlTax(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='tax_id']").val(data.code);
            $tr.find("[data-id='tax_rate']").val(data.tax_rate);
            $tr.find("[data-id='tax']").val(data.code);

            $('#modal-tax').modal('hide');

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
            $('#modal-cost').modal('show');
        }

        function pickGlCost(data) {
            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='cost_center_id']").val(data.code);
            $tr.find("[data-id='cost_center']").val(data.code);
            $tr.find("[data-id='profit_center_id']").val(data.profit_center.code);
            $tr.find("[data-id='profit_center']").val(data.profit_center.code);
            // $tr.find("[data-id='fund_center_id']").val(data.fundcenter ? data.fundcenter.code : '');
            // $tr.find("[data-id='fund_center']").val(data.fundcenter ? data.fundcenter.code : '');
            $('#modal-cost').modal('hide');
        }

        $('#line-item-account > tbody').on('click', '[data-id="account"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            openGlAccount();
        });

        function openGlAccount() {
            $('#modal-account').modal('show');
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
            $('#modal-account').modal('hide');
        }

        function addLinePayment() {
            var tpl = $('template.tmpl-line-payment')
            index++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item-payment > tbody').append(template);
            clickedLine = index;
            renumberLinePayment();
        }

        function checkDocLineExist(doc_no) {
            var isFound = false;
            $('#line-item-payment tbody tr').each(function(i, e) {
                var $tr = $(e);
                if (doc_no == $tr.find('[data-id="document_ref"]').val()) {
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

                if (data.doc_no == $tr.find('[data-id="document_ref"]').val() && data.line_no == $tr.find(
                        '[data-id="res_id_line"]').val()) {
                    isFound = true;
                    toastr.error('Document has already picked');
                    return;
                }

            });
            return isFound;
        };

        function pickInvoice(data) {
            if (checkDocLineExistParam(data)) {
                return;
            }

            addLinePayment();

            var $tr = $('#line-item-payment > tbody').find('tr[data-index="' + clickedLine + '"]');

            console.log(data);
            var remaining_amount = parseFloat(data.grand_total) - parseFloat(data.withholding_amount) - parseFloat(data.payment_amount);

            //	Set Value
            $tr.find("[data-id='cost_center_id']").val(data.cost_center_id);
            $tr.find("[data-id='profit_center_id']").val(data.profit_center_id);
            $tr.find("[data-id='gl_account_id']").val(data.account_id);
            $tr.find("[data-id='document_ref']").val(data.document_no);
            $tr.find("[data-id='res_id_line']").val(data.line_no);
            $tr.find("[data-id='rek_bank']").val(data.rek_bank);

            $tr.find("[data-id='invoice_amount']").val(data.grand_total);
            $tr.find("[data-id='withholding_amount']").val(data.withholding_amount);
            $tr.find("[data-id='withholding_invoice']").val(data.withholding_amount);
            $tr.find("[data-id='payment_amount']").val(data.payment_amount);
            $tr.find("[data-id='total_amount']").val(remaining_amount);
            $tr.find("[data-id='remaining_amount']").val(remaining_amount);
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
            var price_request = parseFloat($('#paymentLine_' + clickedLine + '_remaining_amount').val());
            var price = parseFloat($('#paymentLine_' + clickedLine + '_total_amount').val());

            if (price_request < price) {
                swal.fire('', 'Payment Amount should be lower than Remaining Amount', 'error');
                $('#paymentLine_' + clickedLine + '_total_amount').val(price_request);

                var total = 0;

                $('#line-item-account > tbody > tr').each(function () {
                    total += parseFloat($(this).find('[data-id="total_amount"]').val());
                });

                $('#grand_total').val(parseFloat(total));

                return false;
            }

            var total = 0;

            $('#line-item-account > tbody > tr').each(function () {
                total += parseFloat($(this).find('[data-id="total_amount"]').val());
            });

            var $tr = $('#line-item-account > tbody').find('tr[data-index="' + clickedLine + '"]');
            debit = $tr.find("[data-id='debit']").val();
            credit = $tr.find("[data-id='credit']").val();
            tax_rate = $tr.find("[data-id='tax_rate']").val();

            $tr.find("[data-id='total_amount']").val(parseFloat((debit - credit)) +
                parseFloat(((debit - credit) * (tax_rate / 100))));

            totalAccount = 0;
            totalPayment = 0;
            totalCredit = 0;
            totalDebit = 0;
            totalUper = 0;

            $('#line-item-account tbody tr').each(function () {
                totalAccount += parseFloat($(this).find('[data-id="total_amount"]').val());
                totalCredit += parseFloat($(this).find('[data-id="credit"]').val());
                totalDebit += parseFloat($(this).find('[data-id="debit"]').val());
            });

            $('#grand_total').val(parseFloat(total + totalAccount));
        }

        function openVendor() {
            $('#modal-vendor').modal('show');
        }

        function pickVendor(data) {
            $('#g_partner_id').val(data.id);
            $('#partner_id').val(data.code);
            $('#vendor').val(data.name);

            $('#modal-vendor').modal('hide');
        }

        function openEmployee() {
            $('#modal-employee').modal('show');
        }

        function pickEmployee(data) {
            $('#g_employee_id').val(data.id);
            $('#employee_id').val(data.nik);
            $('#employee').val(data.name);

            $('#modal-employee').modal('hide');
        }

        function openRekBank() {
            $('#modal-bankacc').modal('show');
        }

        function pickBank(data) {
            $('#bank_account_id').val(data.account_no);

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
            // setInputMask();
            setNumeric();
            renumberLineAccount();
            renumberLinePayment();
        })
    </script>
@endpush
