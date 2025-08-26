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
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'GI Reference',
                        'attr' => 'gi_reference',
                        'hiddenAttr' => 'mm_goods_issue_id',
                        'btnId' => 'goods_issue-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'value' => $model->mm_goods_issue_id ? $model->goodsIssue->document_no : '',
                        'disabled' => true,
                    ])
                    @endcomponent
                </div>
                <div class="col-md-6" id="right-side">
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'document_date',
                        'type' => 'date',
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
                                <th class="min-w-100px">Qty GI</th>
                                <th class="min-w-100px">UoM GI</th>
                                <th class="min-w-100px">Qty</th>
                                <th class="min-w-150px">UoM</th>
                                <th class="min-w-200px">Warehouse</th>
                                <th class="min-w-200px">Storage</th>
                                <th class="min-w-150px">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->materialReturnLine as $i => $materialReturnLine)
                                <tr>
                                    <td>{{$i + 1}}.</td>
                                    <td>{{$materialReturnLine->mm_material_item_id ? $materialReturnLine->materialItem->code . ' - ' . $materialReturnLine->materialItem->name : ''}}</td>
                                    <td>{{$materialReturnLine->mm_material_item_id ? $materialReturnLine->materialItem->materialType->name : ''}}</td>
                                    <td>{{$materialReturnLine->mm_material_item_id ? $materialReturnLine->materialItem->description : ''}}</td>
                                    <td>{{$materialReturnLine->qty_gi ?? ''}}</td>
                                    <td>{{$materialReturnLine->qty_gi ? $materialReturnLine->goodsIssueLine->uom->symbol : ''}}</td>
                                    <td>{{$materialReturnLine->qty ?? ''}}</td>
                                    <td>{{$materialReturnLine->mm_uom_id ? $materialReturnLine->uom->symbol : ''}}</td>
                                    <td>{{$materialReturnLine->mm_warehouse_id ? $materialReturnLine->warehouse->name : ''}}</td>
                                    <td>{{$materialReturnLine->mm_storage_id ? $materialReturnLine->storage->name : ''}}</td>
                                    <td>{{$materialReturnLine->description ?? ''}}</td>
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

        if(reference != null){
            if(reference == 0){
    
                let id = "{{ $model->materialRequest ? $model->materialRequest->id : '' }}";
                let docno = "{{ $model->materialRequest ? $model->materialRequest->document_no : '' }}";
    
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
