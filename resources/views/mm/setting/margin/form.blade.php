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
                         @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Material Item',
                            'attr' => 'material',
                            'hiddenAttr' => 'mm_material_item_id',
                            'btnId' => 'material-to-search',
                            'btnOnclick' => 'openMaterial()',
                            'btnCloseId' => 'request-delete',
                            'value' => $model->mm_material_item_id ? $model->materialItem->code . ' - ' . $model->materialItem->name : '',
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Tax',
                            'attr' => 'tax',
                            'hiddenAttr' => 'fa_tax_id',
                            'btnId' => 'tax_group-to-search',
                            'btnOnclick' => 'openTax()',
                            'btnCloseId' => 'tax-delete',
                            'value' => $model->fa_tax_id ? $model->tax->name : '',
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'tax_rate',
                            'type' => 'hidden',
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'price_avg',
                            'type' => 'hidden',
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="right-side">
                    </div>
                    <div class="col-md-12">

                        <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                            <li class="nav-item">
                                <a class="nav-link active" data-bs-toggle="tab" href="#general-tab">General</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" data-bs-toggle="tab" href="#extend-tab">Extend</a>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="general-tab" role="tabpanel">

                                <template class="tmpl-line">@include('mm.setting.margin.form_line', [
                                    'i' => '__INDEX__',
                                    'no' => '__NO__',
                                    'model' => new \App\Models\MM\MarginLine(),
                                    ])
                                </template>

                                @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                                @endcomponent

                                <div class="mt-5 table-responsive">
                                    <table id="line-item" class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr class="">
                                                <th class="min-w-100px">No</th>
                                                <th class="min-w-100px">Qty</th>
                                                <th class="min-w-150px">UoM</th>
                                                <th class="min-w-150px">Base Price</th>
                                                <th class="min-w-100px">Set Harga Jual</th>
                                                <th class="min-w-150px">Tipe Margin</th>
                                                <th class="min-w-100px">Nilai Margin</th>
                                                <th class="min-w-150px">Harga Jual</th>
                                                <th class="min-w-150px">Tax Rate (%)</th>
                                                <th class="min-w-150px">Harga Final</th>
                                                <th class="min-w-50px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($model->marginLine as $i => $marginLine)
                                                @include('mm.setting.margin.form_line', [
                                                    'i' => $i,
                                                    'no' => $i + 1,
                                                    'model' => $marginLine,
                                                ])
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div id="delete"></div>

                            </div>
                            <div class="tab-pane fade" id="extend-tab" role="tabpanel">
                                
                                <template class="tmpl-line-extend">@include('mm.setting.margin.form_line_extend', [
                                    'j' => '__INDEX__',
                                    'no' => '__NO__',
                                    'model' => new \App\Models\MM\MarginLineExtend(),
                                    ])
                                </template>

                                @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLineExtend()'])
                                @endcomponent
                                @component('b.form.button', ['text' => 'Add All Branch', 'class' => 'btn-default add-all-branch', 'onclick' => 'addAllBranch()'])
                                @endcomponent

                                <div class="mt-5 table-responsive">
                                    <table id="line-item-extend" class="table table-bordered table-hover table-sm">
                                        <thead>
                                            <tr class="">
                                                <th class="min-w-50px">No</th>
                                                <th class="min-w-250px">Branch</th>
                                                <th class="min-w-50px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($model->marginLineExtend as $j => $marginLineExtend)
                                                @include('mm.setting.margin.form_line_extend', [
                                                    'j' => $j,
                                                    'no' => $j + 1,
                                                    'model' => $marginLineExtend,
                                                ])
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div id="delete"></div>

                            </div>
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

    {{-- Modal Material Item --}}
    @component('b.modal',['id' => 'modal-material', 'title' => 'Material Item'])
        @component('b.grid',[
            'model' => new \App\Models\MM\StorageProduct(),
            'id' => 'material-grid',
            'url' => url('dp/mm/masterdata/storage-product/groupby-material'),
            'columns' => [
                'material_item.code',
                'material_item.name',
                'material_type.name',
                // 'warehouse.name',
                // 'storage.name',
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
            'model' => new \App\Models\MM\MaterialItemConverter(),
            'id' => 'uom-grid',
            'url' => url('dp/mm/masterdata/material-item/uom-converter'),
            'columns' => [
                'uom.name',
                'uom.symbol',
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

    {{-- Modal Branch --}}
    @component('b.modal',['id' => 'modal-branch', 'title' => 'Branch'])
        @component('b.grid',[
            'model' => new \App\Models\General\Branch(),
            'id' => 'branch-grid',
            'url' => url('dp/general/setting/branch/all'),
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
                                'onclick' => "pickBranch(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
        let clickedLineExt = null;

        var index = {{ $model->marginLine->count() - 1 }};

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item > tbody').append(template);
            renumberLine();
            select();
            setNumeric();
            setTax();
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
            
            let indexExt = 1;
            $('#line-item-extend tbody tr').each(function() {
                $(this).find('[data-id="line_no"]').val(indexExt);
                indexExt++;
            });
        }

        var indexExt = {{ $model->marginLineExtend->count() - 1 }};

        function addLineExtend() {
            var tpl = $('template.tmpl-line-extend');
            indexExt++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, indexExt);
            $('#line-item-extend > tbody').append(template);
            renumberLine();
            select();
            setNumeric();
            setTax();
        }

        function removeLineExtend(indexExt) {
            var $tr = $('[data-index="' + indexExt + '"]');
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

        // Modal Material
        const openMaterial = () =>{
            $('#modal-material').modal('show');
        }

        const pickMaterial = (data) => {
            $("[name='mm_material_item_id']").val(data.material_item.id);
            $("[name='material']").val(data.material_item.code + ' - ' + data.material_item.name);
            $("[name='price_avg']").val(data.price_avg);

            $('#modal-material').modal('hide');
        }

        // Modal Uom
        const openUom = () =>{
            $('#line-item > tbody').on('click', '[data-id="uom"]', function() {
                clickedLine = $(this).closest('tr').data('index');

                let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
                let materialID = $("[name='mm_material_item_id']").val();
                
                if(materialID != ''){
                    uomGridData.filter = {
                        mm_material_item_id: materialID
                    }

                    uomGrid.ajax.reload();
                    $('#modal-uom').modal('show');
                } else {
                    Swal.fire('', 'Material Item Belum Dipilih!','error');
                }
            });
        }

        const pickUom = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');

            $tr.find("[data-id='mm_uom_id']").val(data.mm_uom_id);
            $tr.find("[data-id='uom']").val(data.uom.symbol);

            let qtyUom = data.qty;
            let priceAvg = $("[name='price_avg']").val();

            let basePrice = qtyUom * priceAvg;
            setNumeric();
            
            $tr.find("[data-id='base_price']").val(basePrice);
            $tr.find("[data-id='base_price']").attr('readonly', true);

            $('#modal-uom').modal('hide');
            countMargin(clickedLine);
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
            setTax();

            $('#line-item > tbody > tr').each(function(){
                let line = $(this).attr('data-index')
                countMargin(line);
            });
        }

        $('#tax-delete').click(function(){
            $('#tax_rate').val('');
            setTax();
            $('#line-item > tbody > tr').each(function(){
                let line = $(this).attr('data-index')
                countMargin(line);
            });
        })

        // On Change
        $('#line-item > tbody').on('change', '[data-id="is_harga_jual"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            changeDisable(clickedLine);
        });
        
        const changeDisable = (clickedLine) => {
            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let check = $tr.find("[data-id='is_harga_jual']").is(':checked');

            if(check){
                $tr.find("[data-id='nilai_margin']").attr('readonly', true);
                $tr.find("[data-id='harga_jual']").attr('readonly', false);
            } else {
                $tr.find("[data-id='harga_jual']").attr('readonly', true);
                $tr.find("[data-id='nilai_margin']").attr('readonly', false);
            }
        }

        $('#line-item > tbody').on('change', '[data-id="tipe_margin"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let nilaiMargin = $tr.find("[data-id='nilai_margin']").val();
            let hargaJual = $tr.find("[data-id='harga_jual']").val();

            if(nilaiMargin != '' || hargaJual != ''){
                countMargin(clickedLine);
            }
        });
        
        $('#line-item > tbody').on('change', '[data-id="nilai_margin"]', function() {
            clickedLine = $(this).closest('tr').data('index');

            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let tipeMargin = $tr.find("[data-id='tipe_margin']").val();
            let nilaiMargin = $tr.find("[data-id='nilai_margin']").val();
            let hargaJual = $tr.find("[data-id='harga_jual']").val();
            let basePrice = $tr.find("[data-id='base_price']").val();
            let taxRate = $('#tax_rate').val();
            
            if(hargaJual != ''){
                if(tipeMargin == 'Persen'){
                    let jual =  basePrice + (basePrice * (nilaiMargin / 100));
                    $tr.find("[data-id='harga_jual']").val(jual);
                    
                    if(taxRate != ''){
                        let hargaFinal = Math.round(jual + (jual * taxRate)/100);
                        $tr.find("[data-id='harga_final']").val(hargaFinal);
                    } else {
                        $tr.find("[data-id='harga_final']").val(jual);
                    }
                    
                } else {
                    let jual =  basePrice + nilaiMargin;
                    $tr.find("[data-id='harga_jual']").val(jual);
                    
                    if(taxRate != ''){
                        let hargaFinal = Math.round(jual + (jual + taxRate)/100);
                        $tr.find("[data-id='harga_final']").val(hargaFinal);
                    } else {
                        $tr.find("[data-id='harga_final']").val(jual);
                    }
                }
            } else {
                countMargin(clickedLine);
            }

        });

        $('#line-item > tbody').on('change', '[data-id="harga_jual"]', function() {
            clickedLine = $(this).closest('tr').data('index');

            let $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let tipeMargin = $tr.find("[data-id='tipe_margin']").val();
            let nilaiMargin = $tr.find("[data-id='nilai_margin']").val();
            let hargaJual = $tr.find("[data-id='harga_jual']").val();
            let basePrice = $tr.find("[data-id='base_price']").val();
            let taxRate = $('#tax_rate').val();

            if(nilaiMargin != ''){
                if(tipeMargin == 'Persen'){
                    let margin = ((hargaJual - basePrice) / basePrice);
                    $tr.find("[data-id='nilai_margin']").val(margin.toFixed(2));

                    if(taxRate != ''){
                        let hargaFinal = hargaJual + (hargaJual * taxRate)/100;
                        $tr.find("[data-id='harga_final']").val(hargaFinal);
                    } else {
                        $tr.find("[data-id='harga_final']").val(hargaJual);
                    }

                } else {

                    let margin = hargaJual - basePrice;
                    $tr.find("[data-id='nilai_margin']").val(margin);

                    if(taxRate != ''){
                        let hargaFinal = hargaJual + (hargaJual * taxRate)/100;
                        $tr.find("[data-id='harga_final']").val(hargaFinal);
                    } else {
                        $tr.find("[data-id='harga_final']").val(hargaJual);
                    }
                }
            } else {
                countMargin(clickedLine);
            }
        });
        
        const countMargin = (line) => {
            let $tr = $('#line-item > tbody').find('tr[data-index="' + line + '"]');
            
            let tipeMargin = $tr.find("[data-id='tipe_margin']").val();
            let nilaiMargin = $tr.find("[data-id='nilai_margin']").val();
            let hargaJual = $tr.find("[data-id='harga_jual']").val();
            let basePrice = $tr.find("[data-id='base_price']").val();
            let taxRate = $('#tax_rate').val();

            if(tipeMargin == 'Persen'){
                if(nilaiMargin != '' || hargaJual != ''){
                    if(nilaiMargin == ''){
                       let margin = ((hargaJual - basePrice) / basePrice);
                       $tr.find("[data-id='nilai_margin']").val(margin.toFixed(2));

                       if(taxRate != ''){
                            let hargaFinal = Math.round(jual + (jual * taxRate)/100);
                            $tr.find("[data-id='harga_final']").val(hargaFinal);
                        } else {
                            $tr.find("[data-id='harga_final']").val(hargaJual);
                        }
                    } else {
                        let jual =  basePrice + (basePrice * (nilaiMargin / 100));
                        $tr.find("[data-id='harga_jual']").val(jual);

                        if(taxRate != ''){
                            let hargaFinal = Math.round(jual + (jual * taxRate)/100);
                            $tr.find("[data-id='harga_final']").val(hargaFinal);
                        } else {
                            $tr.find("[data-id='harga_final']").val(jual);
                        }
                    } 
                }
            } else {
                if(nilaiMargin == ''){
                    let margin = hargaJual - basePrice;
                    $tr.find("[data-id='nilai_margin']").val(margin);
                } else if(hargaJual == ''){
                    let jual =  basePrice + nilaiMargin;
                    $tr.find("[data-id='harga_jual']").val(jual);

                    if(taxRate != ''){
                        let hargaFinal = Math.round(jual + (jual * taxRate)/100);
                        $tr.find("[data-id='harga_final']").val(hargaFinal);
                    } else {
                        $tr.find("[data-id='harga_final']").val(jual);
                    }
                } else if(nilaiMargin != '' && hargaJual != ''){
                    let jual =  basePrice + nilaiMargin;
                    $tr.find("[data-id='harga_jual']").val(jual);

                    if(taxRate != ''){
                        let hargaFinal = Math.round(jual + (jual * taxRate)/100);

                        $tr.find("[data-id='harga_final']").val(hargaFinal);
                    } else {
                        $tr.find("[data-id='harga_final']").val(jual);
                    }
                }
            }

            setNumeric();
        }

        const setTax = () => {
            let tax = $('#tax_rate').val();
            let $tr = $('#line-item > tbody tr');
            $tr.find("[data-id='tax']").val(tax);
        }

        //Modal Branch
        const openBranch = () =>{
            $('#line-item-extend > tbody').on('click', '[data-id="branch"]', function() {
                clickedLineExt = $(this).closest('tr').data('index');
            });

            $('#modal-branch').modal('show');
        }

        let arrBranch = [];
        const pickBranch = (data) => {

            let cekId = arrBranch.includes(data.id);

            if(!cekId){
                var $trs = $('#line-item-extend > tbody').find('tr[data-index="' + clickedLineExt + '"]');
    
                $trs.find("[data-id='g_branch_id']").val(data.id);
                $trs.find("[data-id='branch']").val(data.code + ' - ' + data.name);

                $('#modal-branch').modal('hide');
                arrBranch.push(data.id);
            } else {
                Swal.fire('', 'Branch Sudah Dipilih!','error');
            }

        }

        const addAllBranch = () => {
            
            let baseUrl = window.location.origin;

            $.ajax({
                url: baseUrl + "/dp/general/setting/branch/all",
                method: "GET",
                dataType: "json",
                success: function(result) {

                    $('#line-item-extend > tbody').html('');

                    result.data.forEach((val, i) => {
                        var tpl = $('template.tmpl-line-extend');
                        indexExt++;
                        var template = tpl.html().replace(/__INDEX__/g, indexExt);
                        $('#line-item-extend > tbody').append(template);
                        renumberLine();

                        let $tr = $('#line-item-extend > tbody tr').last();
                        $tr.find("[data-id='g_branch_id']").val(val.id);
                        $tr.find("[data-id='branch']").val(val.name);
                    })
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    console.error("AJAX error:", textStatus, errorThrown);
                }
            });
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();

    </script>
@endpush
