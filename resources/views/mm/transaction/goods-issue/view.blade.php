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
                        'options' => ['material-request' =>'Material Request', 'inventory-movement' => 'Inventory Movement'],
                        'disabled' => true,
                    ])
                    @endcomponent
                    <div id="con-req">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Material Request',
                            'attr' => 'request_reference',
                            'hiddenAttr' => 'request_reference_id',
                            'btnId' => 'request_reference_group-to-search',
                            'btnOnclickDisabled' => true,
                            'btnCloseDisabled' => true,
                            'disabled' => true,
                            'value' => $model->materialRequest ? $model->materialRequest->document_no : '',
                            'hiddenValue' => $model->reference_id ?? '',
                        ])
                        @endcomponent
                    </div>
                    <div id="con-mov" hidden>
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Movement Reference',
                            'attr' => 'movement_reference',
                            'hiddenAttr' => 'movement_reference_id',
                            'btnId' => 'movement_reference_group-to-search',
                            'btnOnclickDisabled' => true,
                            'btnCloseDisabled' => true,
                            'disabled' => true,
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
                                <th class="min-w-100px">Qty</th>
                                <th class="min-w-150px">UoM</th>
                                <th class="min-w-200px">Warehouse</th>
                                <th class="min-w-200px">Storage</th>
                                <th class="min-w-200px">Cost Center</th>
                                <th class="min-w-150px">Note</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->goodsIssueLine as $i => $goodsIssueLine)
                                <tr>
                                    <td>{{$i + 1}}.</td>
                                    <td>{{$goodsIssueLine->mm_material_item_id ? $goodsIssueLine->materialItem->code . ' - ' . $goodsIssueLine->materialItem->name : ''}}</td>
                                    <td>{{$goodsIssueLine->mm_material_item_id ? $goodsIssueLine->materialItem->materialType->name : ''}}</td>
                                    <td>{{$goodsIssueLine->mm_material_item_id ? $goodsIssueLine->materialItem->description : ''}}</td>
                                    <td>{{$goodsIssueLine->qty_left ?? ''}}</td>
                                    <td>{{$goodsIssueLine->qty ?? ''}}</td>
                                    <td>{{$goodsIssueLine->mm_uom_id ? $goodsIssueLine->uom->symbol : ''}}</td>
                                    <td>{{$goodsIssueLine->mm_warehouse_id ? $goodsIssueLine->warehouse->name : ''}}</td>
                                    <td>{{$goodsIssueLine->mm_storage_id ? $goodsIssueLine->storage->name : ''}}</td>
                                    <td>{{$goodsIssueLine->fa_cost_center_id ? $goodsIssueLine->costCenter->code . ' - ' . $goodsIssueLine->costCenter->name : ''}}</td>
                                    <td>{{$goodsIssueLine->note ?? ''}}</td>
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
            if(reference == 'material-request'){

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
