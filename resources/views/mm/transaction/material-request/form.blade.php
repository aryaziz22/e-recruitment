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
                            'options' => ['Retail' =>'Retail', 'Order' => 'Order']
                            ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'delivery_point',
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'location_address',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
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
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Customer',
                            'attr' => 'partner',
                            'hiddenAttr' => 'g_partner_id',
                            'btnId' => 'partner_group-to-search',
                            'btnOnclick' => 'openPartner()',
                            'value' => $model->g_partner_id ? $model->partner->name : '',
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
                        <template class="tmpl-line">@include('mm.transaction.material-request.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\MaterialRequestLine(),
                            ])
                        </template>

                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent
                        @component('b.form.button', ['text' => 'Add Sales Order', 'class' => 'btn-default add-item', 'onclick' => 'openSalesOrder()'])
                        @endcomponent

                        <div class="mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr style="word-wrap: break-word;">
                                        <th class="min-w-100px">Line No</th>
                                        <th class="min-w-200px">Sales Order No</th>
                                        <th class="min-w-250px">Warehouse</th>
                                        <th class="min-w-200px">Storage</th>
                                        <th class="min-w-200px">Material</th>
                                        <th class="min-w-200px">Material Type</th>
                                        <th class="min-w-200px">Material Desc.</th>
                                        <th class="min-w-100px">Qty</th>
                                        <th class="min-w-150px">UoM</th>
                                        <th class="min-w-100px">Req. Date</th>
                                        <th class="min-w-150px">Desc.</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->materialRequestLine as $i => $materialRequestLine)
                                        @include('mm.transaction.material-request.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $materialRequestLine,
                                        ])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div id="delete"></div>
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

    {{-- Modal Partner --}}
    @component('b.modal',['id' => 'modal-partner', 'title' => 'Customer'])
        @component('b.grid',[
            'model' => new \App\Models\General\Partner(),
            'id' => 'partner-grid',
            'url' => url('dp/general/setting/partner/is-customer'),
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

    {{-- Modal Sales Order --}}
    @component('b.modal',['id' => 'modal-sales_order', 'title' => 'Sales Order'])
        @component('b.grid',[
            'model' => new \App\Models\FA\SalesOrder(),
            'id' => 'sales_order-grid',
            'url' => url('dp/fa/transaction/sales-order/add-so'),
            'columns' => [
                'document_no',
                'document_date',
                'partner.name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickSalesOrder(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        var index = {{ $model->MaterialRequestLine->count() - 1 }};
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
                $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                $tr.find("[data-id='uom']").val(data.uom.symbol);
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
            $tr.find("[data-id='uom']").val(data.symbol);

            $('#modal-uom').modal('hide');
        }

        // Sales Order
        const openSalesOrder = () =>{
           $('#modal-sales_order').modal('show');
        }

        const pickSalesOrder = (data) => {
            let sales_order_id = data.id;
            let sales_order_no = data.document_no;
            console.log(data);

            data.sales_order_line.forEach((data, i) => {
                var tpl = $('template.tmpl-line');
                index++;
                var template = tpl.html().replace(/__INDEX__/g, index);
                $('#line-item > tbody').append(template);
                renumberLine();

                let $tr = $('#line-item > tbody tr').last();
                $tr.find("[data-id='reference_id']").val(sales_order_id);
                $tr.find("[data-id='reference_line_id']").val(data.id);
                $tr.find("[data-id='reference']").val('sales-order');
                $tr.find("[data-id='sales_order_no']").val(sales_order_no);
                $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                $tr.find("[data-id='material']").val(data.material_item.code + ' - ' + data.material_item.name);
                $tr.find("[data-id='material_type']").val(data.material_item.material_type.name);
                $tr.find("[data-id='material_description']").val(data.material_item.description);
                $tr.find("[data-id='qty']").val(data.qty);
                $tr.find("[data-id='mm_uom_id']").val(data.material_item.uom.id);
                $tr.find("[data-id='uom']").val(data.material_item.uom.symbol);
                setNumeric();
            });

            $('#modal-sales_order').modal('hide');
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();

    </script>
@endpush
