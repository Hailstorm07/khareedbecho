<?php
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
                                <h2 class="mb-0 mt-2">124</h2>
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
                                <h2 class="mb-0 mt-2">42</h2>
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
                                <h2 class="mb-0 mt-2">68</h2>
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
                                <h2 class="mb-0 mt-2">14</h2>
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
                <div>
                    <button type="button" class="btn btn-sm btn-success me-2" id="resolve-selected" disabled>
                        <i class="fas fa-check me-1"></i> Resolve Selected
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" id="block-selected" disabled>
                        <i class="fas fa-ban me-1"></i> Block Selected Users
                    </button>
                </div>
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
                        <tbody id="user-reports-table">
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input report-checkbox" type="checkbox" id="report-1">
                                        <label class="form-check-label" for="report-1"></label>
                                    </div>
                                </td>
                                <td>#UR-001</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <img src="img/avatars/user1.jpg" alt="User Avatar" class="rounded-circle">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">John Doe</h6>
                                            <small class="text-muted">john.doe@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <img src="img/avatars/user2.jpg" alt="Reporter Avatar" class="rounded-circle">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Jane Smith</h6>
                                            <small class="text-muted">jane.smith@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Spam</td>
                                <td>2023-06-15</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-report" data-id="1">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input report-checkbox" type="checkbox" id="report-2">
                                        <label class="form-check-label" for="report-2"></label>
                                    </div>
                                </td>
                                <td>#UR-002</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <img src="img/avatars/user3.jpg" alt="User Avatar" class="rounded-circle">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Robert Johnson</h6>
                                            <small class="text-muted">robert.j@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <img src="img/avatars/user4.jpg" alt="Reporter Avatar" class="rounded-circle">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Michael Brown</h6>
                                            <small class="text-muted">michael.b@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Scam/Fraud</td>
                                <td>2023-06-14</td>
                                <td><span class="badge bg-info">Investigating</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-report" data-id="2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input report-checkbox" type="checkbox" id="report-3">
                                        <label class="form-check-label" for="report-3"></label>
                                    </div>
                                </td>
                                <td>#UR-003</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <img src="img/avatars/user5.jpg" alt="User Avatar" class="rounded-circle">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Sarah Wilson</h6>
                                            <small class="text-muted">sarah.w@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <img src="img/avatars/user6.jpg" alt="Reporter Avatar" class="rounded-circle">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">David Miller</h6>
                                            <small class="text-muted">david.m@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Harassment</td>
                                <td>2023-06-12</td>
                                <td><span class="badge bg-success">Resolved</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-report" data-id="3">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <nav aria-label="User reports pagination" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <li class="page-item disabled">
                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Previous</a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#">Next</a>
                        </li>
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
                            <div class="avatar avatar-md me-3">
                                <img src="img/avatars/user1.jpg" alt="User Avatar" class="rounded-circle" id="modal-user-avatar">
                            </div>
                            <div>
                                <h5 class="mb-0" id="modal-user-name">John Doe</h5>
                                <p class="text-muted mb-0" id="modal-user-email">john.doe@example.com</p>
                            </div>
                        </div>
                        <div class="mb-3">
                            <p><strong>User ID:</strong> <span id="modal-user-id">12345</span></p>
                            <p><strong>Account Type:</strong> <span id="modal-user-type">Seller</span></p>
                            <p><strong>Registration Date:</strong> <span id="modal-user-reg-date">2023-01-15</span></p>
                            <p><strong>Total Reports:</strong> <span id="modal-total-reports">3</span></p>
                        </div>
                        <div class="mb-3">
                            <h6>User Activity</h6>
                            <p><strong>Products Listed:</strong> <span id="modal-products-count">12</span></p>
                            <p><strong>Last Active:</strong> <span id="modal-last-active">2023-06-14</span></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Report Information</h6>
                        <div class="mb-3">
                            <p><strong>Report ID:</strong> <span id="modal-report-id">#UR-001</span></p>
                            <p><strong>Reported By:</strong> <span id="modal-reporter-name">Jane Smith</span></p>
                            <p><strong>Report Date:</strong> <span id="modal-report-date">2023-06-15</span></p>
                            <p><strong>Report Type:</strong> <span id="modal-report-type">Spam</span></p>
                            <p><strong>Status:</strong> <span class="badge bg-warning" id="modal-report-status">Pending</span></p>
                        </div>
                        <div class="mb-3">
                            <h6>Report Description</h6>
                            <p id="modal-report-description">This user is sending spam messages to multiple users and posting fake listings with misleading information.</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Evidence</h6>
                        <div class="evidence-images mb-3" id="modal-evidence-images">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <img src="img/evidence/screenshot1.jpg" alt="Evidence 1" class="img-fluid rounded">
                                </div>
                                <div class="col-md-4 mb-2">
                                    <img src="img/evidence/screenshot2.jpg" alt="Evidence 2" class="img-fluid rounded">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Admin Notes</h6>
                        <div class="mb-3">
                            <textarea class="form-control" id="modal-admin-notes" rows="3" placeholder="Add notes about this report"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-warning" id="modal-investigate-btn">Mark as Investigating</button>
                <button type="button" class="btn btn-danger" id="modal-block-btn">Block User</button>
                <button type="button" class="btn btn-success" id="modal-resolve-btn">Resolve Report</button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for User Reports Page -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Handle select all checkbox
        $('#select-all').change(function() {
            $('.report-checkbox').prop('checked', $(this).prop('checked'));
            updateBulkActionButtons();
        });
        
        // Handle individual checkboxes
        $(document).on('change', '.report-checkbox', function() {
            updateBulkActionButtons();
            
            // Update select all checkbox
            if ($('.report-checkbox:checked').length === $('.report-checkbox').length) {
                $('#select-all').prop('checked', true);
            } else {
                $('#select-all').prop('checked', false);
            }
        });
        
        // Update bulk action buttons state
        function updateBulkActionButtons() {
            if ($('.report-checkbox:checked').length > 0) {
                $('#resolve-selected, #block-selected').prop('disabled', false);
            } else {
                $('#resolve-selected, #block-selected').prop('disabled', true);
            }
        }
        
        $(document).on('click', '.view-report', function() {
            const reportId = $(this).data('id');
            
            $('#report-modal').modal('show');
            
            if (reportId === 1) {
                $('#modal-report-status').removeClass().addClass('badge bg-warning').text('Pending');
            } else if (reportId === 2) {
                $('#modal-report-status').removeClass().addClass('badge bg-info').text('Investigating');
            } else {
                $('#modal-report-status').removeClass().addClass('badge bg-success').text('Resolved');
            }
        });
        
        $('#modal-investigate-btn').click(function() {
            alert('Report marked as investigating!');
            $('#modal-report-status').removeClass().addClass('badge bg-info').text('Investigating');
        });
        
        $('#modal-resolve-btn').click(function() {
            alert('Report resolved!');
            $('#modal-report-status').removeClass().addClass('badge bg-success').text('Resolved');
        });
        
        $('#modal-block-btn').click(function() {
            if (confirm('Are you sure you want to block this user? This will prevent them from accessing the platform.')) {
                alert('User blocked!');
                $('#report-modal').modal('hide');
            }
        });
        
        $('#resolve-selected').click(function() {
            const selectedIds = [];
            $('.report-checkbox:checked').each(function() {
                selectedIds.push($(this).attr('id').replace('report-', ''));
            });
            
            alert('Resolved ' + selectedIds.length + ' reports!');
        });
        
        $('#block-selected').click(function() {
            const selectedIds = [];
            $('.report-checkbox:checked').each(function() {
                selectedIds.push($(this).attr('id').replace('report-', ''));
            });
            
            if (confirm('Are you sure you want to block ' + selectedIds.length + ' users? This will prevent them from accessing the platform.')) {
                alert('Blocked ' + selectedIds.length + ' users!');
            }
        });
        
        $('#apply-filters').click(function() {
            const status = $('#status-filter').val();
            const reportType = $('#report-type').val();
            const searchTerm = $('#search-reports').val();
            
            console.log('Filtering by:', { status, reportType, searchTerm });
        });
    });
    
    function loadUserReports(page = 1, filters = {}) {
    }
    
    function updateReportsTable(data) {
    }
    
    function updatePagination(pagination) {
    }
    
    function updateReportStats(stats) {
    }
</script>

<?php
include 'admin-footer.php';