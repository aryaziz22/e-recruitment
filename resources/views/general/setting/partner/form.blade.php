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
            <form action="{{url()->current()}}" id="branch-form" method="POST" enctype="multipart/form-data" data-parsley-validate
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
                <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#general-tab">General</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#banks-tab">Banks</a>
                    </li>
                </ul>
                
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="general-tab" role="tabpanel">
                        <div class="row">
                            <div class="col-md-6" id="left-side">
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'code',
                                    'readonly' => true,
                                ])
                                @endcomponent
                                
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'name',
                                    'required' => true,
                                ])
                                @endcomponent
                                
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'city',
                                    'required' => true,
                                ])
                                @endcomponent
                                
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'npwp',
                                ])
                                @endcomponent
                                @component('b.form.checkbox',[
                                    'model' => $model,
                                    'attr' => 'is_vendor',
                                    'value' => 1,
                                    ])
                                @endcomponent
                                @component('b.form.checkbox',[
                                    'model' => $model,
                                    'attr' => 'is_customer',
                                    'value' => 1,
                                ])
                                @endcomponent
                                
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'phone',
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
                            <div class="col-md-6" id="right-side">

                                @component('b.form.refpicker', [
                                    'model' => $model,
                                    'label' => 'Partner Type',
                                    'required' => true,
                                    'attr' => 'partner_type',
                                    'hiddenAttr' => 'g_partner_type_id',
                                    'btnId' => 'partnerType-to-search',
                                    'btnOnclick' => 'openPartnerType()',
                                    'value' => $model->partnerType ? $model->partnerType->name : '',
                                ])
                                @endcomponent
                                @component('b.form.textarea',[
                                    'model' => $model,
                                    'attr' => 'address',
                                    'ext' => [
                                        'data-kt-autosize' => 'true',
                                    ],
                                    'required' => true,
                                ])
                                @endcomponent
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'identity_card',
                                ])
                                @endcomponent
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'pic_name',
                                ])
                                @endcomponent
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'position',
                                ])
                                @endcomponent
                                @component('b.form.input',[
                                    'model' => $model,
                                    'attr' => 'email',
                                ])
                                @endcomponent
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="banks-tab" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <template class="tmpl-line">@include('general.setting.partner.form_bank_line', [
                                    'i' => '__INDEX__',
                                    'no' => '__NO__',
                                    'model' => new \App\Models\General\PartnerBankLine(),
                                    ])
                                </template>
                                @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                                @endcomponent

                                <table id="line-item" class="table table-bordered table-hover table-sm" style="margin-top: 1em">
                                    <thead>
                                        <tr style="word-wrap: break-word;">
                                            <th width="100">Line No</th>
                                            <th>Account Bank Type</th>
                                            <th>Bank</th>
                                            <th>No Account</th>
                                            <th>Account Name</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($model->PartnerBankLine as $i => $PartnerBankLine)
                                            @include('general.setting.partner.form_bank_line', [
                                                'i' => $i,
                                                'no' => $i + 1,
                                                'model' => $PartnerBankLine,
                                            ])
                                        @endforeach
                                    </tbody>
                                </table>

                                <div id="delete"></div>
                            </div>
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
                </div>
            </form>
        </div>
    </div>
@endsection
@push('modal')

    {{-- Modal Partner Type --}}
    @component('b.modal',['id' => 'modal-partnerType', 'title' => 'Partner Type'])
        @component('b.grid',[
            'model' => new \App\Models\General\PartnerType(),
            'id' => 'partnerType-grid',
            'url' => url('dp/general/md/partner-type/all'),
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
                                'onclick' => "pickPartnerType(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Bank --}}
    @component('b.modal',['id' => 'modal-bank', 'title' => 'Bank'])
        @component('b.grid',[
            'model' => new \App\Models\General\Bank(),
            'id' => 'bank-grid',
            'url' => url('dp/general/md/bank/all'),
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
@endpush
@push('js')
    <script>
        const openPartnerType = () =>{
            $('#modal-partnerType').modal('show');
        }

        $('#partner-form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            AtrBlockUI.block('body');
        })

        const pickPartnerType = (data) => {
            $("[name='g_partner_type_id']").val(data.id);
            $("[name='partner_type']").val(data.name);
            $("[name='partner_code']").val(data.code);

            $('#modal-partnerType').modal('hide');
        }

        // Add Line Banks
        let clickedLine = null;
        var index = {{ $model->PartnerBankLine->count() - 1 }};
        // var no = index + 1;

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            // var template = tpl.html().replace(/__NO__/g, no);
            $('#line-item > tbody').append(template);
            renumberLine();
            select();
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

        // Modal Bank Line
        const openBank = () =>{
            $('#line-item > tbody').on('click', '[data-id="bank"]', function() {
                clickedLine = $(this).closest('tr').data('index');
                console.log(clickedLine);
            });

            $('#line-item > tbody').on('click', '[id="bank-to-search"]', function() {
                clickedLine = $(this).closest('tr').data('index');
                console.log(clickedLine);
            });
            
            $('#modal-bank').modal('show');
        }

        const pickBank = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            console.log(clickedLine)
            $tr.find("[data-id='g_bank_id']").val(data.id);
            $tr.find("[data-id='bank']").val(data.name);

            $('#modal-bank').modal('hide');
        }
    </script>
@endpush
