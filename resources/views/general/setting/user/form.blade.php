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
                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'name',
                            'required' => true,
                        ])
                        @endcomponent

                        @component('b.form.input', [
                            'model' => $model,
                            'attr' => 'email',
                            'required' => true,
                        ])
                        @endcomponent

                        @if (auth()->user()->g_company_id == null)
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
                        @endif

                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Branch',
                            'attr' => 'branch',
                            'hiddenAttr' => 'g_branch_id',
                            'value' => $model->branch ? $model->branch->name : '',
                            'readonly' => true,
                            'btnId' => 'branch-to-search',
                            'required' => true
                        ])
                        @endcomponent


                        @if (!$model->exists)
                        @component('b.form.password-meter', [
                            'model' => $model,
                            'attr' => 'password',
                            'label' => 'Password',
                            'ext' => [
                                'pattern' => "/^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{6,20}$/",
                                'data-parsley-length' => "[6,20]",
                            ],
                            'required' => true,
                        ])
                        @endcomponent

                        @component('b.form.password-meter', [
                            'model' => $model,
                            'attr' => 'confirm_password',
                            'label' => 'Confirm Password',
                            'ext' => ['data-parsley-equalto' => '#password'],
                            'meter' => false,
                            'required' => true,
                        ])
                        @endcomponent
                        @endif

                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Employee',
                            'required' => true,
                            'attr' => 'employee_name',
                            'hiddenAttr' => 'g_employee_id',
                            'btnId' => 'employee-to-search',
                            'btnOnclick' => 'openEmployee()',
                            'value' => $model->employee ? $model->employee->full_name : '',
                        ])
                        @endcomponent

                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Role',
                            'required' => true,
                            'attr' => 'role',
                            'hiddenAttr' => 'g_role_id',
                            'hiddenValue' => $model->role ? $model->role->id : '',
                            'btnId' => 'role-to-search',
                            'value' => $model->role ? $model->role->name : '',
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
    @component('b.modal',['id' => 'modal-employee', 'title' => 'Employee'])
        @component('b.grid',[
            'model' => new \App\Models\General\Employee(),
            'id' => 'employee-grid',
            'url' => url('dp/general/md/employee/all-not-user'),
            'columns' => [
                'full_name',
                'gender',
                'email',
                'phone',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickEmployee(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent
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
    @component('b.modal',['id' => 'modal-branch', 'title' => 'Branch'])
        @component('b.grid',[
            'model' => new \App\Models\General\Branch(),
            'id' => 'branch-grid',
            'url' => url('dp/general/setting/branch/all'),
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
    @component('b.modal',['id' => 'modal-role', 'title' => 'Branch'])
        @component('b.grid',[
            'model' => new \App\Models\General\Role(),
            'id' => 'role-grid',
            'url' => url('dp/general/setting/role/all'),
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
                                'onclick' => "pickRole(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
        const openEmployee = () =>{
            $('#modal-employee').modal('show');
        }

        $('#user-form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            AtrBlockUI.block('body');
        })

        const pickEmployee = (data) => {
            $("[name='g_employee_id']").val(data.id);
            $("[name='employee_name']").val(data.full_name);

            $('#modal-employee').modal('hide');
        }

        const openCompany = () => {
            $('#modal-company').modal('show', {
                backdrop: 'static',
            })
        }

        $('#user-form').on('click', '#company-to-search', function(){
            openCompany()
        });

        const pickCompany = (data) => {
            $('#company').val(data.name)
            $('#g_company_id').val(data.id)
            $('#modal-company').modal('hide')
        }

        const openBranch = () => {
            $('#modal-branch').modal('show', {
                backdrop: 'static',
            })
        }

        $('#user-form').on('click', '#branch-to-search', function(){
            @if (auth()->user()->g_company_id == null)
            if($('#g_company_id').val() == null || $('#g_company_id').val() == ''){
                swal.fire('', 'Pilih Company terlebih dahulu', 'warning');
                return false;
            }
            branchGridData.filter.g_company_id = $('#g_company_id').val()
            branchGrid.ajax.reload();
            @endif
            openBranch();
        })

        const pickBranch = (data) => {
            $('#branch').val(data.name)
            $('#g_branch_id').val(data.id)
            $('#modal-branch').modal('hide')
        }

        const openRole = () => {
            $('#modal-role').modal('show', {
                backdrop: 'static',
            })
        }

        $('#user-form').on('click', '#role-to-search', function(){
            @if (auth()->user()->g_company_id == null)
            if($('#g_company_id').val() == null || $('#g_company_id').val() == ''){
                swal.fire('', 'Pilih Company terlebih dahulu', 'warning');
                return false;
            }
            roleGridData.filter.g_company_id = $('#g_company_id').val()
            roleGrid.ajax.reload();
            @endif
            openRole();
        })

        const pickRole = (data) => {
            $('#role').val(data.name)
            $('#g_role_id').val(data.id)
            $('#modal-role').modal('hide')
        }
    </script>
@endpush
