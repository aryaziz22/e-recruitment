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
                    'attr' => 'period_no',
                    'type' => 'hidden',
                    'noLabel' => true,
                ])
                @endcomponent
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'year',
                    'type' => 'hidden',
                    'noLabel' => true,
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
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'document_date',
                            'type' => 'date',
                            'value' => $model->document_date ? date('Y-m-d', strtotime($model->document_date)) : date('Y-m-d'),
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.select2', [
                            'model' => $model,
                            'attr' => 'gl_type',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'data' => [
                                ['value' => 'AJP', 'name' => 'AJP'],
                                ['value' => 'JKK', 'name' => 'JKK'],
                                ['value' => 'JKM', 'name' => 'JKM'],
                                ['value' => 'JPJ', 'name' => 'JPJ'],
                                ['value' => 'JRR', 'name' => 'JRR'],
                            ],
                            'value' => $model->gl_type ?? null,
                            'placeholder' => 'GL Type',
                            'relation' => '',
                            'value' => $model->gl_type ?? '',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'posting_date',
                            'type' => 'date',
                            'value' => $model->posting_date ? date('Y-m-d', strtotime($model->posting_date)) : date('Y-m-d'),
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'reference',
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ]
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="separator my-md-5"></div>
                <div class="row mb-5">
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('fa.transaction.general-ledger.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\FA\GeneralLedgerLine(),
                        ])
                        </template>

                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent
                    </div>
                </div>
                <div class="row mb-5">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="line-item">
                                <thead>
                                    <tr style="white-space: nowrap">
                                        <th class="min-w-50px">No</th>
                                        <th class="min-w-100px">Account Type</th>
                                        <th class="min-w-100px">GL Account</th>
                                        <th class="min-w-100px">Document Type</th>
                                        <th class="min-w-150px">Debit</th>
                                        <th class="min-w-150px">Credit</th>
                                        <th class="min-w-100px">Cost Center</th>
                                        <th class="min-w-100px">Profit Center</th>
                                        <th class="min-w-150px">Assignment</th>
                                        <th class="min-w-150px">Description</th>
                                        <th class="min-w-50px"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->generalLedgerLine as $i => $generalLedgerLine)
                                        @include('fa.transaction.general-ledger.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $generalLedgerLine,
                                        ])
                                    @endforeach
                                </tbody>
                            </table>

                            <div id="delete"></div>
                        </div>
                    </div>
                </div>
                <div class="row mb-5">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => "debit",
                            'class' => 'numeric',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'ext' => ['data-parsley-equalto' => '#credit'],
                            'required' => true,
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => "credit",
                            'class' => 'numeric',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'ext' => ['data-parsley-equalto' => '#debit'],
                            'required' => true,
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
    @component('b.modal',['id' => 'modal-customer', 'title' => 'Customer'])
        @component('b.grid',[
            'model' => new \App\Models\General\Partner(),
            'id' => 'customer-grid',
            'url' => url('dp/general/setting/partner/is-customer'),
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
                                'onclick' => "pickCustomer(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
                                'onclick' => "pickCost(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
                                'onclick' => "pickProfit(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
    @component('b.modal',['id' => 'modal-accounttype', 'title' => 'Account Type'])
        @component('b.grid',[
            'model' => new \App\Models\General\PartnerTypeLine(),
            'id' => 'accounttype-grid',
            'url' => url('dp/general/md/partner-type/type-line'),
            'columns' => [
                'document_type.name',
                'account.code',
                'account.name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickAccounType(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
@endpush
@push('js')
    <script>
        let clickedLine, clickedLineTr = null;
        var index = {{ $model->generalLedgerLine->count() - 1 }};
        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item > tbody').append(template);
            renumberLine();
            checkType();
            setInputMask();
        }

        function removeLine(index) {
            var $tr = $('[data-index="' + index + '"]');
            var line_id = $tr.find('[data-id="id"]').val();
            if (line_id !== '') {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteLine[]',
                    value: line_id
                }).appendTo('#delete');
            }
            $tr.remove();
            renumberLine();
        }

        function renumberLine() {
            var index = 1;
            $('#line-item tbody tr').each(function() {
                $(this).find('[data-id="line_no"]').val(index);
                index++;
            });
        }

        function totalDebitCredit() {
            var total_debit = 0;
            $('[id$="debit"]', '#line-item > tbody').each(function (index, e) {
                total_debit = total_debit + parseFloat($(e).val());
            });
            $('#debit').val(total_debit);

            // console.log($('#debit').val());

            var total_credit = 0;
            $('[id$="credit"]', '#line-item > tbody').each(function (index, e) {
                total_credit = total_credit + parseFloat($(e).val());
            });

            $('#credit').val(total_credit);
        }

        function setInputMask() {
            Inputmask('decimal').mask('.numeric');
        }

        function checkType() {
            $('#line-item tbody tr').each(function () {
                var type = $('[id$="type"]', this).val();

                if (type == "gl") {
                    $('[id$="customer"]', this).parent().css('display', 'none');
                    $('[id$="vendor"]', this).parent().css('display', 'none');
                    $('[id$="bankacc"]', this).parent().css('display', 'none');
                    $('[id$="account"]', this).parent().css('display', '');
                    $('#line-item > tbody').on('click', '[data-id="account"]', function () {
                        clickedLine = $(this).closest('tr').data('index');
                        openAccount();
                    });
                    $('[id$="cost_name"]', this).prop('disabled', false);

                }
                if (type == "customer") {
                    $('[id$="customer"]', this).parent().css('display', '');
                    $('[id$="vendor"]', this).parent().css('display', 'none');
                    $('[id$="bankacc"]', this).parent().css('display', 'none');
                    $('[id$="account"]', this).parent().css('display', 'none');
                    $('#line-item > tbody').on('click', '[data-id="customer"]', function () {
                        clickedLine = $(this).closest('tr').data('index');
                        openCustomer();
                    });
                    $('[id$="cost_name"]', this).prop('disabled', false);
                } else if (type == "vendor") {
                    $('[id$="vendor"]', this).parent().css('display', '');
                    $('[id$="customer"]', this).parent().css('display', 'none');
                    $('[id$="bankacc"]', this).parent().css('display', 'none');
                    $('[id$="account"]', this).parent().css('display', 'none');
                    $('#line-item > tbody').on('click', '[data-id="vendor"]', function () {
                        clickedLine = $(this).closest('tr').data('index');
                        openVendor();
                    });
                    $('[id$="cost_name"]', this).prop('disabled', false);
                } else if (type == "bank") {
                    $('[id$="vendor"]', this).parent().css('display', 'none');
                    $('[id$="customer"]', this).parent().css('display', 'none');
                    $('[id$="bankacc"]', this).parent().css('display', '');
                    $('[id$="account"]', this).parent().css('display', 'none');
                    $('#line-item > tbody').on('click', '[data-id="bankacc"]', function () {
                        clickedLine = $(this).closest('tr').data('index');
                        openBankAcc();
                    });
                    $('[id$="cost_name"]', this).prop('disabled', false);
                }
            });
        }

        $('#line-item').on('change', '[id$="type"]', function () {
            $(this).parent().parent().find('[id$="vendor"]').val('');
            $(this).parent().parent().find('[id$="customer"]').val('');
            $(this).parent().parent().find('[id$="bankacc"]').val('');
            $(this).parent().parent().find('[id$="type_id"]').val('');
            $(this).parent().parent().find('[id$="account"]').val('');
            $(this).closest('tr').find('[id$="account_type_customer"]').val('');
            $(this).closest('tr').find('[id$="account_type_vendor"]').val('');
            $(this).closest('tr').find('[id$="account_type_bankacc"]').val('');
            $(this).closest('tr').find('[id$="g_partner_type_id"]').val('');
            $(this).closest('tr').find('[id$="type_id"]').val('');
            $(this).closest('tr').find('[id$="account_id"]').val('');
            checkType();
        });

        function openCustomer() {
            $('#modal-customer').modal('show');
        }

        function pickCustomer(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='type_id']").val(data.code);
            $tr.find("[data-id='g_partner_type_id']").val(data.g_partner_type_id);
            $tr.find("[data-id='customer']").val(data.code);

            $('#modal-customer').modal('hide');
        }

        function openVendor() {
            $('#modal-vendor').modal('show');
        }

        function pickVendor(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='type_id']").val(data.code);
            $tr.find("[data-id='g_partner_type_id']").val(data.g_partner_type_id);
            $tr.find("[data-id='vendor']").val(data.code);

            $('#modal-vendor').modal('hide');
        }

        function openBankAcc() {
            $('#modal-bankacc').modal('show');
        }

        function pickBankAcc(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='type_id']").val(data.no_rekening);
            $tr.find("[data-id='bankacc']").val(data.no_rekening);

            $('#modal-bankacc').modal('hide');
        }

        function openProfit() {
            $('#modal-profit').modal('show');
        }

        function pickProfit(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='profit_center_id']").val(data.code);
            $tr.find("[data-id='profit_name']").val(data.code);

            $('#modal-profit').modal('hide');
        }

        function openAccount() {
            $('#modal-account').modal('show');
        }

        function pickAccount(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            var type = $tr.find("[data-id='type']").val();

            if (type == "gl") {
                if (data.account_group == "expense") {
                    $tr.find("[data-id='cost_name']").prop('disabled', false);
                } else {
                    $tr.find("[data-id='cost_name']").prop('disabled', true);
                }

            } else {
                $tr.find("[data-id='cost_name']").prop('disabled', false);
            }

            $tr.find("[data-id='account_id']").val(data.code);
            $tr.find("[data-id='type_id']").val(data.code);
            $tr.find("[data-id='account']").val(data.code);

            // if(data.req_trading_partner == 1) $tr.find("[data-id='trading_partner']").prop('required', true);

            $('#modal-account').modal('hide');
        }

        function openCost() {
            $('#modal-cost').modal('show');
        }

        function pickCost(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='cost_center_id']").val(data.code);
            $tr.find("[data-id='cost_name']").val(data.code);
            $tr.find("[data-id='profit_center_id']").val(data.profit_center.code);
            $tr.find("[data-id='profit_name']").val(data.profit_center.code);

            $('#modal-cost').modal('hide');
        }

        function openDocSet() {
            $('#modal-accounttype').modal('show');
            $(this).closest('tr').data('index');

            accounttypeGridData.filter.g_partner_type_id = clickedLineTr.find('[id$="g_partner_type_id"]').val();
            accounttypeGridData.filter.type = clickedLineTr.find('[id$="type"]').val();
            accounttypeGrid.draw();
        }

        function pickAccountType(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            // console.log(data.partnertype.partner);
            var type = $tr.find("[data-id='type']").val();
            $tr.find("[data-id='account_type_id']").val(data.code);
            $tr.find("[data-id='account_id']").val(data.account.code);
            if (type == 'customer') {
                $tr.find("[data-id='account_type_customer']").val(data.doctype.name);
            }
            if (type == 'vendor') {
                $tr.find("[data-id='account_type_vendor']").val(data.doctype.name);
            }

            $('#modal-accounttype').modal('hide');
        }

        function openBankAccounting() {
            $('#modal-bank-accounting').modal('show');
            $(this).closest('tr').data('index');
            bankAccountingGridData.filter.bank_account_id = clickedLineTr.find('[data-id="type_id"]').val();

            bankAccountingGrid.draw();
        }

        function pickBankAccounting(data) {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='account_type_id']").val(data.code);
            $tr.find("[data-id='account_id']").val(data.code);
            $tr.find("[data-id='account_type_bankacc']").val(data.code);

            $('#modal-bank-accounting').modal('hide');
        }

        $('#line-item > tbody').on('click', '[data-id="profit_name"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openProfit();
        });

        $('#line-item > tbody').on('click', '[data-id="account"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openAccount();
        });

        $('#line-item > tbody').on('click', '[data-id="cost_name"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            var $tr = $('#line-item-account > tbody').find('tr[data-index="'+clickedLine+'"]');

            $tr.find("[data-id='cost_center_id']").val('');
            $tr.find("[data-id='cost_center']").val('');
            $tr.find("[data-id='profit_center_id']").val('');
            $tr.find("[data-id='profit_center']").val('');
            openCost();
        });

        $('#line-item > tbody').on('click', '[data-id="customer"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openCustomer();
        });

        $('#line-item > tbody').on('click', '[data-id="vendor"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openVendor();
        });

        $('#line-item > tbody').on('click', '[data-id="bankacc"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openBankAcc();
        });

        $('#line-item > tbody').on('click', '[data-id="account_type_customer"]', function () {
            clickedLineTr = $(this).closest('tr');
            clickedLine = $(this).closest('tr').data('index');
            openDocSet();
        });

        $('#line-item > tbody').on('click', '[data-id="account_type_vendor"]', function () {
            clickedLineTr = $(this).closest('tr');
            clickedLine = $(this).closest('tr').data('index');
            openDocSet();
        });

        $('#line-item > tbody').on('click', '[data-id="account_type_bankacc"]', function () {
            clickedLineTr = $(this).closest('tr');
            clickedLine = $(this).closest('tr').data('index');
            openBankAccounting();
        });

        $('#line-item > tbody').on('change', '[id$="debit"]', function () {
            totalDebitCredit();
        });

        $('#line-item > tbody').on('change', '[id$="credit"]', function () {
            totalDebitCredit();
        });

        $('#posting_date').on('change', function () {
            form_periode($(this).val());
        });

        function form_periode(date){
            date = new Date(date);
            month = date.getMonth() + 1;
            year = date.getFullYear();
            $('#period_no').val(month);
            $('#year').val(year);
        }

        $(document).ready(function(){
            setInputMask();
            form_periode($('#posting_date').val());
            renumberLine();
            checkType();
        });


        $('#form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }
        });
    </script>
@endpush
