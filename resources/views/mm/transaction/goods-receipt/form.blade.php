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
                    <div class="col-md-6" id="left-side">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'branch',
                            'label' => 'Branch',
                            'value' => auth()->user()->branch ? auth()->user()->branch->name : '',
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'document_no',
                            'label' => 'Document No',
                            'readonly' => true,
                            ])
                        @endcomponent
                        @component('b.form.radio', [
                            'model' => $model,
                            'attr' => 'reference',
                            'label' => 'Reference',
                            'options' => [
                                'purchase-order' =>'PO Reference',
                                'goods-issue' => 'GI Reference',
                            ]
                        ])
                        @endcomponent
                        <div id="con-po" hidden>
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'PO Reference',
                                'attr' => 'po_reference',
                                'hiddenAttr' => 'po_reference_id',
                                'btnId' => 'po_reference_group-to-search',
                                'btnOnclick' => 'openPO()',
                                'btnCloseId' => 'PO-delete',
                            ])
                            @endcomponent
                        </div>
                        <div id="con-gi" hidden>
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'GI Reference',
                                'attr' => 'gi_reference',
                                'hiddenAttr' => 'gi_reference_id',
                                'btnId' => 'gi_reference_group-to-search',
                                'btnOnclick' => 'openGI()',
                                'btnCloseId' => 'GI-delete',
                            ])
                            @endcomponent
                        </div>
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
                            'label' => 'Vendor',
                            'attr' => 'partner',
                            'hiddenAttr' => 'g_partner_id',
                            'readonly' => true,
                            'value' => $model->g_partner_id ? $model->partner->code . ' - ' . $model->partner->name : '',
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
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('mm.transaction.goods-receipt.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\GoodsReceiptLine(),
                            ])
                        </template>

                        <div class="mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr class="">
                                        <th class="min-w-100px">Line No</th>
                                        <th class="min-w-250px">Material</th>
                                        <th class="min-w-200px">Material Type</th>
                                        <th class="min-w-200px">Material Desc.</th>
                                        <th class="min-w-100px">Qty Left</th>
                                        <th class="min-w-100px">Qty Accept</th>
                                        {{-- <th class="min-w-100px">Net Price</th> --}}
                                        <th class="min-w-150px">UoM</th>
                                        {{-- <th class="min-w-100px">Amount</th> --}}
                                        <th class="min-w-250px">Warehouse</th>
                                        <th class="min-w-200px">Storage</th>
                                        <th class="min-w-150px">Description</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->goodsReceiptLine as $i => $goodsReceiptLine)
                                        @include('mm.transaction.goods-receipt.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $goodsReceiptLine,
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

    {{-- Modal Storage --}}
    @component('b.modal',['id' => 'modal-storage', 'title' => 'Storage'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Storage(),
            'id' => 'storage-grid',
            'url' => url('dp/mm/masterdata/storage/all'),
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
                                'onclick' => "pickStorage(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

    {{-- Modal Purchase Order --}}
    @component('b.modal',['id' => 'modal-po', 'title' => 'Purchase Order'])
        @component('b.grid',[
            'model' => new \App\Models\MM\PurchaseOrder(),
            'id' => 'po-grid',
            'url' => url('dp/mm/transaction/purchase-order/add-po'),
            'columns' => [
                'document_no',
                'document_date',
                'partner.name',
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
                                'onclick' => "pickPO(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Goods Issue --}}
    @component('b.modal',['id' => 'modal-gi', 'title' => 'Goods Issue'])
        @component('b.grid',[
            'model' => new \App\Models\MM\GoodsIssue(),
            'id' => 'gi-grid',
            'url' => url('dp/mm/transaction/goods-issue/add-gi-ref-im'),
            'columns' => [
                'document_no',
                'document_date',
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
                                'onclick' => "pickGI(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Material Return --}}
    @component('b.modal',['id' => 'modal-mr', 'title' => 'Material Return'])
        @component('b.grid',[
            'model' => new \App\Models\MM\MaterialReturn(),
            'id' => 'mr-grid',
            'url' => url('dp/mm/transaction/material-return/add-mr'),
            'columns' => [
                'document_no',
                'document_date',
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
                                'onclick' => "pickMR(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
        let reference = "{{ $model->reference ?? '' }}";

        if(reference != ''){

            if(reference == 'purchase-order'){

                let id = "{{ $model->purchaseOrder ? $model->purchaseOrder->id : '' }}";
                let docno = "{{ $model->purchaseOrder ? $model->purchaseOrder->document_no : '' }}";

                $('#con-po').attr('hidden', false);
                $('#con-gi').attr('hidden', true);

                $('#po_reference_id').val(id);
                $('#po_reference').val(docno);

            } else if(reference == 'goods-issue'){

                let id = "{{ $model->goodsIssue ? $model->goodsIssue->id : '' }}";
                let docno = "{{ $model->goodsIssue ? $model->goodsIssue->document_no : '' }}";

                $('#con-gi').attr('hidden', false);
                $('#con-po').attr('hidden', true);

                $('#gi_reference_id').val(id);
                $('#gi_reference').val(docno);
            }
        }

        $("[name='reference']").change(function(){

            let val = $(this).val();

            if(val == 'purchase-order'){
                $('#con-po').attr('hidden', false);
                $('#con-gi').attr('hidden', true);

                $('#gi_reference_id').val('');
                $('#gi_reference').val('');

            } else if(val == 'goods-issue'){
                $('#con-gi').attr('hidden', false);
                $('#con-po').attr('hidden', true);

                $('#po_reference_id').val('');
                $('#po_reference').val('');

                $("[name='g_partner_id']").val('');
                $("[name='partner']").val('');
            }

            $('#line-item > tbody').html('');
        })

        var index = {{ $model->goodsReceiptLine->count() - 1 }};
        // var no = index + 1;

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

        //Modal Material
        const openMaterial = () =>{
            $('#line-item > tbody').on('click', '[data-id="material"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-material').modal('show');
        }

        let arrMaterialId = [];
        const pickMaterial = (data) => {

            let cekId = arrMaterialId.includes(data.id);

            if(!cekId){
                var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                $tr.find("[data-id='mm_material_item_id']").val(data.id);
                $tr.find("[data-id='material']").val(data.code + ' - ' + data.name);
                $tr.find("[data-id='material_type']").val(data.material_type.name);
                $tr.find("[data-id='material_description']").val(data.description);

                $('#modal-material').modal('hide');
                arrMaterialId.push(data.id);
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
            $tr.find("[data-id='uom']").val(data.name);

            $('#modal-uom').modal('hide');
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

        //Modal Storage
        const openStorage = () =>{
            $('#line-item > tbody').on('click', '[data-id="storage"]', function() {
                clickedLine = $(this).closest('tr').data('index');

                let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                let warehouse = $tr.find("[data-id='mm_warehouse_id']").val();

                if(warehouse != ''){
                    storageGridData.filter = {
                        mm_warehouse_id: warehouse
                    }

                    storageGrid.ajax.reload();
                    $('#modal-storage').modal('show');
                } else {
                    Swal.fire('', 'Warehouse Belum Dipilih!','error');
                }
            });
        }

        const pickStorage = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='mm_storage_id']").val(data.id);
            $tr.find("[data-id='storage']").val(data.name);

            $('#modal-storage').modal('hide');
        }

        // On Change
        $('#line-item > tbody').on('change', '[data-id="qty_accept"]', function() {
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
            let qty_accept = $tr.find("[data-id='qty_accept']").val();
            let net_price = $tr.find("[data-id='net_price']").val();
            let amount = qty_accept * net_price;
            $tr.find("[data-id='amount']").val(amount);
        }

        // Add PO Reference
        const openPO = () =>{
           $('#modal-po').modal('show');
        }

        const pickPO = (data) => {
            let material_request_id = data.id;

            $('#po_reference_id').val(data.id);
            $("[name='po_reference']").val(data.document_no);

            $("[name='g_partner_id']").val(data.partner.id);
            $("[name='partner']").val(data.partner.code + ' - ' + data.partner.name);

            $('#line-item > tbody').html('');

            data.purchase_order_line.forEach((data, i) => {
                if(data.qty > 0){
                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='type']").val('purchase-order');
                    $tr.find("[data-id='reference']").val('purchase-order');
                    $tr.find("[data-id='reference_id']").val(data.mm_purchase_order_id);
                    $tr.find("[data-id='reference_line_id']").val(data.id);
                    $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                    $tr.find("[data-id='material']").val(data.material_item.code + ' - ' + data.material_item.name);
                    $tr.find("[data-id='material_type']").val(data.material_item.material_type.name);
                    $tr.find("[data-id='material_description']").val(data.material_item.description);
                    $tr.find("[data-id='qty_accept']").val(parseInt(data.qty) == parseInt(data.qty_left) ? data.qty : data.qty_left);
                    $tr.find("[data-id='net_price']").val(data.net_price);
                    $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                    $tr.find("[data-id='uom']").val(data.uom.symbol);
                    $tr.find("[data-id='mm_warehouse_id']").val(data.warehouse.id);
                    $tr.find("[data-id='warehouse']").val(data.warehouse.name);
                    $tr.find("[data-id='amount']").val(data.amount);
                    setNumeric();
                }
            });

            $('#modal-po').modal('hide');
        }

        $('#PO-delete').click(function(){
            $('#po_reference_id').val('');
            $("[name='po_reference']").val('');

            $("[name='g_partner_id']").val('');
            $("[name='partner']").val('');

            $('#line-item > tbody').html('');
        })

        // Add GI Reference
        const openGI = () =>{
           $('#modal-gi').modal('show');
        }

        const pickGI = (data) => {
            let material_request_id = data.id;

            $('#gi_reference_id').val(data.id);
            $("[name='gi_reference']").val(data.document_no);

            $('#line-item > tbody').html('');

            data.goods_issue_line.forEach((data, i) => {
                console.log(data)
                if(data.qty > 0){
                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='type']").val(data.type);
                    $tr.find("[data-id='reference']").val('goods-issue');
                    $tr.find("[data-id='reference_id']").val(data.mm_goods_issue_id);
                    $tr.find("[data-id='reference_line_id']").val(data.id);
                    $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                    $tr.find("[data-id='material']").val(data.material_item.name);
                    $tr.find("[data-id='material_type']").val(data.material_item.material_type.name);
                    // $tr.find("[data-id='material']").prop('disabled', true);
                    $tr.find("[data-id='material_description']").val(data.material_item.description);
                    $tr.find("[data-id='qty_accept']").val(parseInt(data.qty) == parseInt(data.qty_left) ? (data.qty_return > 0 ? parseInt(data.qty) - parseInt(data.qty_return) : parseInt(data.qty)) : (parseInt(data.qty_return) > 0 ? parseInt(data.qty_left) - parseInt(data.qty_return) : parseInt(data.qty_left)));
                    $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                    $tr.find("[data-id='uom']").val(data.uom.name);
                    $tr.find("[data-id='mm_warehouse_id']").val(data.inventory_movement_line.storage_to.warehouse.id);
                    $tr.find("[data-id='warehouse']").val(data.inventory_movement_line.storage_to.warehouse.name);
                    $tr.find("[data-id='mm_storage_id']").val(data.inventory_movement_line.storage_to.id);
                    $tr.find("[data-id='storage']").val(data.inventory_movement_line.storage_to.name);
                    setNumeric();
                }
            });

            $('#modal-gi').modal('hide');
        }

        $('#GI-delete').click(function(){
            $('#gi_reference_id').val('');
            $("[name='gi_reference']").val('');

            $("[name='g_partner_id']").val('');
            $("[name='partner']").val('');

            $('#line-item > tbody').html('');
        })

        // Add MR Reference
        const openMR = () =>{
           $('#modal-mr').modal('show');
        }

        const pickMR = (data) => {
            let material_request_id = data.id;

            $('#mr_reference_id').val(data.id);
            $("[name='mr_reference']").val(data.document_no);

            $('#line-item > tbody').html('');

            data.material_return_line.forEach((data, i) => {
                console.log(data)
                if(data.qty > 0){
                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='type']").val(data.type);
                    $tr.find("[data-id='reference']").val('goods-issue');
                    $tr.find("[data-id='reference_id']").val(data.reference_id);
                    $tr.find("[data-id='reference_line_id']").val(data.reference_line_id);
                    $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                    $tr.find("[data-id='material']").val(data.material_item.name);
                    // $tr.find("[data-id='material']").prop('disabled', true);
                    $tr.find("[data-id='material_description']").val(data.material_item.description);
                    $tr.find("[data-id='qty_left']").val(data.qty);
                    $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                    $tr.find("[data-id='uom']").val(data.uom.name);
                    setNumeric();
                }
            });

            $('#modal-mr').modal('hide');
        }

        $('#MR-delete').click(function(){
            $('#mr_reference_id').val('');
            $("[name='mr_reference']").val('');

            // $("[name='g_partner_id']").val('');
            // $("[name='partner']").val('');

            $('#line-item > tbody').html('');
        })

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();

    </script>
@endpush
