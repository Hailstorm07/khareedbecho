<?php
require 'db_config.php';

// Set content type to JSON for AJAX response
header('Content-Type: application/json');

try {
    // Get basic user information
    $name = isset($_POST['user_name']) ? trim($_POST['user_name']) : '';
    $email = isset($_POST['user_email']) ? trim($_POST['user_email']) : '';
    $password = isset($_POST['user_password']) ? $_POST['user_password'] : '';
    $phone = isset($_POST['user_phone']) ? trim($_POST['user_phone']) : '';
    $status = isset($_POST['user_status']) ? $_POST['user_status'] : 'active';
    $bio = isset($_POST['user_bio']) ? trim($_POST['user_bio']) : '';
    
    // Get user role (usertype in database)
    $userType = isset($_POST['user_role']) ? $_POST['user_role'] : 'buyer';
    
    // Get location information
    $area = isset($_POST['user_area']) ? $_POST['user_area'] : '';
    $subarea = isset($_POST['user_subarea']) ? $_POST['user_subarea'] : '';
    
    // Get verification status
    $verificationStatus = isset($_POST['verification_status']) ? $_POST['verification_status'] : 'unverified';
    
    // Get account settings
    $emailNotifications = isset($_POST['email_notifications']) ? 1 : 0;
    $smsNotifications = isset($_POST['sms_notifications']) ? 1 : 0;
    $twoFactorAuth = isset($_POST['two_factor_auth']) ? 1 : 0;
    $featuredSeller = isset($_POST['featured_seller']) ? 1 : 0;
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($password)) {
        throw new Exception('Required fields are missing');
    }
    
    // Check if email already exists
    $checkEmail = "SELECT id FROM users WHERE email = ?";
    $stmt = $con->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        throw new Exception('Email address already exists');
    }
    
    // Hash password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Current date for registration
    $registrationDate = date('Y-m-d H:i:s');
    
    // Generate a username based on email if not provided
    $username = strtolower(explode('@', $email)[0]) . rand(100, 999);
    
    // Begin transaction
    $con->begin_transaction();
    
    // Insert user into database
    $sql = "INSERT INTO `users` 
            (`id`, `name`, `username`, `email`, `password`, `phone`, `usertype`, `registrationdate`, `blocked`) 
            VALUES 
            (NULL, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    // Use prepared statement to prevent SQL injection
    $stmt = $con->prepare($sql);
    $blocked = 'N'; // Default value for blocked status
    $stmt->bind_param("ssssssss", $name, $username, $email, $hashedPassword, $phone, $userType, $registrationDate, $blocked);
    
    if (!$stmt->execute()) {
        throw new Exception('Error creating user: ' . $stmt->error);
    }
    
    // Get the newly created user ID
    $userId = $stmt->insert_id;
    
    // Additional user data could be stored in a user_meta table if needed
    // For now, we'll just commit the transaction
    $con->commit();
    
    // Get the newly created user
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    // Return success response
    echo json_encode([
        'status' => 'success',
        'message' => 'User created successfully',
        'data' => $data
    ]);
    
} catch (Exception $e) {
    // Rollback transaction if there was an error
    if ($con->connect_errno == 0) {
        $con->rollback();
    }
    
    // Return error response
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>

