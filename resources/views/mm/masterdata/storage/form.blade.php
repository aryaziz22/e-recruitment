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
                            'label' => 'Warehouse',
                            'attr' => 'warehouse',
                            'hiddenAttr' => 'mm_warehouse_id',
                            'btnId' => 'warehouse-to-search',
                            'btnOnclick' => 'openWarehouse()',
                            'btnCloseId' => 'request-delete',
                            'value' => $model->mm_warehouse_id ? $model->warehouse->code .' - '. $model->warehouse->name : '',
                            'required' => true,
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

    {{-- Modal Warehouse --}}
    @component('b.modal',['id' => 'modal-warehouse', 'title' => 'Warehouse'])
        @component('b.grid',[
            'model' => new \App\Models\MM\Warehouse(),
            'id' => 'warehouse-grid',
            'url' => url('dp/mm/masterdata/warehouse/all'),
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
                                'onclick' => "pickWarehouse(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        // Warehouse
        const openWarehouse = () =>{
            $('#modal-warehouse').modal('show');
        }

        const pickWarehouse = (data) => {
            $("[name='mm_warehouse_id']").val(data.id);
            $("[name='warehouse']").val(data.code+' - '+data.name);

            $('#modal-warehouse').modal('hide');
        }

    </script>
@endpush
