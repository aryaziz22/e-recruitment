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
            <h3 class="card-title">{{$pageTitle}} - View: {{$model->document_no}}</h3>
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
                        'disabled' => true,
                        'value' => $model->g_branch_id ? $model->branch->name : '',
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
                        'attr' => 'type',
                        'label' => 'Type',
                        'options' => ['Retail' =>'Retail', 'Order' => 'Order'],
                        'disabled' => true,
                        ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'delivery_point',
                        'disabled' => true,
                        ])
                    @endcomponent
                    @component('b.form.textarea',[
                        'model' => $model,
                        'attr' => 'location_address',
                        'disabled' => true,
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
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Customer',
                        'attr' => 'partner_type',
                        'hiddenAttr' => 'g_partner_id',
                        'btnId' => 'partnerType-to-search',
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
                                <th width="min-w-100px">Line No</th>
                                <th width="min-w-200px">Sales Order No</th>
                                <th width="min-w-250px">Warehouse</th>
                                <th width="min-w-250px">Storage</th>
                                <th width="min-w-250px">Material</th>
                                <th width="min-w-200px">Material Type</th>
                                <th width="min-w-150px">Material Desc.</th>
                                <th width="min-w-100px">Qty</th>
                                <th width="min-w-100px">UoM</th>
                                <th width="min-w-150px">Req. Date</th>
                                <th width="min-w-150px">Desc.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->materialRequestLine as $i => $materialRequestLine)
                                <tr>
                                    <td>{{$i + 1}}.</td>
                                    <td>{{$materialRequestLine->reference_id ? $materialRequestLine->salesOrder->document_no : ''}}</td>
                                    <td>{{$materialRequestLine->mm_warehouse_id ? $materialRequestLine->warehouse->name : ''}}</td>
                                    <td>{{$materialRequestLine->mm_storage_id ? $materialRequestLine->storage->name : ''}}</td>
                                    <td>{{$materialRequestLine->mm_material_item_id ? $materialRequestLine->materialItem->code . ' - ' . $materialRequestLine->materialItem->name : ''}}</td>
                                    <td>{{$materialRequestLine->mm_material_item_id ? $materialRequestLine->materialItem->materialType->name : ''}}</td>
                                    <td>{{$materialRequestLine->mm_material_item_id ? $materialRequestLine->materialItem->description : ''}}</td>
                                    <td>{{$materialRequestLine->qty ?? ''}}</td>
                                    <td>{{$materialRequestLine->mm_uom_id ? $materialRequestLine->uom->symbol : ''}}</td>
                                    <td>{{$materialRequestLine->req_date ? date('Y-m-d', strtotime($materialRequestLine->req_date)) : '' }}</td>
                                    <td>{{$materialRequestLine->description ?? ''}}</td>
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
