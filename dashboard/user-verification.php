<?php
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
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="date-filter">Date Range</label>
                            <input type="text" class="form-control" id="date-filter" placeholder="Select date range">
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
                <div>
                    <button type="button" class="btn btn-sm btn-success me-2" id="approve-selected" disabled>
                        <i class="fas fa-check me-1"></i> Approve Selected
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" id="reject-selected" disabled>
                        <i class="fas fa-times me-1"></i> Reject Selected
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
                                <th>User</th>
                                <th>Document Type</th>
                                <th>Submitted Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="verification-requests-table">
                            <!-- Sample data, will be replaced by AJAX -->
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input request-checkbox" type="checkbox" id="request-1">
                                        <label class="form-check-label" for="request-1"></label>
                                    </div>
                                </td>
                                <td>#VR-001</td>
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
                                <td>ID Card</td>
                                <td>2023-06-15</td>
                                <td><span class="badge bg-warning">Pending</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-request" data-id="1">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input request-checkbox" type="checkbox" id="request-2">
                                        <label class="form-check-label" for="request-2"></label>
                                    </div>
                                </td>
                                <td>#VR-002</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-2">
                                            <img src="img/avatars/user2.jpg" alt="User Avatar" class="rounded-circle">
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Jane Smith</h6>
                                            <small class="text-muted">jane.smith@example.com</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Business License</td>
                                <td>2023-06-14</td>
                                <td><span class="badge bg-success">Approved</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-request" data-id="2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input request-checkbox" type="checkbox" id="request-3">
                                        <label class="form-check-label" for="request-3"></label>
                                    </div>
                                </td>
                                <td>#VR-003</td>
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
                                <td>Passport</td>
                                <td>2023-06-12</td>
                                <td><span class="badge bg-danger">Rejected</span></td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-info view-request" data-id="3">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Pagination -->
                <nav aria-label="Verification requests pagination" class="mt-4">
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
                            <p><strong>Verification Status:</strong> <span class="badge bg-warning" id="modal-verification-status">Pending</span></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6>Verification Documents</h6>
                        <div class="mb-3">
                            <p><strong>Document Type:</strong> <span id="modal-document-type">ID Card</span></p>
                            <p><strong>Submitted Date:</strong> <span id="modal-submission-date">2023-06-15</span></p>
                        </div>
                        <div class="document-preview mb-3">
                            <h6>Document Preview</h6>
                            <div class="document-images" id="modal-document-images">
                                <img src="img/documents/id-front.jpg" alt="ID Front" class="img-fluid mb-2 rounded">
                                <img src="img/documents/id-back.jpg" alt="ID Back" class="img-fluid rounded">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Additional Information</h6>
                        <div class="mb-3">
                            <p id="modal-additional-info">The user has provided additional information about their business and verification purpose.</p>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-12">
                        <h6>Admin Notes</h6>
                        <div class="mb-3">
                            <textarea class="form-control" id="modal-admin-notes" rows="3" placeholder="Add notes about this verification request"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-danger" id="modal-reject-btn">Reject</button>
                <button type="button" class="btn btn-success" id="modal-approve-btn">Approve</button>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for User Verification Page -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date range picker
        if ($.fn.daterangepicker) {
            $('#date-filter').daterangepicker({
                opens: 'left',
                autoUpdateInput: false,
                locale: {
                    cancelLabel: 'Clear'
                }
            });
            
            $('#date-filter').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('MM/DD/YYYY') + ' - ' + picker.endDate.format('MM/DD/YYYY'));
            });
            
            $('#date-filter').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
        }
        
        // Handle select all checkbox
        $('#select-all').change(function() {
            $('.request-checkbox').prop('checked', $(this).prop('checked'));
            updateBulkActionButtons();
        });
        
        // Handle individual checkboxes
        $(document).on('change', '.request-checkbox', function() {
            updateBulkActionButtons();
            
            // Update select all checkbox
            if ($('.request-checkbox:checked').length === $('.request-checkbox').length) {
                $('#select-all').prop('checked', true);
            } else {
                $('#select-all').prop('checked', false);
            }
        });
        
        // Update bulk action buttons state
        function updateBulkActionButtons() {
            if ($('.request-checkbox:checked').length > 0) {
                $('#approve-selected, #reject-selected').prop('disabled', false);
            } else {
                $('#approve-selected, #reject-selected').prop('disabled', true);
            }
        }
        
        // Handle view request button
        $(document).on('click', '.view-request', function() {
            const requestId = $(this).data('id');
            
            // In a real implementation, you would fetch the request details via AJAX
            // For now, we'll just show the modal with sample data
            $('#verification-modal').modal('show');
            
            // You would populate the modal with the fetched data
            // This is just placeholder code
            if (requestId === 1) {
                $('#modal-verification-status').removeClass().addClass('badge bg-warning').text('Pending');
            } else if (requestId === 2) {
                $('#modal-verification-status').removeClass().addClass('badge bg-success').text('Approved');
            } else {
                $('#modal-verification-status').removeClass().addClass('badge bg-danger').text('Rejected');
            }
        });
        
        // Handle approve button in modal
        $('#modal-approve-btn').click(function() {
            // In a real implementation, you would send an AJAX request to approve the verification
            alert('Verification request approved!');
            $('#verification-modal').modal('hide');
            
            // You would then refresh the table or update the specific row
        });
        
        // Handle reject button in modal
        $('#modal-reject-btn').click(function() {
            // In a real implementation, you would send an AJAX request to reject the verification
            alert('Verification request rejected!');
            $('#verification-modal').modal('hide');
            
            // You would then refresh the table or update the specific row
        });
        
        // Handle bulk approve
        $('#approve-selected').click(function() {
            const selectedIds = [];
            $('.request-checkbox:checked').each(function() {
                selectedIds.push($(this).attr('id').replace('request-', ''));
            });
            
            // In a real implementation, you would send an AJAX request to approve the selected verifications
            alert('Approved ' + selectedIds.length + ' verification requests!');
            
            // You would then refresh the table or update the specific rows
        });
        
        // Handle bulk reject
        $('#reject-selected').click(function() {
            const selectedIds = [];
            $('.request-checkbox:checked').each(function() {
                selectedIds.push($(this).attr('id').replace('request-', ''));
            });
            
            // In a real implementation, you would send an AJAX request to reject the selected verifications
            alert('Rejected ' + selectedIds.length + ' verification requests!');
            
            // You would then refresh the table or update the specific rows
        });
        
        // Handle filter application
        $('#apply-filters').click(function() {
            const status = $('#status-filter').val();
            const dateRange = $('#date-filter').val();
            const searchTerm = $('#search-verification').val();
            
            // In a real implementation, you would send an AJAX request to filter the data
            console.log('Filtering by:', { status, dateRange, searchTerm });
            
            // You would then update the table with the filtered data
        });
        
        // In a real implementation, you would load the initial data via AJAX
        // loadVerificationRequests();
    });
    
    // Function to load verification requests via AJAX
    function loadVerificationRequests(page = 1, filters = {}) {
        // This is a placeholder for the actual AJAX implementation
        /*
        $.ajax({
            url: 'api/getVerificationRequests.php',
            type: 'GET',
            data: {
                page: page,
                ...filters
            },
            success: function(response) {
                if (response.status === 'success') {
                    // Update table with the received data
                    updateVerificationTable(response.data);
                    
                    // Update pagination
                    updatePagination(response.pagination);
                } else {
                    // Handle error
                    alert('Error loading verification requests: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                // Handle AJAX error
                alert('Error: ' + error);
            }
        });
        */
    }
    
    // Function to update the verification table with new data
    function updateVerificationTable(data) {
        // This is a placeholder for the actual implementation
        /*
        let tableHtml = '';
        
        data.forEach(function(request) {
            let statusClass = '';
            switch(request.status) {
                case 'pending':
                    statusClass = 'bg-warning';
                    break;
                case 'approved':
                    statusClass = 'bg-success';
                    break;
                case 'rejected':
                    statusClass = 'bg-danger';
                    break;
            }
            
            tableHtml += `
                <tr>
                    <td>
                        <div class="form-check">
                            <input class="form-check-input request-checkbox" type="checkbox" id="request-${request.id}">
                            <label class="form-check-label" for="request-${request.id}"></label>
                        </div>
                    </td>
                    <td>#VR-${request.id.toString().padStart(3, '0')}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <img src="${request.avatar || 'img/avatars/default.jpg'}" alt="User Avatar" class="rounded-circle">
                            </div>
                            <div>
                                <h6 class="mb-0">${request.name}</h6>
                                <small class="text-muted">${request.email}</small>
                            </div>
                        </div>
                    </td>
                    <td>${request.document_type}</td>
                    <td>${request.submitted_date}</td>
                    <td><span class="badge ${statusClass}">${request.status.charAt(0).toUpperCase() + request.status.slice(1)}</span></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-info view-request" data-id="${request.id}">
                            <i class="fas fa-eye"></i>
                        </button>
                    </td>
                </tr>
            `;
        });
        
        $('#verification-requests-table').html(tableHtml);
        */
    }
    
    // Function to update pagination
    function updatePagination(pagination) {
        // This is a placeholder for the actual implementation
        /*
        let paginationHtml = '';
        
        // Previous button
        paginationHtml += `
            <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${pagination.current_page - 1}" tabindex="-1" ${pagination.current_page === 1 ? 'aria-disabled="true"' : ''}>Previous</a>
            </li>
        `;
        
        // Page numbers
        for (let i = 1; i <= pagination.total_pages; i++) {
            paginationHtml += `
                <li class="page-item ${pagination.current_page === i ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
        }
        
        // Next button
        paginationHtml += `
            <li class="page-item ${pagination.current_page === pagination.total_pages ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${pagination.current_page + 1}" ${pagination.current_page === pagination.total_pages ? 'aria-disabled="true"' : ''}>Next</a>
            </li>
        `;
        
        $('.pagination').html(paginationHtml);
        
        // Add event listener to pagination links
        $('.pagination .page-link').click(function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            
            // Get current filters
            const filters = {
                status: $('#status-filter').val(),
                date_range: $('#date-filter').val(),
                search: $('#search-verification').val()
            };
            
            // Load verification requests for the selected page with current filters
            loadVerificationRequests(page, filters);
        });
        */
    }
</script>

<?php
// Include footer
include 'admin-footer.php';
?>