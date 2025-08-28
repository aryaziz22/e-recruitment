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
                @component('b.form.error-message', ['errors' => $errors])
                @endcomponent
            @endif

            <form id="running-number-form" method="POST" action="{{url()->current()}}" data-parsley-validate>
                @csrf

                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'id',
                    'type' => 'hidden',
                ])
                @endcomponent
                <div class="row">
                    <div class="col-md-5">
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
                    </div>

                    <div class="col-md-7">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'format_number',
                            'required' => true,
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            ])
                        @endcomponent
                    </div>

                </div>

                <div class="row">
                    <div class="card-body border border-1 border-gray-400 rounded">
                        <h6>Description :</h6>
                        <ul class="list-group">
                            <li class="list-group-item">
                                <div class="row"><div class="col-1">[$unit]</div> <div class="col-11">: Branch</div></div>
                            </li>
                            <li class="list-group-item">
                                <div class="row"><div class="col-1">[$date]</div> <div class="col-11">: Date</div></div>
                            </li>
                            <li class="list-group-item">
                                <div class="row"><div class="col-1">[$month]</div> <div class="col-11">: Month</div></div>
                            </li>
                            <li class="list-group-item">
                                <div class="row"><div class="col-1">[$year]</div> <div class="col-11">: Year</div></div>
                            </li>
                            <li class="list-group-item">
                                <div class="row"><div class="col-1">[$rn:xx]</div> <div class="col-11">: Digit Code</div></div>
                            </li>
                        </ul>
                    </div>
                </div>
                <br>

                @component('b.form.button', ['type' => 'submit', 'text' => 'Save'])
                @endcomponent
            </form>
        </div>
    </div>
@endsection
@push('modal')
    @component('b.modal',['id' => 'modal-module', 'title' => 'Module'])
        @component('b.grid',[
            'model' => new \App\Models\General\Module(),
            'id' => 'module-grid',
            'url' => url('dp/general/md/module/non-running-number'),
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
@endpush
@push('js')
    <script>
        const openModule = () => {
            $('#modal-module').modal('show');
        }

        const pickModule = (data) => {
            $('#g_module_id').val(data.id);
            $('#module').val(data.description);
            $('#modal-module').modal('hide');
        }

        $('#running-number-form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            AtrBlockUI.block('body');
        })
    </script>
@endpush
