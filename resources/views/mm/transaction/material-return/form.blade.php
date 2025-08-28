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
                            'label' => 'GI Reference',
                            'attr' => 'gi_reference',
                            'hiddenAttr' => 'mm_goods_issue_id',
                            'btnId' => 'goods_issue-to-search',
                            'btnOnclick' => 'openGoodsIssue()',
                            'btnCloseId' => 'goods_issue-delete',
                            'value' => $model->mm_goods_issue_id ? $model->goodsIssue->document_no : '',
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
                        <template class="tmpl-line">@include('mm.transaction.material-return.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\MaterialReturnLine(),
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
                                        <th class="min-w-100px">Qty GI</th>
                                        <th class="min-w-100px">UoM GI</th>
                                        <th class="min-w-100px">Qty</th>
                                        <th class="min-w-150px">UoM</th>
                                        <th class="min-w-200px">Warehouse</th>
                                        <th class="min-w-200px">Storage</th>
                                        <th class="min-w-150px">Description</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->materialReturnLine as $i => $materialReturnLine)
                                        @include('mm.transaction.material-return.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $materialReturnLine,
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

    {{-- Modal Goods Issue--}}
    @component('b.modal',['id' => 'modal-goods_issue', 'title' => 'Goods Issue'])
        @component('b.grid',[
            'model' => new \App\Models\MM\GoodsIssue(),
            'id' => 'goods_issue-grid',
            'url' => url('dp/mm/transaction/goods-issue/add-gi-ref-mr'),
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
                                'onclick' => "pickGoodsIssue(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        var index = {{ $model->materialReturnLine->count() - 1 }};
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

        $('#line-item > tbody').on('change', '[data-id="qty"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            countLine(clickedLine);
        });

        const countLine = (clickedLine) => {
            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let qty_gi = parseInt($tr.find("[data-id='qty_gi']").val());
            let qty = parseInt($tr.find("[data-id='qty']").val());

            if(qty_gi != ''){
                if(qty > qty_gi){
                    Swal.fire('', 'Qty tidak dapat lebih besar dari Qty GI!','error');
                    $tr.find("[data-id='qty']").val('');
                }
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

        // Add GI Reference
        const openGoodsIssue = () =>{
           $('#modal-goods_issue').modal('show');
        }

        const pickGoodsIssue = (data) => {

            let goods_issue_id = data.id;

            $('#mm_goods_issue_id').val(data.id);
            $("[name='gi_reference']").val(data.document_no);

            $('#line-item > tbody').html('');

            data.goods_issue_line.forEach((data, i) => {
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
                    $tr.find("[data-id='material']").val(data.material_item.code + ' - ' + data.material_item.name);
                    $tr.find("[data-id='material_type']").val(data.material_item.material_type.name);
                    // $tr.find("[data-id='material']").prop('disabled', true);
                    $tr.find("[data-id='material_description']").val(data.material_item.description);
                    $tr.find("[data-id='qty_gi']").val(data.qty_left - data.qty_return);
                    $tr.find("[data-id='qty']").val(data.qty - data.qty_left - data.qty_return);
                    // $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                    $tr.find("[data-id='uom_gi']").val(data.uom.symbol);
                    $tr.find("[data-id='mm_warehouse_id']").val(data.warehouse.id);
                    $tr.find("[data-id='warehouse']").val(data.warehouse.name);
                    $tr.find("[data-id='mm_storage_id']").val(data.storage.id);
                    $tr.find("[data-id='storage']").val(data.storage.name);
                    $tr.find("[data-id='description']").val(data.note);
                    setNumeric();
                }
            });

            $('#modal-goods_issue').modal('hide');
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();

    </script>
@endpush
