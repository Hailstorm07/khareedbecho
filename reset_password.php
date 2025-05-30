<?php
/**
 * Password Reset Page
 * 
 * Allows users to set a new password using a reset token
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

// Get token from URL
$token = isset($_GET['token']) ? $_GET['token'] : '';
$verification_result = null;
$reset_result = null;

// Verify token if present
if (!empty($token)) {
    $verification_result = verifyPasswordResetToken($token);
    
    if (!$verification_result['success']) {
        // Token is invalid or expired
        $reset_error = $verification_result['message'];
    }
}

// Process password reset form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    // Verify CSRF token
    if (!check_csrf_token('password_reset_form')) {
        log_security_event('CSRF validation failed on password reset form', [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        
        $reset_result = [
            'success' => false,
            'message' => 'Invalid form submission. Please try again.'
        ];
    } else {
        // Get form data
        $user_id = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
        $token_id = isset($_POST['token_id']) ? intval($_POST['token_id']) : 0;
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validate passwords match
        if ($password !== $confirm_password) {
            $reset_result = [
                'success' => false,
                'message' => 'Passwords do not match.'
            ];
        } else {
            // Process password reset
            $reset_result = resetPassword($user_id, $token_id, $password);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password - Khareed Becho</title>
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
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
            border-color: #3498db;
        }
        
        .reset-form .btn-primary {
            height: 46px;
            border-radius: 6px;
            font-size: 16px;
            background-color: #3498db;
            border-color: #3498db;
        }
        
        .reset-form .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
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
        
        .password-strength {
            margin-top: 5px;
            height: 5px;
            border-radius: 3px;
            transition: all 0.3s ease;
        }
        
        .password-strength-text {
            font-size: 12px;
            margin-top: 5px;
        }
        
        .password-requirements {
            font-size: 12px;
            color: #6c757d;
            margin-top: 10px;
        }
        
        .requirement-item {
            margin-bottom: 2px;
        }
        
        .requirement-item.valid i {
            color: #28a745;
        }
        
        .requirement-item.invalid i {
            color: #dc3545;
        }
    </style>
</head>

<body>
    <?php include("include/header.php"); ?>
    
    <div class="container py-5">
        <div class="reset-container">
            <div class="reset-logo">
                <img src="images/logo.png" alt="Khareed Becho Logo">
            </div>
            
            <h2 class="reset-title">Reset Your Password</h2>
            
            <?php if ($reset_result !== null): ?>
                <?php if ($reset_result['success']): ?>
                    <i class="fas fa-check-circle verification-icon success"></i>
                    <div class="alert alert-success text-center">
                        <?php echo sanitize_input($reset_result['message']); ?>
                    </div>
                    <div class="reset-footer">
                        <a href="login.php" class="btn btn-primary">Go to Login</a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> <?php echo sanitize_input($reset_result['message']); ?>
                    </div>
                    
                    <?php if (!empty($token) && isset($verification_result['success']) && $verification_result['success']): ?>
                        <!-- Show the form again if the token is valid but password reset failed -->
                        <form class="reset-form" action="" method="post">
                            <?php echo csrf_token_field('password_reset_form'); ?>
                            <input type="hidden" name="user_id" value="<?php echo intval($verification_result['user_id']); ?>">
                            <input type="hidden" name="token_id" value="<?php echo intval($verification_result['token_id']); ?>">
                            
                            <div class="mb-3">
                                <label for="password" class="form-label">New Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                    </button>
                                </div>
                                <div class="password-strength mt-2"></div>
                                <div class="password-strength-text"></div>
                                <div class="password-requirements">
                                    <div class="requirement-item" id="length-req">
                                        <i class="fas fa-times-circle"></i> At least 8 characters
                                    </div>
                                    <div class="requirement-item" id="uppercase-req">
                                        <i class="fas fa-times-circle"></i> At least 1 uppercase letter
                                    </div>
                                    <div class="requirement-item" id="lowercase-req">
                                        <i class="fas fa-times-circle"></i> At least 1 lowercase letter
                                    </div>
                                    <div class="requirement-item" id="number-req">
                                        <i class="fas fa-times-circle"></i> At least 1 number
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                        <i class="fas fa-eye" id="toggleConfirmPasswordIcon"></i>
                                    </button>
                                </div>
                                <div id="password-match-message" class="form-text mt-2"></div>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <button type="submit" name="reset_password" class="btn btn-primary">
                                    <i class="fas fa-key me-2"></i> Reset Password
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <div class="reset-footer">
                            <a href="request_reset.php" class="btn btn-primary">Request New Reset Link</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
                
            <?php elseif (!empty($token) && isset($verification_result['success']) && $verification_result['success']): ?>
                <!-- Show the reset form for a valid token -->
                <p class="reset-subtitle">Create a new password for your account</p>
                
                <form class="reset-form" action="" method="post">
                    <?php echo csrf_token_field('password_reset_form'); ?>
                    <input type="hidden" name="user_id" value="<?php echo intval($verification_result['user_id']); ?>">
                    <input type="hidden" name="token_id" value="<?php echo intval($verification_result['token_id']); ?>">
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="fas fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                        <div class="password-strength mt-2"></div>
                        <div class="password-strength-text"></div>
                        <div class="password-requirements">
                            <div class="requirement-item" id="length-req">
                                <i class="fas fa-times-circle"></i> At least 8 characters
                            </div>
                            <div class="requirement-item" id="uppercase-req">
                                <i class="fas fa-times-circle"></i> At least 1 uppercase letter
                            </div>
                            <div class="requirement-item" id="lowercase-req">
                                <i class="fas fa-times-circle"></i> At least 1 lowercase letter
                            </div>
                            <div class="requirement-item" id="number-req">
                                <i class="fas fa-times-circle"></i> At least 1 number
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                <i class="fas fa-eye" id="toggleConfirmPasswordIcon"></i>
                            </button>
                        </div>
                        <div id="password-match-message" class="form-text mt-2"></div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" name="reset_password" class="btn btn-primary">
                            <i class="fas fa-key me-2"></i> Reset Password
                        </button>
                    </div>
                </form>
                
            <?php else: ?>
                <!-- Invalid or missing token -->
                <i class="fas fa-times-circle verification-icon error"></i>
                <div class="alert alert-danger text-center">
                    <?php echo sanitize_input($verification_result['message'] ?? 'Invalid or missing reset token.'); ?>
                </div>
                <p class="reset-subtitle">The password reset link is invalid or has expired. Please request a new one.</p>
                <div class="reset-footer">
                    <a href="request_reset.php" class="btn btn-primary">Request New Reset Link</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include("include/footer.php"); ?>
    <?php include("template/scripts.php"); ?>
    
    <script>
        // Password strength checker
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    const password = this.value;
                    const strengthBar = document.querySelector('.password-strength');
                    const strengthText = document.querySelector('.password-strength-text');
                    
                    // Check requirements
                    const hasUppercase = /[A-Z]/.test(password);
                    const hasLowercase = /[a-z]/.test(password);
                    const hasNumber = /[0-9]/.test(password);
                    const hasMinLength = password.length >= 8;
                    
                    // Update requirement indicators
                    document.getElementById('length-req').className = hasMinLength ? 'requirement-item valid' : 'requirement-item invalid';
                    document.getElementById('length-req').querySelector('i').className = hasMinLength ? 'fas fa-check-circle' : 'fas fa-times-circle';
                    
                    document.getElementById('uppercase-req').className = hasUppercase ? 'requirement-item valid' : 'requirement-item invalid';
                    document.getElementById('uppercase-req').querySelector('i').className = hasUppercase ? 'fas fa-check-circle' : 'fas fa-times-circle';
                    
                    document.getElementById('lowercase-req').className = hasLowercase ? 'requirement-item valid' : 'requirement-item invalid';
                    document.getElementById('lowercase-req').querySelector('i').className = hasLowercase ? 'fas fa-check-circle' : 'fas fa-times-circle';
                    
                    document.getElementById('number-req').className = hasNumber ? 'requirement-item valid' : 'requirement-item invalid';
                    document.getElementById('number-req').querySelector('i').className = hasNumber ? 'fas fa-check-circle' : 'fas fa-times-circle';
                    
                    // Calculate strength
                    let strength = 0;
                    if (hasMinLength) strength += 25;
                    if (hasUppercase) strength += 25;
                    if (hasLowercase) strength += 25;
                    if (hasNumber) strength += 25;
                    
                    // Update strength bar
                    strengthBar.style.width = strength + '%';
                    
                    // Update color and text
                    if (strength < 50) {
                        strengthBar.style.backgroundColor = '#dc3545';  // Red
                        strengthText.textContent = 'Weak';
                        strengthText.style.color = '#dc3545';
                    } else if (strength < 75) {
                        strengthBar.style.backgroundColor = '#ffc107';  // Yellow
                        strengthText.textContent = 'Moderate';
                        strengthText.style.color = '#ffc107';
                    } else {
                        strengthBar.style.backgroundColor = '#28a745';  // Green
                        strengthText.textContent = 'Strong';
                        strengthText.style.color = '#28a745';
                    }
                });
            }
            
            // Password confirmation checker
            const confirmPasswordInput = document.getElementById('confirm_password');
            if (confirmPasswordInput) {
                confirmPasswordInput.addEventListener('input', function() {
                    const password = document.getElementById('password').value;
                    const confirmPassword = this.value;
                    const matchMessage = document.getElementById('password-match-message');
                    
                    if (confirmPassword === '') {
                        matchMessage.textContent = '';
                        matchMessage.className = 'form-text mt-2';
                    } else if (password === confirmPassword) {
                        matchMessage.textContent = 'Passwords match';
                        matchMessage.className = 'form-text mt-2 text-success';
                    } else {
                        matchMessage.textContent = 'Passwords do not match';
                        matchMessage.className = 'form-text mt-2 text-danger';
                    }
                });
            }
            
            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const passwordInput = document.getElementById('password');
                    const icon = document.getElementById('togglePasswordIcon');
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.className = 'fas fa-eye-slash';
                    } else {
                        passwordInput.type = 'password';
                        icon.className = 'fas fa-eye';
                    }
                });
            }
            
            const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
            if (toggleConfirmPassword) {
                toggleConfirmPassword.addEventListener('click', function() {
                    const confirmPasswordInput = document.getElementById('confirm_password');
                    const icon = document.getElementById('toggleConfirmPasswordIcon');
                    
                    if (confirmPasswordInput.type === 'password') {
                        confirmPasswordInput.type = 'text';
                        icon.className = 'fas fa-eye-slash';
                    } else {
                        confirmPasswordInput.type = 'password';
                        icon.className = 'fas fa-eye';
                    }
                });
            }
        });
    </script>
</body>
</html> 