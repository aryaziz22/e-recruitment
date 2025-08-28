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
@push('css')
    <style>
        .custom-input {
            color: #363636;
            /*border: 1px solid #cbcbcb; */
            font-size: 15px;
            flex: 1 1 auto;
            width: 1%;
            min-width: 0;
            border-radius: 4px;
            padding: 4px;
        }

        .custom-input span {
            margin-right: 2px;
        }
    </style>
@endpush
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
            <form data-parsley-validation action="{{url()->current()}}" method="POST" enctype="multipart/form-data" id="workflow-config-form">
                @csrf
                @component('b.form.input', [
                    'model' => $model,
                    'attr' => 'id',
                    'type' => 'hidden',
                ])
                @endcomponent
                <div class="row">
                    <div class="col-md-6">
                        @component('b.form.refpicker', [
                            'model' => $model,
                            'label' => 'Module',
                            'attr' => 'module',
                            'hiddenAttr' => 'g_module_id',
                            'btnId' => 'sub-search',
                            'btnOnclick' => 'openModule()',
                            'required' => true,
                            'value' => $model->module ? $model->module->description : '',
                            ])
                        @endcomponent
                    </div>
                </div>

                <template class="tmpl-workflow-tab-content">@include('general.setting.workflow-config.form-tab', [
                    'i' => '__INDEX__',
                    'model' => new \App\Models\General\Setting\ApprovalLine()
                ])</template>

                <template class="tmpl-workflow-tab-header">
                    <li class="nav-item w-100">
                        <a class="nav-link align-items-center d-flex justify-content-between btn btn-active-secondary px-2 border border-active-primary-clarity border-hover-primary-clarity border-transparent" data-bs-toggle="tab" href="#workflow-tab-__INDEX__" role="tab">
                            New Workflow* &nbsp;
                            <span class="tab-btn">
                                <button type="button" class="btn btn-sm btn-icon h-15px w-15px order-inc">
                                    <span aria-hidden="true"><i class="fa fa-caret-down text-dark"></i></span>
                                </button>
                                <button type="button" class="btn btn-sm btn-icon h-15px w-15px order-dec">
                                    <span aria-hidden="true"><i class="fa fa-caret-up text-dark"></i></span>
                                </button>
                                <button type="button" class="btn btn-sm btn-icon del-workflow-tab h-15px w-15px">
                                    <span aria-hidden="true"><i class="fa fa-times text-danger"></i></span>
                                </button>
                            </span>
                        </a>
                    </li>
                </template>

                <template class="tmpl-workflow-tab-line">@include('general.setting.workflow-config.form-tab-line', [
                    'i' => '__INDEX__',
                    'j' => '__INDEX2__',
                    'model' => new \App\Models\General\Setting\ApprovalLineDetail()
                ])</template>

                <template class="tmpl-param-tab-line">@include('general.setting.workflow-config.form-tab-param', [
                    'i' => '__INDEX__',
                    'j' => '__INDEX2__',
                    'model' => new \App\Models\General\Setting\ApprovalLineParam()
                ])</template>

                <div class="separator mb-5"></div>

                @component('b.form.button', [
                    'id' => 'addflow',
                    'text' => '<i class="fas fa-plus"></i> Add Workflow',
                    'class'=>'btn-default btn-sm add-item mb-2',
                    'onclick'=>'addTab()'
                    ])
                @endcomponent

                <div class="row">
                    <div class="col-md-2">
                        <ul class="nav nav-tabs nav-pills border-0" id="workflow-tab-header" role="tablist">
                            @foreach($model->line as $i => $approvalLine)
                                <li class="nav-item w-100">
                                    <a class="nav-link {{$i == 0 ? 'active' : ''}} align-items-center d-flex justify-content-between btn btn-active-secondary px-2 border border-active-primary-clarity border-hover-primary-clarity border-transparent" data-bs-toggle="tab" href="#workflow-tab-{{$i}}" role="tab">
                                        {{$approvalLine->name}}
                                        <span class="tab-btn">
                                            <button type="button" class="btn btn-sm btn-icon order-inc h-15px w-15px">
                                                <span aria-hidden="true"><i class="fa fa-caret-down m-0 text-dark"></i></span>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-icon order-dec h-15px w-15px">
                                                <span aria-hidden="true"><i class="fa fa-caret-up m-0 text-dark"></i></span>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-icon del-workflow-tab h-15px w-15px">
                                                <span aria-hidden="true"><i class="fa fa-times m-0 text-danger"></i></span>
                                            </button>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="col-md-10">
                        <div class="card shadow-none rounded-0">
                            <div class="card-body">
                                <div class="tab-content" id="workflow-tab-content">
                                    @foreach($model->line as $i => $approvalLine)
                                        @include('general.setting.workflow-config.form-tab', ['i' => $i, 'model' => $approvalLine])
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 text-right">
                        @component('b.form.button', ['type' => 'submit', 'text' => 'Save'])
                        @endcomponent
                    </div>
                </div>
                <div id="delete"></div>
            </form>
        </div>
    </div>
