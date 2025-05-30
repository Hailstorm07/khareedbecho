<?php
// Include database connection and validation functions
require_once 'function/connection.php';
require_once 'function/validation.php';

// Initialize variables
$error = '';
$success = '';
$token = '';
$email = '';

// Get token and email from URL parameters
if (isset($_GET['token']) && isset($_GET['email'])) {
    $token = trim($_GET['token']);
    $email = trim($_GET['email']);
    
    // Validate token and email
    if (empty($token) || empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid reset link. Please request a new password reset.'; 
    } else {
        // Check if token exists and is valid in the database
        $sql = "SELECT * FROM password_reset_tokens WHERE token = ? AND email = ? AND expires_at > NOW() LIMIT 1";
        $stmt = $con->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("ss", $token, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 0) {
                $error = 'Invalid or expired reset link. Please request a new password reset.'; 
            }
            $stmt->close();
        } else {
            $error = 'Database error. Please try again later.'; 
        }
    }
}

// Check if form is submitted
if(isset($_POST['resetpass']) && empty($error)) {
    // Get form data
    $new_pass = trim($_POST['new_pass']);
    $confirm_pass = trim($_POST['confirm_pass']);
    $token = trim($_POST['token']);
    $email = trim($_POST['email']);
    
    // Validate passwords
    if(empty($new_pass) || empty($confirm_pass)) {
        $error = 'Both password fields are required.';
    } elseif($new_pass !== $confirm_pass) {
        $error = 'Passwords do not match!';
    } elseif(strlen($new_pass) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif(!preg_match('/[A-Z]/', $new_pass)) {
        $error = 'Password must contain at least one uppercase letter.';
    } elseif(!preg_match('/[a-z]/', $new_pass)) {
        $error = 'Password must contain at least one lowercase letter.';
    } elseif(!preg_match('/[0-9]/', $new_pass)) {
        $error = 'Password must contain at least one number.';
    } else {
        // Verify token again for security
        $sql = "SELECT * FROM password_reset_tokens WHERE token = ? AND email = ? AND expires_at > NOW() LIMIT 1";
        $stmt = $con->prepare($sql);
        
        if ($stmt) {
            $stmt->bind_param("ss", $token, $email);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows === 1) {
                // Token is valid, update the password
                $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
                
                // Update user password
                $update_sql = "UPDATE users SET password = ? WHERE email = ?";
                $update_stmt = $con->prepare($update_sql);
                
                if ($update_stmt) {
                    $update_stmt->bind_param("ss", $hashed_password, $email);
                    
                    if($update_stmt->execute()) {
                        // Delete used token
                        $delete_sql = "DELETE FROM password_reset_tokens WHERE email = ?";
                        $delete_stmt = $con->prepare($delete_sql);
                        if ($delete_stmt) {
                            $delete_stmt->bind_param("s", $email);
                            $delete_stmt->execute();
                            $delete_stmt->close();
                        }
                        
                        $success = 'Password has been updated successfully!';
                        // Redirect to login page after 3 seconds
                        echo "<script>setTimeout(function(){ window.location.href = 'login.php'; }, 3000);</script>";
                    } else {
                        $error = 'Error updating password. Please try again.';
                    }
                    $update_stmt->close();
                } else {
                    $error = 'Database error. Please try again later.';
                }
            } else {
                $error = 'Invalid or expired reset link. Please request a new password reset.';
            }
            $stmt->close();
        } else {
            $error = 'Database error. Please try again later.';
        }
    }
}

// Create password_reset_tokens table if it doesn't exist
$create_table_sql = "CREATE TABLE IF NOT EXISTS password_reset_tokens (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    INDEX (email),
    INDEX (token)
)";

