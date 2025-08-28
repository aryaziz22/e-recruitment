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
            <form action="{{url()->current()}}" id="partner-form" method="POST" enctype="multipart/form-data" data-parsley-validate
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
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'code',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.input',[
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
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Module',
                            'attr' => 'module',
                            'hiddenAttr' => 'g_module_id',
                            'btnId' => 'module-search',
                            'btnOnclick' => 'openModule()',
                            'value' => $model->module ? $model->module->description : '',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Type',
                            'attr' => 'type',
                            'btnId' => 'type-search',
                            'btnOnclick' => 'openType()',
                            'value' => $model->type ? ($model->type->description) : '',
                            'required' => true,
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
    @component('b.modal',['id' => 'modal-module', 'title' => 'Module'])
        @component('b.grid',[
            'model' => new \App\Models\General\Module(),
            'id' => 'module-grid',
            'url' => url('dp/general/md/module/all'),
            'columns' => [
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickModule(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    @component('b.modal', ['id' => 'modal-type', 'title' => 'Type' ])
        @component('b.grid', [
            'model' => new \App\Models\General\Type,
            'id' => 'type-grid',
            'url' => url('dp/general/md/document-type/type'),
            'columns' => [
                'name',
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickType(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent
@endpush
@push('js')
    <script>
        $('#partner-form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            AtrBlockUI.block('body');
        });

        function openType() {
            $('#modal-type').modal('show');
        }

        function pickType(data) {
            $('#type').val(data.name);
            $('#modal-type').modal('hide');
        }

        const openModule = () => {
            $('#modal-module').modal('show');
        }

        const pickModule = (data) => {
            $('#g_module_id').val(data.id);
            $('#module').val(data.description);
            $('#modal-module').modal('hide');
        }
    </script>
@endpush
