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
            <form action="{{url()->current()}}" id="partner-form" method="POST" enctype="multipart/form-data" data-parsley-validate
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
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'code',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'name',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Account Default Payable',
                            'attr' => 'accountPayable',
                            'hiddenAttr' => 'account_payable_id',
                            'btnId' => 'accountHeader-search',
                            'btnOnclick' => 'openAccountPayable()',
                            'value' => $model->accountPayable ? ($model->account_payable_id." - ".$model->accountPayable->name) : '',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Account Default Receivable',
                            'attr' => 'accountReceivable',
                            'hiddenAttr' => 'account_receivable_id',
                            'btnId' => 'accountReceivable-search',
                            'btnOnclick' => 'openAccountReceivable()',
                            'value' => $model->accountReceivable ? ($model->account_receivable_id ." - ".$model->accountReceivable->name) : '',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Account GR/IR',
                            'attr' => 'accountGrir',
                            'hiddenAttr' => 'account_grir_id',
                            'btnId' => 'accountGrir-search',
                            'btnOnclick' => 'openAccountGrir()',
                            'value' => $model->accountGrIr ? ($model->account_grir_id ." - ".$model->accountGrIr->name) : '' ,
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('general.md.partner-type.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\General\PartnerTypeLine(),
                            ])
                        </template>
                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent

                        <table id="line-item" class="table table-bordered table-hover table-sm" style="margin-top: 1em">
                            <thead>
                                <tr style="word-wrap: break-word;">
                                    <th class="min-w-50px">Line No</th>
                                    <th class="min-w-100px">Customer / Vendor</th>
                                    <th class="min-w-100px">Doc Type</th>
                                    <th class="min-w-100px">Account</th>
                                    <th class="min-w-50px">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($model->partnerTypeLine as $i => $partnerTypeLine)
                                    @include('general.md.partner-type.form_line', [
                                        'i' => $i,
                                        'no' => $i + 1,
                                        'model' => $partnerTypeLine,
                                    ])
                                @endforeach
                            </tbody>
                        </table>

                        <div id="delete"></div>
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
                </div>
            </form>
        </div>
    </div>
@endsection
@push('modal')
    @component('b.modal', ['id' => 'modal-doctype', 'title' => 'Document Type' ])
        @component('b.grid', [
            'model' => new \App\Models\General\DocumentType,
            'id' => 'doctype-grid',
            'url' => url('dp/general/md/document-type/all'),
            'columns' => [
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickDocType(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent

    @component('b.modal', ['id' => 'modal-account', 'title' => 'Account' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\Account,
            'id' => 'account-grid',
            'url' => url('dp/fa/masterdata/account/all-recount'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickAccount(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent

    {{--modal account GRIR--}}
    @component('b.modal', ['id' => 'modal-account-grir', 'title' => 'Chart of Account' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\Account,
            'id' => 'account-grir-grid',
            'url' => url('dp/fa/masterdata/account/all-recount'),
            'columns' => [
                'code',
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickAccountGrir(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent

    {{--modal account header--}}
    @component('b.modal', ['id' => 'modal-account-payable', 'title' => 'Chart of Account' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\Account,
            'id' => 'account-payable-grid',
            'url' => url('dp/fa/masterdata/account/all-recount'),
            'columns' => [
                'code',
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickAccountPayable(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent

    {{--modal account receivable--}}
    @component('b.modal', ['id' => 'modal-account-receivable', 'title' => 'Chart of Account' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\Account,
            'id' => 'account-receivable-grid',
            'url' => url('dp/fa/masterdata/account/all-recount'),
            'columns' => [
                'code',
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickAccountReceivable(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
        $('#partner-form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            AtrBlockUI.block('body');
        });

        function openDocType() {
            $('#modal-doctype').modal('show');
        }

        function openAccount() {
            $('#modal-account').modal('show');
			var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            var reconType = $tr.find("[data-id='type']").val();
			accountGridData.filter.recount_account = reconType;
			accountGrid.draw();
        }

        function pickDocType(data) {

            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='document_type_id']").val(data.code);
            $tr.find("[data-id='doctype_name']").val(data.name);

            $('#modal-doctype').modal('hide');
        }

        $('#line-item > tbody').on('click', '[data-id="doctype_name"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openDocType();
        });

        function openAccountGrir() {
            $('#modal-account-grir').modal('show');
			accountGrirGridData.filter.recount_account = 'vendor';
			accountGrirGrid.draw();
        }

        function pickAccountGrir(data) {
            $('#account_grir_id').val(data.code);
            $('#accountGrir').val(data.code);

            $('#modal-account-grir').modal('hide');
        }

        function openAccountPayable() {
            $('#modal-account-payable').modal('show');
			accountPayableGridData.filter.recount_account = 'vendor';
			accountPayableGrid.draw();
        }

        function openAccountReceivable() {
            $('#modal-account-receivable').modal('show');
			accountReceivableGridData.filter.recount_account = 'customer';
			accountReceivableGrid.draw();
        }

        function pickAccountPayable(data) {
            $('#account_payable_id').val(data.code);
            $('#accountPayable').val(data.code);

            $('#modal-account-payable').modal('hide');
        }

        function pickAccountReceivable(data) {
            $('#account_receivable_id').val(data.code);
            $('#accountReceivable').val(data.code);

            $('#modal-account-receivable').modal('hide');
        }

        function pickAccount(data) {

            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='account_id']").val(data.code);
            $tr.find("[data-id='account_name']").val(data.code);

            $('#modal-account').modal('hide');
        }

        $('#line-item > tbody').on('click', '[data-id="account_name"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openAccount();
        });

        // Add Line Banks
        let clickedLine = null;
        var index = {{ $model->partnerTypeLine->count() - 1 }};
        // var no = index + 1;

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            // var template = tpl.html().replace(/__NO__/g, no);
            $('#line-item > tbody').append(template);
            renumberLine();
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
    </script>
@endpush
