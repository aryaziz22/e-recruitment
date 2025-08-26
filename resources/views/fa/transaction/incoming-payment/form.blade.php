<x-app-layout>
    <div class="container">
        <div class="grid gap-5 lg:gap-7.5">
            <div class="card card-grid min-w-full">
                <div class="card-header flex-wrap gap-2">
                    <h3 class="card-title">
                    {{ $title }}
                    </h3>
                    <div class="flex flex-wrap gap-2 lg:gap-5">
                        <div class="flex">
                            <a class="btn btn-sm btn-light" href="{{'/fa/transaction/incoming-payment'}}">
                            Back To Index
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body grid gap-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="left-side">
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Document No.
                                </label>
                                <input class="input" id="code" name="code" type="text" value="{{$type=='create' ? '' : 'P-SF16G71DG1DG18D1'}}" disabled>
                            </div>
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Customer
                                </label>
                                <div class="input-group w-full mt-2.5">
                                    <input class="input open_modal_customer" placeholder="customer" name="customer" id="customer" type="text" value="{{$type=='create' ? '' : 'Homastas Pamekasan'}}" data-id="customer" data-modal-toggle="#modal_customer" {{$type=='view' ? 'disabled' : 'readonly'}}>
                                    <span class="btn btn-icon btn-icon-lg btn-input btn-light open_modal_customer" title="select" data-modal-toggle="#modal_customer" data-id="customer" {{$type=='view' ? 'disabled' : ''}}>
                                        <i class="ki-filled ki-magnifier"></i>
                                    </span>
                                    <span class="btn btn-icon btn-icon-lg btn-input btn-danger" title="delete" id="delete-customer" {{$type=='view' ? 'disabled' : ''}}>
                                        <i class="ki-filled ki-trash"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Bank Account
                                </label>
                                <div class="input-group w-full mt-2.5">
                                    <input class="input open_modal_bank" placeholder="Bank Account" name="bank" id="bank" type="text" value="{{$type=='create' ? '' : 'BCA'}}" data-id="bank" data-modal-toggle="#modal_bank" {{$type=='view' ? 'disabled' : 'readonly'}}>
                                    <span class="btn btn-icon btn-icon-lg btn-input btn-light open_modal_bank" title="select" data-modal-toggle="#modal_bank" data-id="bank" {{$type=='view' ? 'disabled' : ''}}>
                                        <i class="ki-filled ki-magnifier"></i>
                                    </span>
                                    <span class="btn btn-icon btn-icon-lg btn-input btn-danger" title="delete" id="delete-bank" {{$type=='view' ? 'disabled' : ''}}>
                                        <i class="ki-filled ki-trash"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Description
                                </label>
                                <textarea class="input py-3" id="description" name="description" type="text" {{$type=='view' ? 'disabled' : ''}}>{{$type=='create' ? '' : 'description tes'}}</textarea>
                            </div>
                        </div>
                        <div class="right-side">
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Document Date
                                </label>
                                <input class="input" id="document_date" name="document_date" type="date" value="{{$type=='create' ? '' : '2025-04-11'}}" {{$type=='view' ? 'disabled' : ''}}>
                            </div>
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Posting Date
                                </label>
                                <input class="input" id="posting_date" name="posting_date" type="date" value="{{$type=='create' ? '' : '2025-04-11'}}" {{$type=='view' ? 'disabled' : ''}}>
                            </div>
                        </div>
                    </div>
                    <div class="gap-2.5 px-5 mt-2.5">
                        <div class="tabs mb-5" data-tabs="true">
                            <button class="tab active" data-tab-toggle="#nav-incoming_payment">
                                Incoming Payment
                            </button>
                            <button class="tab" data-tab-toggle="#nav-gl_account">
                                GL Account
                            </button>
                        </div>
                        <div class="" id="nav-incoming_payment">
                            <div class="flex gap-2.5 px-5 mt-2.5">
                                <button class="btn btn-light" id="add-line" {{$type=='view' ? 'disabled' : ''}}>
                                    <i class="ki-filled ki-plus"></i> Add Line
                                </button>
                            </div>
                            <div class="flex gap-2.5 px-5 mt-2.5 mb-2.5 scrollable-x-auto">
                                <table id="table-detail-line" class="table table-auto table-border overflow-x-scroll">
                                    <thead>
                                        <th class="min-w-[100px]">No</th>
                                        <th class="min-w-[200px]">Billing No</th>
                                        <th class="min-w-[200px]">Billing Amount</th>
                                        <th class="min-w-[120px]">Paid Amount</th>
                                        <th class="min-w-[120px]">Remaining Amount</th>
                                        <th class="min-w-[120px]">Amount</th>
                                        <th class="min-w-[120px]">Note</th>
                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @if($type != 'create')
                                        <tr data-index="1">
                                            <td id="no">1</td>
                                            <td>
                                                <input class="input open_modal_billing" placeholder="-" name="billing" id="billing1" data-index="1" type="text" value="{{$type=='create' ? '' : 'B-HD28FH82HF2IBCN'}}" data-modal-toggle="#modal_material" {{$type=='view' ? 'disabled' : 'readonly'}}>
                                            </td>
                                            <td><input class="input" id="billing_amount1" name="billing_amount" type="text" value="{{$type=='create' ? '' : '90000'}}" disabled></td>
                                            <td><input class="input paid_amount" id="paid_amount1" name="paid_amount" type="text" value="{{$type=='create' ? '' : '90000'}}" disabled></td>
                                            <td><input class="input remaining_amount" id="remaining_amount1" name="remaining_amount" type="text" value="{{$type=='create' ? '' : '90000'}}"></td>
                                            <td><input class="input amount" id="amount1" name="amount" type="text" value="{{$type=='create' ? '' : '10000'}}" data-index="1" {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input" id="note1" name="note" type="text" value="{{$type=='create' ? '' : 'line note'}}" {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td></td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="hidden" id="nav-gl_account">
                            <div class="flex gap-2.5 px-5 mt-2.5">
                                <button class="btn btn-light" id="add-line-gl" {{$type=='view' ? 'disabled' : ''}}>
                                    <i class="ki-filled ki-plus"></i> Add Line
                                </button>
                            </div>
                            <div class="flex gap-2.5 px-5 mt-2.5 mb-2.5 scrollable-x-auto">
                                <table id="table-detail-gl" class="table table-auto table-border">
                                    <thead>
                                        <th class="min-w-[100px]">No</th>
                                        <th class="min-w-[200px]">Assigment</th>
                                        <th class="min-w-[120px]">Account Type</th>
                                        <th class="min-w-[120px]">GL Account</th>
                                        <th class="min-w-[120px]">Debit</th>
                                        <th class="min-w-[120px]">Credit</th>
                                        <th class="min-w-[120px]">Description</th>
                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @if($type != 'create')
                                        <tr data-index="1">
                                            <td id="no">1</td>
                                            <td><input class="input" id="assigment1" name="assigment" type="text" value="{{$type=='create' ? '' : 'UD82HD28IH'}}"  {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input" id="account_type1" name="account_type" type="text" value="{{$type=='create' ? '' : 'ASSET'}}"  {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td>
                                                <input class="input open_modal_coa" placeholder="-" name="coa" id="coa1" data-index="1" type="text" data-modal-toggle="#modal_coa" value="{{$type=='create' ? '' : 'ASSET'}}"  {{$type=='view' ? 'disabled' : ''}}>
                                            </td>
                                            <td><input class="input debit" id="debit1" name="debit" type="text" data-index="1" value="{{$type=='create' ? '' : '10000'}}"   {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input credit" id="credit1" name="credit" type="text" data-index="1" value="{{$type=='create' ? '' : '10000'}}"  {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input description" id="description1" name="description" type="text" data-index="1" value="{{$type=='create' ? '' : 'TES DESC'}}"  {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td></td>
                                        </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="left-side">
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Document Status
                                </label>
                                <input class="input" id="doc_status" name="doc_status" type="text" value="{{$type=='create' ? '' : 'Draft'}}" disabled>
                            </div>
                        </div>
                        <div class="right-side">
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Grand Total
                                </label>
                                <input class="input" id="total" name="total" type="text" value="{{$type=='create' ? '' : '28000'}}" disabled>
                            </div>
                        </div>
                    </div>

                    @if($type != 'view')
                    <div class="flex justify-end gap-2.5 px-5 mb-2.5">
                        <button class="btn btn-primary">
                        Save
                        </button>
                    </div>
                    @endif
                </div>

                {{-- Modal Billing --}}
                <div class="modal" data-modal="true" id="modal_billing">
                    <div class="modal-content modal-center-y" style="max-width: 800px">
                        <div class="modal-header border-b-0">
                            <h3 class="modal-title">
                                Modal Billing
                            </h3>
                            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true" id="close-modal-billing">
                                <i class="ki-outline ki-cross">
                                </i>
                            </button>
                        </div>
                        <input class="input" id="index_item" name="index_item" type="hidden">
                        {{-- table disini --}}
                        <div data-datatable="true" data-datatable-state-save="false" id="team_crew_table">
                            <div class="scrollable-x-auto">
                                <table id="table1" class="table table-auto table-border" data-datatable-table="true">
                                    <thead>
                                        <tr>
                                            <th class="min-w-[100px]">
                                                <span class="sort asc">
                                                    <span class="sort-label font-normal text-gray-700">
                                                        Document No.
                                                    </span>
                                                    <span class="sort-icon">
                                                    </span>
                                                </span>
                                            </th>
                                            <th class="min-w-[100px]">
                                                <span class="sort asc">
                                                    <span class="sort-label font-normal text-gray-700">
                                                        Document Date
                                                    </span>
                                                    <span class="sort-icon">
                                                    </span>
                                                </span>
                                            </th>
                                            <th class="min-w-[100px]">
                                                <span class="sort asc">
                                                    <span class="sort-label font-normal text-gray-700">
                                                        Description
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
                                                    B-HD28FH82HF2IBCN
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-04-10
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Tes Description
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_billing" title="Select" data-name="B-HD28FH82HF2IBCN">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    B-OWJF02U9F2JF01M
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-04-10
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Tes Description
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_billing" title="Select" data-name="B-OWJF02U9F2JF01M">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr><tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    B-UFNB92HGF8FB2I9
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-04-10
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Tes Description
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_billing" title="Select" data-name="B-UFNB92HGF8FB2I9">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr><tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    B-JHANIN9292B1H0M
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-04-10
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Tes Description
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_billing" title="Select" data-name="B-JHANIN9292B1H0M">
                                                        <i class="ki-filled ki-check-squared"></i>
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
                                    <div class="pagination" data-datatable-pagination="true"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Bank --}}
                <div class="modal" data-modal="true" id="modal_bank">
                    <div class="modal-content modal-center-y" style="max-width: 800px">
                        <div class="modal-header border-b-0">
                            <h3 class="modal-title">
                                Modal Bank
                            </h3>
                            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true" id="close-modal-bank">
                                <i class="ki-outline ki-cross">
                                </i>
                            </button>
                        </div>
                        {{-- table disini --}}
                        <div data-datatable="true" data-datatable-state-save="false" id="team_crew_table">
                            <div class="scrollable-x-auto">
                                <table id="table1" class="table table-auto table-border" data-datatable-table="true">
                                    <thead>
                                        <tr>
                                            <th class="min-w-[100px]">
                                                <span class="sort asc">
                                                    <span class="sort-label font-normal text-gray-700">
                                                        Code
                                                    </span>
                                                    <span class="sort-icon">
                                                    </span>
                                                </span>
                                            </th>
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
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    014
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    BCA
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_bank" title="Select" data-name="BCA">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    008
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Mandiri
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_bank" title="Select" data-name="Mandiri">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    002
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    BRI
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_bank" title="Select" data-name="BRI">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    009
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    BNI
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_bank" title="Select" data-name="BNI">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    016
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Maybank
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_bank" title="Select" data-name="Maybank">
                                                        <i class="ki-filled ki-check-squared"></i>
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
                                    <div class="pagination" data-datatable-pagination="true"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal Customer --}}
                <div class="modal" data-modal="true" id="modal_customer">
                    <div class="modal-content modal-center-y" style="max-width: 800px">
                        <div class="modal-header border-b-0">
                            <h3 class="modal-title">
                                Modal Customer
                            </h3>
                            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true" id="close-modal-customer">
                                <i class="ki-outline ki-cross">
                                </i>
                            </button>
                        </div>
                        {{-- table disini --}}
                        <div data-datatable="true" data-datatable-state-save="false" id="team_crew_table">
                            <div class="scrollable-x-auto">
                                <table id="table1" class="table table-auto table-border" data-datatable-table="true">
                                    <thead>
                                        <tr>
                                            <th class="min-w-[100px]">
                                                <span class="sort asc">
                                                    <span class="sort-label font-normal text-gray-700">
                                                        Code
                                                    </span>
                                                    <span class="sort-icon">
                                                    </span>
                                                </span>
                                            </th>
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
                                                        Description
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
                                                    P002
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Sentosa Mart
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Minimarket grosir
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_customer" title="Select" data-name="Sentosa Mart" data-alamat="Jl. Sudirman No. 45">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    P003
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Sumber Rezeki
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Pelanggan loyal
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_customer" title="Select" data-name="Sumber Rezeki" data-alamat="Jl. Ahmad Yani No. 12">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    P005
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Indah Grosir
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Grosir produk sehari-hari
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_customer" title="Select" data-name="Indah Grosir" data-alamat="Jl. Kartini No. 20">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    P007
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Super Mart
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Minimarket dengan harga terjangkau
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_customer" title="Select" data-name="Super Mart" data-alamat="Jl. Kenanga No. 15">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    P008
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Rahmat Bersama
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Pelanggan setia
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_customer" title="Select" data-name="Rahmat Bersama" data-alamat="Jl. Cempaka No. 22">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    P010
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Harapan Baru
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Pelanggan reguler
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_customer" title="Select" data-name="Harapan Baru" data-alamat="Jl. Anggrek No. 9">
                                                        <i class="ki-filled ki-check-squared"></i>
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
                                    <div class="pagination" data-datatable-pagination="true"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modal CoA --}}
                <div class="modal" data-modal="true" id="modal_coa">
                    <div class="modal-content modal-center-y" style="max-width: 800px">
                        <div class="modal-header border-b-0">
                            <h3 class="modal-title">
                                Modal CoA
                            </h3>
                            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true" id="close-modal-coa">
                                <i class="ki-outline ki-cross">
                                </i>
                            </button>
                        </div>
                        {{-- table disini --}}
                        <div data-datatable="true" data-datatable-state-save="false" id="team_crew_table">
                            <div class="scrollable-x-auto">
                                <input class="input" id="index_item" name="index_item" type="hidden">
                                <table id="table1" class="table table-auto table-border" data-datatable-table="true">
                                    <thead>
                                        <tr>
                                            <th class="min-w-[100px]">
                                                <span class="sort asc">
                                                    <span class="sort-label font-normal text-gray-700">
                                                        Account Code
                                                    </span>
                                                    <span class="sort-icon">
                                                    </span>
                                                </span>
                                            </th>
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
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    1000000000
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    ASSET
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_coa" title="Select" data-name="ASSET">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    1100000000
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Aset Lancar
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_coa" title="Select" data-name="Aset Lancar">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    1101000000
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Kas dan setara kas
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_coa" title="Select" data-name="Kas dan setara kas">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    1101100000
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Kas
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_coa" title="Select" data-name="Kas">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    1101111001
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Kas Tunai Rupiah - KP
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_coa" title="Select" data-name="Kas Tunai Rupiah - KP">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    1101122001
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Kas Tunai Valas - KP
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_coa" title="Select" data-name="Kas Tunai Valas - KP">
                                                        <i class="ki-filled ki-check-squared"></i>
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
                                    <div class="pagination" data-datatable-pagination="true"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>


            </div>
        </div>
    </div>

    @push('scripts')
    <script>

        // Renumbering
        let renumber = function(table) {
            let index = 1;
            $(table + " tbody tr").each(function() {
                $(this)
                .find("#no")
                .html(index);
                index++;
            });
        }

        // Customer
        $(document).on('click', '.pick_customer', function(){
            let name = $(this).data('name');
            let alamat = $(this).data('alamat');

            $('#customer').val(name);
            $('#close-modal-customer').trigger('click');
        });

        $('#delete-customer').click(function(){
            $('#customer').val('');
        })

        // Bank
        $(document).on('click', '.pick_bank', function(){
            let name = $(this).data('name');

            $('#bank').val(name);
            $('#close-modal-bank').trigger('click');
        });

        $('#delete-bank').click(function(){
            $('#bank').val('');
        })

        // Add Line
        let i = 0;
        $('#add-line').click(function(){
            let html = `
                <tr data-index="`+i+`">
                    <td id="no"></td>
                    <td>
                        <input class="input open_modal_billing" placeholder="-" name="billing" id="billing`+i+`" data-index="`+i+`" type="text" data-modal-toggle="#modal_billing" {{$type=='view' ? 'disabled' : ''}}>
                    </td>
                    <td><input class="input" id="billing_amount`+i+`" name="billing_amount" type="text" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input paid_amount" id="paid_amount`+i+`" name="paid_amount" type="text" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input remaining_amount" id="remaining_amount`+i+`" name="remaining_amount" type="text" data-index="`+i+`" disabled></td>
                    <td><input class="input amount" id="amount`+i+`" name="amount" type="text" data-index="`+i+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input note" id="note`+i+`" name="note" type="text" data-index="`+i+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td>
                        <button type="button" class="btn btn-md btn-icon btn-clear btn-danger btn-delete" title="Delete">
                            <i class="ki-filled ki-trash"></i>
                        </button>
                    </td>
                </tr>
                `;
            $('#table-detail-line tbody').append(html);
            renumber("#table-detail-line");
            i++;
            onChangeLine();
            countTotal();
            deleteDetail();
            openModalBilling();
        })

        // Billing
        function openModalBilling(){
            $('.open_modal_billing').click(function(){
                let id = $(this).data('index');
                $('#index_item').val(id);
            })
        }

        $(document).on('click', '.pick_billing', function(){
            let name = $(this).data('name');

            let id =  $('#index_item').val();

            $('#billing'+id).val(name);
            $('#close-modal-billing').trigger('click');
        });

        function onChangeLine(){
            $('.amount').change(function(){
                let id = $(this).data('index');
                countAmount(id);
                countTotal();
            })

            $('.paid_amount').change(function(){
                let id = $(this).data('index');
                countAmount(id);
                countTotal();
            })
        }

        let countAmount = function(id){
            let total = 0;
            let amount = $('#amount'+id).val();
            let paid_amount = $('#paid_amount'+id).val();

            if(amount != '' && paid_amount != ''){
                total = parseInt(amount) - parseInt(paid_amount);
            }

            $('#remaining_amount'+id).val(total);
        }

        // Add Line GL
        let s = 0;
        $('#add-line-gl').click(function(){
            let html = `
                <tr data-index="`+s+`">
                    <td id="no"></td>
                    <td><input class="input" id="assigment`+s+`" name="assigment" type="text" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input" id="account_type`+s+`" name="account_type" type="text" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td>
                        <input class="input open_modal_coa" placeholder="-" name="coa" id="coa`+s+`" data-index="`+s+`" type="text" data-modal-toggle="#modal_coa" {{$type=='view' ? 'disabled' : ''}}>
                    </td>
                    <td><input class="input debit" id="debit`+s+`" name="debit" type="text" data-index="`+s+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input credit" id="credit`+s+`" name="credit" type="text" data-index="`+s+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input description" id="description`+s+`" name="description" type="text" data-index="`+s+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td>
                        <button type="button" class="btn btn-md btn-icon btn-clear btn-danger btn-delete" title="Delete">
                            <i class="ki-filled ki-trash"></i>
                        </button>
                    </td>
                </tr>
                `;
            $('#table-detail-gl tbody').append(html);
            renumber("#table-detail-gl");
            s++;
            onChangeGL();
            countTotal();
            deleteDetail();
            openModalCoA();
        })

        // CoA
        function openModalCoA(){
            $('.open_modal_coa').click(function(){
                let id = $(this).data('index');
                console.log('click ' + id);
                $('#index_item').val(id);
            })
        }

        $(document).on('click', '.pick_coa', function(){
            let name = $(this).data('name');

            let id =  $('#index_item').val();

            $('#coa'+id).val(name);
            $('#close-modal-coa').trigger('click');
            countAmount(id);
            countTotal();
        });

        function onChangeGL(){
            $('.debit').change(function(){
                let id = $(this).data('index');
                countTotal();
            })

            $('.credit').change(function(){
                let id = $(this).data('index');
                countTotal();
            })
        }

        function deleteDetail(){
            $('.btn-delete').click(function(){
                $(this).parent().parent().remove();
                renumber("#table-detail-gr");
                renumber("#table-detail-gl");
                countTotal();
            })
        }

        let countTotal = function(){
            let debitTot = 0;
            let creditTot = 0;
            let remainingAmountTot = 0;

            $('.debit').each(function(){
                let val = $(this).val();
                if(val){
                    debitTot += parseInt(val);
                }
            })

            $('.credit').each(function(){
                let val = $(this).val();
                if(val){
                    creditTot += parseInt(val);
                }
            })

            $('.remaining_amount').each(function(){
                let val = $(this).val();
                if(val){
                    remainingAmountTot += parseInt(val);
                }
            })

            let total = debitTot + creditTot + remainingAmountTot;
            $('#total').val(total);
        }

        // Add File
        let j = 1;
        $('#add-file').click(function(){
            let html = `<input class="input file mt-2.5" id="file0" name="file0" type="file">`;
            $('#div-file').append(html);
            j++;
        })

    </script>
    @endpush
</x-app-layout>
