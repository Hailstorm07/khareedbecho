<?php
require_once "../function/admin_auth.php"; // Security check
include 'admin-header.php';
include 'admin-sidebar.php';
?>

<div class="content-wrapper">
    <div class="container-fluid">
        <div class="page-header">
            <h1><i class="fas fa-user-plus"></i> Add New User</h1>
            <p class="lead">Create a new user account with specific roles and permissions</p>
        </div>
        
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="manageUser.php">Users</a></li>
            <li class="breadcrumb-item active">Add New User</li>
        </ol>
        
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-edit"></i> User Information</h5>
                    </div>
                    <div class="card-body">
                        <form id="add-user-form" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <div class="section-title">
                                <h6>Basic Information</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_name">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="user_name" name="user_name" required>
                                        <div class="invalid-feedback">Please enter the user's full name</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_email">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" id="user_email" name="user_email" required>
                                        <div class="invalid-feedback">Please enter a valid email address</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_phone">Phone Number</label>
                                        <input type="tel" class="form-control" id="user_phone" name="user_phone">
                                        <small class="form-text text-muted">Format: +1234567890</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_status">Account Status</label>
                                        <select class="form-control" id="user_status" name="user_status">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                            <option value="pending">Pending Verification</option>
                                            <option value="suspended">Suspended</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="section-title mt-5">
                                <h6>Account Credentials</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_password">Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="user_password" name="user_password" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="user_password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="invalid-feedback">Please enter a password</div>
                                        </div>
                                        <small id="password-strength" class="form-text"></small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="confirm_password">Confirm Password <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                            <div class="input-group-append">
                                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="confirm_password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            <div class="invalid-feedback">Please confirm the password</div>
                                        </div>
                                        <div id="password-match" class="form-text"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="send_credentials" name="send_credentials" checked>
                                            <label class="custom-control-label" for="send_credentials">Send login credentials to user's email</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="require_reset" name="require_reset" checked>
                                            <label class="custom-control-label" for="require_reset">Require password reset on first login</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Profile Information -->
                            <div class="section-title mt-5">
                                <h6>Profile Information</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_area">Area</label>
                                        <select class="form-control" id="user_area" name="user_area">
                                            <option value="">Select Area</option>
                                            <!-- Areas will be loaded dynamically -->
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_subarea">Subarea</label>
                                        <select class="form-control" id="user_subarea" name="user_subarea">
                                            <option value="">Select Subarea</option>
                                            <!-- Subareas will be loaded dynamically based on selected area -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="user_bio">Bio</label>
                                        <textarea class="form-control" id="user_bio" name="user_bio" rows="3"></textarea>
                                        <small class="form-text text-muted">Brief description about the user (max 500 characters)</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Profile Picture -->
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Profile Picture</label>
                                        <div class="custom-file-container" data-upload-id="profilePicture">
                                            <label class="custom-file-container__custom-file">
                                                <input type="file" class="custom-file-container__custom-file__custom-file-input" accept="image/*" name="profile_picture">
                                                <input type="hidden" name="MAX_FILE_SIZE" value="2097152" />
                                                <span class="custom-file-container__custom-file__custom-file-control"></span>
                                            </label>
                                            <div class="custom-file-container__image-preview"></div>
                                            <small class="form-text text-muted">Maximum file size: 2MB. Recommended dimensions: 300x300px</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Verification Documents</label>
                                        <div class="custom-file-container" data-upload-id="verificationDocs">
                                            <label class="custom-file-container__custom-file">
                                                <input type="file" class="custom-file-container__custom-file__custom-file-input" multiple name="verification_docs[]">
                                                <input type="hidden" name="MAX_FILE_SIZE" value="5242880" />
                                                <span class="custom-file-container__custom-file__custom-file-control"></span>
                                            </label>
                                            <div class="custom-file-container__image-preview"></div>
                                            <small class="form-text text-muted">Upload ID proof or other verification documents (optional)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Permissions -->
                            <div class="section-title mt-5">
                                <h6>Permissions & Settings</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="user_role">User Role <span class="text-danger">*</span></label>
                                        <select class="form-control" id="user_role" name="user_role" required>
                                            <option value="">Select Role</option>
                                            <option value="buyer">Buyer</option>
                                            <option value="seller">Seller</option>
                                            <option value="both">Buyer & Seller</option>
                                            <option value="premium">Premium Member</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a user role</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="verification_status">Verification Status</label>
                                        <select class="form-control" id="verification_status" name="verification_status">
                                            <option value="unverified">Unverified</option>
                                            <option value="pending">Pending Verification</option>
                                            <option value="verified">Verified</option>
                                            <option value="rejected">Verification Rejected</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Account Settings</label>
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="email_notifications" name="email_notifications" checked>
                                            <label class="custom-control-label" for="email_notifications">Enable email notifications</label>
                                        </div>
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="sms_notifications" name="sms_notifications">
                                            <label class="custom-control-label" for="sms_notifications">Enable SMS notifications</label>
                                        </div>
                                        <div class="custom-control custom-switch mb-2">
                                            <input type="checkbox" class="custom-control-input" id="two_factor_auth" name="two_factor_auth">
                                            <label class="custom-control-label" for="two_factor_auth">Enable two-factor authentication</label>
                                        </div>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="featured_seller" name="featured_seller">
                                            <label class="custom-control-label" for="featured_seller">Featured seller (premium visibility)</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="form-actions mt-5">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create User</button>
                                <button type="button" class="btn btn-success ml-2"><i class="fas fa-user-plus"></i> Create & Add Another</button>
                                <button type="reset" class="btn btn-secondary ml-2"><i class="fas fa-undo"></i> Reset Form</button>
                                <a href="manageUser.php" class="btn btn-light ml-2"><i class="fas fa-times"></i> Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for Dynamic Form Functionality -->
