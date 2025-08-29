@extends('layout.main')
@section('vendor-css')
    <link rel="stylesheet" href="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.css')}}">
@endsection
@section('vendor-js')
    <script src="{{ asset('demo39/assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
@endsection
@section('subheader-menu')
    @component('b.subheader-menu.a',[
        'url' => url($pageUrl.'/create'),
        'class' => 'btn-success',
        'text' => '<i class="fa fa-plus"></i> Create New',
        'visible' => auth()->user()->g_company_id != null
    ])
    @endcomponent
@endsection
@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{$pageTitle}} - List</h3>
        </div>
        <div class="card-body">
            @if ($errors->any())
                @component('b.form.error-message', [
                    'errors' => $errors
                ])
                @endcomponent
            @endif
            <div class="row">
                <div class="col-md-12">
                    @component('b.grid', [
                        'model' => new \App\Models\MM\MaterialRequest(),
                        'id' => 'index-grid',
                        'url' => url("dp/mm/transaction/material-request/all"),
                        'columns' => [
                            'document_no',
                            'document_date',
                            'type',
                            'partner.name',
                            [ 'attr' => 'company.name', 'visible' => auth()->user()->g_company_id == null],
                            'description',
                            'doc_status',
                            [
                                'header' => 'Action',
                                'type' => 'button',
                                'buttons' => [
                                    [
                                        'class' => 'btn-primary',
                                        'icon' => 'fa fa-search',
                                        'tooltip' => 'View',
                                        'url' => url($pageUrl) . "/'+full.id+'"
                                    ],
                                    [
                                        'class' => 'btn-warning',
                                        'icon' => 'fa fa-pencil-alt',
                                        'visible' => 'editable',
                                        'tooltip' => 'Edit',
                                        'url' => url($pageUrl) . "/edit/'+full.id+'"
                                    ],
                                    [
                                        'class' => 'btn-danger',
                                        'icon' => 'fa fa-trash',
                                        'visible' => 'editable',
                                        'tooltip' => 'Delete',
                                        'ext' => ['onclick' => "del(\'' + full.id + '\')"]
                                    ],
                                    [
                                        'class' => 'btn-success',
                                        'icon' => 'fa fa-paper-plane',
                                        'tooltip' => 'Submit',
                                        'visible' => 'submitVisible',
                                        'ext' => ['onclick' => "submitDoc(\'' + full.id + '\')"]
                                    ],
                                    // [
                                    //     'class' => 'btn-success',
                                    //     'icon' => 'fa fa-square-check',
                                    //     'tooltip' => 'Approve',
                                    //     'visible' => 'approveVisible',
                                    //     'url' => url($pageUrl) . "/approve/'+full.id+'"
                                    // ],
                                    ['class' => 'btn-success', 'icon' => 'fa fa-check', 'tooltip' => 'Approve', 'visible' => 'approveVisible','ext' => ['onclick' => "approveDoc(\'' + full.id + '\', indexGrid)"]],
                                    [
                                        'class' => 'btn-danger',
                                        'icon' => 'fa fa-times',
                                        'tooltip' => 'Reject',
                                        'visible' => 'rejectVisible',
                                        'ext' => ['onclick' => "rejectDoc(\'' + full.id + '\')"]
                                    ],
                                    [
                                        'class' => 'btn-danger',
                                        'icon' => 'fa fa-ban',
                                        'tooltip' => 'Void',
                                        'visible' => 'voidVisible',
                                        'ext' => ['onclick' => "voidDoc(\'' + full.id + '\')"]
                                    ],

                                ]
                            ]
                        ],
                    ])
                    @endcomponent
                </div>
            </div>
        </div>
    </div>
    @include('b.approval-swal-dt', ['dtGridId' => 'indexGrid'])
@endsection
@push('js')
    <script>
        const del = (id) => {
            swal_confirm_delete(function(){
                AtrBlockUI.block('body')
                $.ajax({
                    url: '{{url($pageUrl)}}' + '/' + id,
                    method: 'DELETE',
                    success: function () {
                        toastr.success('Data berhasil dihapus.');
                        indexGrid.ajax.reload(null, false);
                        AtrBlockUI.unblock('body')
                    },
                    error: function (response) {
                        Swal.fire('',response.responseJSON.message,'error');
                    },
                    complete: function () {
                        AtrBlockUI.unblock('body')
                    }
                });
            });
        }
    </script>
@endpush
