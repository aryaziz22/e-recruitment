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
                    @component('b.form.select2',[
                        'model' => $model,
                        'attr' => 'month',
                        'wrapper' => ['col-md-4', 'col-md-8'],
                        'relation' => '',
                        'data' => [
                            [
                                'value' => '1',
                                'name' => '1',
                            ],
                            [
                                'value' => '2',
                                'name' => '2',
                            ],
                            [
                                'value' => '3',
                                'name' => '3',
                            ],
                            [
                                'value' => '4',
                                'name' => '4',
                            ],
                            [
                                'value' => '5',
                                'name' => '5',
                            ],
                            [
                                'value' => '6',
                                'name' => '6',
                            ],
                            [
                                'value' => '7',
                                'name' => '7',
                            ],
                            [
                                'value' => '8',
                                'name' => '8',
                            ],
                            [
                                'value' => '9',
                                'name' => '9',
                            ],
                            [
                                'value' => '10',
                                'name' => '10',
                            ],
                            [
                                'value' => '11',
                                'name' => '11',
                            ],
                            [
                                'value' => '12',
                                'name' => '12',
                            ],
                        ],
                        'required' => true,
                        'placeholder' => 'Select Month',
                        'disabled' => true,
                        'value'=> $model->month ? $model->month : '',
                    ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'year',
                        'required' => true,
                        'readonly' => true,
                    ])
                    @endcomponent
                </div>
                <div class="col-md-6" id="right-side">
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'start_date',
                        'required' => true,
                        'readonly' => true,
                        'type' => 'date',
                        'value' => date('Y-m-d', strtotime($model->start_date)),
                        ])
                    @endcomponent
                    @component('b.form.input', [
                        'model' => $model,
                        'attr' => 'end_date',
                        'required' => true,
                        'readonly' => true,
                        'type' => 'date',
                        'value' => date('Y-m-d', strtotime($model->end_date)),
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
