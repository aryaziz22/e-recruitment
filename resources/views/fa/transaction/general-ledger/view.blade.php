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
                            'readonly' => true,
                            'value' => $model->document_date ? date('Y-m-d', strtotime($model->document_date)) : date('Y-m-d'),
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'gl_type',
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'posting_date',
                            'type' => 'date',
                            'readonly' => true,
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
                            'readonly' => true,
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
                            ],
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="separator my-md-5"></div>
                <div class="row mb-5">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="line-item">
                                <thead>
                                    <tr style="white-space: nowrap">
                                        <th class="min-w-50px">No</th>
                                        <th class="min-w-100px">Account</th>
                                        <th class="min-w-100px">GL Account</th>
                                        <th class="min-w-150px">Debit</th>
                                        <th class="min-w-150px">Credit</th>
                                        <th class="min-w-100px">Cost Center</th>
                                        <th class="min-w-100px">Profit Center</th>
                                        <th class="min-w-150px">Assignment</th>
                                        <th class="min-w-150px">Description</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->generalLedgerLine as $i => $generalLedgerLine)
                                    <tr>
                                        <td>{{$generalLedgerLine->line_no}}</td>
                                        <td>
                                            {{ $generalLedgerLine->customer
                                                ? $generalLedgerLine->customer->code . ' - ' . $generalLedgerLine->customer->name
                                                : ($generalLedgerLine->vendor
                                                    ? $generalLedgerLine->vendor->code . ' - ' . $generalLedgerLine->vendor->name
                                                    : ($generalLedgerLine->bankacc
                                                        ? $generalLedgerLine->bankacc->no
                                                        : ($generalLedgerLine->account
                                                            ? $generalLedgerLine->account->code . ' - ' . $generalLedgerLine->account->name
                                                            : '-'))) }}
                                        </td>
                                        <td>{{$generalLedgerLine->account_id}} - {{$generalLedgerLine->account->name}}</td>
                                        <td class="text-end">{{number_format($generalLedgerLine->debit)}}</td>
                                        <td class="text-end">{{number_format($generalLedgerLine->credit)}}</td>
                                        <td>{{$generalLedgerLine->cost_center_id}} - {{$generalLedgerLine->costCenter->name}}</td>
                                        <td>{{$generalLedgerLine->profit_center_id}} - {{$generalLedgerLine->profitCenter->name}}</td>
                                        <td>{{$generalLedgerLine->reference}}</td>
                                        <td>{{$generalLedgerLine->description}}</td>
                                    </tr>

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

        $('#line-item > tbody').on('change', '[id$="debit"]', function () {
            totalDebitCredit();
        });

        $('#line-item > tbody').on('change', '[id$="credit"]', function () {
            totalDebitCredit();
        });

        $(document).ready(function(){
            setInputMask();
        })
    </script>
@endpush
