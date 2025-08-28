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
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'company',
                            'label' => 'Company',
                            'value' => auth()->user()->company->name,
                            'readonly' => true,
                        ])
                        @endcomponent
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'name',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Profit Center',
                            'attr' => 'profit_center',
                            'hiddenAttr' => 'fa_profit_center_id',
                            'btnId' => 'profit_center_group-to-search',
                            'btnOnclick' => 'openProfitCenter()',
                            'value' => $model->fa_profit_center_id ? $model->profit_center->code : '',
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
                        @component('b.form.checkbox',[
                            'model' => $model,
                            'attr' => 'is_group',
                            'value' => 1,
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-6" id="right-side">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'code',
                            'required' => true,
                        ])
                        @endcomponent
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Cost Center Group',
                            'hiddenAttr' => 'parent_cost_id',
                            'attr' => 'parent',
                            'btnId' => 'profit_center_group-to-search',
                            'btnOnclick' => 'openCostCenter()',
                            'value' => $model->parent_cost_id ? $model->parent_cost_id.' - '.$model->parent->name : '',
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

    {{-- Modal Profit Center --}}
    @component('b.modal',['id' => 'modal-profit_center', 'title' => 'Profit Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\ProfitCenter(),
            'id' => 'profit_center-grid',
            'url' => url('dp/fa/masterdata/profit-center/is-not-group'),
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
                                'onclick' => "pickProfitCenter(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Cost Center --}}
    @component('b.modal',['id' => 'modal-cost_center', 'title' => 'Cost Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\CostCenter(),
            'id' => 'cost_center-grid',
            'url' => url('dp/fa/masterdata/cost-center/is-group'),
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
                                'onclick' => "pickCostCenter(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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

        // Profit Center
        const openProfitCenter = () =>{
            $('#modal-profit_center').modal('show');
        }

        const pickProfitCenter = (data) => {
            $("[name='fa_profit_center_id']").val(data.id);
            $("[name='profit_center']").val(data.code+' - '+data.name);

            $('#modal-profit_center').modal('hide');
        }

        // Cost Center
        const openCostCenter = () =>{
           $('#modal-cost_center').modal('show');
        }

        const pickCostCenter = (data) => {
            $("[name='parent_cost_id']").val(data.code);
            $("[name='parent']").val(data.code+' - '+data.name);

            $('#modal-cost_center').modal('hide');
        }

    </script>
@endpush
