<?php
/**
 * Resend Verification Email Page
 * 
 * Allows users to request a new verification email
 */

session_start();
include("function/connection.php");
include("function/security.php");
include("function/error_handler.php");
include("function/email_verification.php");

// Check if we have unverified user info in session
$user_id = $_SESSION['unverified_user_id'] ?? 0;
$email = $_SESSION['unverified_email'] ?? '';
$name = $_SESSION['unverified_name'] ?? '';

$result = null;

// Process resend request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!check_csrf_token('resend_verification_form')) {
        log_security_event('CSRF validation failed on resend verification form', [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        
        $result = [
            'success' => false,
            'message' => 'Invalid form submission. Please try again.'
        ];
    } else {
        // The user id comes from the session only. Trusting a posted
        // user_id would let anyone trigger verification mail (and token
        // rotation) for arbitrary accounts.
        $result = $user_id ? resendVerificationEmail((int)$user_id)
                           : ['success' => false, 'message' => 'Please log in to continue.'];
    }
}

// If no user ID is present, redirect to login
if (empty($user_id)) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Resend Verification Email - KhareedBecho</title>
    <?php include("template/head.php"); ?>
    <style>
        .verification-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .verification-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .verification-logo img {
            max-width: 150px;
        }
        
        .verification-title {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .verification-subtitle {
            text-align: center;
            margin-bottom: 30px;
            color: #6c757d;
        }
        
        .verification-icon {
            font-size: 70px;
            text-align: center;
            margin-bottom: 20px;
            display: block;
        }
        
        .verification-icon.success {
            color: #28a745;
        }
        
        .verification-icon.error {
            color: #dc3545;
        }
        
        .verification-footer {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <?php include("include/header.php"); ?>
    
    <div class="container py-5">
        <div class="verification-container">
            <div class="verification-logo">
                <img src="assets/images/khareed-becho-logo.svg" alt="KhareedBecho Logo">
            </div>
            
            <h2 class="verification-title">Email Verification</h2>
            
            <?php if ($result !== null): ?>
                <?php if ($result['success']): ?>
                    <i class="fas fa-check-circle verification-icon success"></i>
                    <div class="alert alert-success text-center">
                        <?php echo sanitize_input($result['message']); ?>
                    </div>
                    <p class="verification-subtitle">Please check your email inbox and spam folder for the verification link. It may take a few minutes to arrive.</p>
                    <div class="verification-footer">
                        <a href="login.php" class="btn btn-primary">Return to Login</a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo sanitize_input($result['message']); ?>
                    </div>
                    
                    <form action="" method="post">
                        <?php echo csrf_token_field('resend_verification_form'); ?>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i> Try Again
                            </button>
                            
                            <a href="login.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Back to Login
                            </a>
                        </div>
                    </form>
                <?php endif; ?>
                
            <?php else: ?>
                <p class="verification-subtitle">Your email address <strong><?php echo sanitize_input($email); ?></strong> needs to be verified before you can log in. Click the button below to resend the verification email.</p>
                
                <form action="" method="post">
                    <?php echo csrf_token_field('resend_verification_form'); ?>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i> Send Verification Email
                        </button>
                        
                        <a href="login.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back to Login
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include("include/footer.php"); ?>
    <?php include("template/scripts.php"); ?>
</body>
</html> 