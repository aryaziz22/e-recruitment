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

        .input-jsthree{
            display:inline !important;
            padding:1px 1rem !important;
            margin-left:3em !important;
        }

        .node-content-custom {
            display: inline-flex;
            justify-content: space-between; /* Pushes content to ends */
            align-items: center; /* Vertically aligns items */
            width: 100%; /* Ensure it takes full width of the node */
        }

        .node-input-wrapper {
            /* Optional: Add specific styling for the input wrapper */
        }

        .node-input {
            text-align: left; /* Aligns text within the input to the right */
            /* Add other styling for your input field */
        }

        .jstree-anchor:hover {
            font-weight: 700;
        }

        .jstree-anchor.jstree-clicked {
            font-weight: 700;
        }

        .jstree-default .jstree-node {
            line-height: 30px !important;
        }

    </style>
    <link rel="stylesheet" href="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.css')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/themes/default/style.min.css" />
@endsection
@section('vendor-js')
    <script src="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/jstree.min.js"></script>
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
                <div class="row" id="page-form">
                    <div class="col-md-12 mb-5 mt-5">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'wrapper' => ['','col-md-12'], //label, div
                            'attr' => 'company',
                            'label' => 'Company',
                            'hiddenAttr' => 'g_company_id',
                            'btnId' => 'company-to-search',
                            'btnOnclick' => 'openCompany()',
                            'btnCloseId' => 'request-delete',
                            'value' => $model->g_company_id ? $model->company->code .' - '. $model->company->name : '',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-12 mb-5 mt-5">
                        <div id="jstree">
                        </div>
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

    @component('b.modal',['id' => 'modal-company', 'title' => 'Company'])
        @component('b.grid',[
            'model' => new \App\Models\General\Company(),
            'id' => 'company-grid',
            'url' => url('dp/general/setting/company/all'),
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

    @component('b.modal', ['id' => 'modal-account', 'title' => 'Account Company' ])
        @component('b.grid', [
            'model' => new \App\Models\FA\Account,
            'id' => 'account-grid',
            'url' => url('dp/fa/setting/consolidation-account/account-company'),
            'columns' => [
                'code',
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickAccountCompany(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        // Company
        const openCompany = () =>{
            $('#modal-company').modal('show');
        }

        const pickCompany = (data) => {
            $("[name='g_company_id']").val(data.id);
            $("[name='company']").val(data.code+' - '+data.name);

            accountGridData.g_company_id = $("[name='g_company_id']").val();
            accountGrid.ajax.reload();

            $('#modal-company').modal('hide');
        }

        // Account Company
        const openAccountCompany = () =>{
            $('#modal-account').modal('show');
        }

        const pickAccountCompany = (data) => {
           
            console.log(data);
            $("[name='company']").val(data.code+' - '+data.name);

            $('#modal-company').modal('hide');
        }

        const generateInputHTML = (label) => {
            var html_input_jstree = `<div class="input-group" data-index="0">
                                        <input type="hidden" id="account" class="form-control h-25px" data-id="account_id" name="cosolidationLine[0][account_id]" placeholder="" value="" readonly="" onclick="openAccountCompany()">
                                        <input type="text" id="company" class="form-control h-25px" data-id="account" name="cosolidationLine[0][account]" placeholder="" value="" readonly="" onclick="openAccountCompany()">
                                        <button class="btn btn-icon btn-outline border--gray h-auto" type="button" id="company-to-search" onclick="openAccountCompany()"><i class="fa fa-search text-warning m-0"></i></button>
                                        <button class="btn btn-icon btn-danger h-auto" id="request-delete" type="button" onclick="$(this).closest('.input-group').find('input').val('').trigger('change');$(this).closest('.input-group').prev('input').val('').trigger('change');">
                                            <i class="fa fa-times m-0"></i>
                                        </button>
                                    </div>`;

            var container_input = `<div class="d-inline-flex justify-content-between min-w-lg-700px min-w-md-500px"><div class="node-label">${label}</div><div class="node-input-wrapper">${html_input_jstree}</div></div>`;   
            return container_input;
        }

        // $(function () {

        //     $('#jstree').jstree({ 
        //             'plugins' : [ 'wholerow' ],
        //             'core' : {
        //                 'data' : [
        //                     {
        //                         'text' : '10000000 AKTIVA',
        //                         'state' : {
        //                             'opened' : false,
        //                             'selected' : true
        //                         },
        //                         'children' : [
        //                             { 'text' : '11010000 KAS',
        //                                 'children' : [
        //                                     { 'text' : generateInputHTML('11011100 KAS HOLDONG') },
        //                                     { 'text' : generateInputHTML('11011200 KAS LABINI PAMEKASAN') },
        //                                 ]
        //                             },
        //                             { 'text' : '11010000 BANK',
        //                                 'children' : [
        //                                     { 'text' : generateInputHTML('11011100 BANK HOLDONG') },
        //                                     { 'text' : generateInputHTML('11011200 BANK LABINI PAMEKASAN') },
        //                                 ]
        //                             },
        //                             { 'text' : '11013000 DEPOSITO',
        //                                 'children' : []
        //                             },
        //                         ]
        //                     },
        //                     {
        //                         'text' : '20000000 KEWAJIBAN',
        //                         'state' : {
        //                             'opened' : false,
        //                             'selected' : true
        //                         },
        //                         'children' : [
        //                             { 'text' : 'Child 1' },
        //                             'Child 2'
        //                         ]
        //                     }
        //                 ]
        //             } 
        //         });

        //         // 7 bind to events triggered on the tree
        //         $('#jstree').on("changed.jstree", function (e, data) {
        //         console.log(data.selected);
        //         });

        // });

        $(function () {
            AtrBlockUI.block('#page-form');
            
            $.ajax({
                url: '{{ url('dp/fa/setting/consolidation-account/jstree') }}',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log("response ajax");
                    
                    response.forEach(function(item, index) {
                        if(item.is_summary == '0'){
                            item.text = generateInputHTML(item.text);
                        }                        
                    });
                    $('#jstree').jstree({ 
                        'plugins' : [ 'wholerow' ],
                        'core' : {
                            'data' : response
                        }
                    });
                    console.log("refresh ajax");

                },
                error: function(response) {
                    swal.fire('', 'Error', 'error');
                },
                complete: function() {
                    $('#jstree').jstree(true).redraw(true);
                    AtrBlockUI.unblock('#page-form');
                }
            });

        });

        $('#partner-form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            AtrBlockUI.block('body');
        });

        $('#line-item > tbody').on('click', '[data-id="account_name"]', function () {
            clickedLine = $(this).closest('tr').data('index');
            openAccount();
        });

    </script>
@endpush
