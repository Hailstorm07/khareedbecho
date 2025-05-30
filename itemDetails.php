<?php
    session_start();
    include ("function/connection.php");
    include ("function/function.php");
    include ("function/security.php");
    include ("function/error_handler.php");
    include ("include/firebase-handler.php");

    // Get product ID from either 'details' or 'id' parameter
    $productId = 0;
    if (isset($_GET['details']) && !empty($_GET['details'])) {
        $productId = intval($_GET['details']);
    } elseif (isset($_GET['id']) && !empty($_GET['id'])) {
        $productId = intval($_GET['id']);
    }

    // If no valid product ID found, redirect to home
    if ($productId === 0) {
        header("Location: index.php");
        exit();
    }
    
    // Check database connection
    if (!$con) {
        log_security_event("Database connection failed on itemDetails.php", ['product_id' => $productId]);
        security_error("Database Error", "We're experiencing technical difficulties. Please try again later.");
        exit();
    }

    // Function to resolve profile picture paths
    function resolveProfilePicturePath($path) {
        if (empty($path)) {
            return 'images/default-avatar.png';
        }
        
        // If it's a full URL (Firebase or external hosting)
        if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0 || 
            strpos($path, 'firebasestorage.googleapis.com') !== false) {
            return $path;
        }
        
        // Check if the file exists directly as specified
        if (file_exists($path)) {
            return $path;
        }
        
        // Try common profile picture locations
        $filename = basename($path);
        if (file_exists('uploads/profile_pictures/' . $filename)) {
            return 'uploads/profile_pictures/' . $filename;
        } elseif (file_exists('images/' . $filename)) {
            return 'images/' . $filename;
        }
        
        // Return default if all fails
        return 'images/default-avatar.png';
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Product Details - Khareed Becho</title>
    <?php include("template/head.php"); ?>
    <!-- Add zoom effect library -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css">
    <style>
        /* Custom styles for product details page */
        .product-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 1rem;
            border-bottom: 2px solid #3498db;
            padding-bottom: 0.5rem;
        }
        
        .product-price {
            font-size: 1.8rem;
            font-weight: 600;
            color:rgb(60, 205, 231);
            margin: 1rem 0;
            display: inline-block;
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .product-image-container {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
            transition: transform 0.3s ease;
            max-width: 100%;
            height: 450px; /* Fixed height */
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .product-image-container:hover {
            transform: translateY(-5px);
        }
        
        .product-image {
            max-width: 100%;
            max-height: 450px; /* Match container height */
            object-fit: contain; /* Maintain aspect ratio without cropping */
            transition: transform 0.5s ease;
            cursor: zoom-in;
        }
        
        .product-details-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .product-specs {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 1rem 0;
        }
        
        .spec-item {
            background: #f8f9fa;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        
        .spec-item i {
            color: #3498db;
        }
        
        .contact-card {
            background: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1.5rem;
            transition: transform 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
        }
        
        .contact-info {
            margin: 1rem 0;
        }
        
        .contact-info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            padding: 0.5rem;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        
        .contact-info-item:hover {
            background-color: #e9ecef;
        }
        
        .contact-info-item i {
            color: #3498db;
            font-size: 1.2rem;
            width: 25px;
            text-align: center;
        }
        
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 600;
            border: none;
            border-bottom: 3px solid transparent;
            transition: all 0.3s ease;
        }
        
        .nav-tabs .nav-link.active {
            color: #3498db;
            border-bottom: 3px solid #3498db;
            background-color: transparent;
        }
        
        .tab-content {
            padding: 1.5rem;
            background: #fff;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .similar-products {
            margin-top: 2rem;
        }
        
        .similar-product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        
        .similar-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .contact-form-container {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .contact-form-container h4 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }
        
        .btn-contact {
            background-color: #3498db;
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-contact:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .seller-info {
            background: #e8f4fc;
            border-left: 4px solid #3498db;
            padding: 1rem;
            border-radius: 0 8px 8px 0;
            margin-bottom: 1.5rem;
        }
        
        .animated-badge {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        /* Firebase image gallery styles */
        .image-gallery {
            margin-top: 15px;
        }
        
        .image-gallery .img-thumbnail {
            width: 100%;
            height: 70px;
            object-fit: cover;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid #dee2e6;
            max-width: 100%;
        }
        
        .image-gallery .img-thumbnail:hover {
            border-color: #3498db;
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        
        .thumbnail-active .img-thumbnail {
            border-color: #3498db;
            box-shadow: 0 2px 10px rgba(52, 152, 219, 0.3);
        }
        
        /* Image lightbox customization */
        .lb-data .lb-caption {
            font-size: 16px;
            font-weight: 600;
            color: #fff;
        }
        
        /* Lightbox image sizing */
        .lb-outerContainer {
            max-width: 80vw !important;
            max-height: 80vh !important;
        }
        
        .lb-image {
            max-width: 100% !important;
            max-height: 80vh !important;
            object-fit: contain !important;
        }
    </style>
</head>
<body>
    <?php
        include ("include/header.php");
        include ("include/bannar.php");
    ?>
    <div id="detailp" class="container py-4">
      <!-- Breadcrumb Navigation -->
      <nav aria-label="breadcrumb" class="my-3">
          <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <?php
              // Get product category for breadcrumb
              $product_query = "SELECT p.*, c.categoryname, c.id as cat_id FROM product p 
                                JOIN category c ON p.categoryid = c.id 
                                WHERE p.id = ?";
              $stmt = $con->prepare($product_query);
              $stmt->bind_param("i", $productId);
              $stmt->execute();
              $product_result = $stmt->get_result();
              
              if($product_result && $product_result->num_rows > 0) {
                  $product_row = $product_result->fetch_assoc();
                  echo "<li class=\"breadcrumb-item\"><a href=\"catWiseItems.php?id={$product_row['cat_id']}\">{$product_row['categoryname']}</a></li>";
                  echo "<li class=\"breadcrumb-item active\" aria-current=\"page\">{$product_row['title']}</li>";
              }
              ?>
          </ol>
      </nav>
        
        <?php
        // Get detailed product information
        $select = "SELECT p.*, u.name as user_name, u.email as user_email, u.phone as user_phone, u.profile_picture as user_profile_picture 
                  FROM product p 
                  LEFT JOIN users u ON p.user_id = u.id 
                  WHERE p.id = ?";
        $stmt = $con->prepare($select);
        if (!$stmt) {
            echo "<!-- Debug: Prepare failed: " . $con->error . " -->";
            die("Query preparation failed: " . $con->error);
        }
        $stmt->bind_param("i", $productId);
        if (!$stmt->execute()) {
            echo "<!-- Debug: Execute failed: " . $stmt->error . " -->";
            die("Query execution failed: " . $stmt->error);
        }
        $see_product = $stmt->get_result();
        
        echo "<!-- Debug: Query executed successfully. Rows: " . ($see_product ? $see_product->num_rows : "0") . " -->";
        
        if($see_product && $see_product->num_rows > 0) {
            $row = $see_product->fetch_array();
            
            // Prioritize product contact info over user contact info
            $display_name = !empty($row['user_name']) ? $row['user_name'] : 'Anonymous';
            $display_email = !empty($row['email']) ? $row['email'] : $row['user_email'];
            $display_phone = !empty($row['phone']) ? $row['phone'] : $row['user_phone'];
            
            // Format price with commas for thousands
            $formatted_price = number_format($row['price'], 0, '.', ',');
            
            // Get condition value
            $condition = isset($row['condition']) && !empty($row['condition']) ? $row['condition'] : 'Not specified';
            
            // Get ad type
            $ad_type = $row['adtype'];
            
            // Format date
            $post_date = isset($row['adddate']) ? date('F j, Y', strtotime($row['adddate'])) : 'Unknown';
        ?>
        
        <div class="row">
            <!-- Product Images and Details -->
            <div class="col-lg-8">
                <div class="product-details-card">
                    <h1 class="product-title"><?php echo htmlspecialchars($row['title']); ?></h1>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="product-price">₹<?php echo $formatted_price; ?></h2>
                        <span class="badge bg-<?php echo ($ad_type == 'sell') ? 'success' : (($ad_type == 'buy') ? 'primary' : 'warning'); ?> p-2 animated-badge">
                            <i class="fas fa-<?php echo ($ad_type == 'sell') ? 'tag' : (($ad_type == 'buy') ? 'shopping-cart' : 'exchange-alt'); ?>"></i>
                            <?php echo ucfirst($ad_type); ?>
                        </span>
                    </div>
                    
                    <!-- Product Image with Zoom Effect -->
                    <div class="product-image-container">
                        <?php 
                        // Use the new getImagePath function to resolve the image path
                        if (function_exists('getImagePath')) {
                            $image_path = getImagePath($row['image']);
                            $is_firebase_image = isFirebaseStorageUrl($row['image']);
                        } else {
                            // Fallback to the existing image detection logic
                            if (!empty($row['image']) && strpos($row['image'], 'firebasestorage.googleapis.com') !== false) {
                                $image_path = $row['image'];
                                $is_firebase_image = true;
                            } else {
                                // Fallback to local image handling
                                $image_path = "images/placeholder.jpg"; // Default image
                                $image_found = false;
                                
                                // Case 1: Check if the image path starts with 'images/'
                                if (!empty($row['image'])) {
                                    $filename = basename($row['image']);
                                    
                                    // Try direct path as stored in the database
                                    if (file_exists($row['image'])) {
                                        $image_path = $row['image'];
                                        $image_found = true;
                                    }
                                    // Try image in images directory
                                    elseif (file_exists('images/' . $filename)) {
                                        $image_path = 'images/' . $filename;
                                        $image_found = true;
                                    }
                                    // Try uploads directory
                                    elseif (file_exists('uploads/' . $filename)) {
                                        $image_path = 'uploads/' . $filename;
                                        $image_found = true;
                                    }
                                    // Try products directory
                                    elseif (file_exists('uploads/products/' . $filename)) {
                                        $image_path = 'uploads/products/' . $filename;
                                        $image_found = true;
                                    }
                                }
                                
                                $is_firebase_image = false;
                            }
                        }
                        
                        // Check for additional images
                        $additional_images = [];
                        if (!empty($row['additional_images'])) {
                            $additional_images = json_decode($row['additional_images'], true) ?: [];
                        }
                        ?>
                
                        <?php if ($is_firebase_image || !empty($additional_images)): ?>
                            <!-- Main Image (Firebase) -->
                            <a href="<?php echo htmlspecialchars($image_path); ?>" data-lightbox="product-image" data-title="<?php echo htmlspecialchars($row['title']); ?>">
                                <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="product-image img-fluid">
                            </a>
                            
                            <?php if (!empty($additional_images)): ?>
                                <!-- Thumbnail Gallery for Additional Images -->
                                <div class="image-gallery mt-3">
                                    <div class="row">
                                        <!-- Main Image Thumbnail -->
                                        <div class="col-3 mb-2">
                                            <a href="<?php echo htmlspecialchars($image_path); ?>" data-lightbox="product-gallery" class="thumbnail-active">
                                                <img src="<?php echo htmlspecialchars($image_path); ?>" alt="Main Image" class="img-thumbnail">
                                            </a>
                                        </div>
                                        
                                        <!-- Additional Image Thumbnails -->
                                        <?php foreach ($additional_images as $additional_image): ?>
                                        <div class="col-3 mb-2">
                                            <a href="<?php echo htmlspecialchars($additional_image); ?>" data-lightbox="product-gallery">
                                                <img src="<?php echo htmlspecialchars($additional_image); ?>" alt="Product Image" class="img-thumbnail">
                                            </a>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <!-- Legacy Image Handling (Local) -->
                            <a href="<?php echo htmlspecialchars($image_path); ?>" data-lightbox="product-image" data-title="<?php echo htmlspecialchars($row['title']); ?>">
                                <img src="<?php echo htmlspecialchars($image_path); ?>" alt="<?php echo htmlspecialchars($row['title']); ?>" class="product-image img-fluid">
                            </a>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Product Specifications -->
                    <div class="product-specs">
                        <div class="spec-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Posted: <?php echo $post_date; ?></span>
                        </div>
                        <div class="spec-item">
                            <i class="fas fa-<?php echo ($condition == 'new') ? 'box' : (($condition == 'used') ? 'hand-holding' : 'tools'); ?>"></i>
                            <span>Condition: <?php echo ucfirst($condition); ?></span>
                        </div>
                    </div>
                    
                    <!-- Product Information Sections -->
                    <div class="product-sections mt-4">
                        <!-- Description Section -->
                        <div class="section-container mb-4">
                            <h4 class="section-title"><i class="fas fa-file-alt me-2"></i>Description</h4>
                            <div class="section-content p-3 bg-light rounded">
                                <?php echo nl2br(htmlspecialchars($row['description'])); ?>
                            </div>
                        </div>
                        
                        <!-- Seller Info Section -->
                        <div class="section-container mb-4">
                            <h4 class="section-title"><i class="fas fa-user me-2"></i>Seller Info</h4>
                            <div class="seller-info p-3 bg-light rounded">
                                <div class="d-flex align-items-center mb-2">
                                    <?php 
                                        // Handle profile pictures using getImagePath if available
                                        if (function_exists('getImagePath')) {
                                            $profile_pic_path = getImagePath($row['user_profile_picture']);
                                        } else {
                                            $profile_pic_path = resolveProfilePicturePath($row['user_profile_picture']);
                                        }
                                    ?>
                                    <img src="<?php echo htmlspecialchars($profile_pic_path); ?>" class="rounded-circle me-3" width="60" height="60" alt="Seller Profile" style="object-fit: cover; border: 3px solid #f8f9fa; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                    <div>
                                        <h5 class="mb-1"><i class="fas fa-user-circle me-2"></i><?php echo htmlspecialchars($display_name); ?></h5>
                                        <p class="text-muted mb-0"><i class="fas fa-clock me-2"></i>Member since: <?php echo $post_date; ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Section -->
                        <div class="section-container mb-4">
                            <h4 class="section-title"><i class="fas fa-envelope me-2"></i>Contact</h4>
                            <div class="contact-info p-3 bg-light rounded">
                                <?php if(!empty($display_name) && $display_name != 'Anonymous'): ?>
                                    <div class="contact-info-item">
                                        <i class="fas fa-user"></i>
                                        <span><strong>Name:</strong> <?php echo htmlspecialchars($display_name); ?></span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if(!empty($display_email)): ?>
                                    <div class="contact-info-item">
                                        <i class="fas fa-envelope"></i>
                                        <span><strong>Email:</strong> <?php echo htmlspecialchars($display_email); ?></span>
                                    </div>
                                <?php else: ?>
                                    <div class="contact-info-item">
                                        <i class="fas fa-envelope"></i>
                                        <span><strong>Email:</strong> Not provided</span>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if(!empty($display_phone)): ?>
                                    <div class="contact-info-item">
                                        <i class="fas fa-phone"></i>
                                        <span><strong>Phone:</strong> <?php echo htmlspecialchars($display_phone); ?></span>
                                    </div>
                                <?php else: ?>
                                    <div class="contact-info-item">
                                        <i class="fas fa-phone"></i>
                                        <span><strong>Phone:</strong> Not provided</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Contact Form -->
                            <div class="contact-form-container mt-3">
                                <h5><i class="fas fa-paper-plane me-2"></i>Send Message to Seller</h5>
                                <form id="contactSellerForm">
                                    <?php echo csrf_token_field('contact_seller'); ?>
                                    <input type="hidden" name="product_id" value="<?php echo $productId; ?>">
                                    <input type="hidden" name="seller_email" value="<?php echo htmlspecialchars($display_email); ?>">
                                    
                                    <div class="mb-3">
                                        <label for="yourName" class="form-label">Your Name</label>
                                        <input type="text" class="form-control" id="yourName" name="name" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="yourEmail" class="form-label">Your Email</label>
                                        <input type="email" class="form-control" id="yourEmail" name="email" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="yourPhone" class="form-label">Your Phone (optional)</label>
                                        <input type="tel" class="form-control" id="yourPhone" name="phone">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea class="form-control" id="message" name="message" rows="4" required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-contact w-100">
                                        <i class="fas fa-paper-plane me-2"></i>Send Message
                                    </button>
                                </form>
                                <div id="contactResponse" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Quick Actions -->
                <div class="contact-card mb-4">
                    <h4 class="text-center mb-3"><i class="fas fa-bolt me-2"></i>Quick Actions</h4>
                    
                    <!-- Seller Profile Picture -->
                    <div class="text-center mb-3">
                        <?php 
                            // Handle profile pictures using getImagePath if available
                            if (function_exists('getImagePath')) {
                                $profile_pic_path = getImagePath($row['user_profile_picture']);
                            } else {
                                $profile_pic_path = resolveProfilePicturePath($row['user_profile_picture']);
                            }
                        ?>
                        <img src="<?php echo htmlspecialchars($profile_pic_path); ?>" class="rounded-circle mb-2" width="80" height="80" alt="Seller Profile" style="object-fit: cover; border: 3px solid #f8f9fa; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                        <h5 class="mb-0"><?php echo htmlspecialchars($display_name); ?></h5>
                    </div>
                    
                    <?php if(!empty($display_phone)): ?>
                    <a href="tel:<?php echo htmlspecialchars($display_phone); ?>" class="btn btn-success w-100 mb-2">
                        <i class="fas fa-phone-alt me-2"></i>Call Seller
                    </a>
                    <?php endif; ?>
                    
                    <?php if(!empty($display_email)): ?>
                    <a href="mailto:<?php echo htmlspecialchars($display_email); ?>?subject=Inquiry about <?php echo htmlspecialchars($row['title']); ?>" class="btn btn-primary w-100 mb-2">
                        <i class="fas fa-envelope me-2"></i>Email Seller
                    </a>
                    <?php endif; ?>
                    
                    <button class="btn btn-outline-primary w-100 mb-2" id="showContactForm">
                        <i class="fas fa-comment-alt me-2"></i>Message Seller
                    </button>
                    
                    <button class="btn btn-outline-danger w-100" id="saveToFavorites" data-product-id="<?php echo $productId; ?>">
                        <i class="far fa-heart me-2"></i>Save to Favorites
                    </button>
                </div>
                
                <!-- Safety Tips -->
                <div class="contact-card">
                    <h4 class="text-center mb-3"><i class="fas fa-shield-alt me-2"></i>Safety Tips</h4>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i>Meet in a public place</li>
                        <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i>Check the item before paying</li>
                        <li class="list-group-item"><i class="fas fa-check-circle text-success me-2"></i>Pay only after inspecting the item</li>
                        <li class="list-group-item"><i class="fas fa-exclamation-triangle text-warning me-2"></i>Never send money in advance</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Similar Products Section -->
        <div class="similar-products mt-4">
            <h3 class="mb-3">Similar Products</h3>
            <div class="row">
                <?php
                // Get similar products from the same category
                $category_id = $row['categoryid'];
                $similar_products_query = "SELECT * FROM product WHERE categoryid = ? AND id != ? LIMIT 4";
                $stmt = $con->prepare($similar_products_query);
                $stmt->bind_param("ii", $category_id, $productId);
                $stmt->execute();
                $similar_products_result = $stmt->get_result();
                
                if ($similar_products_result->num_rows > 0) {
                    while ($similar_product = $similar_products_result->fetch_assoc()) {
                        // Use the getImagePath function from Firebase handler if available
                        $similar_image = function_exists('getImagePath') ? 
                            getImagePath($similar_product['image']) : 
                            (!empty($similar_product['image']) ? $similar_product['image'] : 'images/placeholder.jpg');
                ?>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="card h-100 similar-product-card">
                            <img src="<?php echo htmlspecialchars($similar_image); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($similar_product['title']); ?>"
                                 style="height: 160px; object-fit: contain; background-color: #f8f9fa;">
                            <div class="card-body">
                                <h6 class="card-title text-truncate"><?php echo htmlspecialchars($similar_product['title']); ?></h6>
                                <p class="card-text text-primary fw-bold">₹<?php echo number_format($similar_product['price']); ?></p>
                                <a href="itemDetails.php?id=<?php echo $similar_product['id']; ?>" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                <?php
                    }
                } else {
                    echo "<div class='col-12'><p class='text-muted'>No similar products found.</p></div>";
                }
                ?>
            </div>
        </div>
        
        <!-- More from this Seller -->
        <?php if (!empty($row['user_id'])): ?>
        <div class="seller-products mt-4">
            <h3 class="mb-3">More from this Seller</h3>
            <div class="row">
                <?php
                // Get more products from the same seller
                $seller_id = $row['user_id'];
                $seller_products_query = "SELECT * FROM product WHERE user_id = ? AND id != ? LIMIT 4";
                $stmt = $con->prepare($seller_products_query);
                $stmt->bind_param("ii", $seller_id, $productId);
                $stmt->execute();
                $seller_products_result = $stmt->get_result();
                
                if ($seller_products_result->num_rows > 0) {
                    while ($seller_product = $seller_products_result->fetch_assoc()) {
                        // Use the getImagePath function from Firebase handler if available
                        $seller_image = function_exists('getImagePath') ? 
                            getImagePath($seller_product['image']) : 
                            (!empty($seller_product['image']) ? $seller_product['image'] : 'images/placeholder.jpg');
                ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card similar-product-card h-100">
                        <img src="<?php echo htmlspecialchars($seller_image); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($seller_product['title']); ?>" style="height: 180px; object-fit: contain; background-color: #f8f9fa;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars(substr($seller_product['title'], 0, 30)) . (strlen($seller_product['title']) > 30 ? '...' : ''); ?></h5>
                            <p class="card-text text-danger fw-bold">₹<?php echo number_format($seller_product['price']); ?></p>
                            <a href="itemDetails.php?id=<?php echo $seller_product['id']; ?>" class="btn btn-sm btn-outline-primary w-100">View Details</a>
                        </div>
                    </div>
                </div>
                <?php
                    }
                } else {
                    echo "<div class='col-12'><p class='text-muted'>No other products from this seller.</p></div>";
                }
                ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php
            } else {
                echo "<div class='alert alert-warning'>Product not found or has been removed.</div>";
            }
        ?>
    </div>
    
    <?php include("include/footer.php"); ?>
    
    <!-- JavaScript Libraries -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize lightbox for image zoom
        if (typeof lightbox !== 'undefined') {
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'albumLabel': 'Image %1 of %2'
            });
        }
        
        // Show contact form when button is clicked
        const showContactFormBtn = document.getElementById('showContactForm');
        if (showContactFormBtn) {
            showContactFormBtn.addEventListener('click', function() {
                // Scroll to contact form
                const contactForm = document.querySelector('.contact-form-container');
                if (contactForm) {
                    contactForm.scrollIntoView({ behavior: 'smooth' });
                }
            });
        }
        
        // Handle contact form submission
        const contactForm = document.getElementById('contactSellerForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const responseDiv = document.getElementById('contactResponse');
                responseDiv.innerHTML = '<div class="alert alert-info"><i class="fas fa-spinner fa-spin me-2"></i>Sending your message...</div>';
                
                // Simulate form submission (in a real app, you would send this to a PHP handler)
                setTimeout(function() {
                    responseDiv.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle me-2"></i>Your message has been sent to the seller. They will contact you soon.</div>';
                    contactForm.reset();
                }, 1500);
            });
        }
        
        // Handle favorites button
        const favBtn = document.getElementById('saveToFavorites');
        if (favBtn) {
            favBtn.addEventListener('click', function() {
                const heartIcon = this.querySelector('i');
                
                // Toggle favorite status
                if (heartIcon.classList.contains('far')) {
                    heartIcon.classList.remove('far');
                    heartIcon.classList.add('fas');
                    this.innerHTML = '<i class="fas fa-heart me-2"></i>Saved to Favorites';
                    this.classList.remove('btn-outline-danger');
                    this.classList.add('btn-danger');
                    
                    // Show success message
                    alert('Product added to your favorites!');
                } else {
                    heartIcon.classList.remove('fas');
                    heartIcon.classList.add('far');
                    this.innerHTML = '<i class="far fa-heart me-2"></i>Save to Favorites';
                    this.classList.remove('btn-danger');
                    this.classList.add('btn-outline-danger');
                    
                    // Show removed message
                    alert('Product removed from your favorites!');
                }
                
                // In a real app, you would send an AJAX request to save/remove from favorites
                // Example: saveToFavorites(productId);
            });
        }
    });
    </script>
    
    <!-- Lightbox Library for Image Zoom -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    
    <script>
        // Image gallery functionality
        $(document).ready(function() {
            // When a thumbnail is clicked
            $('.image-gallery a').on('click', function(e) {
                // Remove active class from all thumbnails
                $('.image-gallery a').removeClass('thumbnail-active');
                // Add active class to clicked thumbnail
                $(this).addClass('thumbnail-active');
                
                // Update main image (for non-lightbox functionality)
                var newImageSrc = $(this).attr('href');
                var mainImageLink = $('.product-image-container').find('a').first();
                var mainImage = mainImageLink.find('img').first();
                
                mainImageLink.attr('href', newImageSrc);
                mainImage.attr('src', newImageSrc);
                
                // Continue with lightbox (don't prevent default)
            });
            
            // Initialize lightbox with options
            lightbox.option({
                'resizeDuration': 200,
                'wrapAround': true,
                'showImageNumberLabel': false,
                'disableScrolling': true
            });

            // Contact form toggle
            $('#showContactForm').on('click', function() {
                $('html, body').animate({
                    scrollTop: $('.contact-form-container').offset().top - 100
                }, 500);
            });
            
            // Handle save to favorites button
            $('#saveToFavorites').on('click', function() {
                var productId = $(this).data('product-id');
                // You can implement AJAX to save to favorites here
                alert('Product saved to favorites!');
                $(this).html('<i class="fas fa-heart me-2"></i>Saved to Favorites');
                $(this).addClass('btn-danger').removeClass('btn-outline-danger');
            });
            
            // Form submission - replace with actual implementation
            $('#contactSellerForm').on('submit', function(e) {
                e.preventDefault();
                $('#contactResponse').html('<div class="alert alert-success">Your message has been sent to the seller!</div>');
                $(this).trigger('reset');
            });
        });
        
        // Function to share product
        function shareProduct() {
            if (navigator.share) {
                navigator.share({
                    title: '<?php echo htmlspecialchars($row['title']); ?>',
                    text: 'Check out this listing on KhareedBecho: <?php echo htmlspecialchars($row['title']); ?>',
                    url: window.location.href
                })
                .catch(error => console.log('Error sharing:', error));
            } else {
                // Fallback - copy to clipboard
                var dummy = document.createElement('input');
                document.body.appendChild(dummy);
                dummy.value = window.location.href;
                dummy.select();
                document.execCommand('copy');
                document.body.removeChild(dummy);
                alert('Link copied to clipboard! Share it with your friends.');
            }
        }
    </script>
</body>
</html>


