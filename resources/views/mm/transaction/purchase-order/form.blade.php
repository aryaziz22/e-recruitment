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
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'branch',
                            'label' => 'Branch',
                            'value' => auth()->user()->branch ? auth()->user()->branch->name : '',
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6"></div>
                    <div class="col-md-6" id="left-side">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'document_no',
                            'label' => 'Document No',
                            'readonly' => true,
                            ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Vendor',
                            'attr' => 'partner',
                            'hiddenAttr' => 'g_partner_id',
                            'btnId' => 'partner_group-to-search',
                            'btnOnclick' => 'openPartner()',
                            'value' => $model->g_partner_id ? $model->partner->name : '',
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'delivery_point',
                            ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'label' => 'Location Address',
                            'attr' => 'location_address',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ]
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'class' => 'numeric',
                            'attr' => 'before_tax',
                            'readonly' => true,
                            ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="right-side">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'document_date',
                            'type' => 'date',
                            'value' => $model->document_date ? date('Y-m-d', strtotime($model->document_date)) : date('Y-m-d'),
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'tax_rate',
                            'type' => 'hidden',
                            'noLabel' => true,
                            'value' => $model->fa_tax_id ? $model->tax->rate : ''
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'attr' => 'tax',
                            'hiddenAttr' => 'fa_tax_id',
                            'btnId' => 'tax_group-to-search',
                            'btnOnclick' => 'openTax()',
                            'btnCloseId' => 'tax-delete',
                            'value' => $model->fa_tax_id ? $model->tax->name : '',
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'payment_term',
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
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'after_tax',
                            'class' => 'numeric',
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('mm.transaction.purchase-order.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\PurchaseOrderLine(),
                            ])
                        </template>

                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent
                        @component('b.form.button', ['text' => 'Add PR', 'class' => 'btn-default add-item', 'onclick' => 'openPurchaseRequisition()'])
                        @endcomponent

                        <div class="mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr class="">
                                        <th class="min-w-100px">Line No</th>
                                        <th class="min-w-200px">PR Document</th>
                                        <th class="min-w-150px">Item Type</th>
                                        <th class="min-w-250px">Material/Serv.</th>
                                        <th class="min-w-200px">Material Type</th>
                                        <th class="min-w-200px">Product Desc.</th>
                                        <th class="min-w-100px">Qty Left</th>
                                        <th class="min-w-100px">Qty</th>
                                        <th class="min-w-150px">UoM</th>
                                        <th class="min-w-100px">Net Price</th>
                                        <th class="min-w-100px">Amount</th>
                                        <th class="min-w-250px">Warehouse</th>
                                        <th class="min-w-250px">Account</th>
                                        <th class="min-w-200px">Cost Center</th>
                                        <th class="min-w-150px">Description</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->purchaseOrderLine as $i => $purchaseOrderLine)
                                        @include('mm.transaction.purchase-order.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $purchaseOrderLine,
                                        ])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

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
            </form>
        </div>
    </div>
