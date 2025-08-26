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
    <style>
        .image-input-placeholder {
            background-image: url('svg/avatars/blank.svg');
        }

        [data-bs-theme="dark"] .image-input-placeholder {
            background-image: url('svg/avatars/blank-dark.svg');
        }
    </style>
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
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">PERSONAL DATA</h4>
                    </div>
                     <div class="col-md-2 mt-6 mb-6">
                        
                        <!--begin::Image input-->
                        <div class="image-input image-input-circle" data-kt-image-input="true" style="background-image: url(/assets/media/svg/avatars/blank.svg)">
                            <!--begin::Image preview wrapper-->
                            <div class="image-input-wrapper w-125px h-125px" style="background-image: url(/assets/media/icon/ic_camera.png)"></div>
                            <!--end::Image preview wrapper-->

                            <!--begin::Edit button-->
                            <label class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="change"
                            data-bs-toggle="tooltip"
                            data-bs-dismiss="click"
                            title="Change avatar">
                                <i class="ki-duotone ki-pencil fs-6"><span class="path1"></span><span class="path2"></span></i>

                                <!--begin::Inputs-->
                                <input type="file" name="avatar" accept=".png, .jpg, .jpeg" />
                                <input type="hidden" name="avatar_remove" />
                                <!--end::Inputs-->
                            </label>
                            <!--end::Edit button-->

                            <!--begin::Cancel button-->
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="cancel"
                            data-bs-toggle="tooltip"
                            data-bs-dismiss="click"
                            title="Cancel avatar">
                                <i class="ki-outline ki-cross fs-3"></i>
                            </span>
                            <!--end::Cancel button-->

                            <!--begin::Remove button-->
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="remove"
                            data-bs-toggle="tooltip"
                            data-bs-dismiss="click"
                            title="Remove avatar">
                                <i class="ki-outline ki-cross fs-3"></i>
                            </span>
                            <!--end::Remove button-->
                        </div>
                        <!--end::Image input-->

                       {{-- <div class="image-input image-input-outline image-input-circle" id="kt_image_3">
                            <div class="image-input-wrapper" style="background-image: url(assets/media/icon/ic_camera.png)"></div>

                            <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Change avatar">
                                <i class="fa fa-pen icon-sm text-muted"></i>
                                <input type="file" name="profile_avatar" accept=".png, .jpg, .jpeg"/>
                                <input type="hidden" name="profile_avatar_remove"/>
                            </label>

                            <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel avatar">
                                <i class="ki ki-bold-close icon-xs text-muted"></i>
                            </span>
                        </div> --}}
                    </div>
                    <div class="col-md-5">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'full_name',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'place_of_birth',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'phone',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'nationality',
                            'required' => true,
                            ])
                        @endcomponent
                    </div>
                    <div class="col-md-5">
                        {{-- @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Account Default Payable',
                            'attr' => 'accountPayable',
                            'hiddenAttr' => 'account_payable_id',
                            'btnId' => 'accountHeader-search',
                            'btnOnclick' => 'openAccountPayable()',
                            'value' => $model->accountPayable ? ($model->account_payable_id." - ".$model->accountPayable->name) : '',
                            'required' => true,
                        ])
                        @endcomponent --}}
                        @component('b.form.radio', [
                            'model' => $model,
                            'attr' => 'gender',
                            'label' => 'Gender',
                            'inline' => true,
                            'options' => ['Male' =>'Male', 'Female' => 'Female'],
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'date_of_birth',
                            'required' => true,
                            'type' => 'date'
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'email',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.select', [
                            'model' => $model,
                            'attr' => 'marital_status',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'value' => ['','Lajang','Menikah','Duda', 'Janda'],
                            'options' => ['Choose an option','Lajang','Menikah','Duda', 'Janda'],
                            'required' => true,
                            'selected' => '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">ADMINISTRATIVE</h4>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'ktp',
                            'label' => 'ID Number',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'npwp',
                            'label' => 'NPWP Number',
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                         @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'file_ktp',
                            'label' => 'ID Card',                       
                            'type' => 'file',
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'file_npwp',
                            'label' => 'NPWP Card',
                            'type' => 'file',
                            ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">DOMICILE ADDRESS</h4>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_country',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_province',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_city',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_kecamatan',
                            'label' => 'Domicile Subdistrict',
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                         @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'domicile_address',
                            'rows' => 3,    
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_postal_code',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_phone',
                            'required' => true,
                            ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">CURRENT ADDRESS</h4>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_country',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_province',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_city',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_kecamatan',
                            'label' => 'Current Subdistrict',
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                         @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'current_address',
                            'rows' => 3,    
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_postal_code',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_phone',
                            'required' => true,
                            ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-end">
                        @component('b.form.button', [
                            'text' => 'Save',
                            'class' => 'btn-success',
                            'type' => 'submit',
                            'id' => 'btn-submit'
                        ])
                        @endcomponent
                    </div>
                </div>
                {{-- <div class="row">
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('general.md.employee.form_line', [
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
                                    @include('general.md.employee.form_line', [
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
                </div> --}}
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

    </script>
@endpush
