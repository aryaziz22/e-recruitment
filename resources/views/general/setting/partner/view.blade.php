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
            <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                <li class="nav-item">
                    <a class="nav-link active" data-bs-toggle="tab" href="#general-tab">General</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-bs-toggle="tab" href="#banks-tab">Banks</a>
                </li>
            </ul>
            
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="general-tab" role="tabpanel">
                    <div class="row">
                        <div class="col-md-6" id="left-side">
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'code',
                                'disabled' => true,
                            ])
                            @endcomponent
                            
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'name',
                                'disabled' => true,
                            ])
                            @endcomponent
                            
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'city',
                                'disabled' => true,
                            ])
                            @endcomponent
                            
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'npwp',
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.checkbox',[
                                'model' => $model,
                                'attr' => 'is_vendor',
                                'value' => 1,
                                'checked' => $model['is_vendor'] == 1 ? true : false,
                                'disabled' => true,
                                ])
                            @endcomponent
                            @component('b.form.checkbox',[
                                'model' => $model,
                                'attr' => 'is_customer',
                                'value' => 1,
                                'checked' => $model['is_customer'] == 1 ? true : false,
                                'disabled' => true,
                            ])
                            @endcomponent
                            
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'phone',
                                'disabled' => true,
                            ])
                            @endcomponent
                            
                            @component('b.form.textarea',[
                                'model' => $model,
                                'attr' => 'description',
                                'ext' => [
                                    'data-kt-autosize' => 'true',
                                ],
                                'disabled' => true,
                            ])
                            @endcomponent
                        </div>
                        <div class="col-md-6" id="right-side">
                            
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'partner_code',
                                'type' => 'hidden',
                            ])
                            @endcomponent

                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'Partner Type',
                                'attr' => 'partner_type',
                                'hiddenAttr' => 'g_partner_type_id',
                                'btnId' => 'partnerType-to-search',
                                'btnOnclickDisabled' => true,
                                'btnCloseDisabled' => true,
                                'value' => $model->partnerType ? $model->partnerType->name : '',
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.textarea',[
                                'model' => $model,
                                'attr' => 'address',
                                'ext' => [
                                    'data-kt-autosize' => 'true',
                                ],
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'identity_card',
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'pic_name',
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'position',
                                'disabled' => true,
                            ])
                            @endcomponent
                            @component('b.form.input',[
                                'model' => $model,
                                'attr' => 'email',
                                'disabled' => true,
                            ])
                            @endcomponent
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="banks-tab" role="tabpanel">
                    <div class="row">
                        <div class="col-md-12">
                            <table id="line-item" class="table table-bordered table-hover table-sm" style="margin-top: 1em">
                                <thead>
                                    <tr style="word-wrap: break-word;">
                                        <th width="100">Line No</th>
                                        <th>Account Bank Type</th>
                                        <th>Bank</th>
                                        <th>No Account</th>
                                        <th>Account Name</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->PartnerBankLine as $i => $PartnerBankLine)
                                        <tr>
                                            <td>{{$i + 1}}.</td>
                                            <td>{{$PartnerBankLine->account_type ? $PartnerBankLine->account_type : 'Vendor'}}</td>
                                            <td>{{$PartnerBankLine->bank ? $PartnerBankLine->bank->name : ''}}</td>
                                            <td>{{$PartnerBankLine->account_no ?? ''}}</td>
                                            <td>{{$PartnerBankLine->account_name ?? ''}}</td>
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
    </script>
@endpush