@endsection
@push('modal')

    {{-- Modal Partner --}}
    @component('b.modal',['id' => 'modal-partner', 'title' => 'Vendor'])
        @component('b.grid',[
            'model' => new \App\Models\General\Partner(),
            'id' => 'partner-grid',
            'url' => url('dp/general/setting/partner/is-vendor'),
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
                                'onclick' => "pickPartner(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Tax --}}
    @component('b.modal',['id' => 'modal-tax', 'title' => 'Tax'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Tax(),
            'id' => 'tax-grid',
            'url' => url('dp/fa/masterdata/tax/all'),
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
                                'onclick' => "pickTax(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Account --}}
    @component('b.modal',['id' => 'modal-account', 'title' => 'Account'])
        @component('b.grid',[
            'model' => new \App\Models\FA\Account(),
            'id' => 'account-grid',
            'url' => url('dp/fa/masterdata/account/not-summary'),
            'columns' => [
                'code',
                'name',
                'group',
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

    {{-- Modal Cost Center --}}
    @component('b.modal',['id' => 'modal-costCenter', 'title' => 'Cost Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\CostCenter(),
            'id' => 'costCenter-grid',
            'url' => url('dp/fa/masterdata/cost-center/not-group'),
            'columns' => [
                'code',
                'name',
                'parent',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickCostCenter(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Item Type --}}
    @component('b.modal',['id' => 'modal-item_type', 'title' => 'Item Type'])
        @component('b.grid',[
            'model' => new \App\Models\MM\ItemType(),
            'id' => 'item_type-grid',
            'url' => url('dp/mm/setting/item-type/all'),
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
                                'onclick' => "pickItemType(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Material --}}
    @component('b.modal',['id' => 'modal-material', 'title' => 'Material'])
        @component('b.grid',[
            'model' => new \App\Models\MM\MaterialItem(),
            'id' => 'material-grid',
            'url' => url('dp/mm/masterdata/material-item/all'),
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
                                'onclick' => "pickMaterial(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

    {{-- Modal Warehouse --}}
    @component('b.modal',['id' => 'modal-warehouse', 'title' => 'Warehouse'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Warehouse(),
            'id' => 'warehouse-grid',
            'url' => url('dp/mm/masterdata/warehouse/all'),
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
                                'onclick' => "pickWarehouse(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Purchase Requisition--}}
    @component('b.modal',['id' => 'modal-purchase_requisition', 'title' => 'Purchase Requisition'])
        @component('b.grid',[
            'model' => new \App\Models\MM\PurchaseRequisition(),
            'id' => 'purchase_requisition-grid',
            'url' => url('dp/mm/transaction/purchase-requisition/add-pr'),
            'columns' => [
                'document_no',
                'document_date',
                'warehouse.name',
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
                                'onclick' => "pickPurchaseRequisition(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        // Partner
        const openPartner = () =>{
            $('#modal-partner').modal('show');
        }

        const pickPartner = (data) => {
            $("[name='g_partner_id']").val(data.id);
            $("[name='partner']").val(data.code+' - '+data.name);

            $('#modal-partner').modal('hide');
        }

        // Tax
        const openTax = () =>{
            $('#modal-tax').modal('show');
        }

        const pickTax = (data) => {
            $("[name='fa_tax_id']").val(data.id);
            $("[name='tax']").val(data.code+' - '+data.name);
            $("[name='tax_rate']").val(data.rate);

            $('#modal-tax').modal('hide');
            countGrandTotal();
        }

        $('#tax-delete').click(function(){
            $('#tax_rate').val('');
            countGrandTotal();
        })

        var index = {{ $model->PurchaseOrderLine->count() - 1 }};
        // var no = index + 1;

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item > tbody').append(template);
            renumberLine();
            setNumeric();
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
            countGrandTotal();
        }

        function renumberLine() {
            var index = 1;
            $('#line-item tbody tr').each(function() {
                $(this).find('[data-id="line_no"]').val(index);
                index++;
            });
        }

         //Modal Warehouse
        const openWarehouse = () =>{
            $('#line-item > tbody').on('click', '[data-id="warehouse"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-warehouse').modal('show');
        }

        const pickWarehouse = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='mm_warehouse_id']").val(data.id);
            $tr.find("[data-id='warehouse']").val(data.name);

            $('#modal-warehouse').modal('hide');
        }

        //Modal Account
        const openAccount = () =>{
            $('#line-item > tbody').on('click', '[data-id="account"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-account').modal('show');
        }

        const pickAccount = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='fa_account_id']").val(data.id);
            $tr.find("[data-id='account']").val(data.code + ' - ' + data.name);

            $('#modal-account').modal('hide');
        }
        
        //Modal Cost Centers
        const openCostCenter = () =>{
            $('#line-item > tbody').on('click', '[data-id="cost_center"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-costCenter').modal('show');
        }

        const pickCostCenter = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='fa_cost_center_id']").val(data.id);
            $tr.find("[data-id='cost_center']").val(data.code + ' - ' + data.name);

            $('#modal-costCenter').modal('hide');
        }
        
        //Modal Item Type
        const openItemType = () =>{
            $('#line-item > tbody').on('click', '[data-id="item_type"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-item_type').modal('show');
        }

        const pickItemType = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='mm_item_type_id']").val(data.id);
            $tr.find("[data-id='item_type']").val(data.name);
            $tr.find("[data-id='product_type']").val(data.product_type);
            $tr.find("[data-id='type_item']").val(data.type);

            $('#modal-item_type').modal('hide');
        }

        //Modal Material
        $('#line-item > tbody').on('click', '[data-id="material"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let productType = $tr.find("[data-id='product_type']").val();

            if(productType == '' || productType == null) {
                Swal.fire('', 'Item Type Belom Dipilih!','error');
                return false;
            } 

            if(productType == 'material'){
                $('#modal-material').modal('show');
            } else {
                $('#modal-service').modal('show');
            } 
        });

        let arrMaterialId = [];
        const pickMaterial = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let type = $tr.find("[data-id='type_item']").val();

            let cekId = arrMaterialId.includes(type+'|'+data.id);

            if(!cekId){
                $tr.find("[data-id='mm_material_item_id']").val(data.id);
                $tr.find("[data-id='material']").val(data.code + ' - ' + data.name);
                $tr.find("[data-id='material_type']").val(data.material_type.name);
                $tr.find("[data-id='material_description']").val(data.description);
                $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                $tr.find("[data-id='uom']").val(data.uom.symbol);
                
                if(type == 'GR'){
                    $tr.find("[data-id='fa_account_id']").val(data.inventory_account_id);
                    $tr.find("[data-id='account']").val(data.inventory_account.code + ' - ' + data.inventory_account.name);
                } else {
                    $tr.find("[data-id='fa_account_id']").val(data.expense_account_id);
                    $tr.find("[data-id='account']").val(data.expense_account.code + ' - ' + data.expense_account.name);
                }

                $('#modal-material').modal('hide');
                arrMaterialId.push(type+'|'+data.id);
            } else {
                Swal.fire('', 'Material Sudah Dipilih!','error');
            }
        }

        //Modal Uom
        const openUom = () =>{
            $('#line-item > tbody').on('click', '[data-id="uom"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-uom').modal('show');
        }

        const pickUom = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='mm_uom_id']").val(data.id);
            $tr.find("[data-id='uom']").val(data.symbol);

            $('#modal-uom').modal('hide');
        }

        // On Change
        $('#line-item > tbody').on('change', '[data-id="qty"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            countLine(clickedLine);
            countGrandTotal();
        });

        $('#line-item > tbody').on('change', '[data-id="net_price"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            countLine(clickedLine);
            countGrandTotal();
        });

        const countLine = (clickedLine) => {
            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let qty = $tr.find("[data-id='qty']").val();
            let net_price = $tr.find("[data-id='net_price']").val();
            let amount = qty * net_price;
            $tr.find("[data-id='amount']").val(amount);
        }

        const countGrandTotal = function(){
            let total = 0;
            $('[data-id="amount"]').each(function(e) {
                let val = $(this).val();
                total += parseInt(val);
            });

            if(!isNaN(total)){

                $('#before_tax').val(total);

                let tax = $('#tax_rate').val();

                if(tax){
                    let afterTax = total + (total * tax/100);
                    $('#after_tax').val(afterTax);
                } else {
                    $('#after_tax').val('');
                }

            }
        }

        // Add Purchase Requisition
        const openPurchaseRequisition = () =>{
           $('#modal-purchase_requisition').modal('show');
        }

        const pickPurchaseRequisition = (data) => {
            let purchase_requisition_id = data.id;
            let purchase_requisition_no = data.document_no;

            data.purchase_requisition_line.forEach((val, i) => {
                if(val.qty > 0){
                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='reference']").val('purchase-requisition');
                    $tr.find("[data-id='reference_id']").val(purchase_requisition_id);
                    $tr.find("[data-id='reference_line_id']").val(val.id);
                    $tr.find("[data-id='purchase_requisition_no']").val(purchase_requisition_no);
                    $tr.find("[data-id='mm_item_type_id']").val(val.item_type.id);
                    $tr.find("[data-id='item_type']").val(val.item_type.name);
                    $tr.find("[data-id='mm_material_item_id']").val(val.material_item.id);
                    $tr.find("[data-id='material']").val(val.material_item.code + ' - ' + val.material_item.name);
                    $tr.find("[data-id='material_type']").val(val.material_item.material_type.name);
                    $tr.find("[data-id='material_description']").val(val.material_item.description);
                    $tr.find("[data-id='qty']").val(val.qty_approve);
                    $tr.find("[data-id='mm_uom_id']").val(val.uom.id);
                    $tr.find("[data-id='uom']").val(val.uom.symbol);
                    $tr.find("[data-id='mm_warehouse_id']").val(data.warehouse.id);
                    $tr.find("[data-id='warehouse']").val(data.warehouse.name);

                    if(val.item_type.type == 'GR'){
                        $tr.find("[data-id='fa_account_id']").val(val.material_item.inventory_account_id);
                        $tr.find("[data-id='account']").val(val.material_item.inventory_account.code + ' - ' + val.material_item.inventory_account.name);
                    } else {
                        $tr.find("[data-id='fa_account_id']").val(val.material_item.expense_account_id);
                        $tr.find("[data-id='account']").val(val.material_item.expense_account.code + ' - ' + val.material_item.expense_account.name);
                    }

                    setNumeric();
                }
            });

            $('#modal-purchase_requisition').modal('hide');
            countGrandTotal();
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();
    </script>
@endpush
