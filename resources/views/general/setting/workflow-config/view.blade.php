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
        'ext' => ['onclick' => 'del(\''.$model->id.'\')']
    ])
    @endcomponent
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl.'/create'),
        'class' => 'btn-success',
        'text'=>'<i class="fa fa-plus"></i> Create New',
    ])
    @endcomponent
@endsection
@section('vendor-css')
    <link rel="stylesheet" href="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.css')}}">
@endsection
@section('vendor-js')
    <script src="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
@endsection
@push('css')
    <style>
        .custom-input {
            color: #363636;
            /*border: 1px solid #cbcbcb; */
            font-size: 15px;
            flex: 1 1 auto;
            width: 1%;
            min-width: 0;
            border-radius: 4px;
            padding: 4px;
        }

        .custom-input span {
            margin-right: 2px;
        }
    </style>
@endpush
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
            <form data-parsley-validation action="{{url()->current()}}" method="POST" enctype="multipart/form-data" id="workflow-config-form">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'label' => 'Module',
                            'attr' => 'module',
                            'readonly' => true,
                            'value' => $model->module ? $model->module->description : '',
                            ])
                        @endcomponent
                    </div>
                </div>

                <div class="separator mb-5"></div>

                <div class="row">
                    <div class="col-md-2">
                        <ul class="nav nav-tabs nav-pills border-0" id="workflow-tab-header" role="tablist">
                            @foreach($model->line as $i => $approvalLine)
                                <li class="nav-item w-100">
                                    <a class="nav-link {{$i == 0 ? 'active' : ''}} align-items-center d-flex justify-content-between btn btn-active-secondary px-2 border border-active-primary-clarity border-hover-primary-clarity border-transparent" data-bs-toggle="tab" href="#workflow-tab-{{$i}}" role="tab">
                                        {{$approvalLine->name}}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-md-10">
                        <div class="card shadow-none rounded-0">
                            <div class="card-body">
                                <div class="tab-content" id="workflow-tab-content">
                                    @foreach($model->line as $i => $approvalLine)
                                    <div class="tab-pane {{$approvalLine->exists && $i == 0 ? 'active' : ''}}" id="workflow-tab-{{$i}}" role="tabpanel" data-index="{{$i}}">
                                        <div class="row">
                                            <div class="col-md-4">
                                                @component('b.form.input', [
                                                    'model' => $approvalLine,
                                                    'attr' => 'order_no',
                                                    'index' => [$i],
                                                    'isChild' => true,
                                                    'readonly' => true,
                                                ])
                                                @endcomponent
                                            </div>
                                        </div>

                                            <div class="row">
                                                <div class="col-md-4">
                                                    @component('b.form.input', [
                                                        'model' => $approvalLine,
                                                        'attr' => 'name',
                                                        'index' => [$i],
                                                        'isChild' => true,
                                                        'readonly' => true,
                                                    ])
                                                    @endcomponent
                                                </div>
                                            </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <h6>Parameter</h6>
                                                <table id="param-tab-line-{{$i}}" class="table table-bordered table-hover table-sm">
                                                    <thead>
                                                    <tr style="word-wrap: break-word;">
                                                        <th width="5%">No</th>
                                                        <th width="30%">Attribute</th>
                                                        <th width="15">Type</th>
                                                        <th width="50%">Value</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    @foreach($approvalLine->param as $j => $approvalLineParam)
                                                        <tr>
                                                            <td>{{$approvalLineParam->line_no}}</td>
                                                            <td>{{$approvalLineParam->refName()}}</td>
                                                            <td>{{ucfirst($approvalLineParam->type)}}</td>
                                                            <td>
                                                                @if ($approvalLineParam->type == 'multivalue')
                                                                <div class="multi-search input-group" data-id="multi-search">
                                                                    <div class="custom-input border border-1 border-gray-300">
                                                                        @foreach($approvalLineParam->multi as $param)
                                                                            <span class="badge badge-primary">{{$param->value_name}}&nbsp;</span>
                                                                        @endforeach
                                                                    </div>
                                                                </div>
                                                                @else
                                                                {{$approvalLineParam->value_name}}
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <h6>Approver</h6>
                                                @component('b.form.button', [
                                                    'id' => 'add',
                                                    'text' => 'Add',
                                                    'class'=>'btn-default btn-sm add-item mb-1',
                                                    'onclick'=>'addLine('.$i.')',
                                                ])
                                                @endcomponent

                                                <table id="workflow-tab-line-{{$i}}" class="table table-bordered table-hover table-sm">
                                                    <thead>
                                                    <tr style="word-wrap: break-word;">
                                                        <th width="5%">No</th>
                                                        <th width="30%">Attribute</th>
                                                        <th width="15">Type</th>
                                                        <th width="50%">Value</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($approvalLine->detail as $j => $approvalLineDetail)
                                                            <tr>
                                                                <td>{{$approvalLineDetail->line_no}}</td>
                                                                <td>{{ucfirst($approvalLineDetail->column_name)}}</td>
                                                                <td>{{ucfirst($approvalLineDetail->type)}}</td>
                                                                <td>
                                                                    @if ($approvalLineDetail->type == 'multivalue')
                                                                    <div class="multi-search input-group" data-id="multi-search">
                                                                        <div class="custom-input border border-1 border-gray-300">
                                                                            @foreach($approvalLineDetail->multi as $param)
                                                                                <span class="badge badge-primary">{{$param->value_name}}&nbsp;</span>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                    @else
                                                                    {{$approvalLineDetail->value_name}}
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        @component('b.form.button', ['type' => 'submit', 'text' => 'Save'])
                        @endcomponent
                    </div>
                </div>
                <div id="delete"></div>
            </form>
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
