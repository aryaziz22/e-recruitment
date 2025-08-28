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
            <form action="{{url()->current()}}" id="module-form" method="POST" enctype="multipart/form-data" data-parsley-validate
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
                            'attr' => 'name',
                            'required' => true,
                            'readonly' => $model->exists,
                            ])
                        @endcomponent
                    </div>

                    <div class="col-md-6">
                        <div class="row form-group mb-5">
                            <label for="" id="label-table_name" class="col-md-4 col-form-label required">Table Name</label>
                            <div class="col-md-8">
                                <select name="table_name" id="table_name" class="form-select" required></select>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        @component('b.form.textarea',[
                            'model' => $model,
                            'attr' => 'description',
                            'required' => true,
                            'ext' => [
                                'data-kt-autosize' => 'true',
                            ],
                        ])
                        @endcomponent
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <template class="tmpl-line">@include('general.md.module.line', [
                            'i' => '__INDEX__',
                            'no' => '__NO__',
                            'model' => new \App\Models\General\ModuleLine(),
                            ])
                        </template>
                        @component('b.form.button', ['text' => 'Add line', 'class' => 'btn-default add-item', 'onclick' => 'addLine()'])
                        @endcomponent

                        <table id="line-item" class="table table-bordered table-hover table-sm" style="margin-top: 1em">
                            <thead>
                                <tr style="word-wrap: break-word;">
                                    <th>Name</th>
                                    <th>Column Reference</th>
                                    <th>Table Parameter</th>
                                    <th>Column Parameter</th>
                                    <th>Column Value Parameter</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($model->line as $i => $line)
                                    @include('general.md.module.line', [
                                        'i' => $i,
                                        'model' => $line,
                                    ])
                                @endforeach
                            </tbody>
                        </table>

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

    {{-- Modal Column --}}
    @component('b.modal',['id' => 'modal-column', 'title' => 'Column Parameter'])
        @component('b.grid',[
            'model' => new \App\Models\General\PartnerType(),
            'id' => 'column-grid',
            'url' => url('dp/general/table/get-column'),
            'columns' => [
                ['name' => 'column_name', 'data' => 'column_name', 'header' => 'Column Name'],
                ['name' => 'data_type', 'data' => 'data_type', 'header' => 'Data Type'],
                ['name' => 'character_maximum_length', 'data' => 'character_maximum_length', 'header' => 'Length'],
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickColumn(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Column Reference--}}
    @component('b.modal',['id' => 'modal-column_reference', 'title' => 'Column Reference'])
        @component('b.grid',[
            'model' => new \App\Models\General\PartnerType(),
            'id' => 'column-reference-grid',
            'url' => url('dp/general/table/get-column'),
            'columns' => [
                ['name' => 'column_name', 'data' => 'column_name', 'header' => 'Column Name'],
                ['name' => 'data_type', 'data' => 'data_type', 'header' => 'Data Type'],
                ['name' => 'character_maximum_length', 'data' => 'character_maximum_length', 'header' => 'Length'],
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickColumnReference(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                                'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                            ]
                        ]
                    ]
                ]
            ]
        ])
        @endcomponent
    @endcomponent

    {{-- Modal Column Value Reference--}}
    @component('b.modal',['id' => 'modal-column_value_reference', 'title' => 'Column Reference'])
        @component('b.grid',[
            'model' => new \App\Models\General\PartnerType(),
            'id' => 'column-value-reference-grid',
            'url' => url('dp/general/table/get-column'),
            'columns' => [
                ['name' => 'column_name', 'data' => 'column_name', 'header' => 'Column Name'],
                ['name' => 'data_type', 'data' => 'data_type', 'header' => 'Data Type'],
                ['name' => 'character_maximum_length', 'data' => 'character_maximum_length', 'header' => 'Length'],
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        [
                            'class' => 'btn-primary',
                            'icon' => 'fa fa-check',
                            'tooltip' => 'Pilih',
                            'ext' => [
                                'onclick' => "pickColumnValueReference(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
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
        const openColumn = () =>{
            $('#modal-column').modal('show');
        }

        $('#line-item > tbody').on('click', '[data-id="column"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let table_name = $tr.find("[data-id='table_name']").val();
            columnGridData.filter = {
                table_name: table_name
            };
            columnGrid.ajax.reload()
            openColumn();
        });

        const openColumnReference = () =>{
            $('#modal-column_reference').modal('show');
        }

        const openColumnValueReference = () =>{
            $('#modal-column_value_reference').modal('show');
        }

        $('#line-item > tbody').on('click', '[data-id="column_ref"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            columnReferenceGridData.filter = {
                table_name: $('#table_name').val()
            };
            columnReferenceGrid.ajax.reload()
            openColumnReference();
        });

        $('#line-item > tbody').on('click', '[data-id="value"]', function() {
            clickedLine = $(this).closest('tr').data('index');
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            let table_name = $tr.find("[data-id='table_name']").val();
            columnValueReferenceGridData.filter = {
                table_name: table_name
            };
            columnValueReferenceGrid.ajax.reload()
            openColumnValueReference();
        });

        $('#module-form').on('submit', function(){
            var form = $(this);
            form.parsley().validate();

            if (!form.parsley().isValid()) {
                return false;
            }

            AtrBlockUI.block('body');
        })

        const pickColumn = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='column_name']").val(data.column_name);
            $tr.find("[data-id='column']").val(data.column_name);

            $('#modal-column').modal('hide');
        }

        const pickColumnValueReference = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='column_value']").val(data.column_name);
            $tr.find("[data-id='value']").val(data.column_name);

            $('#modal-column_value_reference').modal('hide');
        }

        const pickColumnReference = (data) => {
            var $tr = $('#line-item > tbody').find('tr[data-index="' + clickedLine + '"]');
            $tr.find("[data-id='column_reference']").val(data.column_name);
            $tr.find("[data-id='column_ref']").val(data.column_name);

            $('#modal-column_reference').modal('hide');
        }

        // Add Line Banks
        let clickedLine = null;
        var index = {{ $model->line->count() - 1 }};
        // var no = index + 1;

        function addLine() {
            var tpl = $('template.tmpl-line');
            index++;
            // no++;
            var template = tpl.html().replace(/__INDEX__/g, index);
            // var template = tpl.html().replace(/__NO__/g, no);
            $('#line-item > tbody').append(template);
            renumberLine();
            select();

            $('[data-id="table_name"]').on('select2:select', function(e){
                columnGridData.filter = {
                    table_name: e.params.data.id
                };
                columnGrid.ajax.reload()
            });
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

        $('#table_name').select2({
            placeholder: 'Select Table Name',
            ajax: {
                url: '{{url('dp/general/table/get-table')}}',
                processResults: function(results){
                    return {results: results.data};
                },
                dataType: 'json',
                delay: 250,
                cache: true,
            }
        }).on('select2:select', function(e){
            columnReferenceGridData.filter = {
                table_name: e.params.data.id
            };
            columnReferenceGrid.ajax.reload()
            var $tr = $('#line-item > tbody');
            $tr.find("[data-id='column_reference']").val(null);
            $tr.find("[data-id='column_ref']").val(null);
        })

        $(document).ready(function(){
            @if (!empty($model->id))
                $('#table_name').append(new Option('{{$model->table_name}}', '{{$model->table_name}}', true, true)).trigger('change');

                $('[data-id="table_name"]').on('select2:select', function(e){
                    columnGridData.filter = {
                        table_name: e.params.data.id
                    };
                    columnGrid.ajax.reload()
                });
            @endif
        })
    </script>
@endpush
