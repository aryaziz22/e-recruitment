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
                <div class="col-md-6">
                    @if (auth()->user()->g_company_id == null)
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Company',
                            'attr' => 'company',
                            'hiddenAttr' => 'g_company_id',
                            'btnId' => 'company-to-search',
                            'btnOnclickDisabled' => true,
                            'btnCloseDisabled' => true,
                            'disabled' => true,
                            'value' => $model->g_company_id ? $model->company->name : '',
                        ])
                        @endcomponent
                    @endif
                </div>
                <div class="col-md-6"></div>
                <div class="col-md-6" id="left-side">
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'code',
                        'disabled' => true,
                        'required' => true
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'name',
                        'disabled' => true,
                        'required' => true
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'rate',
                        'disabled' => true,
                        'required' => true
                    ])
                    @endcomponent
                </div>
                <div class="col-md-6" id="right-side">
                    @component('b.form.refpicker', [
                        'model' => $model,
                        'label' => 'Account',
                        'attr' => 'account',
                        'hiddenAttr' => 'fa_account_id',
                        'btnId' => 'account-to-search',
                        'btnOnclickDisabled' => true,
                        'btnCloseDisabled' => true,
                        'disabled' => true,
                        'value' => $model->fa_account_id ? $model->account->code . ' - ' . $model->account->name : '',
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
                    @component('b.form.checkbox',[
                        'model' => $model,
                        'label' => 'is D/C',
                        'attr' => 'is_dc',
                        'value' => 1,
                        'disabled' => true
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
