<?php
/**
 * Password Reset Request Page
 * 
 * Allows users to request a password reset link via email
 */

session_start();
include("function/connection.php");
include("function/security.php");
include("function/error_handler.php");
include("function/password_reset.php");

// If user is already logged in, redirect to home
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$result = null;

// Process reset request form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!check_csrf_token('password_reset_request')) {
        log_security_event('CSRF validation failed on password reset request', [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        
        $result = [
            'success' => false,
            'message' => 'Invalid form submission. Please try again.'
        ];
    } else {
        // Get email address
        $email = trim($_POST['email'] ?? '');
        
        // Process the request
        $result = requestPasswordReset($email);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password - KhareedBecho</title>
    <?php include("template/head.php"); ?>
    <style>
        .reset-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .reset-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .reset-logo img {
            max-width: 150px;
        }
        
        .reset-title {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .reset-subtitle {
            text-align: center;
            margin-bottom: 30px;
            color: #6c757d;
        }
        
        .reset-form .form-control {
            height: 46px;
            border-radius: 6px;
            padding: 10px 16px;
            font-size: 16px;
            background-color: #f8f9fa;
            border: 1px solid #e4e6eb;
        }
        
        .reset-form .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(80, 0, 201, 0.25);
            border-color: #5000c9;
        }
        
        .reset-form .btn-primary {
            height: 46px;
            border-radius: 6px;
            font-size: 16px;
            background-color: #5000c9;
            border-color: #5000c9;
        }
        
        .reset-form .btn-primary:hover {
            background-color: #3d009e;
            border-color: #3d009e;
        }
        
        .reset-footer {
            text-align: center;
            margin-top: 20px;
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
    </style>
    </head>

    <body>
        <?php include("include/header.php"); ?>
    
    <div class="container py-5">
        <div class="reset-container">
            <div class="reset-logo">
                <img src="assets/images/khareed-becho-logo.svg" alt="KhareedBecho Logo">
            </div>
            
            <h2 class="reset-title">Reset Your Password</h2>
            
            <?php if ($result !== null && $result['success']): ?>
                <i class="fas fa-check-circle verification-icon success"></i>
                <div class="alert alert-success text-center">
                    <?php echo sanitize_input($result['message']); ?>
                </div>
                <p class="reset-subtitle">Please check your email inbox and spam folder for the password reset link. It may take a few minutes to arrive.</p>
                <div class="reset-footer">
                    <a href="login.php" class="btn btn-primary">Return to Login</a>
                </div>
            <?php else: ?>
                <?php if ($result !== null && !$result['success']): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo sanitize_input($result['message']); ?>
                    </div>
                    <?php endif; ?>
                    
                <p class="reset-subtitle">Enter your email address below and we'll send you a link to reset your password.</p>
                
                <form class="reset-form" action="" method="post">
                    <?php echo csrf_token_field('password_reset_request'); ?>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" 
                                   placeholder="Enter your registered email" required>
                        </div>
                        </div>
                        
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i> Send Reset Link
                            </button>
                        </div>
                </form>
                
                <div class="reset-footer">
                    <p>
                        Remembered your password? <a href="login.php">Login</a>
                    </p>
                </div>
            <?php endif; ?>
    </div>
</div>

    <?php include("include/footer.php"); ?>
<?php include("template/scripts.php"); ?>
</body>
</html>