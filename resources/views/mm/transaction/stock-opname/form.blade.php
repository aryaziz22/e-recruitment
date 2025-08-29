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
                            'options' => ['input-awal' =>'Input Awal', 'stock-opname' => 'Stock Opname']
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Warehouse',
                            'attr' => 'warehouse',
                            'hiddenAttr' => 'mm_warehouse_id',
                            'btnId' => 'warehouse-to-search',
                            'btnOnclick' => 'openWarehouse()',
                            'btnCloseId' => 'warehouse-delete',
                            'value' => $model->warehouse ? $model->warehouse->name : '',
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
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('mm.transaction.stock-opname.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\StockOpnameLine(),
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
                                        <th class="min-w-250px">Saldo Stock</th>
                                        <th class="min-w-250px">Satuan</th>
                                        <th class="min-w-150px">Qty Stock</th>
                                        <th class="min-w-150px">Qty Real</th>
                                        <th class="min-w-150px">Qty Difference</th>
                                        <th class="min-w-150px">Unit Price</th>
                                        <th class="min-w-200px">Storage</th>
                                        <th class="min-w-250px">Cost Center</th>
                                        <th class="min-w-150px">Description</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->stockOpnameLine as $i => $stockOpnameLine)
                                        @include('mm.transaction.stock-opname.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $stockOpnameLine,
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

    {{-- Modal Material Input Awal --}}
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

    {{-- Modal Material Stock Opname--}}
    @component('b.modal',['id' => 'modal-materialStock', 'title' => 'Storage Product'])
        @component('b.grid',[
            'model' => new \App\Models\MM\StorageProduct(),
            'id' => 'materialStock-grid',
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
                                'onclick' => "pickMaterialStock(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        // Warehouse
        const openWarehouse = () =>{
            $('#modal-warehouse').modal('show');
        }

        const pickWarehouse = (data) => {
            $("[name='mm_warehouse_id']").val(data.id);
            $("[name='warehouse']").val(data.code+' - '+data.name);
            
            $('#modal-warehouse').modal('hide');
        }

        var index = {{ $model->stockOpnameLine->count() - 1 }};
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
                let warehouse = $("[name='mm_warehouse_id']").val();
                let inputAwal = $('#type_0').is(':checked');
                let stockOpname = $('#type_1').is(':checked');
                
                if(inputAwal){
                    $('#modal-material').modal('show');
                } else if(stockOpname){
                    if(warehouse != ''){

                        materialStockGridData.filter = {
                            mm_warehouse_id: warehouse
                        }
    
                        materialStockGrid.ajax.reload();
                        $('#modal-materialStock').modal('show');
                    } else {
                        Swal.fire('', 'Warehouse Belum Dipilih!','error');
                    }
                } else {
                    Swal.fire('', 'Type Belum Dipilih!','error');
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
                $tr.find("[data-id='qty_stock']").val(0);
                setNumeric();

                $('#modal-material').modal('hide');
                arrMaterialId.push(data.id);
            } else {
                Swal.fire('', 'Material Sudah Dipilih!','error');
            }
        }

        let arrMaterialStockId = [];
        const pickMaterialStock = (data) => {

            let cekId = arrMaterialStockId.includes(data.id);

            if(!cekId){
                var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                $tr.find("[data-id='material']").val(data.material_item.code + ' - ' + data.material_item.name);
                $tr.find("[data-id='material_type']").val(data.material_type.name);
                $tr.find("[data-id='qty_stock']").val(data.qty ?? 0);
                $tr.find("[data-id='unit_price']").val(data.price_avg);
                $tr.find("[data-id='product_price']").val(data.price_avg);
                $tr.find("[data-id='mm_storage_id']").val(data.storage.id);
                $tr.find("[data-id='storage']").val(data.storage.name);
                
                $tr.find("[data-id='storage']").attr('disabled', true);
                $tr.find("[data-id='storage']").removeClass('bg-white');

                let qty = data.qty;
                let saldoStock = '';
                let satuan = '';

                // Sorting
                let konversi = [...data.material_item.material_item_converter].sort((a, b) => b.qty - a.qty);

                let satuanTerkecil = konversi[konversi.length - 1]?.uom?.symbol;

                console.log('satuan terkecil : ' + satuanTerkecil);

                konversi.forEach(val => {
                    satuan += `${val.uom.symbol}/${val.qty}, `;

                    let jumlah = Math.floor(qty / val.qty);
                    if (jumlah > 0) {
                        saldoStock += `${jumlah} ${val.uom.symbol}, `;
                        qty = qty % val.qty;
                    }
                });

                if (qty > 0) {
                    saldoStock += `${qty} ${satuanTerkecil}`;
                }

                saldoStock = saldoStock.replace(/, $/, '');
                satuan = satuan.replace(/, $/, '');

                console.log("Satuan:", satuan);
                console.log("Saldo Stok:", saldoStock);

                $tr.find("[data-id='saldo_stock']").val(saldoStock);
                $tr.find("[data-id='satuan']").val(satuan);

                if(data.qty != 0){
                    $tr.find("[data-id='unit_price']").prop('readonly', true);
                }

                setNumeric();
                
                $('#modal-materialStock').modal('hide');
                arrMaterialStockId.push(data.id);
            } else {
                Swal.fire('', 'Material Sudah Dipilih!','error');
            }
        }

        $("[name='type']").change(function(){
            $('#line-item > tbody').html('');
            arrMaterialId.length = 0;
            arrMaterialStockId.length = 0;
        });

        //Modal Storage
        const openStorage = () =>{
            $('#line-item > tbody').on('click', '[data-id="storage"]', function() {
                clickedLine = $(this).closest('tr').data('index');
                
                let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                let warehouse = $("[name='mm_warehouse_id']").val();
                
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
        $('#line-item > tbody').on('change', '[data-id="qty_real"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            countVal(clickedLine);
        });
        
        const countVal = (clickedLine) => {
            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let qty_real = $tr.find("[data-id='qty_real']").val();
            let qty_stock = $tr.find("[data-id='qty_stock']").val();
            let total = qty_stock - qty_real;

            $tr.find("[data-id='qty_difference']").val(total);
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();
    </script>
@endpush
