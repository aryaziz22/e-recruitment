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
                        'attr' => 'code',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'name',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'company',
                        'label' => 'Company',
                        'value' => $model->company ? $model->company->name : '',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'phone',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.textarea',[
                        'model' => $model,
                        'attr' => 'address',
                        'disabled' => true,
                        'ext' => [
                            'data-kt-autosize' => 'true',
                        ],
                    ])
                    @endcomponent
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <table id="line-item" class="table table-bordered table-hover table-sm" style="margin-top: 1em">
                        <thead>
                            <tr style="word-wrap: break-word;">
                                <th width="50">No</th>
                                <th>Cost Center</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->branchLine as $i => $branchLine)
                                <tr>
                                    <td>{{$i + 1}}.</td>
                                    <td>{{$branchLine->fa_cost_center_id ? $branchLine->costCenter->code . ' - ' . $branchLine->costCenter->name : ''}}</td>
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
