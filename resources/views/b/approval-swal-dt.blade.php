@push('modal')
    @component('b.modal', ['id' => 'modal-approval-history', 'title' => 'Approval History'])
        <table class="table table-bordered table-hover" id="approval-history-table">
            <thead>
                <th>Time</th>
                <th>User</th>
                <th>Role</th>
                <th>Status</th>
                <th>Note</th>
            </thead>
            <tbody>
            </tbody>
        </table>
    @endcomponent

    @component('b.modal', ['id' => 'modal-approver', 'title' => 'List Approver'])
        <table class="table table-bordered table-hover" id="approver-table">
            <thead>
                <th>No</th>
                <th>User</th>
                <th>Role</th>
                <th width="50">Send Email</th>
            </thead>
            <tbody>
            </tbody>
        </table>
    @endcomponent
@endpush

@push('js')
<script>
    const getApproverList = (doc_type, id) => {
        AtrBlockUI.block('#approver-table');
        $.ajax({
            url: '{{ url('util/approval/list-approver') }}',
            method: 'GET',
            data: {
                doc_type: doc_type,
                id: id
            },
            dataType: 'json',
            success: function(response) {
                var $table = $('#approver-table tbody');
                $table.html('');
                $.each(response, function(i, e) {
                    // console.log(e);
                    $table.append('<tr></tr>');
                    $table.find('tr:last').append('<td>' + e.no + '</td>');
                    $table.find('tr:last').append('<td>' + e.user + '</td>');
                    $table.find('tr:last').append('<td>' + e.role + '</td>');
                    if (e.time_to_approve) {
                        $table.find('tr:last').append(`
                        <td>
                            <button
                                onclick="sendingEmail('${e.user_id}','${e.doc_id}', '${e.doc_type}')"
                                type="button"
                                class="btn btn-icon dt-btn-index btn-info"
                                data-toggle="tooltip" data-placement="top" title="Send Email">
                                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                            </button>
                        </td>
                        `);
                    }
                });
            },
            error: function(response) {
                swal.fire('', 'Error', 'error');
            },
            complete: function() {
                AtrBlockUI.unblock('#approver-table');
            }
        });
        $('#modal-approver').modal('show');
    }

    const getApprovalHistory = (doc_type, id) => {
        AtrBlockUI.block('#approval-history-table');
        $.ajax({
            url: '{{ url('util/approval/history') }}',
            method: 'GET',
            data: {
                doc_type: doc_type,
                id: id
            },
            dataType: 'json',
            success: function(response) {
                var $table = $('#approval-history-table tbody');
                $table.html('');
                $.each(response, function(i, e) {
                    $table.append('<tr></tr>');
                    $table.find('tr:last').append('<td>' + e.time + '</td>');
                    $table.find('tr:last').append('<td>' + e.user + '</td>');
                    $table.find('tr:last').append('<td>' + e.role + '</td>');
                    $table.find('tr:last').append('<td>' + e.doc_status + '</td>');
                    $table.find('tr:last').append('<td>' + nl2br(e.note) + '</td>');
                });
            },
            error: function(response) {
                swal.fire('', 'Error', 'error');
            },
            complete: function() {
                AtrBlockUI.unblock('#approval-history-table');
            }
        });
        $('#modal-approval-history').modal('show');
    }

    const nl2br = (str, is_xhtml) => {
        var breakTag = (is_xhtml || typeof is_xhtml === 'undefined') ? '<br />' : '<br>';
        return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, '$1' + breakTag + '$2');
    }

    const submitDoc = (id, gridObj = null) => {
        swal.fire({
            title: "Submit Document",
            text: "Are you sure?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3D9970",
            confirmButtonText: "Submit",
            input: 'textarea',
            inputPlaceholder: '...',
            cancelButtonText: "Cancel"
        }).then(function(result) {
            if(result.isConfirmed){
                AtrBlockUI.block('body')
                $.ajax({
                    url: '{{ url($pageUrl) }}' + '/submit',
                    data: {
                        id: id,
                        note: result.value
                    },
                    method: 'POST',
                    success: function() {
                        toastr.success('Document Submitted...');
                        if (gridObj == null) {{ $dtGridId }}.ajax.reload(null, false);
                        else gridObj.ajax.reload(null, false);
                    },
                    error: function(response) {
                        swal.fire('', response.responseJSON.message, 'error');
                    },
                    complete: function() {
                        AtrBlockUI.unblock('body')
                    }
                });
            }
        });
    }

    const approveDoc = (id, gridObj = null) => {
        swal.fire({
            title: "Approve",
            text: "Are you sure?",
            icon: "question",
            showCancelButton: true,
            confirmButtonColor: "#3D9970",
            confirmButtonText: "Approve",
            input: 'textarea',
            inputPlaceholder: '...',
            cancelButtonText: "Cancel"
        }).then(function(result) {
            if(result.isConfirmed){
                AtrBlockUI.block('body');
                $.ajax({
                    url: '{{ url($pageUrl) }}' + '/approve',
                    data: {
                        id: id,
                        note: result.value
                    },
                    method: 'POST',
                    success: function() {
                        toastr.success('Document Approved.');
                        if (gridObj == null) {{ $dtGridId }}.ajax.reload(null, false);
                        else gridObj.ajax.reload(null, false);
                    },
                    error: function(response) {
                        swal.fire('', response.responseJSON.message, 'error');
                    },
                    complete: function() {
                        AtrBlockUI.unblock('body');
                    }
                });
            }
        });
    }

    const rejectDoc = (id, gridObj = null) => {
        swal.fire({
            title: "Reject",
            text: "Are you sure?",
            icon: "warning",
            showCancelButton: true,
            showConfirmButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Reject",
            cancelButtonText: "Cancel",
            customClass: 'swal-wide',
            input: 'textarea',
            inputPlaceholder: 'please let them know why this document is rejected...',
            preConfirm: (result) => {
                rejectNoteValidation(result.value, 'rejectnote');
                return result;
            }
        }).then(function(result) {
            if (result.isConfirmed) {
                AtrBlockUI.block('body');
                $.ajax({
                    url: '{{ url($pageUrl) }}' + '/reject',
                    data: {
                        id: id,
                        note: result.value
                    },
                    method: 'POST',
                    success: function() {
                        toastr.success('Document Rejected.');
                        if (gridObj == null) {{ $dtGridId }}.ajax.reload(null, false);
                        else gridObj.ajax.reload(null, false);
                    },
                    error: function(response) {
                        swal.fire('', response.responseJSON.message, 'error');
                    },
                    complete: function() {
                        AtrBlockUI.unblock('body');
                    }
                });
            }
        });
    }

    const voidDoc = (id, gridObj = null) => {
        swal.fire({
            title: "Void",
            text: "Are you sure?",
            icon: "warning",
            showCancelButton: true,
            showConfirmButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Void",
            cancelButtonText: "Cancel",
            input: 'textarea',
            inputPlaceholder: 'tell us why...',
        }).then(function(result) {
            if (result.isConfirmed) {
                AtrBlockUI.block('body');
                $.ajax({
                    url: '{{ url($pageUrl) }}' + '/void',
                    data: {
                        id: id,
                        note: result.value
                    },
                    method: 'POST',
                    success: function() {
                        toastr.success('Document Void.');
                        if (gridObj == null) {{ $dtGridId }}.ajax.reload(null, false);
                        else gridObj.ajax.reload(null, false);
                    },
                    error: function(response) {
                        swal.fire('', response.responseJSON.message, 'error');
                    },
                    complete: function() {
                        AtrBlockUI.unblock('body');
                    }
                });
            }
        });
    }

    const rejectNoteValidation = (note, textinputid, message = 'rejected...') => {
        if (note == '' || note == ' ') {
            swal.showValidationMessage('Please let them know why this document is ' + message);
            document.getElementById(textinputid).focus();
            return false;
        } else return true;
    }

</script>
@endpush
