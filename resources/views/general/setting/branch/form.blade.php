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
            <form action="{{url()->current()}}" id="branch-form" method="POST" enctype="multipart/form-data" data-parsley-validate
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
                        @component('b.form.select2',[
                            'model' => $model,
                            'attr' => 'g_company_id',
                            'wrapper' => ['col-md-4', 'col-md-8'],
                            'relation' => 'company',
                            'value' => $model->company ? $model->company->name : '',
                            'url' => url('dp/general/setting/company/all-select'),
                            'required' => true,
                            'placeholder' => 'Select Company'
                        ])
                        @endcomponent
                        @component('b.form.input',[
                            'model' => $model,
                            'attr' => 'phone',
                        ])
                        @endcomponent
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'address',
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                        ])
                        @endcomponent
                    </div>
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('general.setting.branch.form_line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\General\BranchLine(),
                            ])
                        </template>

                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent

                        <div class="mt-5 table-responsive">
                            <table id="line-item" class="table table-bordered table-hover table-sm">
                                <thead>
                                    <tr style="word-wrap: break-word;">
                                        <th class="min-w-50px">No</th>
                                        <th class="min-w-800px">Cost Center</th>
                                        <th class="min-w-50px">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($model->branchLine as $i => $branchLine)
                                        @include('general.setting.branch.form_line', [
                                            'i' => $i,
                                            'no' => $i + 1,
                                            'model' => $branchLine,
                                        ])
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div id="delete"></div>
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
    {{-- Modal Cost Center --}}
    @component('b.modal',['id' => 'modal-costCenter', 'title' => 'Cost Center'])
        @component('b.grid',[
            'model' => new \App\Models\FA\CostCenter(),
            'id' => 'costCenter-grid',
            'url' => url('dp/fa/masterdata/cost-center/all'),
            'columns' => [
                'code',
                'name',
                'parent',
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
        var index = {{ $model->branchLine->count() - 1 }};
        // var no = index + 1;

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            $('#line-item > tbody').append(template);
            renumberLine();
            setNumeric();
        }

        function removeLine(index) {
            var $tr = $('[data-index="' + index + '"]');
            var line_id = $tr.find('[data-id="id"]').val();
            if (line_id !== '') {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteLine[]',
                    value: line_id
                }).appendTo('#delete');
            }
            $tr.remove();
            renumberLine();
        }

        function renumberLine() {
            var index = 1;
            $('#line-item tbody tr').each(function() {
                $(this).find('[data-id="line_no"]').val(index);
                index++;
            });
        }

        //Modal Cost Centers
        const openCostCenter = () =>{
            $('#line-item > tbody').on('click', '[data-id="cost_center"]', function() {
                clickedLine = $(this).closest('tr').data('index');
            });

            $('#modal-costCenter').modal('show');
        }

        const pickCostCenter = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='fa_cost_center_id']").val(data.id);
            $tr.find("[data-id='cost_center']").val(data.code + ' - ' + data.name);

            $('#modal-costCenter').modal('hide');
        }

        const setNumeric = () => {
            Inputmask('decimal').mask('.numeric');
        }

        setNumeric();

    </script>
@endpush