<script>
$(document).ready(function() {
    // Form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();
    
    // Initialize file upload plugins
    var profilePictureUpload = new FileUploadWithPreview('profilePicture', {
        maxFileCount: 1,
        text: {
            chooseFile: 'Choose Image...',
            browse: 'Browse',
            selectedCount: 'file selected'
        }
    });
    
    var verificationDocsUpload = new FileUploadWithPreview('verificationDocs', {
        maxFileCount: 3,
        text: {
            chooseFile: 'Choose Files...',
            browse: 'Browse',
            selectedCount: 'files selected'
        }
    });
    
    // Toggle password visibility
    $('.toggle-password').click(function() {
        var targetId = $(this).data('target');
        var input = $('#' + targetId);
        var icon = $(this).find('i');
        
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('fa-eye').addClass('fa-eye-slash');
        } else {
            input.attr('type', 'password');
            icon.removeClass('fa-eye-slash').addClass('fa-eye');
        }
    });
    
    // Password strength checker
    $('#user_password').keyup(function() {
        var password = $(this).val();
        var strength = 0;
        var feedback = $('#password-strength');
        
        if (password.length >= 8) strength += 1;
        if (password.match(/[a-z]+/)) strength += 1;
        if (password.match(/[A-Z]+/)) strength += 1;
        if (password.match(/[0-9]+/)) strength += 1;
        if (password.match(/[^a-zA-Z0-9]+/)) strength += 1;
        
        switch(strength) {
            case 0:
            case 1:
                feedback.text('Very Weak').removeClass().addClass('text-danger');
                break;
            case 2:
                feedback.text('Weak').removeClass().addClass('text-warning');
                break;
            case 3:
                feedback.text('Moderate').removeClass().addClass('text-info');
                break;
            case 4:
                feedback.text('Strong').removeClass().addClass('text-success');
                break;
            case 5:
                feedback.text('Very Strong').removeClass().addClass('text-success');
                break;
        }
    });
    
    // Password match checker
    $('#confirm_password').keyup(function() {
        var password = $('#user_password').val();
        var confirmPassword = $(this).val();
        var feedback = $('#password-match');
        
        if (password === confirmPassword) {
            feedback.text('Passwords match').removeClass().addClass('text-success');
        } else {
            feedback.text('Passwords do not match').removeClass().addClass('text-danger');
        }
    });
    
    // Load areas
    $.ajax({
        url: 'api/getArea.php',
        type: 'GET',
        data: { limit: 500 },
        dataType: 'json',
        success: function(data) {
            var options = '<option value="">Select Area</option>';
            $.each(data.data || [], function(index, area) {
                options += '<option value="' + area.id + '">' + kbEsc(area.areaname) + '</option>';
            });
            $('#user_area').html(options);
        },
        error: function(xhr, status, error) {
            console.error('Error loading areas:', error);
        }
    });
    
    // Load subareas when area changes
    $('#user_area').change(function() {
        var areaId = $(this).val();
        if (areaId) {
            $.ajax({
                url: 'api/getSubarea.php',
                type: 'GET',
                data: { area_id: areaId },
                dataType: 'json',
                success: function(data) {
                    var options = '<option value="">Select Subarea</option>';
                    $.each(data, function(index, subarea) {
                        options += '<option value="' + subarea.id + '">' + kbEsc(subarea.name) + '</option>';
                    });
                    $('#user_subarea').html(options);
                },
                error: function(xhr, status, error) {
                    console.error('Error loading subareas:', error);
                }
            });
        } else {
            $('#user_subarea').html('<option value="">Select Subarea</option>');
        }
    });
    
    // Handle form submission
    $('#add-user-form').submit(function(e) {
        e.preventDefault();
        
        if (this.checkValidity() === false) {
            return;
        }
        
        var password = $('#user_password').val();
        var confirmPassword = $('#confirm_password').val();
        
        if (password !== confirmPassword) {
            toastr.error('Passwords do not match');
            return;
        }
        
        var formData = new FormData(this);
        
        $.ajax({
            url: 'api/createUser.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success('User created successfully!');
                    setTimeout(function() {
                        window.location.href = 'manageUser.php';
                    }, 2000);
                } else {
                    toastr.error(response.message || 'Error creating user');
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Error: ' + error);
            }
        });
    });
    
    $('.btn-success').click(function() {
        $('#add-user-form').data('redirect', 'add-user.php').submit();
    });
});
</script>

<?php
include 'admin-footer.php';
?>