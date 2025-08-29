@extends('layout.main')
@section('subheader-menu')
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl),
        'class' => 'btn-secondary',
        'text'=>'<i class="fa fa-angle-left"></i> Back',
    ])
    @endcomponent
@endsection
@section('vendor-css')
    <link rel="stylesheet" href="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.css')}}">
@endsection
@section('vendor-js')
    <script src="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
@endsection
@section('css')
    <style>
        .image-input-placeholder {
            background-image: url('{{asset('demo39/assets/media/svg/avatars/blank.svg')}}');
        }

        [data-bs-theme="dark"] .image-input-placeholder {
            background-image: url('{{asset('demo39/assets/media/svg/avatars/blank-dark.svg')}}');
        }
    </style>
@endsection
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
            <form action="{{url()->current()}}" method="POST" id="user-form" enctype="multipart/form-data" data-parsley-validate
                data-parsley-excluded="[disabled]">
                @csrf
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'id',
                    'wrapper' => ['col-md-4', 'col-md-8'],
                    'type' => 'hidden',
                    'noLabel' => true,
                ])
                @endcomponent
                <div class="row">
                    <div class="col-md-6">
                        @if (auth()->user()->g_company_id == null)
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'Company',
                                'attr' => 'company',
                                'hiddenAttr' => 'g_company_id',
                                'value' => $model->g_company_id ? $model->company->name : '',
                                'btnOnclick' => 'openCompany()',
                                'btnId' => 'company-to-search',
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
                            'value'=> $model->month ? $model->month : '',
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'year',
                            'required' => true,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="right-side">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'start_date',
                            'required' => true,
                            'type' => 'date',
                            'value' => $model->start_date ? date('Y-m-d', strtotime($model->start_date)) : '',
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'end_date',
                            'required' => true,
                            'type' => 'date',
                            'value' => $model->end_date ? date('Y-m-d', strtotime($model->end_date)) : '',
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.button', [
                            'text' => 'Save',
                            'class' => 'btn-success',
                            'type' => 'submit',
                            'id' => 'btn-submit'
                        ])
                        @endcomponent
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('modal')

    {{-- Modal Company --}}
    @component('b.modal',['id' => 'modal-company', 'title' => 'Company'])
        @component('b.grid',[
            'model' => new \App\Models\General\Company(),
            'id' => 'company-grid',
            'url' => url('dp/general/setting/company/all'),
            'columns' => [
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickCompany(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

@endpush
@push('js')
    <script>

        // Company
        const openCompany = () =>{
            $('#modal-company').modal('show');
        }

        const pickCompany = (data) => {
            $("[name='g_company_id']").val(data.id);
            $("[name='company']").val(data.name);

            $('#modal-company').modal('hide');
        }

    </script>
@endpush
