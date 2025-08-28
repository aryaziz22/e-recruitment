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
                <div class="col-md-6">
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'branch',
                        'disabled' => true,
                        'value' => $model->g_branch_id ? $model->branch->name : '',
                    ])
                    @endcomponent
                </div>
                <div class="col-md-6"></div>
                <div class="col-md-6" id="left-side">
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'document_no',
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
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'before_tax',
                        'class' => 'numeric',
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
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Tax',
                        'attr' => 'tax',
                        'hiddenAttr' => 'fa_tax_id',
                        'btnId' => 'tax_group-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'value' => $model->fa_tax_id ? $model->tax->name : '',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'payment_term',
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
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'after_tax',
                        'class' => 'numeric',
                        'disabled' => true,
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
                                <th class="min-w-200px">PR Document</th>
                                <th class="min-w-150px">Item Type</th>
                                <th class="min-w-200px">Material/Serv.</th>
                                <th class="min-w-200px">Material Type</th>
                                <th class="min-w-200px">Product Desc.</th>
                                <th class="min-w-100px">Qty Left</th>
                                <th class="min-w-100px">Qty</th>
                                <th class="min-w-150px">UoM</th>
                                <th class="min-w-100px">Net Price</th>
                                <th class="min-w-100px">Amount</th>
                                <th class="min-w-200px">Warehouse</th>
                                <th class="min-w-200px">Account</th>
                                <th class="min-w-200px">Cost Center</th>
                                <th class="min-w-150px">Description</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->purchaseOrderLine as $i => $purchaseOrderLine)
                                <tr>
                                    <td>{{$i + 1}}.</td>
                                    <td>{{$purchaseOrderLine->reference_id ? $purchaseOrderLine->purchaseRequisition->document_no : ''}}</td>
                                    <td>{{$purchaseOrderLine->mm_item_type_id ? $purchaseOrderLine->itemType->name : ''}}</td>
                                    <td>{{$purchaseOrderLine->mm_material_item_id ? $purchaseOrderLine->materialItem->code . ' - ' . $purchaseOrderLine->materialItem->name : ''}}</td>
                                    <td>{{$purchaseOrderLine->mm_material_item_id ? $purchaseOrderLine->materialItem->materialType->name : ''}}</td>
                                    <td>{{$purchaseOrderLine->mm_material_item_id ? $purchaseOrderLine->materialItem->description : ''}}</td>
                                    <td class="numeric">{{$purchaseOrderLine->qty_left ?? ''}}</td>
                                    <td class="numeric">{{$purchaseOrderLine->qty ?? ''}}</td>
                                    <td>{{$purchaseOrderLine->mm_uom_id ? $purchaseOrderLine->uom->symbol : ''}}</td>
                                    <td class="numeric">{{$purchaseOrderLine->net_price ?? ''}}</td>
                                    <td class="numeric">{{$purchaseOrderLine->amount ?? ''}}</td>
                                    <td>{{$purchaseOrderLine->mm_warehouse_id ? $purchaseOrderLine->warehouse->name : ''}}</td>
                                    <td>{{$purchaseOrderLine->fa_account_id ? $purchaseOrderLine->account->code . ' - ' . $purchaseOrderLine->account->name : ''}}</td>
                                    <td>{{$purchaseOrderLine->fa_cost_center_id ? $purchaseOrderLine->costCenter->code . ' - ' . $purchaseOrderLine->costCenter->name : ''}}</td>
                                    <td>{{$purchaseOrderLine->description ?? ''}}</td>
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

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();
    </script>
@endpush
@include('b.approval-swal-view')
