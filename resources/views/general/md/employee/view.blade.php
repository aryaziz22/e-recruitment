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
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">PERSONAL DATA</h4>
                    </div>
                     <div class="col-md-2 mt-6 mb-6">
                        
                        <!--begin::Image input-->
                        <div class="image-input image-input-circle" data-kt-image-input="true" style="background-image: url(/assets/media/svg/avatars/blank.svg)">
                            <!--begin::Image preview wrapper-->
                            <div class="image-input-wrapper w-125px h-125px" style="background-image: url(/assets/media/icon/ic_camera.png)"></div>
                            <!--end::Image preview wrapper-->
                            
                            <!--begin::Cancel button-->
                            <span class="btn btn-icon btn-circle btn-color-muted btn-active-color-primary w-25px h-25px bg-body shadow"
                            data-kt-image-input-action="cancel"
                            data-bs-toggle="tooltip"
                            data-bs-dismiss="click"
                            title="Cancel avatar">
                                <i class="ki-outline ki-cross fs-3"></i>
                            </span>
                            <!--end::Cancel button-->
                        </div>
                        <!--end::Image input-->

                       {{-- <div class="image-input image-input-outline image-input-circle" id="kt_image_3">
                            <div class="image-input-wrapper" style="background-image: url(assets/media/icon/ic_camera.png)"></div>

                            <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change" data-toggle="tooltip" title="" data-original-title="Change avatar">
                                <i class="fa fa-pen icon-sm text-muted"></i>
                                <input type="file" name="profile_avatar" accept=".png, .jpg, .jpeg"/>
                                <input type="hidden" name="profile_avatar_remove"/>
                            </label>

                            <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel" data-toggle="tooltip" title="Cancel avatar">
                                <i class="ki ki-bold-close icon-xs text-muted"></i>
                            </span>
                        </div> --}}
                    </div>
                    <div class="col-md-5">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'full_name',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'place_of_birth',
                            'readonly' => true,
                            'disabled' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'phone',
                            'readonly' => true,
                            'disabled' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'nationality',
                            'readonly' => true,
                            'disabled' => true,
                            ])
                        @endcomponent
                    </div>
                    <div class="col-md-5">
                        {{-- @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Account Default Payable',
                            'attr' => 'accountPayable',
                            'hiddenAttr' => 'account_payable_id',
                            'btnId' => 'accountHeader-search',
                            'btnOnclick' => 'openAccountPayable()',
                            'value' => $model->accountPayable ? ($model->account_payable_id." - ".$model->accountPayable->name) : '',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent --}}
                        @component('b.form.radio', [
                            'model' => $model,
                            'attr' => 'gender',
                            'label' => 'Gender',
                            'inline' => true,
                            'disabled' => true,
                            'options' => ['Male' =>'Male', 'Female' => 'Female'],
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'date_of_birth',
                            'readonly' => true,
                            'disabled' => true,
                            'type' => 'date'
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'email',
                            'readonly' => true,
                            'disabled' => true,
                            ])
                        @endcomponent
                        @component('b.form.select', [
                            'model' => $model,
                            'attr' => 'marital_status',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'value' => ['','Lajang','Menikah','Duda', 'Janda'],
                            'options' => ['Choose an option','Lajang','Menikah','Duda', 'Janda'],
                            'readonly' => true,
                            'disabled' => true,
                            'selected' => '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">ADMINISTRATIVE</h4>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'ktp',
                            'label' => 'ID Number',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'npwp',
                            'label' => 'NPWP Number',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                         @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'file_ktp',
                            'label' => 'ID Card',                       
                            'type' => 'file',
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'file_npwp',
                            'label' => 'NPWP Card',
                            'type' => 'file',
                            ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">DOMICILE ADDRESS</h4>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_country',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_province',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_city',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_kecamatan',
                            'label' => 'Domicile Subdistrict',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                         @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'domicile_address',
                            'readonly' => true,
                            'disabled' => true,
                            'rows' => 3,    
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_postal_code',
                            'readonly' => true,
                            'disabled' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'domicile_phone',
                            'readonly' => true,
                            'disabled' => true,
                            ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-5 mt-5">
                        <h4 class="fw-bold text-gray-800 lh-lg">CURRENT ADDRESS</h4>
                    </div>
                    <div class="col-md-6">
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_country',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_province',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_city',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_kecamatan',
                            'label' => 'Current Subdistrict',
                            'readonly' => true,
                            'disabled' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6">
                         @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'current_address',
                            'readonly' => true,
                            'disabled' => true,
                            'rows' => 3,    
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_postal_code',
                            'readonly' => true,
                            'disabled' => true,
                            ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'current_phone',
                            'readonly' => true,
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
