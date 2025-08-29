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
            <h5 class="card-title">{{$pageTitle}} - {{!$model->exists ? 'Create New' : 'Edit'}}</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', ['errors' => $errors])
                @endcomponent
            @endif

            <form id="form" method="POST" action="{{url()->current()}}" data-parsley-validate>
                @csrf
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'id',
                    'type' => 'hidden',
                ])
                @endcomponent
                @if (auth()->user()->g_company_id == null)
                    <div class="row">
                        <div class="col-md-6">
                            @component('b.form.refpicker', [
                                'model' => $model,
                                'label' => 'Company',
                                'attr' => 'company',
                                'hiddenAttr' => 'g_company_id',
                                'value' => $model->company ? $model->company->name : '',
                                'readonly' => true,
                                'btnId' => 'company-to-search',
                                'required' => true
                            ])
                            @endcomponent
                        </div>
                    </div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'name',
                            'required' => true,
                            'ext' => [
                                'autocomplete' => 'false',
                            ]
                        ])
                        @endcomponent

                        @component('b.form.textarea', [
                            'model' => $model,
                            'attr' => 'description',
                            'ext' => [
                                'data-kt-autosize' => 'true'
                            ]
                        ])
                        @endcomponent
                    </div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-md-12" id="role-item-section">
                        <div class="text-end">
                            <a href="#!" class="checkall">Check All</a> / <a href="#!" class="uncheckall">Uncheck All</a>
                        </div>
                        @include('general.setting.role.form-tab', ['permission' => $permission])
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-12 text-right">
                        @component('b.form.button', ['type' => 'submit', 'text' => 'Save'])
                        @endcomponent
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('modal')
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
        $('.checkall').on('click', function () {
            checkAll($('.role-tabcontent'), true);
        });
        $('.uncheckall').on('click', function () {
            checkAll($('.role-tabcontent'), false);
        });
        $('.checkallsub').on('click', function () {
            checkAll($(this).closest('.tab-pane'), true);
        });
        $('.uncheckallsub').on('click', function () {
            checkAll($(this).closest('.tab-pane'), false);
        });
        $('.checkallsubitem').on('click', function () {
            checkAll($(this).closest('.tab-pane'), true);
        });
        $('.uncheckallsubitem').on('click', function () {
            checkAll($(this).closest('.tab-pane'), false);
        });

        const checkAll = (e, checked) => {
            e.find('.checkboxitem').prop('checked', checked);
        }

        const openCompany = () => {
            $('#modal-company').modal('show', {
                backdrop: 'static',
            })
        }

        $('#form').on('click', '#company-to-search', function(){
            openCompany()
        });

        const pickCompany = (data) => {
            $('#company').val(data.name)
            $('#g_company_id').val(data.id)
            $('#modal-company').modal('hide')
        }
    </script>
@endpush
