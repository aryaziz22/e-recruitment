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
                            'options' => ['material-request' =>'Material Request', 'inventory-movement' => 'Inventory Movement']
                        ])
                        @endcomponent
                        <div id="con-req">
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'Material Request',
                                'attr' => 'request_reference',
                                'hiddenAttr' => 'request_reference_id',
                                'btnId' => 'request_reference_group-to-search',
                                'btnOnclick' => 'openMaterialRequest()',
                                'btnCloseId' => 'request-delete',
                                'value' => $model->materialRequest ? $model->materialRequest->document_no : '',
                                'hiddenValue' => $model->reference_id ?? '',
                            ])
                            @endcomponent
                        </div>
                        <div id="con-mov" hidden>
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'Inventory Movement',
                                'attr' => 'movement_reference',
                                'hiddenAttr' => 'movement_reference_id',
                                'btnId' => 'movement_reference_group-to-search',
                                'btnOnclick' => 'openMovement()',
                                'btnCloseId' => 'movement-delete',
                                'value' => $model->inventoryMovement ? $model->inventoryMovement->document_no : '',
                                'hiddenValue' => $model->reference_id ?? '',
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
                        <template class="tmpl-line">@include('mm.transaction.goods-issue.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\GoodsIssueLine(),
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
                                        <th class="min-w-100px">Qty</th>
                                        <th class="min-w-150px">UoM</th>
                                        <th class="min-w-200px">Warehouse</th>
                                        <th class="min-w-200px">Storage</th>
                                        <th class="min-w-200px">Cost Center</th>
                                        <th class="min-w-150px">Note</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->goodsIssueLine as $i => $goodsIssueLine)

                                        @include('mm.transaction.goods-issue.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $goodsIssueLine,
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

    {{-- Modal Material Request--}}
    @component('b.modal',['id' => 'modal-material_request', 'title' => 'Material Request'])
        @component('b.grid',[
            'model' => new \App\Models\MM\MaterialRequest(),
            'id' => 'material_request-grid',
            'url' => url('dp/mm/transaction/material-request/add-mr'),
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
                                'onclick' => "pickMaterialRequest(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Inventory Movement--}}
    @component('b.modal',['id' => 'modal-movement', 'title' => 'Inventory Movement'])
        @component('b.grid',[
            'model' => new \App\Models\MM\InventoryMovement(),
            'id' => 'movement-grid',
            'url' => url('dp/mm/transaction/inventory-movement/add-im'),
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
                                'onclick' => "pickMovement(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
            'url' => url('dp/fa/masterdata/cost-center/is-branch'),
            'columns' => [
                'cost_center.code',
                'cost_center.name',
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

@endpush
@push('js')
    <script>

        let clickedLine = null;
        let reference = "{{ $model->reference ?? '' }}";
        let reference_id = "{{ $model->reference_id ?? '' }}";
        let materialReq = "{{ $model->materialRequest ?? '' }}";
        let inventoryMov = "{{ $model->inventoryMovement ?? '' }}";
        console.log(reference, reference_id, materialReq, inventoryMov);


        if(reference != null){
            if(reference == 'material-request'){

                let id = "{{ $model->materialRequest ? $model->materialRequest->id : '' }}";
                let docno = "{{ $model->materialRequest ? $model->materialRequest->document_no : '' }}";

                console.log(id, docno);

                $('#con-req').attr('hidden', false);
                $('#con-mov').attr('hidden', true);

                $('#request_reference_id').val(id)
                $('#request_reference').val(docno)

            } else {

                let id = "{{ $model->inventoryMovement ? $model->inventoryMovement->id : '' }}";
                let docno = "{{ $model->inventoryMovement ? $model->inventoryMovement->document_no : '' }}";

                $('#con-mov').attr('hidden', false);
                $('#con-req').attr('hidden', true);

                $('#movement_reference_id').val(id)
                $('#movement_reference').val(docno)
            }
        }

        $("[name='reference']").change(function(){

            let val = $(this).val();

            if(val == 'material-request'){
                $('#con-req').attr('hidden', false);
                $('#con-mov').attr('hidden', true);

                $('#movement_reference_id').val('')
                $('#movement_reference').val('')
            } else {
                $('#con-mov').attr('hidden', false);
                $('#con-req').attr('hidden', true);

                $('#request_reference_id').val('')
                $('#request_reference').val('')
            }

            $('#line-item > tbody').html('');
        })

        var index = {{ $model->goodsIssueLine->count() - 1 }};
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
                $tr.find("[data-id='material']").val(data.name);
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

        //Modal Cost Centers
        const openCostCenter = () =>{
            $('#line-item > tbody').on('click', '[data-id="cost_center"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-costCenter').modal('show');
        }

        const pickCostCenter = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='fa_cost_center_id']").val(data.cost_center.id);
            $tr.find("[data-id='cost_center']").val(data.cost_center.code + ' - ' + data.cost_center.name);

            $('#modal-costCenter').modal('hide');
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

        // Add MR Reference
        const openMaterialRequest = () =>{
            material_requestGridData.module = 'goods-issue';
            material_requestGrid.ajax.reload();
           $('#modal-material_request').modal('show');
        }

        const pickMaterialRequest = (data) => {
            let material_request_id = data.id;

            $('#request_reference_id').val(data.id);
            $("[name='request_reference']").val(data.document_no);

            $('#line-item > tbody').html('');

            data.material_request_line.forEach((data, i) => {
                if(data.qty > 0){
                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='type']").val('material-request');
                    $tr.find("[data-id='reference']").val('material-request');
                    $tr.find("[data-id='reference_id']").val(data.mm_material_request_id);
                    $tr.find("[data-id='reference_line_id']").val(data.id);
                    $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                    $tr.find("[data-id='material']").val(data.material_item.code + ' - ' + data.material_item.name);
                    // $tr.find("[data-id='material']").prop('disabled', true);
                    $tr.find("[data-id='material_type']").val(data.material_item.material_type.name);
                    $tr.find("[data-id='material_description']").val(data.material_item.description);
                    // $tr.find("[data-id='qty_left']").val(data.qty);
                    $tr.find("[data-id='qty']").val(data.qty);
                    $tr.find("[data-id='net_price']").val(data.net_price);
                    $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                    $tr.find("[data-id='amount']").val(data.amount);
                    $tr.find("[data-id='uom']").val(data.uom.symbol);
                    $tr.find("[data-id='mm_warehouse_id']").val(data.warehouse.id);
                    $tr.find("[data-id='warehouse']").val(data.warehouse.name);
                    $tr.find("[data-id='mm_storage_id']").val(data.storage.id);
                    $tr.find("[data-id='storage']").val(data.storage.name);
                    setNumeric();
                }
            });

            $('#modal-material_request').modal('hide');
        }

        $('#PO-delete').click(function(){
            $('#po_reference_id').val('');
            $("[name='po_reference']").val('');

            $("[name='g_partner_id']").val('');
            $("[name='partner']").val('');

            $('#line-item > tbody').html('');
        })

        // Add Movement Reference
        const openMovement = () =>{
           $('#modal-movement').modal('show');
        }

        const pickMovement = (data) => {
            // let material_request_id = data.id;

            $('#movement_reference_id').val(data.id);
            $("[name='movement_reference']").val(data.document_no);

            $('#line-item > tbody').html('');

            data.inventory_movement_line.forEach((val, i) => {

                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='type']").val(val.type);
                    $tr.find("[data-id='reference']").val('inventory-movement');
                    $tr.find("[data-id='reference_id']").val(val.mm_inventory_movement_id);
                    $tr.find("[data-id='reference_line_id']").val(val.id);
                    $tr.find("[data-id='mm_material_item_id']").val(val.material_item.id);
                    $tr.find("[data-id='material']").val(val.material_item.code + ' - ' + val.material_item.name);
                    $tr.find("[data-id='material_type']").val(val.material_item.material_type.name);
                    // $tr.find("[data-id='material']").prop('disabled', true);
                    $tr.find("[data-id='material_description']").val(val.material_item.description);
                    $tr.find("[data-id='qty_left']").val(val.move_qty);
                    $tr.find("[data-id='qty']").val(val.move_qty);
                    $tr.find("[data-id='mm_uom_id']").val(val.uom.id);
                    $tr.find("[data-id='uom']").val(val.uom.symbol);
                    $tr.find("[data-id='mm_warehouse_id']").val(data.warehouse_from.id);
                    $tr.find("[data-id='warehouse']").val(data.warehouse_from.name);
                    $tr.find("[data-id='mm_storage_id']").val(val.storage_from.id);
                    $tr.find("[data-id='storage']").val(val.storage_from.name);
                    setNumeric();

            });

            $('#modal-movement').modal('hide');
        }

        $('#Movement-delete').click(function(){
            $('#movement_reference_id').val('');
            $("[name='movement_reference']").val('');

            $("[name='g_partner_id']").val('');
            $("[name='partner']").val('');

            $('#line-item > tbody').html('');
        })

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();
    </script>
@endpush
