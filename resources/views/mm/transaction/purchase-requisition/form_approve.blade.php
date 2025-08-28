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
            <h3 class="card-title">{{$pageTitle}} - {{!$model->exists ? 'Create New' : 'Approve'}}</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', [
                    'errors' => $errors
                ])
                @endcomponent
            @endif
            <form action="{{url($pageUrl.'/edit/'.$model->id)}}" method="POST" id="user-form" enctype="multipart/form-data" data-parsley-validate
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
                            'btnId' => 'warehouse-to-search',
                            'btnOnclickDisabled' => true,
                            'btnCloseDisabled' => true,
                            'value' => $model->mm_warehouse_id ? $model->warehouse->name : '',
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'label' => 'Location Address',
                            'attr' => 'location_address',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            'value' => $model->mm_warehouse_id ? $model->warehouse->address : '',
                            'readonly' => true,
                        ])
                        @endcomponent
                        {{-- @component('b.form.input', [
                            'model' => $model,
                            'class' => 'numeric',
                            'attr' => 'grand_total',
                            'readonly' => true,
                            ])
                        @endcomponent --}}
                    </div>
                    <div class="col-md-6" id="right-side">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'document_date',
                            'type' => 'date',
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            'readonly' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('mm.transaction.purchase-requisition.form_line_approve', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\MM\PurchaseRequisitionLine(),
                            ])
                        </template>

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
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->purchaseRequisitionLine as $i => $purchaseRequisitionLine)
                                        @include('mm.transaction.purchase-requisition.form_line_approve', [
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

            $('#modal-item_type').modal('hide');
        }

        //Modal Material
        const openMaterial = () =>{
            $('#line-item > tbody').on('click', '[data-id="material"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-material').modal('show');
        }

        const pickMaterial = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='mm_material_item_id']").val(data.id);
            $tr.find("[data-id='material']").val(data.name);
            $tr.find("[data-id='material_description']").val(data.description);

            $('#modal-material').modal('hide');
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
        $('#line-item > tbody').on('change', '[data-id="qty_approve"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            countLine(clickedLine);
            // countGrandTotal();
        });

        $('#line-item > tbody').on('change', '[data-id="net_price"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            countLine(clickedLine);
            // countGrandTotal();
        });

        const countLine = (clickedLine) => {
            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            // let qty_approve = $tr.find("[data-id='qty']").val();
            // let net_price = $tr.find("[data-id='net_price']").val();
            // let amount = qty_approve * net_price;
            // $tr.find("[data-id='amount']").val(amount);
            let qty_mr = $tr.find("[data-id='qty_mr']").val();
            let qty_approve = $tr.find("[data-id='qty_approve']").val();
            console.log('cek')
            if(qty_mr != ''){
                if(qty_approve < qty_mr){
                    Swal.fire('', 'Qty Approve tidak dapat lebih kecil dari Qty Sebelumnya!','error');
                    $tr.find("[data-id='qty_approve']").val(qty_mr);
                }
            } else {
                if(qty_approve < 1 || qty_approve == ''){
                    Swal.fire('', 'Qty Approve tidak dapat bernilai 0!','error');
                    $tr.find("[data-id='qty_approve']").val('');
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
           $('#modal-material_request').modal('show');
        }

        const pickMaterialRequest = (data) => {
            let material_request_id = data.id;
            let material_request_no = data.document_no;

            data.material_request_line.forEach((data, i) => {
                if(data.qty > 0){
                    var tpl = $('template.tmpl-line');
                    index++;
                    var template = tpl.html().replace(/__INDEX__/g, index);
                    $('#line-item > tbody').append(template);
                    renumberLine();

                    let $tr = $('#line-item > tbody tr').last();
                    $tr.find("[data-id='mm_material_request_id']").val(material_request_id);
                    $tr.find("[data-id='mm_material_request_line_id']").val(data.id);
                    $tr.find("[data-id='material_request_no']").val(material_request_no);
                    $tr.find("[data-id='mm_material_item_id']").val(data.material_item.id);
                    $tr.find("[data-id='material']").val(data.material_item.code + ' - ' + data.material_item.name);
                    $tr.find("[data-id='material']").prop('disabled', true);
                    $tr.find("[data-id='material_description']").val(data.material_item.description);
                    $tr.find("[data-id='qty']").val(data.qty);
                    $tr.find("[data-id='qty_mr']").val(data.qty);
                    $tr.find("[data-id='mm_uom_id']").val(data.uom.id);
                    $tr.find("[data-id='uom']").val(data.uom.symbol);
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
