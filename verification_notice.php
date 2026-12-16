<?php
/**
 * Email Verification Notice Page
 * 
 * Confirms to users that a verification email has been sent
 */

session_start();
include("function/connection.php");
include("function/security.php");
include("function/error_handler.php");
include("function/email_verification.php");

// Get email from session
$email = $_SESSION['registered_email'] ?? '';
$verification_sent = $_SESSION['verification_email_sent'] ?? false;

// If email not in session, redirect to login
if (empty($email) || !$verification_sent) {
    header("Location: login.php");
    exit();
}

// Session email is kept so the resend form below can still find the
// account on POST (clearing it here broke that form).

$result = null;

// Process resend request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!check_csrf_token('verification_notice_form')) {
        log_security_event('CSRF validation failed on verification notice form', [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        
        $result = [
            'success' => false,
            'message' => 'Invalid form submission. Please try again.'
        ];
    } else {
        // Look up user by email
        $stmt = $con->prepare("SELECT id, name, email, is_verified FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result_data = $stmt->get_result();
        
        if ($result_data->num_rows === 1) {
            $user = $result_data->fetch_assoc();
            
            // Check if already verified
            if (isVerifiedValue($user['is_verified'])) {
                $result = [
                    'success' => true,
                    'message' => 'Your email is already verified. You can now login.',
                    'already_verified' => true
                ];
            } else {
                // Generate new token and send verification email
                $result = resendVerificationEmail($user['id']);
            }
        } else {
            $result = [
                'success' => false,
                'message' => 'User not found. Please register again.'
            ];
        }
        
        $stmt->close();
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
        
        .verification-footer {
            text-align: center;
            margin-top: 20px;
        }
        
        .email-icon {
            font-size: 80px;
            text-align: center;
            margin-bottom: 20px;
            color: #5000c9;
            display: block;
        }
        
        .success-icon {
            color: #28a745;
        }
        
        .error-icon {
            color: #dc3545;
        }
        
        .steps-container {
            margin: 30px 0;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #5000c9;
        }
        
        .step {
            margin-bottom: 15px;
            padding-left: 30px;
            position: relative;
        }
        
        .step:last-child {
            margin-bottom: 0;
        }
        
        .step:before {
            content: "";
            position: absolute;
            left: 0;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: #5000c9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: bold;
        }
        
        .step:nth-child(1):before {
            content: "1";
        }
        
        .step:nth-child(2):before {
            content: "2";
        }
        
        .step:nth-child(3):before {
            content: "3";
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
            
            <?php if ($result !== null): ?>
                <?php if ($result['success']): ?>
                    <?php if (isset($result['already_verified'])): ?>
                        <i class="fas fa-check-circle email-icon success-icon"></i>
                        <h2 class="verification-title">Already Verified</h2>
                        <div class="alert alert-success text-center">
                            <?php echo sanitize_input($result['message']); ?>
                        </div>
                        <div class="verification-footer">
                            <a href="login.php" class="btn btn-primary">Go to Login</a>
                        </div>
                    <?php else: ?>
                        <i class="fas fa-paper-plane email-icon"></i>
                        <h2 class="verification-title">Verification Email Sent</h2>
                        <div class="alert alert-success text-center">
                            <?php echo sanitize_input($result['message']); ?>
                        </div>
                        <p class="verification-subtitle">Please check your email inbox and spam folder for the verification link. It may take a few minutes to arrive.</p>
                        <div class="verification-footer">
                            <a href="login.php" class="btn btn-primary">Go to Login</a>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <i class="fas fa-exclamation-circle email-icon error-icon"></i>
                    <h2 class="verification-title">Verification Email Error</h2>
                    <div class="alert alert-danger text-center">
                        <?php echo sanitize_input($result['message']); ?>
                    </div>
                    <div class="verification-footer">
                        <a href="login.php" class="btn btn-primary">Go to Login</a>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <i class="fas fa-envelope email-icon"></i>
                <h2 class="verification-title">Verify Your Email</h2>
                <p class="verification-subtitle">We've sent a verification email to <strong><?php echo sanitize_input($email); ?></strong>. Please click the link in the email to verify your account.</p>
                
                <div class="steps-container">
                    <div class="step">
                        <strong>Check your inbox</strong>
                        <p>Look for an email from "KhareedBecho" with the subject "Verify Your Email Address".</p>
                    </div>
                    <div class="step">
                        <strong>Check your spam/junk folder</strong>
                        <p>If you don't see the email in your inbox, check your spam or junk folders.</p>
                    </div>
                    <div class="step">
                        <strong>Click the verification link</strong>
                        <p>Open the email and click the "Verify Email Address" button or link.</p>
                    </div>
                </div>
                
                <p class="text-center">Didn't receive the email?</p>
                <form action="" method="post" class="text-center">
                    <?php echo csrf_token_field('verification_notice_form'); ?>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i> Resend Verification Email
                    </button>
                </form>
                
                <div class="verification-footer mt-4">
                    <a href="login.php" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Login
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include("include/footer.php"); ?>
    <?php include("template/scripts.php"); ?>
</body>
</html>