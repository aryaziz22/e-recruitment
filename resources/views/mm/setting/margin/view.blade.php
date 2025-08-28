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
            <div class="row">
                <div class="col-md-6" id="left-side">
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Material Item',
                        'attr' => 'material',
                        'hiddenAttr' => 'mm_material_item_id',
                        'btnId' => 'material-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'disabled' => true,
                        'value' => $model->mm_material_item_id ? $model->materialItem->code . ' - ' . $model->materialItem->name : '',
                    ])
                    @endcomponent
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Tax',
                        'attr' => 'tax',
                        'hiddenAttr' => 'fa_tax_id',
                        'btnId' => 'tax-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'disabled' => true,
                        'value' => $model->fa_tax_id ? $model->tax->code . ' - ' . $model->tax->name : '',
                    ])
                    @endcomponent
                </div>
                <div class="col-md-6" id="right-side">
                </div>
            </div>
            <div class="row">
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
                        <div class="col-md-12 mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr style="">
                                        <th class="min-w-100px">No</th>
                                        <th class="min-w-100px">Qty</th>
                                        <th class="min-w-100px">UoM</th>
                                        <th class="min-w-100px">Base Price</th>
                                        <th class="min-w-100px">Set Harga Jual</th>
                                        <th class="min-w-100px">Tipe Margin</th>
                                        <th class="min-w-100px">Nilai Margin</th>
                                        <th class="min-w-100px">Harga Jual</th>
                                        <th class="min-w-100px">Tax Rate (%)</th>
                                        <th class="min-w-100px">Harga Final</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->marginLine as $i => $marginLine)
                                        <tr>
                                            <td>{{$i + 1}}.</td>
                                            <td class="numeric">{{$marginLine->qty ?? ''}}</td>
                                            <td>{{$marginLine->mm_uom_id ? $marginLine->uom->name : ''}}</td>
                                            <td class="numeric">{{$marginLine->base_price ?? ''}}</td>
                                            <td>{!! $marginLine->is_harga_jual == 1 ? '<i class="fa-regular fa-square-check fa-xl"></i>' : '<i class="fa-regular fa-square fa-xl"></i>' !!}</td>
                                            <td>{{$marginLine->tipe_margin ?? ''}}</td>
                                            <td class="numeric">{{$marginLine->nilai_margin ?? ''}}</td>
                                            <td class="numeric">{{$marginLine->harga_jual ?? ''}}</td>
                                            <td>{{$model->fa_tax_id ? $model->tax->rate : ''}}</td>
                                            <td class="numeric">{{$marginLine->harga_final ?? ''}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div id="delete"></div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="extend-tab" role="tabpanel">
                        <div class="col-md-12 mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr style="">
                                        <th class="min-w-100px">No</th>
                                        <th class="min-w-100px">Branch</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->marginLineExtend as $i => $marginLineExtend)
                                        <tr>
                                            <td>{{$i + 1}}.</td>
                                            <td>{{$marginLineExtend->g_branch_id ? $marginLineExtend->branch->name : ''}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div id="delete"></div>
                        </div>
                    </div>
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
