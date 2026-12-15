<?php
require_once "../function/admin_auth.php"; // Security check
// Include necessary files
include 'admin-header.php';
include 'admin-sidebar.php';
?>

<!-- Main Content Container -->
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <h1><i class="fas fa-plus-circle"></i> Add New Product</h1>
            <p class="lead">Create a new product listing with detailed information</p>
        </div>
        
        <!-- Breadcrumb -->
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="product.php">Products</a></li>
            <li class="breadcrumb-item active">Add New Product</li>
        </ol>
        
        <!-- Add Product Form -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title"><i class="fas fa-edit"></i> Product Information</h5>
                    </div>
                    <div class="card-body">
                        <form id="add-product-form" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <!-- Basic Information -->
                            <div class="section-title">
                                <h6>Basic Information</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_title">Product Title <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="product_title" name="product_title" required>
                                        <div class="invalid-feedback">Please enter a product title</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_price">Price <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">$</span>
                                            </div>
                                            <input type="number" class="form-control" id="product_price" name="product_price" step="0.01" required>
                                            <div class="invalid-feedback">Please enter a valid price</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_category">Category <span class="text-danger">*</span></label>
                                        <select class="form-control" id="product_category" name="product_category" required>
                                            <option value="">Select Category</option>
                                            <!-- Categories will be loaded dynamically -->
                                        </select>
                                        <div class="invalid-feedback">Please select a category</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_subcategory">Subcategory</label>
                                        <select class="form-control" id="product_subcategory" name="product_subcategory">
                                            <option value="">Select Subcategory</option>
                                            <!-- Subcategories will be loaded dynamically based on selected category -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_condition">Condition <span class="text-danger">*</span></label>
                                        <select class="form-control" id="product_condition" name="product_condition" required>
                                            <option value="">Select Condition</option>
                                            <option value="new">New</option>
                                            <option value="like_new">Like New</option>
                                            <option value="excellent">Excellent</option>
                                            <option value="good">Good</option>
                                            <option value="fair">Fair</option>
                                            <option value="salvage">Salvage</option>
                                        </select>
                                        <div class="invalid-feedback">Please select a condition</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_status">Status</label>
                                        <select class="form-control" id="product_status" name="product_status">
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                            <option value="pending">Pending Review</option>
                                            <option value="sold">Sold</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Description -->
                            <div class="section-title mt-5">
                                <h6>Description & Details</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="product_description">Description <span class="text-danger">*</span></label>
                                        <textarea class="form-control" id="product_description" name="product_description" rows="6" required></textarea>
                                        <div class="invalid-feedback">Please enter a product description</div>
                                        <small class="form-text text-muted">Provide a detailed description of the product (minimum 50 characters)</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_brand">Brand</label>
                                        <input type="text" class="form-control" id="product_brand" name="product_brand">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_model">Model</label>
                                        <input type="text" class="form-control" id="product_model" name="product_model">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Location -->
                            <div class="section-title mt-5">
                                <h6>Location Information</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_area">Area <span class="text-danger">*</span></label>
                                        <select class="form-control" id="product_area" name="product_area" required>
                                            <option value="">Select Area</option>
                                            <!-- Areas will be loaded dynamically -->
                                        </select>
                                        <div class="invalid-feedback">Please select an area</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="product_subarea">Subarea</label>
                                        <select class="form-control" id="product_subarea" name="product_subarea">
                                            <option value="">Select Subarea</option>
                                            <!-- Subareas will be loaded dynamically based on selected area -->
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Images -->
                            <div class="section-title mt-5">
                                <h6>Product Images</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Upload Images <span class="text-danger">*</span></label>
                                        <div class="custom-file-container" data-upload-id="productImages">
                                            <label class="custom-file-container__custom-file">
                                                <input type="file" class="custom-file-container__custom-file__custom-file-input" accept="image/*" multiple required>
                                                <input type="hidden" name="MAX_FILE_SIZE" value="10485760" />
                                                <span class="custom-file-container__custom-file__custom-file-control"></span>
                                            </label>
                                            <div class="custom-file-container__image-preview"></div>
                                            <div class="invalid-feedback">Please upload at least one image</div>
                                            <small class="form-text text-muted">Upload up to 5 images (max 2MB each). First image will be the featured image.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contact Information -->
                            <div class="section-title mt-5">
                                <h6>Seller Information</h6>
                            </div>
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="seller_id">Seller <span class="text-danger">*</span></label>
                                        <select class="form-control" id="seller_id" name="seller_id" required>
                                            <option value="">Select Seller</option>
                                            <!-- Sellers will be loaded dynamically -->
                                        </select>
                                        <div class="invalid-feedback">Please select a seller</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="contact_phone">Contact Phone</label>
                                        <input type="tel" class="form-control" id="contact_phone" name="contact_phone">
                                        <small class="form-text text-muted">Leave empty to use seller's default phone</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Submit Buttons -->
                            <div class="form-actions mt-5">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Product</button>
                                <button type="button" class="btn btn-success ml-2"><i class="fas fa-eye"></i> Save & Preview</button>
                                <button type="reset" class="btn btn-secondary ml-2"><i class="fas fa-undo"></i> Reset Form</button>
                                <a href="product.php" class="btn btn-light ml-2"><i class="fas fa-times"></i> Cancel</a>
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
    
    // Load categories
    $.ajax({
        url: 'api/getCategory.php',
        type: 'GET',
        data: { limit: 500 },
        dataType: 'json',
        success: function(data) {
            var options = '<option value="">Select Category</option>';
            $.each(data.data || [], function(index, category) {
                options += '<option value="' + category.id + '">' + kbEsc(category.categoryname) + '</option>';
            });
            $('#product_category').html(options);
        },
        error: function(xhr, status, error) {
            console.error('Error loading categories:', error);
        }
    });
    
    // Load subcategories when category changes
    $('#product_category').change(function() {
        var categoryId = $(this).val();
        if (categoryId) {
            $.ajax({
                url: 'api/getSubcategory.php',
                type: 'GET',
                data: { category_id: categoryId },
                dataType: 'json',
                success: function(data) {
                    var options = '<option value="">Select Subcategory</option>';
                    $.each(data, function(index, subcategory) {
                        options += '<option value="' + subcategory.id + '">' + kbEsc(subcategory.name) + '</option>';
                    });
                    $('#product_subcategory').html(options);
                },
                error: function(xhr, status, error) {
                    console.error('Error loading subcategories:', error);
                }
            });
        } else {
            $('#product_subcategory').html('<option value="">Select Subcategory</option>');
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
            $('#product_area').html(options);
        },
        error: function(xhr, status, error) {
            console.error('Error loading areas:', error);
        }
    });
    
    // Load subareas when area changes
    $('#product_area').change(function() {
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
                    $('#product_subarea').html(options);
                },
                error: function(xhr, status, error) {
                    console.error('Error loading subareas:', error);
                }
            });
        } else {
            $('#product_subarea').html('<option value="">Select Subarea</option>');
        }
    });
    
    // Load sellers (users)
    $.ajax({
        url: 'api/getUser.php',
        type: 'GET',
        data: { limit: 500 },
        dataType: 'json',
        success: function(data) {
            var options = '<option value="">Select Seller</option>';
            $.each(data.data || [], function(index, user) {
                options += '<option value="' + user.id + '">' + kbEsc(user.name) + ' (' + kbEsc(user.email) + ')</option>';
            });
            $('#seller_id').html(options);
        },
        error: function(xhr, status, error) {
            console.error('Error loading users:', error);
        }
    });
    
    // Initialize file upload plugin
    var upload = new FileUploadWithPreview('productImages', {
        maxFileCount: 5,
        text: {
            chooseFile: 'Choose Images...',
            browse: 'Browse',
            selectedCount: 'files selected'
        }
    });
    
    // Handle form submission
    $('#add-product-form').submit(function(e) {
        e.preventDefault();
        
        if (this.checkValidity() === false) {
            return;
        }
        
        var formData = new FormData(this);
        
        $.ajax({
            url: 'api/createProduct.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    toastr.success('Product added successfully!');
                    setTimeout(function() {
                        window.location.href = 'product.php';
                    }, 2000);
                } else {
                    toastr.error(response.message || 'Error adding product');
                }
            },
            error: function(xhr, status, error) {
                toastr.error('Error: ' + error);
            }
        });
    });
});
</script>

<?php
// Include footer
include 'admin-footer.php';
?>