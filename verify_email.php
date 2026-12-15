<?php
/**
 * Email Verification Page
 * 
 * Processes email verification tokens and displays results to the user
 */

session_start();
include("function/connection.php");
include("function/security.php");
include("function/error_handler.php");
include("function/email_verification.php");

$token = isset($_GET['token']) ? $_GET['token'] : '';
$result = null;
$user_id = null;

// Process verification if token is present
if (!empty($token)) {
    $result = verifyEmail($token);
    
    if (isset($result['expired']) && $result['expired'] && isset($result['user_id'])) {
        $user_id = $result['user_id'];
    }
}

// Process resend request
$resend_result = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resend'])) {
    // Verify CSRF token
    if (!check_csrf_token('resend_verification')) {
        log_security_event('CSRF validation failed on resend verification', [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        
        $resend_result = [
            'success' => false,
            'message' => 'Invalid form submission. Please try again.'
        ];
    } else {
        // Target account is derived from the (expired) token in the URL,
        // never from a posted user_id.
        $resend_result = $user_id ? resendVerificationEmail((int)$user_id)
                                  : ['success' => false, 'message' => 'Invalid or expired verification link.'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Email Verification - KhareedBecho</title>
    <?php include("template/head.php"); ?>
    <style>
        .verification-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .verification-icon {
            font-size: 80px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .verification-icon.success {
            color: #28a745;
        }
        
        .verification-icon.error {
            color: #dc3545;
        }
        
        .verification-title {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .verification-message {
            text-align: center;
            margin-bottom: 30px;
            color: #6c757d;
        }
        
        .verification-actions {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <?php include("include/header.php"); ?>
    
    <div class="container py-5">
        <div class="verification-container">
            <?php if ($result !== null): ?>
                <?php if ($result['success']): ?>
                    <div class="verification-icon success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 class="verification-title">Email Verified!</h2>
                    <p class="verification-message"><?php echo sanitize_input($result['message']); ?></p>
                    <div class="verification-actions">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="index.php" class="btn btn-primary">Go to Dashboard</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-primary">Login to Your Account</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="verification-icon error">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h2 class="verification-title">Verification Failed</h2>
                    <p class="verification-message"><?php echo sanitize_input($result['message']); ?></p>
                    
                    <?php if (isset($result['expired']) && $result['expired'] && $user_id): ?>
                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="mb-0">Resend Verification Email</h4>
                            </div>
                            <div class="card-body">
                                <?php if ($resend_result !== null): ?>
                                    <?php if ($resend_result['success']): ?>
                                        <div class="alert alert-success">
                                            <i class="fas fa-check-circle"></i> <?php echo sanitize_input($resend_result['message']); ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="alert alert-danger">
                                            <i class="fas fa-exclamation-circle"></i> <?php echo sanitize_input($resend_result['message']); ?>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <form method="post" action="">
                                    <?php echo csrf_token_field('resend_verification'); ?>
                                    <div class="d-grid">
                                        <button type="submit" name="resend" class="btn btn-primary">
                                            <i class="fas fa-paper-plane me-2"></i> Resend Verification Email
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="verification-actions">
                            <a href="login.php" class="btn btn-primary">Go to Login Page</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            <?php else: ?>
                <div class="verification-icon error">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <h2 class="verification-title">Invalid Request</h2>
                <p class="verification-message">No verification token was provided. Please use the link from your verification email.</p>
                <div class="verification-actions">
                    <a href="login.php" class="btn btn-primary">Go to Login Page</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include("include/footer.php"); ?>
    <?php include("template/scripts.php"); ?>
</body>
</html> 