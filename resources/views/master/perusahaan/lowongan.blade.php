<x-admin-layout>
<div class="container py-4">
    <div class="row mb-3">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb bg-transparent px-0 mb-2">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item">Perusahaan</li>
                    <li class="breadcrumb-item active" aria-current="page">Lowongan</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col-12">
            <div class="custom-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-semibold fs-5">LOWONGAN – INDEX</span>
                    <a href="#" class="btn btn-info d-flex align-items-center gap-2" style="min-width: 140px;">
                        <i class="bi bi-file-earmark-plus fs-5"></i> Tambah Baru
                    </a>
                </div>
                <div class="custom-card-body">
                    <table id="lowongan-table" class="table align-middle mb-0" style="width:100%">
                        <thead class="align-middle">
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th style="width: 120px;">Kode Lowongan</th>
                                <th>Nama Lowongan</th>
                                <th>Log</th>
                                <th style="width: 90px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>001</td>
                                <td>Jasa Operator</td>
                                <td>
                                    <div class="fw-semibold text-dark">Draft</div>
                                    <div class="small text-muted">Create by Creator<br>16/4/2025 &nbsp; 11:11</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-light border" title="Lihat"><i class="bi bi-search text-primary"></i></a>
                                        <a href="#" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-arrow-clockwise text-success"></i></a>
                                        <a href="#" class="btn btn-sm btn-light border" title="Hapus"><i class="bi bi-trash text-danger"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>002</td>
                                <td>Product Designer</td>
                                <td>
                                    <div class="fw-semibold text-dark">Draft</div>
                                    <div class="small text-muted">Approved by Lv 1<br>12/4/2025 &nbsp; 17:50</div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-light border" title="Lihat"><i class="bi bi-search text-primary"></i></a>
                                        <a href="#" class="btn btn-sm btn-light border" title="Edit"><i class="bi bi-arrow-clockwise text-success"></i></a>
                                        <a href="#" class="btn btn-sm btn-light border" title="Hapus"><i class="bi bi-trash text-danger"></i></a>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" />
@endpush

@push('js')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function() {
    $('#lowongan-table').DataTable({
        paging: true,
        pageLength: 10,
        lengthMenu: [10, 25, 50],
        searching: true,
        info: false,
        ordering: true,
        order: [],
        language: {
            search: '',
            searchPlaceholder: 'Cari data',
            lengthMenu: 'Show _MENU_ per page',
            paginate: {
                previous: '<',
                next: '>'
            },
            zeroRecords: 'Data tidak ditemukan',
        },
        columnDefs: [
            { orderable: false, targets: [0, 4] },
        ],
        dom: '<"d-flex flex-wrap justify-content-between align-items-center mb-3"<"fw-normal text-muted"i><""f>>rt<"d-flex flex-wrap justify-content-between align-items-center mt-3"<""l><""p>>',
    });
    // Style search input
    $('.dataTables_filter input').addClass('form-control form-control-sm').css({'max-width':'250px','margin-left':'0.5rem'});
    // Style length select
    $('.dataTables_length select').addClass('form-select form-select-sm').css({'width':'60px','display':'inline-block'});
});
</script>
@endpush
</x-admin-layout>
