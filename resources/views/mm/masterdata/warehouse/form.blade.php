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
                    <div class="col-md-6" id="left-side">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Branch',
                            'attr' => 'branch',
                            'hiddenAttr' => 'g_branch_id',
                            'btnId' => 'branch-to-search',
                            'btnOnclick' => 'openBranch()',
                            'btnCloseId' => 'request-delete',
                            'value' => $model->g_branch_id ? $model->branch->code .' - '. $model->branch->name : '',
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
                    </div>
                    <div class="col-md-6" id="right-side">
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'address',
                            'required' => true,
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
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

    {{-- Modal Branch --}}
    @component('b.modal',['id' => 'modal-branch', 'title' => 'Branch'])
        @component('b.grid',[
            'model' => new \App\Models\General\Branch(),
            'id' => 'branch-grid',
            'url' => url('dp/general/setting/branch/all'),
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
                                'onclick' => "pickBranch(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        // Branch
        const openBranch = () =>{
            $('#modal-branch').modal('show');
        }

        const pickBranch = (data) => {
            $("[name='g_branch_id']").val(data.id);
            $("[name='branch']").val(data.code+' - '+data.name);

            $('#modal-branch').modal('hide');
        }

    </script>
@endpush
