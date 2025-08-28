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
                            <a class="btn btn-sm btn-light" href="{{'/fa/transaction/payment'}}">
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
                                    Type<span class="text-danger">*</span>
                                </label>
                                <select class="select" id="type" name="type" {{$type=='view' ? 'disabled' : ''}}>
                                    <option> - Pilih -</option>
                                    <option {{$type!='create' ? 'selected' : ''}}>Internal</option>
                                    <option>External</option>
                                </select>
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
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Due Date
                                </label>
                                <input class="input" id="due_date" name="due_date" type="date" value="{{$type=='create' ? '' : '2025-04-11'}}" {{$type=='view' ? 'disabled' : ''}}>
                            </div>
                            <div class="flex items-baseline flex-wrap lg:flex-nowrap gap-2.5 px-5 mt-2.5">
                                <label class="form-label max-w-56">
                                    Term of Payment
                                </label>
                                <textarea class="input py-3" id="term_of_payment" name="term_of_payment" type="text" {{$type=='view' ? 'disabled' : ''}}>{{$type=='create' ? '' : 'description tes'}}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="gap-2.5 px-5 mt-2.5">
                        <div class="tabs mb-5" data-tabs="true">
                            <button class="tab active" data-tab-toggle="#nav-gi">
                                GI
                            </button>
                            <button class="tab" data-tab-toggle="#nav-gl_account">
                                GL Account
                            </button>
                            <button class="tab" data-tab-toggle="#nav-cost">
                                Cost
                            </button>
                        </div>
                        <div class="" id="nav-gi">
                            <div class="flex gap-2.5 px-5 mt-2.5">
                                <button class="btn btn-light open_modal_gi" id="add-line" data-modal-toggle="#modal_gi" data-id="'gi" {{$type=='view' ? 'disabled' : ''}}>
                                    <i class="ki-filled ki-plus"></i> Add GI Line
                                </button>
                            </div>
                            <div class="flex gap-2.5 px-5 mt-2.5 mb-2.5 scrollable-x-auto">
                                <table id="table-detail-gi" class="table table-auto table-border overflow-x-scroll">
                                    <thead>
                                        <th class="min-w-[100px]">No</th>
                                        <th class="min-w-[200px]">Doc No GI</th>
                                        <th class="min-w-[200px]">MR Reference</th>
                                        <th class="min-w-[120px]">Material</th>
                                        <th class="min-w-[120px]">Qty</th>
                                        <th class="min-w-[120px]">Base Price</th>
                                        <th class="min-w-[120px]">Margin</th>
                                        <th class="min-w-[120px]">Net Price</th>
                                        <th class="min-w-[120px]">Description</th>
                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @if($type != 'create')
                                        <tr data-index="1">
                                            <td id="no">1</td>
                                            <td><input class="input" id="doc_no1" name="doc_no" type="text" value="{{$type=='create' ? '' : '90000'}}" disabled></td>
                                            <td><input class="input" id="mr_reference1" name="mr_reference" type="text" value="{{$type=='create' ? '' : '90000'}}" disabled></td>
                                            <td>
                                                <input class="input open_modal_material" placeholder="-" name="material" id="material1" data-index="1" type="text" value="{{$type=='create' ? '' : 'PR-NDAHUDH81DH28H'}}" data-modal-toggle="#modal_material" {{$type=='view' ? 'disabled' : 'readonly'}}>
                                            </td>
                                            <td><input class="input qty" id="qty1" name="qty" type="text" value="{{$type=='create' ? '' : '90000'}}"></td>
                                            <td><input class="input base_price" id="base_price1" name="base_price" type="text" value="{{$type=='create' ? '' : '10000'}}" data-index="1" {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input margin" id="margin1" name="margin" type="text" value="{{$type=='create' ? '' : '8000'}}" data-index="1" {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input ner_price" id="ner_price1" name="ner_price" type="text" value="{{$type=='create' ? '' : '18000'}}" data-index="1" {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input" id="description1" name="description" type="text" value="{{$type=='create' ? '' : 'line note'}}" {{$type=='view' ? 'disabled' : ''}}></td>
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
                        <div class="hidden" id="nav-cost">
                            <div class="flex gap-2.5 px-5 mt-2.5">
                                <button class="btn btn-light" id="add-line-cost" {{$type=='view' ? 'disabled' : ''}}>
                                    <i class="ki-filled ki-plus"></i> Add Line
                                </button>
                            </div>
                            <div class="flex gap-2.5 px-5 mt-2.5 mb-2.5 scrollable-x-auto">
                                <table id="table-detail-cost" class="table table-auto table-border">
                                    <thead>
                                        <th class="min-w-[100px]">No</th>
                                        <th class="min-w-[200px]">Doc No PR</th>
                                        <th class="min-w-[120px]">Amount</th>
                                        <th class="min-w-[120px]">Margin</th>
                                        <th class="min-w-[120px]">Net Amount</th>
                                        <th class="min-w-[120px]">Remaining Amount</th>
                                        <th class="min-w-[120px]">Description</th>
                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @if($type != 'create')
                                        <tr data-index="1">
                                            <td id="no">1</td>
                                            <td>
                                                <input class="input open_modal_payment_request" placeholder="-" name="payment_request" id="payment_request1" data-index="1" type="text" data-modal-toggle="#modal_coa" value="{{$type=='create' ? '' : 'PR-NDAHUDH81DH28H'}}"  {{$type=='view' ? 'disabled' : ''}}>
                                            </td>
                                            <td><input class="input amount" id="amount1" name="amount" type="text" value="{{$type=='create' ? '' : '4000'}}"  {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input margin" id="margin1" name="margin" type="text" value="{{$type=='create' ? '' : '5000'}}"  {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input net_amount" id="net_amount1" name="net_amount" type="text" data-index="1" value="{{$type=='create' ? '' : '9000'}}"   {{$type=='view' ? 'disabled' : ''}}></td>
                                            <td><input class="input remaining_amount" id="remaining_amount1" name="remaining_amount" type="text" data-index="1" value="{{$type=='create' ? '' : '7000'}}"  {{$type=='view' ? 'disabled' : ''}}></td>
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

                {{-- Modal GI --}}
                <div class="modal" data-modal="true" id="modal_gi">
                    <div class="modal-content modal-center-y" style="max-width: 800px">
                        <div class="modal-header border-b-0">
                            <h3 class="modal-title">
                                Modal GI
                            </h3>
                            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true" id="close-modal-gi">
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
                                                        Material Request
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
                                                    SJA71HDUDH18JD
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-03-07
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    pru10481u183eo10
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Goods Issue Pamekasan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_gi" title="Select" data-name="SJA71HDUDH18JD">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    OIDJW01GD6FF7B1
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-03-07
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    hfe3987498rhf389r
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Goods Issue Bangkalan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_gi" title="Select" data-name="OIDJW01GD6FF7B1">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    JSIAJS91JSIJAIJ01JKC
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-03-07
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    ndj13761gdjbi1991d
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Goods Issue Pamekasan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_gi" title="Select" data-name="JSIAJS91JSIJAIJ01JKC">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    FIH392NMS1KD010
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-03-07
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    pru10481u183eo10
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Goods Issue Pamekasan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_gi" title="Select" data-name="SJA71HDUDH18JD">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    BJDJA19UEHD1J0JD
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-03-07
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    hfe3987498rhf389r
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Goods Issue Bangkalan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_gi" title="Select" data-name="BJDJA19UEHD1J0JD">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    KNAUD716E1GBDH0
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    2025-03-07
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    ndj13761gdjbi1991d
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Goods Issue Pamekasan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_gi" title="Select" data-name="KNAUD716E1GBDH0">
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

                {{-- Modal Material --}}
                <div class="modal" data-modal="true" id="modal_material">
                    <div class="modal-content modal-center-y" style="max-width: 800px">
                        <div class="modal-header border-b-0">
                            <h3 class="modal-title">
                                Modal Material / Service
                            </h3>
                            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true" id="close-modal-material">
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
                                                    M001
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Susu UHT
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Susu UHT full cream 1L
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_material" title="Select" data-name="Susu UHT" data-desc="Susu UHT full cream 1L" data-uom="pcs">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    M002
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Roti Tawar
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Roti tawar tanpa kulit
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_material" title="Select" data-name="Roti Tawar" data-desc="Roti tawar tanpa kulit" data-uom="pcs">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    M003
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Minyak Goreng
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Minyak goreng sawit
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_material" title="Select" data-name="Minyak Goreng" data-desc="Minyak goreng sawit" data-uom="L">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    M004
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Gula Pasir
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Gula pasir putih 1kg
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_material" title="Select" data-name="Gula Pasir" data-desc="Gula pasir putih 1kg" data-uom="Kg">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    M005
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Mie Instan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Mie instan indomie
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_material" title="Select" data-name="Mie Instan" data-desc="Mie instan indomie" data-uom="pcs">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    M006
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Air Mineral
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    air mineral kemasan
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_material" title="Select" data-name="Air Mineral" data-desc="Air mineral kemasan" data-uom="pcs">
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

                {{-- Modal Payment Request --}}
                <div class="modal" data-modal="true" id="modal_payment_request">
                    <div class="modal-content modal-center-y" style="max-width: 800px">
                        <div class="modal-header border-b-0">
                            <h3 class="modal-title">
                                Modal Payment Request
                            </h3>
                            <button class="btn btn-xs btn-icon btn-light" data-modal-dismiss="true" id="close-modal-payment_request">
                                <i class="ki-outline ki-cross">
                                </i>
                            </button>
                        </div>
                        {{-- table disini --}}
                        <div data-datatable="true" data-datatable-state-save="false" id="team_crew_table">
                            <div class="scrollable-x-auto">
                                <input class="input" id="index_cost" name="index_cost" type="hidden">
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
                                                        Type
                                                    </span>
                                                    <span class="sort-icon">
                                                    </span>
                                                </span>
                                            </th>
                                            <th class="min-w-[100px]">
                                                <span class="sort asc">
                                                    <span class="sort-label font-normal text-gray-700">
                                                        Vendor/Karyawan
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
                                                    PR-NDAHUDH81DH28H
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Internal
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Karyawan A
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_payment_request" title="Select" data-name="PR-NDAHUDH81DH28H">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    PR-NAD81HD8IDIDN10Z
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Internal
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Karyawan B
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_payment_request" title="Select" data-name="PR-NAD81HD8IDIDN10Z">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    PR-JADM91JD9JD910KM
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    External
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Vendor  A
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_payment_request" title="Select" data-name="PR-JADM91JD9JD910KM">
                                                        <i class="ki-filled ki-check-squared"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    PR-OMAD01JD8ND18M
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    External
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex items-center text-gray-800 font-normal gap-1.5">
                                                    Vendor  B
                                                </div>
                                            </td>
                                            <td>
                                                <div class="flex flex-wrap gap-2.5 mb-2">
                                                    <a class="btn btn-sm btn-icon btn-clear btn-primary pick_payment_request" title="Select" data-name="PR-OMAD01JD8ND18M">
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

        // Pick GI MoveToLine
        $(document).on('click', '.pick_gi', function(){
            // nanti kalau dah pakai query, ambil lewat id
            let html = `
                <tr data-index="1">
                    <td id="no">1</td>
                    <td><input class="input" id="doc_no1" name="doc_no" type="text" value="SJA71HDUDH18JD" disabled></td>
                    <td><input class="input" id="mr_reference1" name="mr_reference" type="text" value="pru10481u183eo10" disabled></td>
                    <td>
                        <input class="input open_modal_material" placeholder="-" name="material" id="material1" data-index="1" type="text" value="Susu UHT" data-modal-toggle="#modal_material" {{$type=='view' ? 'disabled' : 'readonly'}}>
                    </td>
                    <td><input class="input qty" id="qty1" name="qty" type="text" value="{{$type=='create' ? '' : '90000'}}"></td>
                    <td><input class="input base_price" id="base_price1" name="base_price" type="text" value="{{$type=='create' ? '' : '10000'}}" data-index="1" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input margin" id="margin1" name="margin" type="text" value="{{$type=='create' ? '' : '8000'}}" data-index="1" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td>
                            <input class="input net_price" id="net_price1" name="net_price" type="text" value="{{$type=='create' ? '' : '18000'}}" data-index="1" disabled>
                            <input class="input total_gi hidden" id="total_gi1" name="total_gi" type="text" value="">
                    </td>
                    <td><input class="input" id="description1" name="description" type="text" value="{{$type=='create' ? '' : 'line note'}}" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td>
                        <button type="button" class="btn btn-md btn-icon btn-clear btn-danger btn-delete" title="Delete">
                            <i class="ki-filled ki-trash"></i>
                        </button>
                    </td>
                </tr>
                `;
            $('#table-detail-gi tbody').append(html);
            $('#close-modal-gi').trigger('click');
            openModalMaterial();
            onChangeGI();
        });

        // Material GI
        function openModalMaterial(){
            $('.open_modal_material').click(function(){
                let id = $(this).data('index');
                $('#index_item').val(id);
            })
        }

        $(document).on('click', '.pick_material', function(){
            let name = $(this).data('name');
            let id =  $('#index_item').val();
            $('#material'+id).val(name);
            $('#close-modal-material').trigger('click');
        });

        function onChangeGI(){
            $('.base_price').change(function(){
                id = $(this).data('index');
                countNetPrice(id);
                countTotalGI(id);
            })

            $('.margin').change(function(){
                id = $(this).data('index');
                countNetPrice(id);
                countTotalGI(id);
            })

            $('.qty').change(function(){
                id = $(this).data('index');
                countTotalGI(id);
            })
        }

        let countNetPrice = function(id){
            let net_price = 0;
            let base_price = $('#base_price'+id).val();
            let margin = $('#margin'+id).val();

            if(base_price != '' && margin != ''){
                net_price = parseInt(base_price) + parseInt(margin);
            }

            $('#net_price'+id).val(net_price);
        }

        let countTotalGI = function(id){
            let total_gi = 0;
            let qty = $('#qty'+id).val();
            let net_price = $('#net_price'+id).val();

            if(qty != '' && net_price != ''){
                total_gi = parseInt(qty) * parseInt(net_price);
            }

            $('#total_gi'+id).val(total_gi);
            countTotal();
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

        // Add Line Cost
        let u = 0;
        $('#add-line-cost').click(function(){
            let html = `
                <tr data-index="`+u+`">
                    <td id="no"></td>
                    <td>
                        <input class="input open_modal_payment_request" placeholder="-" name="payment_request" id="payment_request`+u+`" data-index="`+u+`" type="text" data-modal-toggle="#modal_payment_request" {{$type=='view' ? 'disabled' : ''}}>
                    </td>
                    <td><input class="input amount" id="amount`+u+`" name="amount" type="text" data-index="`+u+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input margin" id="margin`+u+`" name="margin" type="text" data-index="`+u+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input net_amount" id="net_amount`+u+`" name="net_amount" type="text" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input" id="remaining_amount`+u+`" name="remaining_amount" type="text" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td><input class="input description" id="description`+u+`" name="description" type="text" data-index="`+u+`" {{$type=='view' ? 'disabled' : ''}}></td>
                    <td>
                        <button type="button" class="btn btn-md btn-icon btn-clear btn-danger btn-delete" title="Delete">
                            <i class="ki-filled ki-trash"></i>
                        </button>
                    </td>
                </tr>
                `;
            $('#table-detail-cost tbody').append(html);
            renumber("#table-detail-cost");
            u++;
            onChangeCost();
            countTotal();
            deleteDetail();
            openModalPaymentRequest();
        })

        // Payment Request
        function openModalPaymentRequest(){
            $('.open_modal_payment_request').click(function(){
                let id = $(this).data('index');
                $('#index_cost').val(id);
            })
        }

        $(document).on('click', '.pick_payment_request', function(){
            let name = $(this).data('name');

            let id =  $('#index_cost').val();

            $('#payment_request'+id).val(name);
            $('#close-modal-payment_request').trigger('click');
            onChangeCost();
        });

        function onChangeCost(){
            $('.amount').change(function(){
                let id = $(this).data('index');
                countNetAmountCost(id);
                countTotal();
            })

            $('.margin').change(function(){
                let id = $(this).data('index');
                countNetAmountCost(id);
                countTotal();
            })
        }

        let countNetAmountCost = function(id){
            let total = 0;
            let amount = $('#amount'+id).val();
            let margin = $('#margin'+id).val();

            if(amount != '' && margin != ''){
                total = parseInt(amount) + parseInt(margin);
            }

            $('#net_amount'+id).val(total);
            countTotal();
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
            let gITotal = 0;
            let debitTot = 0;
            let creditTot = 0;
            let netAmountTot = 0;

            $('.total_gi').each(function(){
                let val = $(this).val();
                if(val){
                    gITotal += parseInt(val);
                }
            })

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

            $('.net_amount').each(function(){
                let val = $(this).val();
                if(val){
                    netAmountTot += parseInt(val);
                }
            })

            let total = gITotal + debitTot + creditTot + netAmountTot;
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