@endsection
@push('modal')
    @component('b.modal', ['id' => 'modal-module', 'title' => 'Module' ])
        @component('b.grid', [
            'model' => new \App\Models\General\Module(),
            'id' => 'module-grid',
            'url' => url('dp/general/md/module/non-workflow'),
            'columns' => [
                'description',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickModule(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent

    @component('b.modal', ['id' => 'modal-user', 'title' => 'User' ])
        @component('b.grid', [
            'model' => new \App\Models\General\User(),
            'id' => 'user-grid',
            'url' => url('dp/general/setting/user/all'),
            'columns' => [
                'name',
                'email',
                'employee.full_name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickUser(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent

    @component('b.modal', ['id' => 'modal-role', 'title' => 'Role' ])
        @component('b.grid', [
            'model' => new \App\Models\General\Role(),
            'id' => 'role-grid',
            'url' => url('dp/general/setting/role/all'),
            'columns' => [
                'name',
                [
                    'header' => 'Action',
                    'type' => 'button',
                    'buttons' => [
                        ['class' => 'btn-primary', 'icon' => 'fa fa-check', 'ext' => [
                            'onclick' => "pickRole(JSON.parse(decodeURIComponent($(this).data(\'json\'))))",
                            'data-json' => "' + encodeURIComponent(JSON.stringify(full)) + '",
                        ]],
                    ],
                ],
            ],
        ])
        @endcomponent
    @endcomponent

    @component('b.modal', ['id' => 'modal-param', 'title' => 'Data' ])
        <table id="table-multi" class="table table-hover table-bordered">
            <thead>
            <tr>
                <th></th>
            </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    @endcomponent
@endpush
@push('js')
    <script>
        var clickedTab = null;
        var clickedLine = null;
        var clickedParam = null;

        var tabIndex = {{ count($model->line)-1 }};
        @php
            $tabDetailIndex = 0;
            $tabParamIndex = 0;
            foreach($model->line as $approvalLine){
                foreach($approvalLine->detail as $approvalLineDetail){
                    $tabDetailIndex++;
                }
                foreach($approvalLine->param as $approvalLineParam){
                    $tabParamIndex++;
                }
            }
        @endphp
        var tabLineIndex = {{ $tabDetailIndex }} -1;
        var tabParamIndex = {{ $tabParamIndex }} -1;
        let paramColumnFilter = {filter: {}};

        const openModule = () => {
            $('#modal-module').modal('show');
        }

        const pickModule = (data) => {
            $('#g_module_id').val(data.id);
            $('#module').val(data.description);
            $('#modal-module').modal('hide');
            paramColumnFilter.filter.g_module_id = data.id
        }

        $('#workflow-tab-content').on('select2:opening', '[id$="column_name"]', function () {
            paramColumnFilter.filter.g_module_id = $('#g_module_id').val();
        });

        const addTab = () => {
            if($('#g_module_id').val() == null || $('#g_module_id').val() == ""){
                swal.fire('', 'Pilih Module terlebih dahulu', 'warning');
                return false;
            }
            tabIndex++;

            var tplHeader = $('template.tmpl-workflow-tab-header');
            var templateHeader = tplHeader.html().replace(/__INDEX__/g, tabIndex);
            $('#workflow-tab-header').append(templateHeader);

            var tplContent = $('template.tmpl-workflow-tab-content');
            var templateContent = tplContent.html().replace(/__INDEX__/g, tabIndex);
            $('#workflow-tab-content').append(templateContent);


            $('#workflow-tab-header li:last > a').tab('show');
            renumberTab();
            reOrderWorkflow();
            $('#workflow-tab-content .tab-pane:last tbody').html('<tr class="tbody-nodata text-center"><td colspan="99">No Data</td></tr>');
        }

        const renumberTab = () => {
            // $('#workflow-tab-header li').each(function (i, e) {
            //     var $button = $(e).find('a > .tab-btn').get()[0];
            //     $(e).find('a').html('Workflow ' + (i + 1) + '&nbsp;').append($button);
            // });
        }

        $('#workflow-tab-header').on('click', '.del-workflow-tab', function () {
            var el = this;
            swal.fire(
                {
                    title: "",
                    text: "Are you sure?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#DD6B55",
                    confirmButtonText: "Remove",
                    cancelButtonText: "Cancel",
                    // input: 'textarea',
                    // inputPlaceholder: 'why rejected?'
                }
            ).then(function (result) {
                if(result.isConfirmed)
                    removeTab(el);
            });
        });

        const removeTab = (e) => {
            var isActive = $(e).closest('a').hasClass('active');
            var href = $(e).closest('a').attr('href');
            var $tab = $(href);
            var tab_id = $tab.find('[data-id="id"]').val();
            if (tab_id !== '') {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteTab[]',
                    value: tab_id
                }).appendTo('#delete');
            }
            $tab.remove();
            $(e).closest('li').remove();

            if (isActive) {
                $('#workflow-tab-header li:first > a').click();
            }

            renumberTab();
            reOrderWorkflow();
        }

        $('#workflow-tab-header').on('click', '.order-inc', function () {
            var el = this;
            moveTab(el, 'increase');
        });

        $('#workflow-tab-header').on('click', '.order-dec', function () {
            var el = this;
            moveTab(el, 'decrease');
        });

        const moveTab = (e, type) => {
            var href = $(e).closest('a').attr('href');
            var $tab = $(href);
            var $li = $(e).closest('li');
            if (type == 'decrease') {
                $li.insertBefore($li.prev());
                $tab.insertBefore($tab.prev());
            } else if (type == 'increase') {
                $li.insertAfter($li.next());
                $tab.insertAfter($tab.next());
            }

            renumberTab();
            reOrderWorkflow();
        }

        const reOrderWorkflow = () => {
            var line_no = 1;
            $('#workflow-tab-content > .tab-pane').each(function (i, e) {
                $(e).find('[data-id="order_no"]').val(line_no);
                line_no++;
            });
        }

        const renumberLine = () => {
            $('#workflow-tab-content > .tab-pane').each(function (i, e) {
                var line_no = 1;
                $(e).find('[id^="workflow-tab-line-"] tbody tr.tbody-nodata').remove();
                $(e).find('[id^="workflow-tab-line-"] tbody tr').each(function (j, f) {
                    $(f).find('[data-id="line_no"]').val(line_no);
                    line_no++;
                });
                if ($(e).find('[id^="workflow-tab-line-"] tbody tr').length == 0) {
                    $(e).find('[id^="workflow-tab-line-"] tbody').html('<tr class="tbody-nodata text-center"><td colspan="99">No Data</td></tr>');
                }
                line_no = 1;
                $(e).find('[id^="param-tab-line-"] tbody tr.tbody-nodata').remove();
                $(e).find('[id^="param-tab-line-"] tbody tr').each(function (j, f) {
                    $(f).find('[data-id="line_no"]').val(line_no);
                    line_no++;
                });
                if ($(e).find('[id^="param-tab-line-"] tbody tr').length == 0) {
                    $(e).find('[id^="param-tab-line-"] tbody').html('<tr class="tbody-nodata text-center"><td colspan="99">No Data</td></tr>');
                }
            })
        }

        const addLine = () => {
            tabLineIndex++;

            var tabActiveIndex = $('#workflow-tab-content > .tab-pane.active').data('index');
            var tplLine = $('template.tmpl-workflow-tab-line');
            var templateLine = tplLine.html().replace(/__INDEX__/g, tabActiveIndex).replace(/__INDEX2__/g, tabLineIndex);
            $('#workflow-tab-content > .tab-pane.active [id^="workflow-tab-line"] tbody').append(templateLine);
            renumberLine();
        }

        const removeLine = (tabIndex, lineIndex) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + tabIndex + '"]');
            var $tr = $($tab).find('[id^="workflow-tab-line-"] > tbody tr[data-index="' + lineIndex + '"]');
            var tr_id = $tr.find('[data-id="id"]').val();
            if (tr_id !== '') {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteLine[]',
                    value: tr_id
                }).appendTo('#delete');
            }
            $tr.remove();
            renumberLine();
        }

        const addParam = () => {
            tabParamIndex++;

            var tabActiveIndex = $('#workflow-tab-content > .tab-pane.active').data('index');
            var tplLine = $('template.tmpl-param-tab-line');
            var templateLine = tplLine.html().replace(/__INDEX__/g, tabActiveIndex).replace(/__INDEX2__/g, tabParamIndex);
            $('#workflow-tab-content > .tab-pane.active [id^="param-tab-line"] tbody').append(templateLine);
            renumberLine();
        }

        const removeParam = (tabIndex, lineIndex) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + tabIndex + '"]');
            var $tr = $($tab).find('[id^="param-tab-line-"] > tbody tr[data-index="' + lineIndex + '"]');
            var tr_id = $tr.find('[data-id="id"]').val();
            if (tr_id !== '') {
                $('<input>').attr({
                    type: 'hidden',
                    name: 'deleteParam[]',
                    value: tr_id
                }).appendTo('#delete');
            }
            $tr.remove();
            renumberLine();
        }

        const checkType = ($tr) => {
            $tr.find('[data-id="value_name"]').closest('.input-group').hide();
            $tr.find('.multi-search').hide();

            if ($tr.find('[data-id="type"]').val() == 'value') {
                $tr.find('[data-id="value_name"]').closest('.input-group').show();
            } else if ($tr.find('[data-id="type"]').val() == 'multivalue') {
                $tr.find('.multi-search').show();
            }
        }

        const checkTypeParam = ($tr) => {
            $tr.find('[data-id="value_name"]').closest('.input-group').hide();
            $tr.find('.multi-search').hide();
            if ($tr.find('[data-id="type"]').val() == 'value') {
                $tr.find('[data-id="value_name"]').closest('.input-group').show();
            } else if ($tr.find('[data-id="type"]').val() == 'multivalue') {
                $tr.find('.multi-search').show();
            }
        }

        const checkTypeAllParam = () => {
            $('[id^="param-tab-line-"] tbody tr').each(function (i, e) {
                var $tr = $(this);
                checkTypeParam($tr);
            });
        }

        const checkTypeAllLine = () => {
            $('[id^="workflow-tab-line-"] tbody tr').each(function (i, e) {
                var $tr = $(this);
                checkType($tr);
            });
        }

        $('#workflow-tab-content').on('change', 'div.active [id^="approvalLineDetail_"][data-id="type"]', function () {
            var $tr = $(this).closest('tr');
            $tr.find('[data-id="value"]').val('');
            $tr.find('[data-id="value_name"]').val('');
            $tr.find('.custom-input').empty();
            $tr.find('.multi-id-div').empty();
            checkType($tr)
        });

        $('#workflow-tab-content').on('change', 'div.active [id^="approvalLineParam_"][data-id="type"]', function () {
            var $tr = $(this).closest('tr');
            $tr.find('[data-id="value"]').val('');
            $tr.find('[data-id="value_name"]').val('');
            $tr.find('.custom-input').empty();
            $tr.find('.multi-id-div').empty();
            checkTypeParam($tr)
        });

        const removeMulti = (clickedTab, clickedLine, id, name) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $($tab).find('[id^="workflow-tab-line-"] > tbody tr[data-index="' + clickedLine + '"]');
            $tr.find('.multi-id-div input').each(function(i, e){
                if($(e).val() == id){
                    $(e).remove();
                }
                if($(e).val() == name){
                    $(e).remove();
                    return false;
                }
            });
        }

        const removeMultiInput = (clickedTab, clickedLine) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $($tab).find('[id^="workflow-tab-line-"] > tbody tr[data-index="' + clickedLine + '"]');
            $tr.find('.custom-input').empty();
            $tr.find('.multi-id-div').empty();
        }

        const removeMultiParam = (clickedTab, clickedLine, id, name) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $($tab).find('[id^="param-tab-line-"] > tbody tr[data-index="' + clickedLine + '"]');
            $tr.find('.multi-id-div input').each(function(i, e){
                if($(e).val() == id){
                    $(e).remove();
                }
                if($(e).val() == name){
                    $(e).remove();
                    return false;
                }
            });
        }

        const removeMultiInputParam = (clickedTab, clickedLine) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $($tab).find('[id^="param-tab-line-"] > tbody tr[data-index="' + clickedLine + '"]');
            $tr.find('.custom-input').empty();
            $('.multi-id[name="multi-param['+clickedTab+']['+clickedLine+'][]"]').each(function(i, e){
                    $(e).remove();
            });
        }

        $('#workflow-tab-content').on('keyup', 'div.active [id^="approvalLine_"][data-id="name"]', function () {
            // $('#workflow-tab-header li').each(function (i, e) {
            //     var $button = $(e).find('a > .tab-btn').get()[0];
            //     $(e).find('a').html('Workflow ' + (i + 1) + '&nbsp;').append($button);
            // });

            var id = $(this).closest('.tab-pane.active').attr('id');
            var $textTabHeader = $('#workflow-tab-header a[href="#' + id + '"]');
            var $button = $textTabHeader.find('.tab-btn').get()[0];
            $textTabHeader.html($(this).val() + '&nbsp;').append($button);
        });

        const openLine = (indexTab, indexLine) => {
            clickedTab = indexTab;
            clickedLine = indexLine;
            renderModalLine();
        }

        const openMulti = (indexTab, indexLine) => {
            clickedTab = indexTab;
            clickedLine = indexLine;
            renderModalLine();
        }

        const renderModalLine = () => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $tab.find('[id^="workflow-tab-line-"] > tbody tr[data-index="' + clickedLine + '"]');
            var column_name = $tr.find('[id$="column_name"]').val();
            if(column_name == 'user'){
                $('#modal-user').modal('show',{
                    backdrop: 'static'
                });
            } else if(column_name == 'role'){
                $('#modal-role').modal('show',{
                    backdrop: 'static'
                });
            }
        }

        const pickUser = (data) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $($tab).find('[id^="workflow-tab-line-"] > tbody tr[data-index="' + clickedLine + '"]');
            var type = $tr.find('[id$="type"]').val();
            if(type == 'value'){
                $tr.find('[data-id="value"]').val(data.id);
                $tr.find('[data-id="value_name"]').val(data.name);
                $('#modal-user').modal('hide');
            } else if(type == 'multivalue'){
                exist = false;
                $tr.find('.multi-id-div input[name$="value][]"]').each(function (i, e) {
                    if (data[name] == $(e).val()) {
                        toastr.info('Already picked.');
                        exist = true;
                        return false;
                    }
                });

                if (exist) return;
                $tr.find('.custom-input').append('<span class="badge badge-primary">' + data.name + '&nbsp;<i class="fa fa-times" aria-hidden="true" onclick="(removeMulti('+clickedTab+' , '+clickedLine+' ,\'' + data.id + '\', \'' + data.name + '\'));$(this).closest(\'span\').remove()"></i></span');
                $tr.find('.multi-id-div').append('<input class="multi-id" type="hidden" name="multi['+clickedTab+']['+clickedLine+'][value][]" value="' + data.id + '">');
                $tr.find('.multi-id-div').append('<input class="multi-id" type="hidden" name="multi['+clickedTab+']['+clickedLine+'][value_name][]" value="' + data.name + '">');
            }
        }

        const pickRole = (data) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $($tab).find('[id^="workflow-tab-line-"] > tbody tr[data-index="' + clickedLine + '"]');
            var type = $tr.find('[id$="type"]').val();
            if(type == 'value'){
                $tr.find('[data-id="value"]').val(data.id);
                $tr.find('[data-id="value_name"]').val(data.name);
                $('#modal-role').modal('hide');
            } else if(type == 'multivalue'){
                exist = false;
                $tr.find('.multi-id-div input[name$="value][]"]').each(function (i, e) {
                    if (data.id == $(e).val()) {
                        toastr.info('Already picked.');
                        exist = true;
                        return false;
                    }
                });

                if (exist) return;
                $tr.find('.custom-input').append('<span class="badge badge-primary">' + data.name + '&nbsp;<i class="fa fa-times" aria-hidden="true" onclick="(removeMulti('+clickedTab+' , '+clickedLine+' ,\'' + data.id + '\', \''+ data.name + '\'));$(this).closest(\'span\').remove()"></i></span');
                $tr.find('.multi-id-div').append('<input class="multi-id" type="hidden" name="multi['+clickedTab+']['+clickedLine+'][value][]" value="' + data.id + '">');
                $tr.find('.multi-id-div').append('<input class="multi-id" type="hidden" name="multi['+clickedTab+']['+clickedLine+'][value_name][]" value="' + data.name + '">');
            }
        }

        const openMultiParam = (indexTab, indexLine) => {
            clickedTab = indexTab;
            clickedParam = indexLine;
            renderModalParam();
            $('#modal-param').modal('show',{
                backdrop: 'static'
            });
        }

        const openParam = (indexTab, indexLine) => {
            clickedTab = indexTab;
            clickedParam = indexLine;
            renderModalParam();
            $('#modal-param').modal('show',{
                backdrop: 'static'
            });
        }

        var multiDT =  $('#table-multi').DataTable();
        var refColumn = null;
        var refTable = null;
        var refValue = null;
        const renderModalParam = () => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $tab.find('[id^="param-tab-line-"] > tbody tr[data-index="' + clickedParam + '"]');
            var column_name = $tr.find('[id$="column_name"]').val();
            var id = $tr.find('[id$="column_name"]').attr('id');
            console.log(id);
            var type = $tr.find('[id$="type"]').val();
            var listColumn = window[id+'SelectResult'];
            listColumn.some(function(e){
                console.log(e.select2_id, column_name, '--');
                if(e.select2_id == column_name){
                    refColumn = e.column_name;
                    refTable = e.table_name;
                    refValue = e.column_value;
                    return true;
                }
            });

            $.ajax({
                url: '{{url('dp/general/table/get-columns')}}',
                data: {'table_name': refTable},
                dataType: 'json',
                success: function(res){
                    multiDT.clear();
                    multiDT.destroy();

                    $('#table-multi thead tr').html('');
                    $('#table-multi thead tr').append('<th>Action</th>');
                    var columns = [];
                    columns.push({
                        className: 'dt-body-center text-nowrap',
                        sortable: false,
                        render: function (data, type, full) {
                            var button = '';
                            button += '<a '
                            + ' href="javascript:void(0)" '
                            + ' data-bs-toggle="tooltip" data-placement="top" title="pick" '
                            + ' class="btn btn-sm dt-btn-index btn-primary" '
                            + ' onclick="pickParam(JSON.parse(decodeURIComponent($(this).data(\'json\'))))"'
                            + ' data-json = "' + encodeURIComponent(JSON.stringify(full)) + '"'
                            +' ><i class="fa fa-check"></i></a> ';
                            return button;
                        }
                    });

                    res.forEach(function (e) {
                        $('#table-multi thead tr').append('<th></th>');
                        $('#table-multi thead tr th:last').html(e);
                        $('#table-multi');
                        columns.push({
                            name: e.toLowerCase(),
                            data: e.toLowerCase()
                        })
                    });

                    multiDT = $('#table-multi').DataTable({
                        // responsive: true,
                        "scrollX": true,
                        serverSide: true,
                        processing: true,
                        dom: '<"row mb-2"<"col-sm-6 d-flex align-items-center justify-conten-start dt-toolbar"B><"col-sm-6 d-flex align-items-center justify-content-end dt-toolbar"f>><"table-responsive"tr><"row"<"col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start"i><"col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end"p>>',
                        ajax: {
                            url: '{{url('dp/general/table/get-detail')}}',
                            data: function (d) {
                                return $.extend(d, {table_name: refTable});
                            }
                        },
                        columns: columns
                    });
                },
                error: function (response) {
                },
                complete: function () {
                }
            })
        }

        const pickParam = (data) => {
            var $tab = $('#workflow-tab-content > .tab-pane[data-index="' + clickedTab + '"]');
            var $tr = $($tab).find('[id^="param-tab-line-"] > tbody tr[data-index="' + clickedParam + '"]');
            var type = $tr.find('[id$="type"]').val();
            var column_name = refColumn;
            var column_value = refValue;

            if(type == 'value'){
                $tr.find('[data-id="value"]').val(data[column_name]);
                $tr.find('[data-id="value_name"]').val(data[column_value]);
                $('#modal-param').modal('hide');
            } else if(type == 'multivalue'){
                exist = false;
                $tr.find('.multi-id-div input').each(function (i, e) {
                    if (data[column_name] == $(e).val()) {
                        toastr.info('Already picked.');
                        exist = true;
                        return false;
                    }
                });

                if (exist) return;

                $tr.find('.custom-input').append('<span class="badge badge-primary">' + data[column_value] + '&nbsp;<i class="fa fa-times" aria-hidden="true" onclick="(removeMulti('+clickedTab+' , '+clickedParam+' ,\'' + data.id + '\'));$(this).closest(\'span\').remove()"></i></span');
                $tr.find('.multi-id-div').append('<input class="multi-id" type="hidden" name="multi-param['+clickedTab+']['+clickedParam+'][value][]" value="' + data[column_name] + '">');
                $tr.find('.multi-id-div').append('<input class="multi-id" type="hidden" name="multi-param['+clickedTab+']['+clickedParam+'][value_name][]" value="' + data[column_value] + '">');
            }
        }

        $(document).ready(function(){
            renumberLine();
            checkTypeAllLine();
            checkTypeAllParam();
        })
    </script>
@endpush
