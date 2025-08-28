<x-app-layout>
    <div class="container">
        <div class="grid gap-5 lg:gap-7.5">
            <div class="card card-grid min-w-full">
                <div class="card-header flex-wrap gap-2">
                    <h3 class="card-title font-medium text-sm">
                    {{ $title }}
                    </h3>
                    <div class="flex flex-wrap gap-2 lg:gap-5">
                        <div class="flex">
                            <label class="input input-sm">
                                <i class="ki-filled ki-magnifier">
                                </i>
                                <input data-datatable-search="#team_crew_table" placeholder="Search accounts" type="text" value=""/>
                            </label>
                        </div>
                        <div class="flex">
                            <a class="btn btn-sm btn-primary" href="{{'/fa/setting/account/create'}}">
                                Add Data
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div data-datatable="true" data-datatable-state-save="false" id="team_crew_table">
                        <div class="scrollable-x-auto">
                            <table id="table1" class="table table-auto table-border" data-datatable-table="true">
                                <thead>
                                    <tr>
                                        <th class="min-w-[100px]">
                                            <span class="sort asc">
                                                <span class="sort-label font-normal text-gray-700">
                                                    Name
                                                </span>
                                                <span class="sort-icon">
                                                </span>
                                            </span>
                                        </th>
                                        <th class="min-w-[100px]">
                                            <span class="sort asc">
                                                <span class="sort-label font-normal text-gray-700">
                                                    COA
                                                </span>
                                                <span class="sort-icon">
                                                </span>
                                            </span>
                                        </th>
                                        <th class="min-w-[100px]">
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Retained Earning Account
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                ASSET
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Current Year Earning Account
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                ASSET
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Account Payroll
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                ASSET
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Account Tax Debt
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Kas
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Bank Fee Account
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Kas
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Clearing Movement
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Kas
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Retained Earning Account
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                ASSET
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Current Year Earning Account
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                ASSET
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Account Payroll
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                ASSET
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Account Tax Debt
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Kas
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Bank Fee Account
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Kas
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Clearing Movement
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                Kas
                                            </div>
                                        </td>
                                        <td>
                                            <div class="flex flex-wrap gap-2.5 mb-2">
                                                <a class="btn btn-sm btn-icon btn-clear btn-primary" title="View" href="{{'/fa/setting/account/view/1'}}">
                                                    <i class="ki-filled ki-search-list">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-warning" title="Edit" href="{{'/fa/setting/account/edit/1'}}">
                                                    <i class="ki-filled ki-notepad-edit">
                                                    </i>
                                                </a>
                                                <a class="btn btn-sm btn-icon btn-clear btn-danger" title="Delete">
                                                    <i class="ki-filled ki-trash">
                                                    </i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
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
        </div>
    </div>
    @push('scripts')
    <script>
        // https://keenthemes.com/metronic/tailwind/docs/components/datatable


        // const apiUrl = 'https://yourapirul';
        // const element = document.querySelector('#table1');

        // const dataTableOptions = {
        //     apiEndpoint: apiUrl,
        //     pageSize: 5,
        //     columns: {
        //         status: {
        //             title: 'Status',
        //             render: (item) => {
        //                 return `
        //                     <span class="badge badge-dot size-2 ${item}">
        //                     </span>
        //                 `;
        //             },
        //             createdCell(cell) {
        //                 cell.classList.add('text-center');
        //             },
        //         },
        //         ipAddress: {
        //             title: 'IP Address',
        //         },
        //         lastSession: {
        //             title: 'Last Session',
        //         },
        //         label: {
        //             title: 'Label',
        //         },
        //         method: {
        //             title: 'Method',
        //         },
        //     },
        // };
        // const dataTable = new KTDataTable(element, dataTableOptions);
    </script>
    @endpush
</x-app-layout>