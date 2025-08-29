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
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Warehouse',
                            'attr' => 'warehouse',
                            'hiddenAttr' => 'mm_warehouse_id',
                            'btnId' => 'warehouse_group-to-search',
                            'btnOnclick' => 'openWarehouse()',
                            'btnCloseId' => 'warehouse-delete',
                            'value' => $model->mm_warehouse_id ? $model->warehouse->name : '',
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'label' => 'Location Address',
                            'attr' => 'location_address',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            'disabled' => true,
                            'value' => $model->mm_warehouse_id ? $model->warehouse->address : '',
                        ])
                        @endcomponent
                        {{-- @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'grand_total',
                            'class' => 'numeric',
                            'readonly' => true,
                            ])
                        @endcomponent --}}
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
                        <template class="tmpl-line">@include('mm.transaction.purchase-requisition.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\PurchaseRequisitionLine(),
                            ])
                        </template>

                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent
                        @component('b.form.button', ['text' => 'Add MR', 'class' => 'btn-default add-item', 'onclick' => 'openMaterialRequest()'])
                        @endcomponent

                        <div class="mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr class="">
                                        <th class="min-w-100px">Line No</th>
                                        <th class="min-w-200px">MR Doc.</th>
                                        <th class="min-w-150px">Item Type</th>
                                        <th class="min-w-200px">Material/Serv.</th>
                                        <th class="min-w-200px">Material Type</th>
                                        <th class="min-w-200px">Product Desc.</th>
                                        <th class="min-w-100px">Qty Left</th>
                                        <th class="min-w-100px">Qty</th>
                                        <th class="min-w-100px">Qty Approve</th>
                                        <th class="min-w-150px">UoM</th>
                                        {{-- <th class="min-w-100px">Net Price</th>
                                        <th class="min-w-100px">Amount</th> --}}
                                        <th class="min-w-150px">Desc.</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->purchaseRequisitionLine as $i => $purchaseRequisitionLine)
                                        @include('mm.transaction.purchase-requisition.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $purchaseRequisitionLine,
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

    {{-- Modal Item Type --}}
    @component('b.modal',['id' => 'modal-item_type', 'title' => 'Customer'])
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

@endpush
@push('js')
    <script>

        let clickedLine = null;

        // Warehouse
        const openWarehouse = () =>{
            $('#modal-warehouse').modal('show');
        }

        const pickWarehouse = (data) => {
            $("[name='mm_warehouse_id']").val(data.id);
            $("[name='warehouse']").val(data.code+' - '+data.name);
            $("[name='location_address']").val(data.address);

            $('#modal-warehouse').modal('hide');
        }

        $('#warehouse-delete').click(function(){
            $("[name='location_address']").val('');
        })

        var index = {{ $model->PurchaseRequisitionLine->count() - 1 }};
        // var no = index + 1;

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item > tbody').append(template);
            renumberLine();
            setNumeric();
            // select();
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

            $('#modal-item_type').modal('hide');
        }

        //Modal Material
        const openMaterial = () =>{
            $('#line-item > tbody').on('click', '[data-id="material"]', function() {
                clickedLine = $(this).closest('tr').data('index');
                var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                let productType = $tr.find("[data-id='product_type']").val();

                if(productType == 'material'){
                    $('#modal-material').modal('show');
                } else if(productType == 'service'){
                    $('#modal-service').modal('show');
                } else {
                    Swal.fire('', 'Item Type Belom Dipilih!','error');
                    return false;
                }

            });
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
                $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                $tr.find("[data-id='uom']").val(data.uom.symbol);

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
            // let qty_approve = $tr.find("[data-id='qty']").val();
            // let net_price = $tr.find("[data-id='net_price']").val();
            // let amount = qty_approve * net_price;
            // $tr.find("[data-id='amount']").val(amount);
            let qty_mr = $tr.find("[data-id='qty_mr']").val();
            let qty = $tr.find("[data-id='qty']").val();

            if(qty_mr != ''){
                if(qty < qty_mr){
                    Swal.fire('', 'Qty tidak dapat lebih kecil dari Qty Sebelumnya!','error');
                    $tr.find("[data-id='qty']").val(qty_mr);
                }
            } else {
                if(qty < 1 || qty == ''){
                    Swal.fire('', 'Qty tidak dapat bernilai 0!','error');
                    $tr.find("[data-id='qty']").val('');
                }
            }
        }

        const countGrandTotal = function(){
            let total = 0;
            $('[data-id="amount"]').each(function(e) {
                let val = $(this).val();
                total += parseInt(val);
            });

            if(!isNaN(total)){
                $('#grand_total').val(total);
            }
        }

        // Add Material Request
        const openMaterialRequest = () =>{
            material_requestGridData.module = 'purchase-requisition';
            material_requestGrid.ajax.reload();
           $('#modal-material_request').modal('show');
        }

        const pickMaterialRequest = (data) => {
            let material_request_id = data.id;
            let material_request_no = data.document_no;

            data.material_request_line.forEach((val, i) => {
                if(val.qty > 0){
                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='reference']").val('material-request');
                    $tr.find("[data-id='reference_id']").val(material_request_id);
                    $tr.find("[data-id='reference_line_id']").val(val.id);
                    $tr.find("[data-id='material_request_no']").val(material_request_no);
                    $tr.find("[data-id='mm_material_item_id']").val(val.material_item.id);
                    $tr.find("[data-id='mm_item_type_id']").val(data.item_type.id);
                    $tr.find("[data-id='item_type']").val(data.item_type.name);
                    $tr.find("[data-id='material']").val(val.material_item.code + ' - ' + val.material_item.name);
                    $tr.find("[data-id='material']").prop('disabled', true);
                    $tr.find("[data-id='material_type']").val(val.material_item.material_type.name);
                    $tr.find("[data-id='material_description']").val(val.material_item.description);
                    $tr.find("[data-id='qty']").val(val.qty);
                    $tr.find("[data-id='qty_mr']").val(val.qty);
                    $tr.find("[data-id='mm_uom_id']").val(val.uom.id);
                    $tr.find("[data-id='uom']").val(val.uom.symbol);
                }
            });

            $('#modal-material_request').modal('hide');
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();
    </script>
@endpush