$db->query($create_table_sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Reset Password - Khareed Becho</title>
    <?php include("template/head.php"); ?>
    <link rel="stylesheet" href="css/auth-custom.css">
    <!-- Add Font Awesome if not already included -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include ("include/header.php"); ?>
		<div class="container auth-form fade-in py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6"> <!-- Increased column width -->
                <div class="text-center mb-5"> <!-- Increased margin -->
                    <img src="./assets/images/khareed-becho-logo.svg" alt="Khareed Becho Logo" class="img-fluid mb-4" style="max-height: 100px;"> <!-- Larger logo -->
                    <h1 class="auth-title" style="font-size: 2.5rem; font-weight: 600;">Reset Your Password</h1> <!-- Larger heading -->
                    <p class="auth-subtitle" style="font-size: 1.2rem;">Create a new secure password for your account</p> <!-- Larger subtitle -->
                </div>
                
                <div class="card auth-card" style="box-shadow: 0 8px 24px rgba(0,0,0,0.15); border-radius: 12px;"> <!-- Enhanced card styling -->
                    <div class="card-header py-3"> <!-- Increased padding -->
                        <h3 class="mb-0"><i class="fas fa-key fa-lg me-2"></i> Password Reset</h3> <!-- Larger heading and icon -->
                    </div>
                    <div class="card-body p-4"> <!-- Increased padding -->
                        <?php if(!empty($error)): ?>
                        <div class="alert alert-danger p-3 fs-5"> <!-- Larger alert -->
                            <i class="fas fa-exclamation-circle fa-lg me-2"></i> <?php echo htmlspecialchars($error); ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($success)): ?>
                        <div class="alert alert-success p-3 fs-5"> <!-- Larger alert -->
                            <i class="fas fa-check-circle fa-lg me-2"></i> <?php echo htmlspecialchars($success); ?>
                            <p class="mt-2 mb-0">Redirecting to login page...</p>
                        </div>
                        <?php endif; ?>
                        
                        <?php if(empty($success)): ?>
                        <form method="POST" action="#" name="forgetpass" class="needs-validation" novalidate>
                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
                            
                            <div class="form-group mb-4"> <!-- Increased margin -->
                                <label for="new_pass" class="form-label fs-5 mb-2">New Password</label> <!-- Larger label -->
                                <div class="input-group input-group-lg"> <!-- Larger input group -->
                                    <span class="input-group-text"><i class="fas fa-lock fa-lg"></i></span> <!-- Larger icon -->
                                    <input type="password" id="new_pass" name="new_pass" class="form-control form-control-lg" required> <!-- Larger input -->
                                    <button class="btn btn-outline-secondary btn-lg" type="button" id="togglePassword" aria-label="Toggle password visibility"> <!-- Larger button -->
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                                <small class="text-muted fs-6 mt-2 d-block">Password must be at least 8 characters with uppercase, lowercase, and numbers</small> <!-- Larger hint text -->
                            </div>
                            
                            <div class="form-group mb-4"> <!-- Increased margin -->
                                <label for="confirm_pass" class="form-label fs-5 mb-2">Confirm Password</label> <!-- Larger label -->
                                <div class="input-group input-group-lg"> <!-- Larger input group -->
                                    <span class="input-group-text"><i class="fas fa-lock fa-lg"></i></span> <!-- Larger icon -->
                                    <input type="password" id="confirm_pass" name="confirm_pass" class="form-control form-control-lg" required> <!-- Larger input -->
                                </div>
                            </div>
                            
                            <div class="form-group mt-5 mb-4"> <!-- Increased margins -->
                                <button type="submit" name="resetpass" class="btn btn-primary btn-lg w-100 py-3 fs-5"> <!-- Larger button -->
                                    <i class="fas fa-save me-2"></i> Reset Password
                                </button>
                            </div>
                            
                            <div class="text-center mt-4"> <!-- Increased margin -->
                                <a href="login.php" class="auth-link fs-5"><i class="fas fa-arrow-left me-2"></i> Back to Login</a> <!-- Larger link -->
                            </div>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include("template/scripts.php"); ?>
    
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('new_pass');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>
