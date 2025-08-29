@extends('layout.main')
@section('subheader-menu')
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl),
        'class' => 'btn-secondary',
        'text'=>'<i class="fa fa-angle-left"></i> Back',
    ])
    @endcomponent
    @component('b.subheader-menu.a', [
        'text' => '<i class="fa fa-paper-plane"></i> Submit',
        'url' => '#!',
        'class' => 'btn-info',
        'ext' => ['onclick' => 'submitDoc(\'' . $model->id . '\')'],
        'visible' =>
            ($model->doc_status == 'Draft') &&
            (auth()->user()->can('superadmin') || auth()->user()->id == $model->created_by),
    ])
    @endcomponent
    @component('b.subheader-menu.a', [
        'text' => '<i class="fa fa-check"></i> Approve',
        'url' => '#!',
        'class' => 'btn-success',
        'ext' => ['onclick' => 'approveDoc(\'' . $model->id . '\')'],
        'visible' =>
            ($model->doc_status == 'Submitted' || $model->doc_status == 'In Progress') &&
            (auth()->user()->can('superadmin') || auth()->user()->id == $model->user_id_approver || auth()->user()->role->id == $model->role_id_approver),
    ])
    @endcomponent
    @component('b.subheader-menu.a', [
        'text' => '<i class="fa fa-times"></i> Reject',
        'url' => '#!',
        'class' => 'btn-danger',
        'ext' => ['onclick' => 'rejectDoc(\'' . $model->id . '\')'],
        'visible' =>
            ($model->doc_status == 'Submitted' || $model->doc_status == 'In Progress') &&
            (auth()->user()->can('superadmin') || auth()->user()->id == $model->user_id_approver || auth()->user()->role->id == $model->role_id_approver),
    ])
    @endcomponent
    @component('b.subheader-menu.a', [
        'text' => '<i class="fa fa-ban"></i> Void',
        'url' => '#!',
        'class' => 'btn-danger',
        'ext' => ['onclick' => 'voidDoc(\'' . $model->id . '\')'],
        'visible' =>
            $model->doc_status == 'Completed' &&
            (auth()->user()->can('superadmin') ||
                auth()->user()->id == $model->user_id_voider),
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl.'/edit').'/'.$model->id,
        'class' => 'btn-primary',
        'text'=>'<i class="fa fa-pencil-alt"></i> Edit',
        'visible' => ($model->doc_status == 'Draft' || $model->doc_status == 'Rejected') && ($model->created_by == auth()->user()->id || auth()->user()->can('superadmin'))
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => 'javascript:void(0)',
        'class' => 'btn-danger',
        'text'=>'<i class="fa fa-trash"></i> Delete',
        'ext' => ['onclick' => 'del(\''.$model->id.'\')'],
        'visible' => ($model->doc_status == 'Draft' || $model->doc_status == 'Rejected') && ($model->created_by == auth()->user()->id || auth()->user()->can('superadmin'))
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl.'/create'),
        'class' => 'btn-success',
        'text'=>'<i class="fa fa-plus"></i> Create New',
        'visible' => auth()->user()->g_company_id != null
    ])
    @endcomponent
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{$pageTitle}} - View: {{$model->name}}</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', [
                    'errors' => $errors
                ])
                @endcomponent
            @endif
            <div class="row">
                <div class="col-md-6" id="left-side">
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'branch',
                        'label' => 'Branch',
                        'value' => $model->g_branch_id ? $model->branch->name : '',
                        'readonly' => true,
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'document_no',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.radio', [
                        'model' => $model,
                        'attr' => 'reference',
                        'label' => 'Reference',
                        'options' => [
                                'purchase-order' =>'PO Reference', 
                                'goods-issue' => 'GI Reference',
                        ],
                        'disabled' => true,
                    ])
                    @endcomponent
                    <div id="con-po" hidden>
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'PO Reference',
                            'attr' => 'po_reference',
                            'hiddenAttr' => 'po_reference_id',
                            'btnId' => 'po_reference_group-to-search',
                            'btnOnclickDisabled' => true,
                            'btnCloseDisabled' => true,
                            'disabled' => true,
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
                            'btnOnclickDisabled' => true,
                            'btnCloseDisabled' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="col-md-6" id="right-side">
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'document_date',
                        'type' => 'date',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Vendor',
                        'attr' => 'partner',
                        'hiddenAttr' => 'g_partner_id',
                        'btnId' => 'partner_group-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'value' => $model->g_partner_id ? $model->partner->name : '',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.textarea',[
                        'model' => $model,
                        'attr' => 'description',
                        'disabled' => true,
                        'ext' => [
                            'data-kt-autosize' => 'true',
                        ],
                    ])
                    @endcomponent
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mt-5 table-responsive">
                    <table id="line-item" class="table table-bordered table-hover table-sm">
                        <thead>
                            <tr style="">
                                <th class="min-w-100px">Line No</th>
                                <th class="min-w-250px">Material</th>
                                <th class="min-w-200px">Material Type</th>
                                <th class="min-w-200px">Material Desc.</th>
                                <th class="min-w-100px">Qty Left</th>
                                <th class="min-w-100px">Qty Accept</th>
                                {{-- <th class="min-w-100px">Net Price</th> --}}
                                <th class="min-w-150px">UoM</th>
                                {{-- <th class="min-w-100px">Amount</th> --}}
                                <th class="min-w-200px">Warehouse</th>
                                <th class="min-w-200px">Storage</th>
                                <th class="min-w-150px">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->goodsReceiptLine as $i => $goodsReceiptLine)
                                <tr>
                                    <td>{{$i + 1}}.</td>
                                    <td>{{$goodsReceiptLine->mm_material_item_id ? $goodsReceiptLine->materialItem->code . ' - ' . $goodsReceiptLine->materialItem->name : ''}}</td>
                                    <td>{{$goodsReceiptLine->mm_material_item_id ? $goodsReceiptLine->materialItem->materialType->name : ''}}</td>
                                    <td>{{$goodsReceiptLine->mm_material_item_id ? $goodsReceiptLine->materialItem->description : ''}}</td>
                                    <td>{{$goodsReceiptLine->qty_left ?? ''}}</td>
                                    <td>{{$goodsReceiptLine->qty_accept ?? ''}}</td>
                                    {{-- <td>{{$goodsReceiptLine->net_price ?? ''}}</td> --}}
                                    <td>{{$goodsReceiptLine->mm_uom_id ? $goodsReceiptLine->uom->symbol : ''}}</td>
                                    {{-- <td>{{$goodsReceiptLine->amount ?? ''}}</td> --}}
                                    <td>{{$goodsReceiptLine->mm_warehouse_id ? $goodsReceiptLine->warehouse->name : ''}}</td>
                                    <td>{{$goodsReceiptLine->mm_storage_id ? $goodsReceiptLine->storage->name : ''}}</td>
                                    <td>{{$goodsReceiptLine->description ?? ''}}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div id="delete"></div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        
        let reference = "{{ $model->reference ?? '' }}";
        
        if(reference != ''){
            if(reference == 'purchase-order'){
    
                let id = "{{ $model->purchaseOrder ? $model->purchaseOrder->id : '' }}";
                let docno = "{{ $model->purchaseOrder ? $model->purchaseOrder->document_no : '' }}";
    
                $('#con-po').attr('hidden', false);
                $('#con-gi').attr('hidden', true);
                $('#con-mr').attr('hidden', true);
    
                $('#po_reference_id').val(id)
                $('#po_reference').val(docno)
    
            } else if (reference == 'goods-issue'){
    
                let id = "{{ $model->goodsIssue ? $model->goodsIssue->id : '' }}";
                let docno = "{{ $model->goodsIssue ? $model->goodsIssue->document_no : '' }}";
    
                $('#con-gi').attr('hidden', false);
                $('#con-po').attr('hidden', true);
                $('#con-mr').attr('hidden', true);
    
                $('#gi_reference_id').val(id)
                $('#gi_reference').val(docno)

            } else if (reference == 'material-return'){
    
                let id = "{{ $model->materialReturn ? $model->materialReturn->id : '' }}";
                let docno = "{{ $model->materialReturn ? $model->materialReturn->document_no : '' }}";
    
                $('#con-mr').attr('hidden', false);
                $('#con-gi').attr('hidden', true);
                $('#con-po').attr('hidden', true);
    
                $('#mr_reference_id').val(id)
                $('#mr_reference').val(docno)
            }
        }

        const del = (id) => {
            swal_confirm_delete(function(){
                AtrBlockUI.block('body');
                $.ajax({
                    url: `{{url($pageUrl)}}/${id}`,
                    method: 'DELETE',
                    success: function(){
                        toastr.success('Data berhasil dihapus.');
                        window.location = '{{url($pageUrl)}}';
                    },
                    error: function (response) {
                        Swal.fire('',response.responseJSON.message,'error');
                    },
                    complete: function () {
                        AtrBlockUI.unblock('body')
                    }
                })
            });
        }
    </script>
@endpush
@include('b.approval-swal-view')
