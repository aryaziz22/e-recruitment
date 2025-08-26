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
                            'attr' => 'type',
                            'label' => 'Type',
                            'options' => ['transfer-stok' =>'Transfer Stok', 'inventory-movement' => 'Inventory Movement']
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
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="div-from">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Warehouse From',
                            'attr' => 'warehouse_from_name',
                            'hiddenAttr' => 'warehouse_from',
                            'btnId' => 'warehouse_from_group-to-search',
                            'btnOnclick' => 'openWarehouseFrom()',
                            'btnCloseId' => 'warehouse_from-delete',
                            'value' => $model->warehouse_from ? $model->warehouseFrom->name : '',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="div-to">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Warehouse To',
                            'attr' => 'warehouse_to_name',
                            'hiddenAttr' => 'warehouse_to',
                            'btnId' => 'warehouse_to_group-to-search',
                            'btnOnclick' => 'openWarehouseTo()',
                            'btnCloseId' => 'warehouse_to-delete',
                            'value' => $model->warehouse_to ? $model->warehouseTo->name : '',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('mm.transaction.inventory-movement.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\InventoryMovementLine(),
                            ])
                        </template>

                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent
                        
                        <div class="mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr class="">
                                        <th class="min-w-100px">Line No</th>
                                        <th class="min-w-250px">Material</th>
                                        <th class="min-w-200px">Material Type</th>
                                        <th class="min-w-200px">Material Desc.</th>
                                        <th class="min-w-100px">Move Qty</th>
                                        <th class="min-w-150px">UoM</th>
                                        <th class="min-w-100px">Current Qty</th>
                                        <th class="min-w-200px">Storage From</th>
                                        <th class="min-w-200px">Storage To</th>
                                        <th class="min-w-150px">Description</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->inventoryMovementLine as $i => $inventoryMovementLine)
                                        @include('mm.transaction.inventory-movement.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $inventoryMovementLine,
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

    {{-- Modal Warehouse From --}}
    @component('b.modal',['id' => 'modal-warehouse_from', 'title' => 'Warehouse'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Warehouse(),
            'id' => 'warehouse_from-grid',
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
                                'onclick' => "pickWarehouseFrom(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Warehouse To --}}
    @component('b.modal',['id' => 'modal-warehouse_to', 'title' => 'Warehouse'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Warehouse(),
            'id' => 'warehouse_to-grid',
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
                                'onclick' => "pickWarehouseTo(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

    {{-- Modal Storage From --}}
    @component('b.modal',['id' => 'modal-storageFrom', 'title' => 'Storage'])
        @component('b.grid',[
            'model' => new \App\Models\MM\StorageProduct(),
            'id' => 'storagefrom-grid',
            'url' => url('dp/mm/masterdata/storage-product/all'),
            'columns' => [
                'storage.code',
                'storage.name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickStorageFrom(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Storage To --}}
    @component('b.modal',['id' => 'modal-storageTo', 'title' => 'Storage'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Storage(),
            'id' => 'storageTo-grid',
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
                                'onclick' => "pickStorageTo(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
    @component('b.modal',['id' => 'modal-material', 'title' => 'Storage Product'])
        @component('b.grid',[
            'model' => new \App\Models\MM\StorageProduct(),
            'id' => 'material-grid',
            'url' => url('dp/mm/masterdata/storage-product/all'),
            'columns' => [
                'material_item.name',
                'material_type.name',
                'warehouse.name',
                'storage.name',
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

@endpush
@push('js')
    <script>

        let clickedLine = null;

        let reference = "{{ $model->type ?? '' }}";

        // if(type != null){
        //     if(type == 'transfer-stok'){

        //         let id = "{{ $model->materialRequest ? $model->materialRequest->id : '' }}";
        //         let docno = "{{ $model->materialRequest ? $model->materialRequest->document_no : '' }}";

        //         $('#con-req').attr('hidden', false);
        //         $('#con-mov').attr('hidden', true);

        //         $('#request_type_id').val(id)
        //         $('#request_type').val(docno)

        //     } else {

        //         let id = "{{ $model->inventoryMovement ? $model->inventoryMovement->id : '' }}";
        //         let docno = "{{ $model->inventoryMovement ? $model->inventoryMovement->document_no : '' }}";

        //         $('#con-mov').attr('hidden', false);
        //         $('#con-req').attr('hidden', true);

        //         $('#movement_type_id').val(id)
        //         $('#movement_type').val(docno)
        //     }
        // }

        $("[name='type']").change(function(){

            let val = $(this).val();

            if(val == 'transfer-stok'){
                $('#div-to').attr('hidden', true);
                
                $('#warehouse_to').val('')
                $('#warehouse_to_name').val('')
            } else {
                $('#div-to').attr('hidden', false);
            }

        })

        // Warehouse From
        const openWarehouseFrom = () =>{
            $('#modal-warehouse_from').modal('show');
        }

        const pickWarehouseFrom = (data) => {
            $("[name='warehouse_from']").val(data.id);
            $("[name='warehouse_from_name']").val(data.code+' - '+data.name);
            
            $('#modal-warehouse_from').modal('hide');
        }

        // Warehouse To
        const openWarehouseTo = () =>{
            $('#modal-warehouse_to').modal('show');
        }

        const pickWarehouseTo = (data) => {
            $("[name='warehouse_to']").val(data.id);
            $("[name='warehouse_to_name']").val(data.code+' - '+data.name);
            
            $('#modal-warehouse_to').modal('hide');
        }

        var index = {{ $model->inventoryMovementLine->count() - 1 }};
        // var no = index + 1;

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item > tbody').append(template);
            renumberLine();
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

        //Modal Material
        const openMaterial = () =>{
            $('#line-item > tbody').on('click', '[data-id="material"]', function() {
                clickedLine = $(this).closest('tr').data('index');

                let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                let warehouseFrom = $("[name='warehouse_from']").val();
                
                if(warehouseFrom != ''){
                    materialGridData.filter = {
                        mm_warehouse_id: warehouseFrom
                    }

                    materialGrid.ajax.reload();
                    $('#modal-material').modal('show');
                } else {
                    Swal.fire('', 'Warehouse From Belum Dipilih!','error');
                }
            });
        }

        let arrMaterialId = [];
        const pickMaterial = (data) => {

            let cekId = arrMaterialId.includes(data.id);

            if(!cekId){
                var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                $tr.find("[data-id='material']").val(data.material_item.code + ' - ' + data.material_item.name);
                $tr.find("[data-id='material_type']").val(data.material_type.name);
                $tr.find("[data-id='material_description']").val(data.material_item.description);
                $tr.find("[data-id='mm_uom_id']").val(data.material_item.uom.id);
                $tr.find("[data-id='uom']").val(data.material_item.uom.symbol);
                $tr.find("[data-id='current_qty']").val(data.qty ?? 0);
                setNumeric();
                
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

        //Modal Storage From
        const openStorageFrom = () =>{
            $('#line-item > tbody').on('click', '[data-id="storage_from_name"]', function() {
                clickedLine = $(this).closest('tr').data('index');
                
                let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                let material_id = $tr.find("[data-id='mm_material_item_id']").val();
                
                if(material_id != ''){
                    storagefromGridData.filter = {
                        mm_material_item_id: material_id
                    }

                    storagefromGrid.ajax.reload();
                    $('#modal-storageFrom').modal('show');
                } else {
                    Swal.fire('', 'Material Belum Dipilih!','error');
                }
            });
        }

        const pickStorageFrom = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='storage_from']").val(data.storage.id);
            $tr.find("[data-id='storage_from_name']").val(data.storage.name);
            
            $('#modal-storageFrom').modal('hide');
        }

        //Modal Storage To
        const openStorageTo = () =>{
            $('#line-item > tbody').on('click', '[data-id="storage_to_name"]', function() {
                clickedLine = $(this).closest('tr').data('index');
                
                let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                let warehouseFrom = $("[name='warehouse_from']").val();
                let warehouseTo = $("[name='warehouse_to']").val();
                let typeStok = $('#type_0').is(':checked');

                if(typeStok){
                    if(warehouseFrom != ''){
                        storageToGridData.filter = {
                            mm_warehouse_id: warehouseFrom
                        }
    
                        storageToGrid.ajax.reload();
                        $('#modal-storageTo').modal('show');
                    } else {
                        Swal.fire('', 'Warehouse From Belum Dipilih!','error');
                    }
                } else {
                    if(warehouseTo != ''){
                        storageToGridData.filter = {
                            mm_warehouse_id: warehouseTo
                        }
    
                        storageToGrid.ajax.reload();
                        $('#modal-storageTo').modal('show');
                    } else {
                        Swal.fire('', 'Warehouse To Belum Dipilih!','error');
                    }
                }
            });
        }

        const pickStorageTo = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='storage_to']").val(data.id);
            $tr.find("[data-id='storage_to_name']").val(data.name);
            
            $('#modal-storageTo').modal('hide');
        }
        
        // On Change
        $('#line-item > tbody').on('change', '[data-id="move_qty"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            cekCurQty(clickedLine);
        });
        
        const cekCurQty = (clickedLine) => {
            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let move_qty = $tr.find("[data-id='move_qty']").val();
            let current_qty = $tr.find("[data-id='current_qty']").val();
            
            if(current_qty != 0){
                if(parseInt(move_qty) > parseInt(current_qty)){
                    Swal.fire('', 'Move Qty tidak bisa lebih besar dari Current Qty!','error');
                    $tr.find("[data-id='move_qty']").val('');
                    $tr.find("[data-id='qty_left']").val('');
                }
            }
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();

    </script>
@endpush
