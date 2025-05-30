<?php
session_start();
include('function/connection.php');
include('function/library.php');
include('function/validation.php');

// Check if user is logged in
checkUserLogin();

// Include Firebase handler
require_once('include/firebase-handler.php');

// Add custom CSS for the ad posting page
$customCssPath = 'assets/css/adpost-custom.css';

$formErrors = [];
$formData = [];

if (isset($_POST['submit'])) {
    // Store form data for re-display if validation fails
    $formData = [
        'area' => $_POST['area'] ?? '',
        'category' => $_POST['category'] ?? '',
        'subcategory' => $_POST['subcategory'] ?? '',
        'product_title' => $_POST['product_title'] ?? '',
        'description' => $_POST['description'] ?? '',
        'ad_type' => $_POST['ad_type'] ?? '',
        'price' => $_POST['price'] ?? '',
        'condition' => $_POST['condition'] ?? ''
    ];
    
    // Validate form inputs
    // Area validation
    if (empty($_POST['area'])) {
        $formErrors['area'] = "Please select an area";
    }
    
    // Category validation
    if (empty($_POST['category'])) {
        $formErrors['category'] = "Please select a category";
    }
    
    // Subcategory validation
    if (empty($_POST['subcategory'])) {
        $formErrors['subcategory'] = "Please select a subcategory";
    }
    
    // Product title validation
    if (!validateText($_POST['product_title'], 5, 100)) {
        $formErrors['product_title'] = "Product title must be between 5 and 100 characters";
    }
    
    // Description validation
    if (!validateText($_POST['description'], 10, 1000)) {
        $formErrors['description'] = "Description must be between 10 and 1000 characters";
    }
    
    // Ad type validation
    if (empty($_POST['ad_type'])) {
        $formErrors['ad_type'] = "Please select an ad type";
    }
    
    // Price validation
    if (empty($_POST['price']) || !is_numeric($_POST['price']) || $_POST['price'] <= 0) {
        $formErrors['price'] = "Please enter a valid price";
    }
    
    // Condition validation
    if (empty($_POST['condition'])) {
        $formErrors['condition'] = "Please select a condition";
    }
    
    // Firebase image URL validation
    $imagePath = '';
    
    if (isset($_POST['firebase_image_urls']) && !empty($_POST['firebase_image_urls'])) {
        // Use the first Firebase image URL as primary image
        $firebaseUrls = json_decode($_POST['firebase_image_urls'], true);
        if (is_array($firebaseUrls) && !empty($firebaseUrls)) {
            $imagePath = $firebaseUrls[0]; // Use first image as primary
            
            // Validate that it's a Firebase Storage URL
            if (!isFirebaseStorageUrl($imagePath)) {
                $formErrors['product_image'] = "Invalid image URL format";
            }
        } else {
            // Check if we have traditional uploads as a fallback
            if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
                // Process traditional upload instead
                $useTraditionalUpload = true;
            } else {
                $formErrors['product_image'] = "Please upload at least one image";
            }
        }
    } else {
        // Fallback to traditional file upload if Firebase upload failed
        if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
            $useTraditionalUpload = true;
        } else {
            $formErrors['product_image'] = "Please upload at least one image";
        }
    }
    
    // Process traditional upload if needed
    if (isset($useTraditionalUpload) && $useTraditionalUpload) {
        $uploadedFile = $_FILES['images'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $maxSize = 2 * 1024 * 1024; // 2MB
        
        // Process the first image only for now
        if (!in_array($uploadedFile['type'][0], $allowedTypes)) {
            $formErrors['product_image'] = "Only JPG, PNG, and GIF images are allowed";
        } elseif ($uploadedFile['size'][0] > $maxSize) {
            $formErrors['product_image'] = "Image size should not exceed 2MB";
        } else {
            $uploadDir = 'images/';
            
            // Make sure the directory exists
            if (!file_exists($uploadDir) && !is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            // Create a unique filename using timestamp and preserve extension
            $fileExtension = pathinfo($uploadedFile['name'][0], PATHINFO_EXTENSION);
            $fileName = time() . '_' . basename($uploadedFile['name'][0]);
            $targetPath = $uploadDir . $fileName;
            
            // Move the uploaded file
            if (!move_uploaded_file($uploadedFile['tmp_name'][0], $targetPath)) {
                $formErrors['product_image'] = "Failed to upload image. Please try again.";
                error_log("Failed to move uploaded file from {$uploadedFile['tmp_name'][0]} to {$targetPath}");
            } else {
                // Set proper permissions and store the path
                chmod($targetPath, 0644);
                $imagePath = $targetPath;
                
                // Debug log
                error_log("Image uploaded successfully to: {$imagePath}");
                
                // Verify the file exists after upload
                if (!file_exists($imagePath)) {
                    error_log("WARNING: File doesn't appear to exist at {$imagePath} after successful upload!");
                }
                
                // Process additional images
                $additionalImages = [];
                for ($i = 1; $i < min(5, count($uploadedFile['name'])); $i++) {
                    if (empty($uploadedFile['name'][$i])) continue;
                    
                    if (!in_array($uploadedFile['type'][$i], $allowedTypes)) {
                        continue; // Skip invalid types
                    }
                    
                    if ($uploadedFile['size'][$i] > $maxSize) {
                        continue; // Skip files too large
                    }
                    
                    // Create a unique filename
                    $additionalExt = pathinfo($uploadedFile['name'][$i], PATHINFO_EXTENSION);
                    $additionalName = time() . '_additional_' . $i . '_' . basename($uploadedFile['name'][$i]);
                    $additionalPath = $uploadDir . $additionalName;
                    
                    if (move_uploaded_file($uploadedFile['tmp_name'][$i], $additionalPath)) {
                        chmod($additionalPath, 0644);
                        $additionalImages[] = $additionalPath;
                    }
                }
            }
        }
    }
    
    // If no validation errors, proceed with ad posting
    if (empty($formErrors)) {
        $area = sanitizeInput($_POST['area']);
        $category = htmlspecialchars(strip_tags(trim($_POST['category'])), ENT_QUOTES, 'UTF-8');
        $subcategory = sanitizeInput($_POST['subcategory']);
        $productTitle = sanitizeInput($_POST['product_title']);
        $description = sanitizeInput($_POST['description']);
        $adType = sanitizeInput($_POST['ad_type']);
        $price = sanitizeInput($_POST['price']);
        $currentDate = date('Y-m-d H:i:s');
        $userId = $_SESSION['user_id'] ?? 0; // Use correct session variable name
        
        // Get contact information
        $phone = sanitizeInput($_POST['phone']);
        $email = sanitizeInput($_POST['email']);
        
        // Get condition value
        $condition = sanitizeInput($_POST['condition']);
        
        // Handle additional images (if any)
        $additionalImages = '';
        if (isset($_POST['firebase_image_urls'])) {
            $firebaseUrls = json_decode($_POST['firebase_image_urls'], true);
            if (is_array($firebaseUrls) && count($firebaseUrls) > 1) {
                // Store additional images as JSON (excluding the primary image)
                $additionalImages = json_encode(array_slice($firebaseUrls, 1));
            }
        }
        
        // Use prepared statement for insert
        $stmt = $con->prepare("INSERT INTO product(areaid, categoryid, subcategoryid, title, description, `condition`, adtype, price, image, additional_images, user_id, adddate, phone, email) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iiisssssssssss", $area, $category, $subcategory, $productTitle, $description, $condition, $adType, $price, $imagePath, $additionalImages, $userId, $currentDate, $phone, $email);
        
        if ($stmt->execute()) {
            $adPostSuccess = true;
            // Clear form data after successful posting
            $formData = [];
        } else {
            $formErrors['database'] = "Ad posting failed: " . $con->error;
        }
    }
}

// Fetch categories for dropdown
$categoriesQuery = "SELECT * FROM category ORDER BY categoryname ASC";
$categoriesResult = mysqli_query($con, $categoriesQuery);
$categories = [];
while ($row = mysqli_fetch_assoc($categoriesResult)) {
    $categories[] = $row;
}

// Fetch areas for dropdown
$areasQuery = "SELECT * FROM area ORDER BY areaname ASC";
$areasResult = mysqli_query($con, $areasQuery);
$areas = [];
while ($row = mysqli_fetch_assoc($areasResult)) {
    $areas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Your Ad - KhareedBecho</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="assets/css/adpost-custom.css">
    <link rel="stylesheet" href="css/form-progress.css">
    
    <!-- Firebase SDK -->
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-storage.js"></script>
    
    <!-- Firebase Configuration -->
    <?php echo getFirebaseConfigScript(); ?>
    
    <!-- Fallback Firebase Configuration (in case the above fails) -->
    <script>
        // If Firebase is not initialized by the PHP script, initialize it here
        document.addEventListener('DOMContentLoaded', function() {
            // Check if Firebase is already initialized
            if (typeof firebase === 'undefined' || !firebase.apps || !firebase.apps.length) {
                console.log("Using fallback Firebase configuration");
                // Firebase configuration from config/firebase-config.php
                const firebaseConfig = {
                    apiKey: "AIzaSyCQVYRZ1i789Ig34kbHFE4nZ26PLXN6WYk",
                    authDomain: "khareed-becho.firebaseapp.com",
                    projectId: "khareed-becho",
                    storageBucket: "khareed-becho.firebasestorage.app",
                    messagingSenderId: "1009706143731",
                    appId: "1:1009706143731:web:92c2e0dc09a3a14c1f8c86"
                };
                
                try {
                    // Initialize Firebase with the fallback config
                    firebase.initializeApp(firebaseConfig);
                    console.log("Firebase initialized with fallback configuration");
                    // Make it available to the global scope
                    window.firebaseConfig = firebaseConfig;
                } catch (error) {
                    console.error("Failed to initialize Firebase with fallback config:", error);
                }
            }
        });
    </script>
    
    <style>
        #image-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .img-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border: 1px solid #ddd;
            border-radius: 5px;
            position: relative;
        }
        .img-preview-wrapper {
            position: relative;
        }
        .img-delete-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            background: rgba(255, 0, 0, 0.7);
            color: white;
            border: none;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .firebase-upload-progress {
            height: 4px;
            margin-top: 10px;
            border-radius: 2px;
            overflow: hidden;
            background-color: #f5f5f5;
            display: none;
        }
        .firebase-upload-progress-bar {
            height: 100%;
            background-color: #4caf50;
            width: 0%;
            transition: width 0.3s ease;
        }
        
        /* Fix for image controls */
        #image-controls.visible {
            display: flex !important;
        }
    </style>
