<?php
require_once "../function/admin_auth.php"; // Security check
// Include necessary files
include 'admin-header.php';
include 'admin-sidebar.php';
?>

<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <h1>User Verification Requests</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item">User Management</li>
                    <li class="breadcrumb-item active" aria-current="page">Verification Requests</li>
                </ol>
            </nav>
        </div>

        <!-- Filters and Search -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status-filter">Status</label>
                            <select class="form-select" id="status-filter">
                                <option value="all">All Requests</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="search-verification">Search</label>
                            <input type="text" class="form-control" id="search-verification" placeholder="Search by name, email, or ID">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary w-100 mt-4" id="apply-filters">
                            <i class="fas fa-filter me-2"></i> Apply
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Verification Requests Table -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Verification Requests</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="select-all">
                                        <label class="form-check-label" for="select-all"></label>
                                    </div>
                                </th>
                                <th>ID</th>
                                <th>User</th>
                                <th>Account Type</th>
                                <th>Registered</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="verification-requests-table"><tr><td colspan="7" class="text-center text-muted">Loading…</td></tr></tbody>
                    </table>
                </div>
                <nav aria-label="Verification requests pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled" id="verif-prev"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item disabled"><span class="page-link" id="verif-page-info">Page 1</span></li>
                        <li class="page-item disabled" id="verif-next"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Verification Request Modal -->
<div class="modal fade" id="verification-modal" tabindex="-1" aria-labelledby="verification-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="verification-modal-label">Verification Request Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>User Information</h6>
                        <div class="d-flex align-items-center mb-3">
                            <div>
                                <h5 class="mb-0" id="modal-user-name">–</h5>
                                <p class="text-muted mb-0" id="modal-user-email">–</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p><strong>User ID:</strong> <span id="modal-user-id">–</span></p>
                            <p><strong>Account Type:</strong> <span id="modal-user-type">–</span></p>
                            <p><strong>Registration Date:</strong> <span id="modal-user-reg-date">–</span></p>
                            <p><strong>Verification Status:</strong> <span class="badge bg-warning" id="modal-verification-status">–</span></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for User Verification Page -->
<script>
(function () {
    var currentPage = 1, totalPages = 0, byId = {};
    function badge(status) {
        return status === 'approved'
            ? '<span class="badge bg-success">Approved</span>'
            : '<span class="badge bg-warning">Pending</span>';
    }
    function load(page) {
        currentPage = page;
        $.getJSON('api/getVerificationRequests.php', {
            page: page, limit: 10,
            status: $('#status-filter').val(),
            search: $('#search-verification').val()
        }).done(function (res) {
            var rows = (res && res.data) || [];
            byId = {};
            if (!rows.length) {
                $('#verification-requests-table').html('<tr><td colspan="7" class="text-center text-muted">No users match this filter.</td></tr>');
            } else {
                $('#verification-requests-table').html(rows.map(function (r) {
                    byId[r.id] = r;
                    return '<tr><td></td><td>#' + kbEsc(r.id) + '</td>'
                        + '<td><h6 class="mb-0">' + kbEsc(r.user_name || '') + '</h6><small class="text-muted">' + kbEsc(r.user_email || '') + '</small></td>'
                        + '<td>' + kbEsc(r.user_type || '') + '</td>'
                        + '<td>' + kbEsc((r.registration_date || '').substring(0, 10)) + '</td>'
                        + '<td>' + badge(r.verification_status) + '</td>'
                        + '<td><button type="button" class="btn btn-sm btn-info view-request" data-id="' + kbEsc(r.id) + '"><i class="fas fa-eye"></i></button></td></tr>';
                }).join(''));
            }
            totalPages = (res && res.pagination && res.pagination.total_pages) || 0;
            $('#verif-page-info').text('Page ' + currentPage + (totalPages ? ' of ' + totalPages : ''));
            $('#verif-prev').toggleClass('disabled', currentPage <= 1);
            $('#verif-next').toggleClass('disabled', !totalPages || currentPage >= totalPages);
        }).fail(function () {
            $('#verification-requests-table').html('<tr><td colspan="7" class="text-center text-danger">Could not load verification data.</td></tr>');
        });
    }
    $(function () {
        load(1);
        $('#apply-filters').click(function () { load(1); });
        $('#verif-prev a').click(function (e) { e.preventDefault(); if (currentPage > 1) { load(currentPage - 1); } });
        $('#verif-next a').click(function (e) { e.preventDefault(); if (currentPage < totalPages) { load(currentPage + 1); } });
        $(document).on('click', '.view-request', function () {
            var r = byId[$(this).data('id')];
            if (!r) { return; }
            $('#modal-user-name').text(r.user_name || '–');
            $('#modal-user-email').text(r.user_email || '–');
            $('#modal-user-id').text(r.id);
            $('#modal-user-type').text(r.user_type || '–');
            $('#modal-user-reg-date').text(r.registration_date || '–');
            $('#modal-verification-status').text(r.verification_status === 'approved' ? 'Approved' : 'Pending');
            kbShowModal('#verification-modal');
        });
    });
})();
</script>

<?php
// Include footer
include 'admin-footer.php';
?>