@php
    $varname = $varname ?? \App\Http\Controllers\Utils\ViewUtil::dashesToCamelCase($id ?? 'grid');
@endphp
<div id="{{ $id ?? '' }}">
    <div class="scrollable-x-auto">
        <table class="table table-auto table-border {{$class ?? ''}}" data-datatable-table="true">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                    <th
                        @if (!is_array($column))
                            {{-- data-datatable-column="{{$column}}" --}}
                            class="min-w-[100px]">
                            <span class="sort asc">
                                <span class="sort-label font-normal text-gray-700">{{thHeader($model, $column)}}</span>
                                <span class="sort-icon"></span>
                            </span>
                        @else
                            {{-- @if (isset($column['data']))
                            data-datatable-column="{{$column['data']}}"
                            @elseif (isset($column['name']))
                            data-datatable-column="{{$column['name']}}"
                            @endif --}}
                            class="{{ isset($column['minWidth']) ? 'min-w-['.$column['minWidth'].'px]' : ''}} {{ isset($column['maxWidth']) ? 'max-w-['.$column['maxWidth'].'px]' : ''}}">
                            <span class="sort asc">
                                <span class="sort-label font-normal text-gray-700">
                                    {{thHeader($model, $column)}}
                                </span>
                                @if (isset($column['sortable']))
                                <span class="sort-icon">
                                </span>
                                @endif
                            </span>
                        @endif
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <div class="card-footer justify-center md:justify-between flex-col md:flex-row gap-5 text-gray-600 text-2sm font-medium">
        <div class="flex items-center gap-2 order-2 md:order-1">
            Show
            <select class="select select-sm w-16" data-datatable-size="true" name="perpage">
            </select>
            per page
        </div>
        <div class="flex items-center gap-4 order-1 md:order-2">
            <span data-datatable-info="true">
            </span>
            <div class="pagination" data-datatable-pagination="true">
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        const {{ $varname . 'Element' }} = document.querySelector('#{{ $id ?? '' }}');

        const {{ $varname . 'dataTableOptions' }} = {
            apiEndpoint: '{{$url ?? ''}}',
            requestMethod: '{{ $method ?? 'GET' }}',
            requestHeaders: {
                'Content-Type': 'application/json',
            },
            pageSize: {{ $lengthMenu ?? 5 }},
            @if (isset($lengthMenus))
            pageSizes: {{$lengthMenus}},
            @endif
            columns: {
                @foreach ($columns as $column)
                @if (!is_array($column))
                    {{$column}}: {
                        title: '{{ thHeader($model, $column) }}',
                    },
                @else
                    @if (!isset($column['type']))
                        @if (isset($column['attr']))
                        {{$column['attr']}}: {
                            title: '{{ thHeader($model, $column) }}',
                            @if (isset($column['class']))
                            createdCell(cell) {
                                cell.classList.add('{{$column['class']}}');
                            },
                            @endif
                        },
                        @elseif (isset($column['data']))
                        {{$column['data']}}: {
                            title: '{{ thHeader($model, $column) }}',
                            render: (item, full) => {
                                return item.{{$column['name']}}
                            },
                            @if (isset($column['class']))
                            createdCell(cell) {
                                cell.classList.add('{{$column['class']}}');
                            },
                            @endif
                        },
                        @else
                        {{$column['name']}}: {
                            title: '{{ thHeader($model, $column) }}',
                            @if (isset($column['class']))
                            createdCell(cell) {
                                cell.classList.add('{{$column['class']}}');
                            },
                            @endif
                        },
                        @endif
                    @elseif($column['type'] == 'button')
                    {{strtolower($column['header'])}}: {
                        title: '{{ thHeader($model, $column) }}',
                        render: (item, full) => {
                            let buttons = '';
                            @if (isset($column['buttons']))
                                @foreach ($column['buttons'] as $button)
                                    @if (isset($button['visible']))
                                        if(full.{{$button['visible']}}){
                                    @endif
                                    buttons += '{!! isset($button['url']) ? '<a' : '<button type="button" ' !!} {!! isset($button['ext']) ? \App\Http\Controllers\Utils\ViewUtil::HtmlAttrExtra($button['ext']) : '' !!} '
                                    + ' href="{!! $button['url'] ?? '#' !!}" '
                                    @if (isset($button['tooltip']))
                                        + ' title="{{$button['tooltip']}}" '
                                    @endif
                                    + ' class="btn {{isset($button['icon']) ? 'btn-icon' : ''}} {{$button['class'] ?? ''}}"> '+
                                        ' <i class="fa {{$button['icon'] ?? ''}}"></i> {{$button['text'] ?? ''}}{!! isset($button['url']) ? '</a>' : '</button>' !!} ';
                                    @if (isset($button['visible']))
                                        }
                                    @endif
                                @endforeach
                            @endif
                            return buttons
                        },
                        @if (isset($column['class']))
                        createdCell(cell) {
                            cell.classList.add('{{$column['class']}}');
                        },
                        @endif
                    },
                    @elseif($column['type'] == 'raw')
                    {{strtolower($column['attr'])}}: {
                        title: '{{ thHeader($model, $column) }}',
                        render: {!!$column['render']!!},
                        @if (isset($column['class']))
                        createdCell(cell) {
                            cell.classList.add('{{$column['class']}}');
                        },
                        @endif
                    },
                    @endif
                @endif
                @endforeach
            }
        };
        const {{ $varname }} = new KTDataTable({{ $varname . 'Element'}}, {{ $varname . 'dataTableOptions' }});
    </script>
@endpush
