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
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Parent',
                            'attr' => 'parent',
                            'hiddenAttr' => 'parent_id',
                            'btnId' => 'parent-to-search',
                            'btnOnclick' => 'openParent()',
                            'value' => $model->parent_id ? $model->parent_id . ' - ' . $model->parent->name : '',
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'code',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'name',
                            'required' => true,
                            ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="right-side">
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

    {{-- Modal Parent --}}
    @component('b.modal',['id' => 'modal-parent', 'title' => 'Parent'])
        @component('b.grid',[
            'model' => new \App\Models\MM\MaterialType(),
            'id' => 'parent-grid',
            'url' => url('dp/mm/masterdata/material-type/all'),
            'columns' => [
                'code',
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
                                'onclick' => "pickParent(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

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
        $('#code').change(function(){

            let code = $(this).val();
            if(code.length != 3){
                Swal.fire('', 'Code Material Type Wajib 3 huruf!','error');
                $('#code').val('');
            }
        })

        const openParent = () =>{
            $('#modal-parent').modal('show');
        }

        const pickParent = (data) => {
            $("[name='parent_id']").val(data.code);
            $("[name='parent']").val(data.code+' - '+data.name);

            $('#modal-parent').modal('hide');
        }

        // Company
        const openCompany = () =>{
            $('#modal-company').modal('show');
        }

        const pickCompany = (data) => {
            $("[name='g_company_id']").val(data.id);
            $("[name='company']").val(data.name);

            $('#modal-company').modal('hide');
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();
    </script>
@endpush
