@extends('layout.main')
@section('subheader-menu')
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl),
        'class' => 'btn-secondary',
        'text'=>'<i class="fa fa-angle-left"></i> Back',
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl.'/edit').'/'.$model->id,
        'class' => 'btn-primary',
        'text'=>'<i class="fa fa-pencil-alt"></i> Edit',
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => 'javascript:void(0)',
        'class' => 'btn-danger',
        'text'=>'<i class="fa fa-trash"></i> Delete',
        'ext' => ['onclick' => 'del(\''.$model->id.'\')'],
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
            <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#general-tab">General</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#converter-tab">UoM Converter</a>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="general-tab" role="tabpanel">
                    <div class="row">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'material_type_code',
                            'type' => 'hidden',
                        ])
                        @endcomponent
                        <div class="col-md-6" id="left-side">
                            @component('b.form.input', [
                                'model' => $model,
                                'attr' => 'code',
                                'readonly' => true,
                            ])
                            @endcomponent
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'Material Type',
                                'attr' => 'material_type',
                                'hiddenAttr' => 'mm_material_type_id',
                                'btnId' => 'material_type-to-search',
                                'btnOnclickDisabled' => true,
                                'btnCloseDisabled' => true,
                                'value' => $model->mm_material_type_id ? $model->materialType->code . ' - ' . $model->materialType->name : '',
                                'required' => true,
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.input', [
                                'model' => $model,
                                'attr' => 'expired_date',
                                'type' => 'date',
                                'disabled' => true,
                                'value' => $model->expired_date ? date('Y-m-d', strtotime($model->expired_date)) : '',
                            ])
                            @endcomponent
                            {{-- @component('b.form.input', [
                                'model' => $model,
                                'attr' => 'barcode',
                                'disabled' => true,
                            ])
                            @endcomponent --}}
                        </div>
                        <div class="col-md-6" id="right-side">
                            @component('b.form.input', [
                                'model' => $model,
                                'attr' => 'name',
                                'required' => true,
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'UoM',
                                'attr' => 'uom',
                                'hiddenAttr' => 'mm_uom_id',
                                'btnId' => 'uom-to-search',
                                'btnOnclickDisabled' => true,
                                'btnCloseDisabled' => true,
                                'value' => $model->mm_uom_id ? $model->uom->symbol : '',
                                'required' => true,
                                'disabled' => true
                            ])
                            @endcomponent
                            @component('b.form.textarea',[
                                'model' => $model,
                                'attr' => 'description',
                                'disabled' => true,
                                'ext' => [
                                    'data-kt-autosize' => 'true',
                                ]
                            ])
                            @endcomponent
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="converter-tab" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12 mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr style="">
                                        <th class="min-w-100px">No</th>
                                        <th class="min-w-150px">UoM</th>
                                        <th class="min-w-100px">Qty</th>
                                        <th class="min-w-200px">UoM Parent</th>
                                        <th class="min-w-150px">Barcode</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->materialItemConverter as $i => $materialItemConverter)
                                        <tr>
                                            <td>{{$i + 1}}.</td>
                                            <td>{{$materialItemConverter->mm_uom_id ? $materialItemConverter->uom->symbol : ''}}</td>
                                            <td>{{$materialItemConverter->qty ?? ''}}</td>
                                            <td>{{$model->mm_uom_id ? $model->uom->symbol : ''}}</td>
                                            <td>{{$materialItemConverter->barcode ?? ''}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div id="delete"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <hr>
                <div class="col-md-6">
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Expense Account',
                        'attr' => 'expense_account',
                        'hiddenAttr' => 'expense_account_id',
                        'btnId' => 'expense_account-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'disabled' => true,
                        'value' => $model->expense_account_id ? $model->expenseAccount->name : '',
                        'required' => true,

                    ])
                    @endcomponent
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Inventory Account',
                        'attr' => 'inventory_account',
                        'hiddenAttr' => 'inventory_account_id',
                        'btnId' => 'inventory_account-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'disabled' => true,
                        'value' => $model->inventory_account_id ? $model->inventoryAccount->name : '',
                        'required' => true,
                    ])
                    @endcomponent
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Revenue Account',
                        'attr' => 'revenue_account',
                        'hiddenAttr' => 'revenue_account_id',
                        'btnId' => 'revenue_account-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'disabled' => true,
                        'value' => $model->revenue_account_id ? $model->revenueAccount->name : '',
                        'required' => true,
                    ])
                    @endcomponent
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
