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
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Vendor',
                            'attr' => 'vendor',
                            'hiddenAttr' => 'g_partner_id',
                            'readonly' => true,
                            'value' => $model->g_partner_id ? $model->partner->code . ' - ' . $model->partner->name : '',
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Employee',
                            'attr' => 'employee',
                            'hiddenAttr' => 'g_employee_id',
                            'value' => $model->g_employee_id ? $model->employee->code . ' - ' . $model->employee->name : '',
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'reference',
                            'required' => true,
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'readonly' => true,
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
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'posting_date',
                            'type' => 'date',
                            'value' => $model->posting_date ? date('Y-m-d', strtotime($model->posting_date)) : date('Y-m-d'),
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'due_date',
                            'type' => 'date',
                            'value' => $model->due_date ? date('Y-m-d', strtotime($model->due_date)) : null,
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'class' => 'faktur',
                            'attr' => 'faktur_pajak',
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Rekening Bank',
                            'attr' => 'rekening_bank',
                            'hiddenAttr' => 'rek_bank',
                            'value' =>
                                $model->rek_bank == null
                                    ? ''
                                    : (isset($model->rekeningBank)
                                        ? $model->rekeningBank->bank->name . ' - ' . $model->rek_bank
                                        : $model->rek_bank),
                            'readonly' => true,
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
                            'readonly' => true,
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ]
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="separator my-md-5"></div>
                <h5 class="mb-5">Line</h5>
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
            </form>
        </div>
    </div>
@endsection
@push('js')
    <script>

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
        })
    </script>
@endpush
