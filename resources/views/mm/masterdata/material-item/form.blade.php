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

                <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#general-tab">General</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#converter-tab">UoM Converter</a>
                    </li>
                </ul>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="general-tab" role="tabpanel">
                        <div class="row">
                            @component('b.form.input', [
                                'model' => $model,
                                'attr' => 'material_type_code',
                                'type' => 'hidden',
                            ])
                            @endcomponent
                            <div class="col-md-6" id="left-side">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'code',
                                    'readonly' => true,
                                ])
                                @endcomponent
                                @component('b.form.refpicker', [
                                    'model' => $model,
                                    'label' => 'Material Type',
                                    'attr' => 'material_type',
                                    'hiddenAttr' => 'mm_material_type_id',
                                    'btnId' => 'material_type-to-search',
                                    'btnOnclick' => 'openMaterialType()',
                                    'value' => $model->mm_material_type_id ? $model->materialType->name : '',
                                    'required' => true,
                                ])
                                @endcomponent
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'expired_date',
                                    'type' => 'date',
                                    'value' => $model->expired_date ? date('Y-m-d', strtotime($model->expired_date)) : '',
                                ])
                                @endcomponent
                                {{-- @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'barcode',
                                ])
                                @endcomponent --}}
                            </div>
                            <div class="col-md-6" id="right-side">
                                @component('b.form.input', [
                                    'model' => $model,
                                    'attr' => 'name',
                                    'required' => true,
                                ])
                                @endcomponent
                                @component('b.form.refpicker', [
                                    'model' => $model,
                                    'label' => 'UoM',
                                    'attr' => 'uom',
                                    'hiddenAttr' => 'mm_uom_id',
                                    'btnId' => 'uom-to-search',
                                    'btnOnclick' => 'openUom()',
                                    'btnCloseId' => 'uom-delete',
                                    'value' => $model->mm_uom_id ? $model->uom->symbol : '',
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
                        </div>
                    </div>
                    <div class="tab-pane fade" id="converter-tab" role="tabpanel">
                        <div class="row">
                            <div class="col-md-12">
                                <template class="tmpl-line">@include('mm.masterdata.material-item.form_line', [
                                    'i' => '__INDEX__',
                                    'no' => '__NO__',
                                    'model' => new \App\Models\MM\MaterialItemConverter(),
                                    ])
                                </template>
                                
                                @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                                @endcomponent
                                
                                <div class="mt-5 table-responsive">
                                    <table id="line-item" class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr class="">
                                                <th class="min-w-100px">No</th>
                                                <th class="min-w-150px">UoM</th>
                                                <th class="min-w-100px">Qty</th>
                                                <th class="min-w-100px">UoM Parent</th>
                                                <th class="min-w-150px">Barcode</th>
                                                <th class="min-w-50px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($model->materialItemConverter as $i => $materialItemConverter)
                                                @include('mm.masterdata.material-item.form_line', [
                                                    'i' => $i,
                                                    'no' => $i + 1,
                                                    'model' => $materialItemConverter,
                                                ])
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div id="delete"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <hr>
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Expense Account',
                            'attr' => 'expense_account',
                            'hiddenAttr' => 'expense_account_id',
                            'btnId' => 'expense_account-to-search',
                            'btnOnclick' => 'openExpenseAccount()',
                            'value' => $model->expense_account_id ? $model->expenseAccount->name : '',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Inventory Account',
                            'attr' => 'inventory_account',
                            'hiddenAttr' => 'inventory_account_id',
                            'btnId' => 'inventory_account-to-search',
                            'btnOnclick' => 'openInventoryAccount()',
                            'value' => $model->inventory_account_id ? $model->inventoryAccount->name : '',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Revenue Account',
                            'attr' => 'revenue_account',
                            'hiddenAttr' => 'revenue_account_id',
                            'btnId' => 'revenue_account-to-search',
                            'btnOnclick' => 'openRevenueAccount()',
                            'value' => $model->revenue_account_id ? $model->revenueAccount->name : '',
                            'required' => true,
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

    {{-- Modal Material Type --}}
    @component('b.modal',['id' => 'modal-material_type', 'title' => 'Material Type'])
        @component('b.grid',[
            'model' => new \App\Models\MM\MaterialType(),
            'id' => 'material_type-grid',
            'url' => url('dp/mm/masterdata/material-type/all'),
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
                                'onclick' => "pickMaterialType(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal UoM --}}
    @component('b.modal',['id' => 'modal-uom', 'title' => 'UoM'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Uom(),
            'id' => 'uom-grid',
            'url' => url('dp/mm/masterdata/uom/all'),
            'columns' => [
                'name',
                'symbol',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickUom(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Expense Account --}}
    @component('b.modal',['id' => 'modal-expense_account', 'title' => 'Expense Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'expense_account-grid',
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
                                'onclick' => "pickExpenseAccount(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Inventory Account --}}
    @component('b.modal',['id' => 'modal-inventory_account', 'title' => 'Inventory Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'inventory_account-grid',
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
                                'onclick' => "pickInventoryAccount(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Revenue Account --}}
    @component('b.modal',['id' => 'modal-revenue_account', 'title' => 'Revenue Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'revenue_account-grid',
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
                                'onclick' => "pickRevenueAccount(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal UoM Line --}}
    @component('b.modal',['id' => 'modal-uom_line', 'title' => 'UoM'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Uom(),
            'id' => 'uom_line-grid',
            'url' => url('dp/mm/masterdata/uom/all'),
            'columns' => [
                'name',
                'symbol',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickUomLine(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        let clickedLine = null;
        var index = {{ $model->materialItemConverter->count() - 1 }};
        let uomParent = "{{ $model->mm_uom_id ? $model->uom->symbol : '' }}";

        if(uomParent != ''){
            let $tr = $('#line-item > tbody tr');
            $tr.find("[data-id='uom_parent']").val(uomParent);
        }

        // Material Type
        const openMaterialType = () =>{
            $('#modal-material_type').modal('show');
        }

        const pickMaterialType = (data) => {
            $("[name='mm_material_type_id']").val(data.id);
            $("[name='material_type_code']").val(data.code);
            $("[name='material_type']").val(data.code+' - '+data.name);
            
            $('#modal-material_type').modal('hide');
        }

        // UoM
        const openUom = () =>{
            $('#modal-uom').modal('show');
        }

        const pickUom = (data) => {
            $("[name='mm_uom_id']").val(data.id);
            $("[name='uom']").val(data.symbol);
            
            $('#modal-uom').modal('hide');

            let $tr = $('#line-item > tbody tr');
            $tr.find("[data-id='uom_parent']").val(data.symbol);

            let $cekTr = $('#line-item > tbody tr').first();

            if($cekTr.length == 0){
                var tpl = $('template.tmpl-line');
                index++;
                var template = tpl.html().replace(/__INDEX__/g, index);
                $('#line-item > tbody').append(template);
    
                renumberLine();
            }

            let $trFirst = $('#line-item > tbody tr').first();
            
            $trFirst.find("[data-id='mm_uom_id']").val(data.id);
            $trFirst.find("[data-id='uom']").val(data.symbol);
            $trFirst.find("[data-id='uom']").attr('disabled', true);
            $trFirst.find("[data-id='uom']").removeClass('bg-white');
            $trFirst.find("[data-id='uom_parent']").val(data.symbol);

            setNumeric();
        }
        
        $('#uom-delete').click(function(){
            let $tr = $('#line-item > tbody tr');
            $tr.html('');
        })

        // Expense Account
        const openExpenseAccount = () =>{
            $('#modal-expense_account').modal('show');
        }

        const pickExpenseAccount = (data) => {
            $("[name='expense_account_id']").val(data.id);
            $("[name='expense_account']").val(data.code+' - '+data.name);
            
            $('#modal-expense_account').modal('hide');
        }

        // Inventory Account
        const openInventoryAccount = () =>{
            $('#modal-inventory_account').modal('show');
        }

        const pickInventoryAccount = (data) => {
            $("[name='inventory_account_id']").val(data.id);
            $("[name='inventory_account']").val(data.code+' - '+data.name);
            
            $('#modal-inventory_account').modal('hide');
        }

        // Revenue Account
        const openRevenueAccount = () =>{
            $('#modal-revenue_account').modal('show');
        }

        const pickRevenueAccount = (data) => {
            $("[name='revenue_account_id']").val(data.id);
            $("[name='revenue_account']").val(data.code+' - '+data.name);
            
            $('#modal-revenue_account').modal('hide');
        }

        function addLine() {

            let uomParent = $('#uom').val();

            if(uomParent != ''){
                var tpl = $('template.tmpl-line');
                index++;
                // no++;
                var template = tpl.html().replace(/__INDEX__/g, index);
                $('#line-item > tbody').append(template);
                renumberLine();
                
                let $tr = $('#line-item > tbody tr').last();
                $tr.find("[data-id='uom_parent']").val(uomParent);
            } else {
                Swal.fire('', 'Uom Belum Dipilih!','error');
            }

            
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

        //Modal UoM
        const openUomLine = () =>{
            $('#line-item > tbody').on('click', '[data-id="uom"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });
            
            $('#modal-uom_line').modal('show');
        }

        const pickUomLine = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='mm_uom_id']").val(data.id);
            $tr.find("[data-id='uom']").val(data.symbol);

            $('#modal-uom_line').modal('hide');
        }
        
        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();

    </script>
@endpush
