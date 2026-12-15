<?php
require_once "../function/admin_auth.php"; // Security check
include 'admin-header.php';
include 'admin-sidebar.php';
?>
<div class="main-content">
    <div class="container-fluid">
        <div class="page-header">
            <h1>Reported Users</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                    <li class="breadcrumb-item">User Management</li>
                    <li class="breadcrumb-item active" aria-current="page">Reported Users</li>
                </ol>
            </nav>
        </div>
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="status-filter">Status</label>
                            <select class="form-select" id="status-filter">
                                <option value="all">All Reports</option>
                                <option value="pending">Pending</option>
                                <option value="investigating">Investigating</option>
                                <option value="resolved">Resolved</option>
                                <option value="dismissed">Dismissed</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="report-type">Report Type</label>
                            <select class="form-select" id="report-type">
                                <option value="all">All Types</option>
                                <option value="spam">Spam</option>
                                <option value="inappropriate">Inappropriate Content</option>
                                <option value="scam">Scam/Fraud</option>
                                <option value="impersonation">Impersonation</option>
                                <option value="harassment">Harassment</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="search-reports">Search</label>
                            <input type="text" class="form-control" id="search-reports" placeholder="Search by user, reporter, or ID">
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
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Total Reports</h6>
                                <h2 class="mb-0 mt-2"><span id="stat-total">–</span></h2>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-flag fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Pending</h6>
                                <h2 class="mb-0 mt-2"><span id="stat-pending">–</span></h2>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Resolved</h6>
                                <h2 class="mb-0 mt-2"><span id="stat-resolved">–</span></h2>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-danger text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">Blocked Users</h6>
                                <h2 class="mb-0 mt-2"><span id="stat-blocked">–</span></h2>
                            </div>
                            <div class="stat-icon">
                                <i class="fas fa-ban fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">User Reports</h5>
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
                                <th>Reported User</th>
                                <th>Reported By</th>
                                <th>Reason</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="user-reports-table"><tr><td colspan="8" class="text-center text-muted">Loading…</td></tr></tbody>
                    </table>
                </div>
                <nav aria-label="User reports pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled" id="reports-prev"><a class="page-link" href="#">Previous</a></li>
                        <li class="page-item disabled"><span class="page-link" id="reports-page-info">Page 1</span></li>
                        <li class="page-item disabled" id="reports-next"><a class="page-link" href="#">Next</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Report Details Modal -->
<div class="modal fade" id="report-modal" tabindex="-1" aria-labelledby="report-modal-label" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="report-modal-label">Report Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Reported User</h6>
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
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Report Information</h6>
                        <div class="mb-3">
                            <p><strong>Report ID:</strong> <span id="modal-report-id">–</span></p>
                            <p><strong>Reported By:</strong> <span id="modal-reporter-name">–</span></p>
                            <p><strong>Report Date:</strong> <span id="modal-report-date">–</span></p>
                            <p><strong>Report Type:</strong> <span id="modal-report-type">–</span></p>
                            <p><strong>Status:</strong> <span class="badge bg-warning" id="modal-report-status">–</span></p>
                        </div>
                        <div class="mb-3">
                            <h6>Report Description</h6>
                            <p id="modal-report-description">–</p>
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

<!-- JavaScript for User Reports Page -->
<script>
(function () {
    var currentPage = 1, totalPages = 0, reportsById = {};
    function badge(status) {
        var cls = {pending:'bg-warning', investigating:'bg-info', resolved:'bg-success', dismissed:'bg-secondary'}[status] || 'bg-secondary';
        return '<span class="badge ' + cls + '">' + kbEsc(status || 'unknown') + '</span>';
    }
    function load(page) {
        currentPage = page;
        $.getJSON('api/getUserReports.php', {
            page: page, limit: 10,
            status: $('#status-filter').val(),
            report_type: $('#report-type').val(),
            search: $('#search-reports').val()
        }).done(function (res) {
            var rows = (res && res.data) || [];
            reportsById = {};
            if (!rows.length) {
                $('#user-reports-table').html('<tr><td colspan="8" class="text-center text-muted">No user reports found.</td></tr>');
            } else {
                $('#user-reports-table').html(rows.map(function (r) {
                    reportsById[r.id] = r;
                    return '<tr><td></td><td>#' + kbEsc(r.id) + '</td>'
                        + '<td><h6 class="mb-0">' + kbEsc(r.user_name || '') + '</h6><small class="text-muted">' + kbEsc(r.user_email || '') + '</small></td>'
                        + '<td><h6 class="mb-0">' + kbEsc(r.reporter_name || '') + '</h6><small class="text-muted">' + kbEsc(r.reporter_email || '') + '</small></td>'
                        + '<td>' + kbEsc(r.reason || '') + '</td><td>' + kbEsc(r.date || '') + '</td>'
                        + '<td>' + badge(r.status) + '</td>'
                        + '<td><button type="button" class="btn btn-sm btn-info view-report" data-id="' + kbEsc(r.id) + '"><i class="fas fa-eye"></i></button></td></tr>';
                }).join(''));
            }
            var s = (res && res.stats) || {};
            $('#stat-total').text(s.total != null ? s.total : '–');
            $('#stat-pending').text(s.pending != null ? s.pending : '–');
            $('#stat-resolved').text(s.resolved != null ? s.resolved : '–');
            $('#stat-blocked').text(s.blocked != null ? s.blocked : '–');
            totalPages = (res && res.pagination && res.pagination.total_pages) || 0;
            $('#reports-page-info').text('Page ' + currentPage + (totalPages ? ' of ' + totalPages : ''));
            $('#reports-prev').toggleClass('disabled', currentPage <= 1);
            $('#reports-next').toggleClass('disabled', !totalPages || currentPage >= totalPages);
        }).fail(function () {
            $('#user-reports-table').html('<tr><td colspan="8" class="text-center text-danger">Could not load reports.</td></tr>');
        });
    }
    $(function () {
        load(1);
        $('#apply-filters').click(function () { load(1); });
        $('#reports-prev a').click(function (e) { e.preventDefault(); if (currentPage > 1) { load(currentPage - 1); } });
        $('#reports-next a').click(function (e) { e.preventDefault(); if (currentPage < totalPages) { load(currentPage + 1); } });
        $(document).on('click', '.view-report', function () {
            var r = reportsById[$(this).data('id')];
            if (!r) { return; }
            $('#modal-user-name').text(r.user_name || '–');
            $('#modal-user-email').text(r.user_email || '–');
            $('#modal-user-id').text(r.reported_user_id != null ? r.reported_user_id : '–');
            $('#modal-user-type').text(r.user_type || '–');
            $('#modal-user-reg-date').text(r.user_reg_date || '–');
            $('#modal-report-id').text('#' + r.id);
            $('#modal-reporter-name').text(r.reporter_name || '–');
            $('#modal-report-date').text(r.date || '–');
            $('#modal-report-type').text(r.reason || '–');
            $('#modal-report-status').text(r.status || '–');
            $('#modal-report-description').text(r.description || '–');
            kbShowModal('#report-modal');
        });
    });
})();
</script>

<?php
include 'admin-footer.php';