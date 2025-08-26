@php
    $varname = $varName ?? \App\Http\Controllers\Utils\ViewUtil::dashesToCamelCase($id ?? 'grid');
@endphp
<style>
    /* div.dataTables_wrapper {
        width: 950px;
        margin: 0 auto;
    }

    @media only screen and (min-width: 1400px) {
        div.dataTables_wrapper {
            width: 1526px;ffb22b
        }
    } */

    /*th {background-color: #FFF; font-weight:500; color:#000000;}*/
    table:not(.jexcel) tbody tr:nth-child(odd) {background-color: #cfd0d030}
    tr.selected{background-color:#cfc7f7 !important}
</style>
<div class="table-responsive">
    <table
            {!! isset($ext) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($ext) : '' !!}
            id="{{ $id ?? '' }}"
            class="table table-hover table-bordered {{$class ?? ''}}"
            style="width: 100%;">
        <thead>
            <tr>
                @foreach($columns as $column)
                    @php
                        $visible = true;
                        if(is_array($column) && isset($column['visible']) && !$column['visible']) $visible = false;
                    @endphp
                    @if($visible)
                    <th style="{{$thstyle ?? ''}}">{{ thHeader($model, $column) }}</th>
                    @endif
                @endforeach
            </tr>
        </thead>

    </table>
</div>
@push('js')
<script>
    var {{$varname}};
    var {{$varname . 'Data'}};
    $(document).ready(function () {
        {{$varname . 'Data'}} =
        {
            filter:{
                @if(isset($filter))
                @foreach($filter as $key => $f)
                    {{$key .':'. $f . ','}}
                @endforeach
                @endif
            }
        }
        ;
        // var {{$varname . 'Data.filter' }} = {};
        {{$varname}} =
        $('#{{$id ?? ''}}').DataTable({
            // "scrollX": true,
            searchDelay: 1500,
            responsive: true,
            serverSide: true,
            processing: true,
            dom: '<"row mb-2"<"col-sm-6 d-flex align-items-center justify-conten-start dt-toolbar"B><"col-sm-6 d-flex align-items-center justify-content-end dt-toolbar"f>><"table-responsive"tr><"row"<"col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start"i><"col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end"p>>',
            // dom: '<"d-sm-flex gap-2 gap-md-5 align-items-center"<"flex-row-fluid gap-5"B><"justify-content-end"f>>t<"row"<"col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start"i><"col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end"p>>',
            // dom: 'Bfrtip',
            @if (isset($state))
            stateSave: {{$state}},
            @endif
            buttons: [
                {
                    extend:    'csvHtml5',
                    text:      '<i style="font-size:25px"  class="fa fa-file-alt"></i>',
                    titleAttr: 'CSV'
                },
                {
                    extend:    'pdfHtml5',
                    text:      '<i style="font-size:25px"  class="fas fa-file-pdf"></i>',
                    titleAttr: 'PDF',
                    action: exportanyar
                },
                {
                    extend: 'excel',
                    text:      '<i  style="font-size:25px"  class="fas fa-file-excel"></i>',
                    titleAttr: 'EXCEL',
                    action: newExportAction
                },
            ],
            order: [],
            ajax: {
                url: '{{$url ?? ''}}',
                data: function (d) {
                    return $.extend(d, {{$varData ?? $varname. 'Data'}});
                }
            },
            columns: [
                    @foreach($columns as $column)
                    @php
                        $visible = true;
                        if(is_array($column) && isset($column['visible']) && !$column['visible']) $visible = false;
                    @endphp
                    @if(!is_array($column))
                {
                    data: '{{$column}}', name: '{{$column}}', defaultContent: '-'
                },
                    @else
                    @if($visible)
                    @if(!isset($column['type']))
                    @if(isset($column['attr']))
                {
                    data: '{{$column['attr']}}', name: '{{$column['attr']}}', defaultContent: '-'
                        @if(isset($column['class']))
                            , className: "{{$column['class']}}"
                        @endif
                },
                    @else
                {
                    data: '{{$column['data']}}', name: '{{$column['name']}}', defaultContent: '-'
                    @if(isset($column['class']))
                    , className: "{{$column['class']}}"
                    @endif
					//	Add Searchable And Orderable Option By MNT 03/07/2020
					@if(isset($column['orderable']))
                    , orderable: {{$column['orderable']}}
                    @endif
					@if(isset($column['searchable']))
                    , searchable: {{$column['searchable']}}
                    @endif
                },
                @endif
                    @elseif($column['type'] == 'button')
                {
                    data: null, className: 'dt-body-left text-nowrap', sortable: false, render: function (data, type, full) {
                    var button = '';
                    @if(isset($column['buttons']))
                            @foreach($column['buttons'] as $key => $button)
                            @if(isset($button['visible']))
                                if (full.{{$button['visible']}}) {
                            @endif
                                    button += '<a {!! isset($button['ext']) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($button['ext']) : '' !!} '
                                    + ' href="{!! $button['url'] ?? 'javascript:void(0)' !!}" '
                                    + ' id="btn-{{$id}}-{{$key}}" '
                                    @if(isset($button['tooltip']))
                                    + ' data-bs-toggle="tooltip" data-placement="top" title="{{$button['tooltip']}}" '
                                    @endif
                                    + ' class="btn btn-sm btn-icon {{$button['class'] ?? ''}}"> '+
                                        ' <i class="{{$button['icon'] ?? ''}}"></i> {{$button['text'] ?? ''}}</a> ';
                            @if(isset($button['visible']))
                                }
                            @endif
                    @endforeach
                    @endif
                        return button;
                }
                },
                @elseif($column['type'] == 'raw')
                {
                    className: '{{$column['class'] ?? ''}}', sortable: {{isset($column['sortable']) && $column['sortable'] ? 'true' : 'false'}}, render: {{$column['render']}}
                },
                @endif
                @endif
                @endif
                @endforeach
            ]
            @if(isset($drawCallback))
            , drawCallback: {{$drawCallback}}
            @endif
            @if(isset($fnRowCallback))
            , fnRowCallback: {{$fnRowCallback}}
            @elseif(isset($inputcomponent) && isset($selecteddatacolumn))
            , fnRowCallback: function( nRow, aData, iDisplayIndex, iDisplayIndexFull ) {
                            $(`#{{$inputcomponent}}-id input`).each(function (i, e) {
                                if(aData.{{$selecteddatacolumn}} == $(e).val()){
                                    $(nRow).addClass(`selected`);
                                }
                            })
                        }
            @endif
        });

        // $('#{{$id ?? ''}} tfoot th').each( function () {
        //     var title = $(this).text().toString();

        //     $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
        // });

        // DataTable
        // var table = $('#{{$id ?? ''}}').DataTable();

        // // Apply the search
        // table.columns().every( function () {
        //     var that = this;
        //     $(this.footer()).closest('tfoot').css('display','table-header-group');
        //     $( 'input', this.footer() ).on( 'keyup change', function () {
        //         if ( that.search() !== this.value ) {
        //             that
        //                 .search( this.value )
        //                 .draw();
        //         }
        //     } );
        // } );
    });

    var oldExportAction = function (self, e, dt, button, config) {
        if (button[0].className.indexOf('buttons-excel') >= 0) {
            if ($.fn.dataTable.ext.buttons.excelHtml5.available(dt, config)) {
                $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config);
            }
            else {
                $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
            }
        } else if (button[0].className.indexOf('buttons-print') >= 0) {
            $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
        }
    };

    var newExportAction = function (e, dt, button, config) {
        var self = this;
        var oldStart = dt.settings()[0]._iDisplayStart;

        AtrBlockUI.block('#{{$id ?? ''}}')
        dt.one('preXhr', function (e, s, data) {
            // Just this once, load all data from the server...
            data.start = 0;
            data.length = 2147483647;
            data.exportExcel = true;


            dt.one('preDraw', function (e, settings) {
                // Call the original action function
                oldExportAction(self, e, dt, button, config);

                dt.one('preXhr', function (e, s, data) {
                    // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                    // Set the property to what it was before exporting.
                    settings._iDisplayStart = oldStart;
                    data.start = oldStart;
                });

                // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                setTimeout(dt.ajax.reload, 0);

                // Prevent rendering of the full data to the DOM
                AtrBlockUI.unblock('#{{$id ?? ''}}')
                return false;
            });
        });

        // Requery the server with the new one-time export settings
        dt.ajax.reload();
    };



    function exportanyar(e, dt, button, config) {
        var self = this;
        var oldStart = dt.settings()[0]._iDisplayStart;
        dt.one('preXhr', function (e, s, data) {
            // Just this once, load all data from the server...
            data.start = 0;
            data.length = 2147483647;
            dt.one('preDraw', function (e, settings) {
                // Call the original action function
                if (button[0].className.indexOf('buttons-copy') >= 0) {
                    $.fn.dataTable.ext.buttons.copyHtml5.action.call(self, e, dt, button, config);
                } else if (button[0].className.indexOf('buttons-excel') >= 0) {
                    $.fn.dataTable.ext.buttons.excelHtml5.available(dt, config) ?
                        $.fn.dataTable.ext.buttons.excelHtml5.action.call(self, e, dt, button, config) :
                        $.fn.dataTable.ext.buttons.excelFlash.action.call(self, e, dt, button, config);
                } else if (button[0].className.indexOf('buttons-csv') >= 0) {
                    $.fn.dataTable.ext.buttons.csvHtml5.available(dt, config) ?
                        $.fn.dataTable.ext.buttons.csvHtml5.action.call(self, e, dt, button, config) :
                        $.fn.dataTable.ext.buttons.csvFlash.action.call(self, e, dt, button, config);
                } else if (button[0].className.indexOf('buttons-pdf') >= 0) {
                    $.fn.dataTable.ext.buttons.pdfHtml5.available(dt, config) ?
                        $.fn.dataTable.ext.buttons.pdfHtml5.action.call(self, e, dt, button, config) :
                        $.fn.dataTable.ext.buttons.pdfFlash.action.call(self, e, dt, button, config);
                } else if (button[0].className.indexOf('buttons-print') >= 0) {
                    $.fn.dataTable.ext.buttons.print.action(e, dt, button, config);
                }
                dt.one('preXhr', function (e, s, data) {
                    // DataTables thinks the first item displayed is index 0, but we're not drawing that.
                    // Set the property to what it was before exporting.
                    settings._iDisplayStart = oldStart;
                    data.start = oldStart;
                });
                // Reload the grid with the original page. Otherwise, API functions like table.cell(this) don't work properly.
                setTimeout(dt.ajax.reload, 0);
                // Prevent rendering of the full data to the DOM
                return false;
            });
        });
        // Requery the server with the new one-time export settings
        dt.ajax.reload();
    };
    //For Export Buttons available inside jquery-datatable "server side processing" - End


    $('#{{$id ?? ''}}').on('preXhr.dt', function ( e, settings, data ) {
        AtrBlockUI.block('#{{$id ?? ''}}')
    });

    $('#{{$id ?? ''}}').on('xhr.dt', function ( e, settings, json, xhr ) {
        AtrBlockUI.unblock('#{{$id ?? ''}}')
    });

    //$('#{{$id ?? ''}}').on('init.dt', function ( e, settings, json, xhr ) {
    //    var dtable = $('#{{$id ?? ''}}').dataTable().api();

    //    $('#{{$id ?? ''}}').siblings(".dataTables_filter").find("input").unbind() // Unbind previous default bindings--}}
    //        .bind("input", function(e) { // Bind our desired behavior--}}
                // If the length is 3 or more characters, or the user pressed ENTER, search--}}
            //    somestuff();--}}
    //            e.preventDefault();
    //            if(this.value.length >= 3 || e.keyCode == 13) {
                    // Call the API search function--}}
    //                dtable.search(this.value).draw();
    //            }
                // Ensure we clear the search if they backspace far enough--}}
    //            if(this.value == "") {
    //                dtable.search("").draw();
    //            }
    //            return;
    //        });
    //});
</script>
@endpush