</head>
<body>

<?php include 'include/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <?php if (isset($adPostSuccess) && $adPostSuccess): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="fas fa-check-circle me-2"></i> <strong>Success!</strong> Your ad has been posted successfully. It will be visible after review.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php endif; ?>
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-bullhorn"></i> Post Your Ad</h4>
                </div>
                <div class="card-body p-4">
                    <!-- Progress Bar -->
                    <div class="form-progress mb-4">
                        <div class="progress-step active" data-step="1">
                            <div class="step-circle">1</div>
                            <div class="step-text">Basic Info</div>
                        </div>
                        <div class="progress-step" data-step="2">
                            <div class="step-circle">2</div>
                            <div class="step-text">Details</div>
                        </div>
                        <div class="progress-step" data-step="3">
                            <div class="step-circle">3</div>
                            <div class="step-text">Contact</div>
                        </div>
                    </div>

                    <!-- Ad Posting Form -->
                    <form id="adPostForm" action="adspost.php" method="post" enctype="multipart/form-data">
                        <!-- Hidden field for Firebase image URLs -->
                        <input type="hidden" name="firebase_image_urls" id="firebase_image_urls" value="">
                        
                        <!-- Step 1: Basic Information -->
                        <div class="form-section active" data-step="1">
                            <h5 class="mb-3"><i class="fas fa-info-circle text-primary"></i> Basic Information</h5>
                            
                            <div class="mb-3">
                                <label for="product_title" class="form-label">Ad Title</label>
                                <input type="text" class="form-control" id="product_title" name="product_title" value="<?php echo isset($formData['product_title']) ? htmlspecialchars($formData['product_title']) : ''; ?>" required>
                                <?php if (isset($formErrors['product_title'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['product_title']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="category" class="form-label">Category</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?php echo $category['id']; ?>" <?php echo (isset($formData['category']) && $formData['category'] == $category['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($category['categoryname']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($formErrors['category'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['category']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="subcategory" class="form-label">Subcategory</label>
                                <select class="form-select" id="subcategory" name="subcategory" required>
                                    <option value="">Select Subcategory</option>
                                    <!-- Subcategories will be loaded dynamically -->
                                </select>
                                <?php if (isset($formErrors['subcategory'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['subcategory']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="price" class="form-label">Price (INR)</label>
                                <input type="number" class="form-control" id="price" name="price" value="<?php echo isset($formData['price']) ? htmlspecialchars($formData['price']) : ''; ?>" required>
                                <?php if (isset($formErrors['price'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['price']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="ad_type" class="form-label">Ad Type</label>
                                <select class="form-select" id="ad_type" name="ad_type" required>
                                    <option value="">Select Ad Type</option>
                                    <option value="sell" <?php echo (isset($formData['ad_type']) && $formData['ad_type'] == 'sell') ? 'selected' : ''; ?>>I want to sell</option>
                                    <option value="buy" <?php echo (isset($formData['ad_type']) && $formData['ad_type'] == 'buy') ? 'selected' : ''; ?>>I want to buy</option>
                                    <option value="exchange" <?php echo (isset($formData['ad_type']) && $formData['ad_type'] == 'exchange') ? 'selected' : ''; ?>>Exchange</option>
                                </select>
                                <?php if (isset($formErrors['ad_type'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['ad_type']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="condition" class="form-label">Condition</label>
                                <select class="form-select" id="condition" name="condition" required>
                                    <option value="">Select Condition</option>
                                    <option value="new" <?php echo (isset($formData['condition']) && $formData['condition'] == 'new') ? 'selected' : ''; ?>>New</option>
                                    <option value="used" <?php echo (isset($formData['condition']) && $formData['condition'] == 'used') ? 'selected' : ''; ?>>Used</option>
                                    <option value="refurbished" <?php echo (isset($formData['condition']) && $formData['condition'] == 'refurbished') ? 'selected' : ''; ?>>Refurbished</option>
                                </select>
                                <?php if (isset($formErrors['condition'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['condition']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary btn-next"><i class="fas fa-arrow-right"></i> Next</button>
                            </div>
                        </div>
                        
                        <!-- Step 2: Description & Images -->
                        <div class="form-section" data-step="2">
                            <h5 class="mb-3"><i class="fas fa-file-alt text-primary"></i> Description & Images</h5>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="5" required><?php echo isset($formData['description']) ? htmlspecialchars($formData['description']) : ''; ?></textarea>
                                <?php if (isset($formErrors['description'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['description']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="mb-3">
                                <label for="images" class="form-label">Upload Images (Max 5)</label>
                                
                                <div id="firebase-upload-container">
                                    <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*">
                                    <div class="firebase-upload-progress">
                                        <div class="firebase-upload-progress-bar"></div>
                                    </div>
                                    <div id="upload-status" class="mt-2 small text-muted"></div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-link text-muted" id="use-traditional-upload">
                                            Upload taking too long? Click here for traditional upload
                                        </button>
                                    </div>
                                </div>
                                
                                <div id="traditional-upload-container" style="display: none;">
                                    <input type="file" class="form-control" id="traditional-images" name="images[]" multiple accept="image/*">
                                    <div class="mt-2 small text-muted">
                                        <i class="fas fa-info-circle"></i> Images will be uploaded when you submit the form
                                    </div>
                                    <div class="mt-2">
                                        <button type="button" class="btn btn-sm btn-link text-muted" id="use-firebase-upload">
                                            Switch back to Firebase upload
                                        </button>
                                    </div>
                                </div>
                                
                                <div id="image-preview-container" class="mt-2"></div>
                                <div class="d-flex justify-content-end mt-2" id="image-controls" style="display: none !important;">
                                    <button type="button" class="btn btn-sm btn-outline-danger" id="clear-images">
                                        <i class="fas fa-trash-alt"></i> Clear All Images
                                    </button>
                                </div>
                                <div class="file-upload-info mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-info-circle"></i> Supported formats: JPG, PNG, GIF (Max 2MB per image)<br>
                                        <i class="fas fa-check-circle"></i> Images will be uploaded to Firebase Storage
                                    </small>
                                </div>
                                <?php if (isset($formErrors['product_image'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['product_image']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary btn-prev"><i class="fas fa-arrow-left"></i> Previous</button>
                                <button type="button" class="btn btn-primary btn-next"><i class="fas fa-arrow-right"></i> Next</button>
                            </div>
                        </div>
                        
                        <!-- Step 3: Contact Information -->
                        <div class="form-section" data-step="3">
                            <h5 class="mb-3"><i class="fas fa-address-card text-primary"></i> Contact Information</h5>
                            
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="area" class="form-label">Area</label>
                                <select class="form-select" id="area" name="area" required>
                                    <option value="">Select Area</option>
                                    <?php foreach ($areas as $area): ?>
                                        <option value="<?php echo $area['id']; ?>" <?php echo (isset($formData['area']) && $formData['area'] == $area['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($area['areaname']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (isset($formErrors['area'])): ?>
                                    <div class="error-feedback text-danger"><?php echo $formErrors['area']; ?></div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-outline-secondary btn-prev"><i class="fas fa-arrow-left"></i> Previous</button>
                                <button type="submit" class="btn btn-success" name="submit" id="submit-btn"><i class="fas fa-check-circle"></i> Submit Ad</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/form-validation.js"></script>
<script src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.0/dist/browser-image-compression.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Firebase with error handling
        let storage;
        let storageRef;
        let firebaseInitialized = false;
        
        try {
            // Check if Firebase is already available
            if (typeof firebase !== 'undefined') {
                // Check if firebase is already initialized
                if (firebase.apps && firebase.apps.length > 0) {
                    console.log("Firebase already initialized, using existing instance");
                    storage = firebase.storage();
                } else {
                    // Initialize Firebase
                    if (window.firebaseConfig) {
                        firebase.initializeApp(window.firebaseConfig);
                        console.log("Firebase initialized successfully");
                        storage = firebase.storage();
                    } else {
                        throw new Error("Firebase config not found");
                    }
                }
                
                // Get storage reference
                if (storage) {
                    storageRef = storage.ref();
                    firebaseInitialized = true;
                    
                    // Show Firebase upload container
                    $('#firebase-upload-container').show();
                    $('#traditional-upload-container').hide();
                    
                    // Add a test to verify Firebase connectivity
                    console.log("Firebase storage bucket:", firebase.app().options.storageBucket);
                } else {
                    throw new Error("Firebase storage not available");
                }
            } else {
                throw new Error("Firebase SDK not loaded");
            }
        } catch (error) {
            // Log error and switch to traditional upload
            console.error("Firebase initialization error:", error);
            $('#upload-status').html(`<i class="fas fa-exclamation-circle"></i> Firebase error: ${error.message}. Switching to traditional upload.`);
            
            // Show traditional upload as fallback
            $('#traditional-upload-container').show();
            $('#firebase-upload-container').hide();
        }
        
        // Array to store Firebase image URLs
        let firebaseImageUrls = [];
        let uploadsInProgress = 0;
        
        // Load subcategories when category changes
        $('#category').change(function() {
            var categoryId = $(this).val();
            if (categoryId) {
                $.ajax({
                    url: 'get_subcategories.php',
                    type: 'POST',
                    data: {category_id: categoryId},
                    success: function(response) {
                        $('#subcategory').html(response);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', status, error);
                        alert('Error loading subcategories');
                    }
                });
            } else {
                $('#subcategory').html('<option value="">Select Subcategory</option>');
            }
        });

        // Firebase image upload functionality
        $('#images').change(function() {
            const files = this.files;
            
            if (files && files.length > 0) {
                // Max 5 images
                const maxFiles = Math.min(files.length, 5);
                
                // Show progress bar and status message
                $('.firebase-upload-progress').show();
                $('#upload-status').html('<i class="fas fa-spinner fa-spin"></i> Starting upload...');
                
                // Check if we already have 5 images
                if (firebaseImageUrls.length >= 5) {
                    alert('You can only upload a maximum of 5 images');
                    $('#upload-status').html('<i class="fas fa-exclamation-circle"></i> Failed: Maximum 5 images allowed');
                    return;
                }
                
                // Calculate how many more images we can upload
                const remainingSlots = 5 - firebaseImageUrls.length;
                const filesToUpload = Math.min(maxFiles, remainingSlots);
                
                // Reset upload counter
                uploadsInProgress = filesToUpload;
                
                // Update status message
                $('#upload-status').html(`<i class="fas fa-cloud-upload-alt"></i> Preparing ${filesToUpload} image${filesToUpload > 1 ? 's' : ''} for upload...`);
                
                // Process each file
                for (let i = 0; i < filesToUpload; i++) {
                    processAndUploadImage(files[i], i);
                }
                
                // Update image controls
                updateImageControls();
            }
        });
        
        // Function to process and upload an image
        async function processAndUploadImage(file, index) {
            // Validate file type
            const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!validTypes.includes(file.type)) {
                $('#upload-status').html(`<i class="fas fa-exclamation-circle"></i> Error: ${file.name} has an invalid file type`);
                uploadsInProgress--;
                return;
            }
            
            // Check if Firebase is initialized
            if (!firebaseInitialized) {
                $('#upload-status').html(`<i class="fas fa-exclamation-circle"></i> Firebase is not initialized. Please switch to traditional upload.`);
                $('#use-traditional-upload').trigger('click');
                uploadsInProgress--;
                return;
            }
            
            // Check if storageRef is defined
            if (!storageRef) {
                console.error("Firebase storage reference is undefined");
                $('#upload-status').html(`<i class="fas fa-exclamation-circle"></i> Firebase storage is not available. Please switch to traditional upload.`);
                $('#use-traditional-upload').trigger('click');
                uploadsInProgress--;
                return;
            }
            
            // Validate file size
            const maxSize = 2 * 1024 * 1024; // 2MB
            if (file.size > maxSize) {
                console.log(`File ${file.name} is large (${file.size / 1024 / 1024}MB), compressing...`);
            }
            
            try {
                // Compression options
                const options = {
                    maxSizeMB: 1,              // Max size in MB
                    maxWidthOrHeight: 1200,    // Max width/height
                    useWebWorker: true,        // Use web worker for better performance
                    fileType: file.type        // Maintain original file type
                };
                
                // Update status to show compression is happening
                $('#upload-status').html(`<i class="fas fa-compress"></i> Compressing image ${index + 1}...`);
                
                // Compress the image
                let compressedFile;
                try {
                    compressedFile = await imageCompression(file, options);
                    console.log(`Original size: ${file.size / 1024 / 1024} MB, Compressed size: ${compressedFile.size / 1024 / 1024} MB`);
                } catch (error) {
                    console.error("Compression failed:", error);
                    // If compression fails, use the original file
                    compressedFile = file;
                }
                
                // Create a unique filename
                const timestamp = new Date().getTime();
                const filename = `product_${timestamp}_${file.name}`;
                
                // Update status
                $('#upload-status').html(`<i class="fas fa-cloud-upload-alt"></i> Uploading image ${index + 1}...`);
                
                // Create a reference to the file in Firebase Storage
                const productImageRef = storageRef.child(`products/${filename}`);
                
                // Log before upload
                console.log(`Starting upload for file ${filename}, size: ${compressedFile.size / 1024}KB`);
                
                // Upload the file with metadata
                const metadata = {
                    contentType: file.type,
                    customMetadata: {
                        'originalSize': file.size.toString(),
                        'compressedSize': compressedFile.size.toString(),
                        'uploadTime': new Date().toISOString()
                    }
                };
                
                const uploadTask = productImageRef.put(compressedFile, metadata);
                
                // Track upload progress
                uploadTask.on('state_changed', 
                    // Progress observer
                    (snapshot) => {
                        const progress = (snapshot.bytesTransferred / snapshot.totalBytes) * 100;
                        $('.firebase-upload-progress-bar').css('width', progress + '%');
                        $('#upload-status').html(`<i class="fas fa-cloud-upload-alt"></i> Uploading image ${index + 1}: ${Math.round(progress)}% complete`);
                        
                        // Log progress at 25%, 50%, 75% and 100%
                        if (progress % 25 < 1) {
                            console.log(`Upload progress for ${filename}: ${Math.round(progress)}%`);
                        }
                    },
                    // Error observer
                    (error) => {
                        console.error('Upload failed:', error);
                        $('#upload-status').html(`<i class="fas fa-exclamation-circle"></i> Upload failed: ${error.message}`);
                        console.log('Upload error code:', error.code);
                        console.log('Upload error details:', error);
                        uploadsInProgress--;
                    },
                    // Completion observer
                    () => {
                        console.log(`Upload completed for ${filename}`);
                        
                        // Get the download URL
                        uploadTask.snapshot.ref.getDownloadURL().then((downloadURL) => {
                            console.log('File available at', downloadURL);
                            
                            // Use our uploadComplete function for consistent handling
                            uploadComplete(downloadURL);
                            
                            // Decrease counter of uploads in progress
                            uploadsInProgress--;
                            
                            // Update status message based on remaining uploads
                            if (uploadsInProgress > 0) {
                                $('#upload-status').html(`<i class="fas fa-cloud-upload-alt"></i> Uploaded ${firebaseImageUrls.length} of ${filesToUpload} images...`);
                            } else {
                                // If all files have been processed, hide progress bar
                                $('.firebase-upload-progress').hide();
                                $('.firebase-upload-progress-bar').css('width', '0%');
                                $('#upload-status').html(`<i class="fas fa-check-circle text-success"></i> Successfully uploaded ${firebaseImageUrls.length} image${firebaseImageUrls.length > 1 ? 's' : ''}`);
                            }
                        }).catch(error => {
                            console.error('Failed to get download URL:', error);
                            $('#upload-status').html(`<i class="fas fa-exclamation-circle"></i> Failed to get download URL: ${error.message}`);
                            uploadsInProgress--;
                        });
                    }
                );
            } catch (error) {
                console.error("Error processing image:", error);
                $('#upload-status').html(`<i class="fas fa-exclamation-circle"></i> Error processing image: ${error.message}`);
                uploadsInProgress--;
            }
        }
        
        // Process function for uploads complete
        function uploadComplete(downloadURL) {
            // Add URL to array
            firebaseImageUrls.push(downloadURL);
            
            // Update hidden field with JSON string of URLs
            $('#firebase_image_urls').val(JSON.stringify(firebaseImageUrls));
            
            // Add image preview
            const previewHtml = `
                <div class="img-preview-wrapper">
                    <img src="${downloadURL}" class="img-preview">
                    <button type="button" class="img-delete-btn" data-url="${downloadURL}" data-type="firebase">×</button>
                </div>
            `;
            $('#image-preview-container').append(previewHtml);
            
            // Update image controls
            updateImageControls();
        }
        
        // Handle delete button click for images
        $(document).on('click', '.img-delete-btn', function() {
            const $parent = $(this).parent();
            const type = $(this).data('type') || 'firebase';
            
            if (type === 'firebase') {
                const url = $(this).data('url');
                
                // Remove URL from array
                const index = firebaseImageUrls.indexOf(url);
                if (index > -1) {
                    firebaseImageUrls.splice(index, 1);
                }
                
                // Update hidden field
                $('#firebase_image_urls').val(JSON.stringify(firebaseImageUrls));
            }
            
            // Remove preview regardless of type
            $parent.remove();
            
            // Update status and controls
            updateImageControls();
            
            if (firebaseImageUrls.length === 0 && $('#image-preview-container').children().length === 0) {
                $('#upload-status').html('');
            } else if (type === 'firebase') {
                $('#upload-status').html(`<i class="fas fa-check-circle text-success"></i> ${firebaseImageUrls.length} image${firebaseImageUrls.length > 1 ? 's' : ''} ready`);
            } else {
                // Count traditional images
                const traditionalCount = $('#image-preview-container').children().length;
                $('#upload-status').html(`<i class="fas fa-check-circle text-success"></i> ${traditionalCount} image${traditionalCount > 1 ? 's' : ''} selected`);
            }
        });
        
        // Handle clear all images button
        $('#clear-images').on('click', function() {
            if (confirm('Are you sure you want to clear all selected/uploaded images?')) {
                // Clear the Firebase array
                firebaseImageUrls = [];
                
                // Clear the hidden field
                $('#firebase_image_urls').val('');
                
                // Clear the file inputs
                $('#images').val('');
                $('#traditional-images').val('');
                
                // Clear the preview container
                $('#image-preview-container').empty();
                
                // Clear status
                $('#upload-status').html('');
                
                // Update image controls visibility
                updateImageControls();
                
                // Clear any upload errors
                clearErrors();
            }
        });

        // Multi-step form navigation
        $('.btn-next').click(function() {
            var currentStep = $(this).closest('.form-section').data('step');
            var nextStep = currentStep + 1;
            
            // Clear previous errors first
            clearErrors();
            
            // Reset upload status message color if it's in error state
            if ($('#upload-status').html().includes('text-danger')) {
                $('#upload-status').html('');
            }
            
            // Validate current step
            if (validateStep(currentStep)) {
                $('.form-section[data-step="' + currentStep + '"]').removeClass('active');
                $('.form-section[data-step="' + nextStep + '"]').addClass('active');
                $('.progress-step[data-step="' + currentStep + '"]').removeClass('active');
                $('.progress-step[data-step="' + nextStep + '"]').addClass('active');
                
                // If moving to step 2 (images), check which upload method to show
                if (nextStep === 2) {
                    // If Firebase initialization failed, default to traditional
                    if (!firebaseInitialized) {
                        $('#traditional-upload-container').show();
                        $('#firebase-upload-container').hide();
                    } else {
                        $('#firebase-upload-container').show();
                        $('#traditional-upload-container').hide();
                    }
                }
            }
        });

        $('.btn-prev').click(function() {
            var currentStep = $(this).closest('.form-section').data('step');
            var prevStep = currentStep - 1;
            
            // Just navigate back, no validation needed
            $('.form-section[data-step="' + currentStep + '"]').removeClass('active');
            $('.form-section[data-step="' + prevStep + '"]').addClass('active');
            $('.progress-step[data-step="' + currentStep + '"]').removeClass('active');
            $('.progress-step[data-step="' + prevStep + '"]').addClass('active');
        });

        // Submit form validation
        $('#adPostForm').on('submit', function(e) {
            // Check if uploads are still in progress
            if (uploadsInProgress > 0) {
                e.preventDefault();
                alert('Please wait for image uploads to complete before submitting');
                return false;
            }
            
            // Check if using Firebase upload or traditional upload
            const isUsingFirebase = $('#firebase-upload-container').is(':visible');
            
            if (isUsingFirebase) {
                // Firebase upload mode - check if images are ready
                if (firebaseImageUrls.length === 0) {
                    // Check if traditional file input has files
                    const fileInput = document.getElementById('images');
                    if (fileInput.files.length > 0) {
                        // If files are selected but not uploaded yet, alert the user
                        e.preventDefault();
                        alert('Your images are still uploading or have not been processed yet. Please wait a moment and try again.');
                        return false;
                    } else {
                        e.preventDefault();
                        alert('Please upload at least one image');
                        // Show step 2 where images are uploaded
                        $('.form-section').removeClass('active');
                        $('.form-section[data-step="2"]').addClass('active');
                        $('.progress-step').removeClass('active');
                        $('.progress-step[data-step="2"]').addClass('active');
                        return false;
                    }
                }
            } else {
                // Traditional upload mode - check if images are selected
                const traditionalFileInput = document.getElementById('traditional-images');
                if (traditionalFileInput.files.length === 0) {
                    e.preventDefault();
                    alert('Please select at least one image');
                    return false;
                }
            }
            
            // Validate all steps
            for (let step = 1; step <= 3; step++) {
                if (!validateStep(step)) {
                    // Show the step with errors
                    $('.form-section').removeClass('active');
                    $('.form-section[data-step="' + step + '"]').addClass('active');
                    $('.progress-step').removeClass('active');
                    $('.progress-step[data-step="' + step + '"]').addClass('active');
                    
                    e.preventDefault();
                    return false;
                }
            }
        });

        // Validate step function
        function validateStep(step) {
            var isValid = true;
            
            // Add validation logic for each step
            if (step === 1) {
                // Validate step 1 fields
                if (!$('#product_title').val()) {
                    showError($('#product_title'), 'Please enter ad title');
                    isValid = false;
                }
                
                if (!$('#category').val()) {
                    showError($('#category'), 'Please select a category');
                    isValid = false;
                }
                
                if (!$('#subcategory').val()) {
                    showError($('#subcategory'), 'Please select a subcategory');
                    isValid = false;
                }
                
                if (!$('#price').val() || parseFloat($('#price').val()) <= 0) {
                    showError($('#price'), 'Please enter a valid price');
                    isValid = false;
                }
                
                if (!$('#ad_type').val()) {
                    showError($('#ad_type'), 'Please select an ad type');
                    isValid = false;
                }
                
                if (!$('#condition').val()) {
                    showError($('#condition'), 'Please select a condition');
                    isValid = false;
                }
            } else if (step === 2) {
                // Validate step 2 fields
                if (!$('#description').val() || $('#description').val().length < 10) {
                    showError($('#description'), 'Please enter a description (minimum 10 characters)');
                    isValid = false;
                }
                
                // Check which upload method is active
                const isUsingFirebase = $('#firebase-upload-container').is(':visible');
                
                if (isUsingFirebase) {
                    // Check if we have at least one image uploaded to Firebase
                    if (firebaseImageUrls.length === 0) {
                        // If using Firebase but no images uploaded yet, check if there are files selected
                        const fileInput = document.getElementById('images');
                        if (fileInput.files.length > 0) {
                            // Files are selected but not uploaded yet
                            if (uploadsInProgress > 0) {
                                showError($('#images'), 'Please wait for image uploads to complete');
                            } else {
                                showError($('#images'), 'Please upload at least one image');
                            }
                            isValid = false;
                        } else {
                            showError($('#images'), 'Please upload at least one image');
                            isValid = false;
                        }
                    }
                } else {
                    // Traditional upload mode - just check if files are selected
                    const traditionalFileInput = document.getElementById('traditional-images');
                    if (traditionalFileInput.files.length === 0) {
                        showError($('#traditional-images'), 'Please select at least one image');
                        isValid = false;
                    }
                }
            } else if (step === 3) {
                // Validate step 3 fields
                if (!$('#phone').val()) {
                    showError($('#phone'), 'Please enter your phone number');
                    isValid = false;
                }
                
                if (!$('#email').val() || !isValidEmail($('#email').val())) {
                    showError($('#email'), 'Please enter a valid email address');
                    isValid = false;
                }
                
                if (!$('#area').val()) {
                    showError($('#area'), 'Please select an area');
                    isValid = false;
                }
            }
            
            return isValid;
        }
        
        // Show error function
        function showError(element, message) {
            element.addClass('is-invalid');
            
            // Check if we're dealing with the upload containers
            if (element.attr('id') === 'images' || element.attr('id') === 'traditional-images') {
                // Update the upload error text in a visible location
                $('#upload-status').html(`<i class="fas fa-exclamation-circle text-danger"></i> ${message}`);
            }
            
            // Add or update the error message
            if (element.next('.invalid-feedback').length === 0) {
                element.after('<div class="invalid-feedback">' + message + '</div>');
            } else {
                element.next('.invalid-feedback').text(message);
            }
        }
        
        // Function to clear errors
        function clearErrors() {
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
        }
        
        // Validate email function
        function isValidEmail(email) {
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
        
        // Clear error on input
        $('.form-control, .form-select').on('input change', function() {
            $(this).removeClass('is-invalid');
            $(this).next('.invalid-feedback').remove();
        });

        // Show image controls if we have images
        function updateImageControls() {
            if (firebaseImageUrls.length > 0 || $('#traditional-images').get(0)?.files?.length > 0) {
                $('#image-controls').addClass('visible').show();
            } else {
                $('#image-controls').removeClass('visible').hide();
            }
        }

        // Handler for traditional file input
        $('#traditional-images').change(function() {
            const files = this.files;
            
            if (files && files.length > 0) {
                // Max 5 images
                const maxFiles = Math.min(files.length, 5);
                
                // Clear previous previews
                $('#image-preview-container').empty();
                
                // Show preview for each file
                for (let i = 0; i < maxFiles; i++) {
                    const file = files[i];
                    const reader = new FileReader();
                    
                    reader.onload = function(e) {
                        const previewHtml = `
                            <div class="img-preview-wrapper">
                                <img src="${e.target.result}" class="img-preview">
                                <button type="button" class="img-delete-btn" data-type="traditional">×</button>
                                <span class="badge bg-info position-absolute top-0 end-0 m-1">Traditional</span>
                            </div>
                        `;
                        $('#image-preview-container').append(previewHtml);
                    };
                    
                    reader.readAsDataURL(file);
                }
                
                // Update status message
                $('#upload-status').html(`<i class="fas fa-check-circle text-success"></i> ${maxFiles} image${maxFiles > 1 ? 's' : ''} selected for traditional upload`);
                
                // Update image controls
                updateImageControls();
            } else {
                // No files selected
                $('#image-preview-container').empty();
                $('#upload-status').html('');
                updateImageControls();
            }
        });
        
        // Handler for when Firebase uploads are too slow
        $('#use-traditional-upload').on('click', function() {
            if (uploadsInProgress > 0) {
                if (confirm('There are uploads in progress. Do you want to cancel them and use traditional upload instead?')) {
                    // Reset Firebase uploads
                    uploadsInProgress = 0;
                    $('.firebase-upload-progress').hide();
                    $('#upload-status').html('<i class="fas fa-info-circle"></i> Switched to traditional upload method');
                    
                    // Show the traditional file input
                    $('#traditional-upload-container').show();
                    $('#firebase-upload-container').hide();
                }
            } else {
                // Show the traditional file input
                $('#traditional-upload-container').show();
                $('#firebase-upload-container').hide();
                $('#upload-status').html('<i class="fas fa-info-circle"></i> Using traditional upload method');
            }
        });
        
        // Handler to switch back to Firebase upload
        $('#use-firebase-upload').on('click', function() {
            $('#firebase-upload-container').show();
            $('#traditional-upload-container').hide();
            $('#upload-status').html('<i class="fas fa-info-circle"></i> Switched back to Firebase upload method');
        });

        // Call updateImageControls after page load to set initial state
        updateImageControls();
    });
</script>
</body>
</html>
