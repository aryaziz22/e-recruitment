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
        'text' => '<i class="fa fa-plus"></i> Create New'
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
                        'model' => new \App\Models\FA\Period(),
                        'id' => 'index-grid',
                        'url' => url("dp/fa/masterdata/period/all"),
                        'columns' => [
                            [ 'attr' => 'company.name', 'visible' => auth()->user()->g_company_id == null],
                            'month',
                            'year',
                            'start_date',
                            'end_date',
                            'status',
                            [
                                'header' => 'Action',
                                'type' => 'button',
                                'buttons' => [
                                    [
                                        'class' => 'btn-danger',
                                        'icon' => 'fa fa-ban',
                                        'tooltip' => 'Open/Close',
                                        'ext' => ['onclick' => "openclose(\'' + full.id + '\')"]
                                    ],
                                    [
                                        'class' => 'btn-primary',
                                        'icon' => 'fa fa-search',
                                        'tooltip' => 'View',
                                        'url' => url($pageUrl) . "/'+full.id+'"
                                    ],
                                    [
                                        'class' => 'btn-warning',
                                        'icon' => 'fa fa-pencil-alt',
                                        'tooltip' => 'Edit',
                                        'url' => url($pageUrl) . "/edit/'+full.id+'"
                                    ],
                                    [
                                        'class' => 'btn-danger',
                                        'icon' => 'fa fa-trash',
                                        'tooltip' => 'Delete',
                                        'ext' => ['onclick' => "del(\'' + full.id + '\')"]
                                    ],
                                ]
                            ]
                        ]
                    ])
                    @endcomponent
                </div>
            </div>
        </div>
    </div>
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

        const openclose = (id) => {
            Swal.fire({
                    // title: "Are you sure?",
                    text: "Are you sure want to update this Status ?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Update"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{url($pageUrl)}}' + '/openclose/' + id,
                            method: 'POST',
                            success: function () {
                                Swal.fire({
                                    title: "Status berhasil diganti!",
                                    icon: "success",
                                    draggable: true
                                });
                                indexGrid.ajax.reload(null, false);
                            },
                            error: function (response) {
                                Swal.fire('',response.responseJSON.message,'error');
                            },
                            complete: function () {
                                AtrBlockUI.unblock('body')
                            }
                        })
                    }
            });
        }
    </script>
@endpush
