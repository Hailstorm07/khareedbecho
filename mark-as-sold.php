<?php
session_start();
include("function/connection.php");
include("function/security.php");
include("function/error_handler.php");

// Authentication check
if (!isset($_SESSION['user_id'])) {
    // Save the current URL for redirect after login
    $_SESSION['redirect_url'] = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    
    // Redirect to login page
    header("Location: login.php");
    exit();
}

// CSRF protection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!check_csrf_token('mark_sold')) {
        log_security_event('CSRF validation failed on mark-as-sold.php', [
            'user_id' => $_SESSION['user_id'],
            'ip' => $_SERVER['REMOTE_ADDR']
        ]);
        
        security_error("Security Error", "Invalid form submission. Please try again.");
        exit();
    }
    
    // Validate product ID
    if (!isset($_POST['product_id']) || !is_numeric($_POST['product_id'])) {
        log_security_event('Invalid product ID on mark-as-sold.php', [
            'user_id' => $_SESSION['user_id'],
            'ip' => $_SERVER['REMOTE_ADDR'],
            'product_id' => $_POST['product_id'] ?? 'Not provided'
        ]);
        
        security_error("Error", "Invalid product ID.");
        exit();
    }
    
    $product_id = intval($_POST['product_id']);
    
    // Check if the product exists and belongs to the user
    $stmt = $con->prepare("SELECT user_id, status FROM product WHERE id = ?");
    if (!$stmt) {
        log_security_event('Database error on mark-as-sold.php', [
            'error' => $con->error,
            'user_id' => $_SESSION['user_id']
        ]);
        
        security_error("Database Error", "An error occurred while processing your request.");
        exit();
    }
    
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        // Product not found
        security_error("Not Found", "The product you're trying to update does not exist.");
        exit();
    }
    
    $product = $result->fetch_assoc();
    
    // Check if the product belongs to the current user
    if ($product['user_id'] != $_SESSION['user_id']) {
        log_security_event('Unauthorized product modification attempt', [
            'user_id' => $_SESSION['user_id'],
            'product_id' => $product_id,
            'owner_id' => $product['user_id']
        ]);
        
        security_error("Unauthorized", "You do not have permission to modify this product.");
        exit();
    }
    
    if (($product['status'] ?? '') === 'sold') {
        $_SESSION['success_message'] = "This product is already marked as sold.";
        $stmt->close();
        header("Location: profile.php");
        exit();
    }

    // Mark the product as sold. Ownership is enforced again in the UPDATE
    // itself (product.user_id = session user), not only by the check above.
    $update_stmt = $con->prepare("UPDATE product SET status = 'sold', sold_date = NOW() WHERE id = ? AND user_id = ?");
    if (!$update_stmt) {
        log_security_event('Database error on mark-as-sold.php during update', [
            'error' => $con->error,
            'user_id' => $_SESSION['user_id'],
            'product_id' => $product_id
        ]);
        
        security_error("Database Error", "An error occurred while updating the product.");
        exit();
    }
    
    $session_user_id = (int)$_SESSION['user_id'];
    $update_stmt->bind_param("ii", $product_id, $session_user_id);
    $update_stmt->execute();
    
    if ($update_stmt->affected_rows > 0) {
        // Log the successful update
        log_security_event('Product marked as sold successfully', [
            'user_id' => $_SESSION['user_id'],
            'product_id' => $product_id
        ]);
        
        // Set success message
        $_SESSION['success_message'] = "Product marked as sold successfully!";
    } else {
        // Log the failed update
        log_security_event('Failed to mark product as sold', [
            'user_id' => $_SESSION['user_id'],
            'product_id' => $product_id,
            'error' => $update_stmt->error
        ]);
        
        // Set error message
        $_SESSION['error_message'] = "Failed to mark product as sold. Please try again.";
    }
    
    // Close statements
    $stmt->close();
    $update_stmt->close();
    
    // Redirect back to the owner's profile / ads list
    header("Location: profile.php");
    exit();
} else {
    // State changes are POST-only; a GET link must never mark an ad sold.
    header("Location: profile.php");
    exit();
}
?> 