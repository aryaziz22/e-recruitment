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
                        'attr' => 'name',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'email',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @if (auth()->user()->g_company_id == null)
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'company',
                        'label' => 'Company',
                        'value' => $model->company ? $model->company->name : '',
                        'disabled' => true,
                    ])
                    @endcomponent
                    @endif

                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'branch',
                        'label' => 'Branch',
                        'value' => $model->branch ? $model->branch->name : '',
                        'disabled' => true,
                    ])
                    @endcomponent

                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'employee',
                        'label' => 'Employee',
                        'value' => $model->employee ? $model->employee->full_name : '',
                        'disabled' => true,
                    ])
                    @endcomponent

                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'role',
                        'label' => 'Role',
                        'value' => $model->role ? $model->role->name : '',
                        'disabled' => true,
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
