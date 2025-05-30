<?php
session_start();
include("function/connection.php");
include("function/security.php");
include("function/error_handler.php");
require_once 'config/signup_config.php';
require_once 'function/profile_upload.php';

// If user is already logged in, redirect to home
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Initialize variables
$errors = [];
$formData = [];

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!check_csrf_token('register_form')) {
        log_security_event('CSRF validation failed on registration form', [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        
        $errors['csrf'] = "Invalid form submission. Please try again.";
    } else {
        // Get form data and sanitize
        $formData = [
            'name' => trim($_POST['name'] ?? ''),
            'username' => trim($_POST['username'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'password' => $_POST['password'] ?? '',
            'confirm_password' => $_POST['confirm_password'] ?? ''
        ];
        
        // Handle profile picture upload
        $profilePicturePath = DEFAULT_PROFILE_PICTURE;
        if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = handleProfilePictureUpload($_FILES['profile_picture']);
            if ($uploadResult['success']) {
                $profilePicturePath = $uploadResult['path'];
            } else {
                $errors['profile_picture'] = $uploadResult['error'];
            }
        }
        
        // Validate form data
        $validation_rules = [
            'name' => 'required|min:3|max:40',
            'username' => 'required|min:3|max:40|alphanumeric',
            'email' => 'required|email|max:40',
            'phone' => 'required|phone',
            'password' => 'required|min:8|strong_password',
            'confirm_password' => 'required|matches:password'
        ];
        
        $errors = validate_input($formData, $validation_rules);
        
        // If validation passes, check if username or email already exists
        if (empty($errors)) {
            // Check if username already exists
            $stmt = $con->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param("s", $formData['username']);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors['username'] = "Username is already taken. Please choose another.";
            }
            
            // Check if email already exists
            $stmt = $con->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->bind_param("s", $formData['email']);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors['email'] = "Email is already registered. Please use another or login.";
            }
            
            // If all checks pass, register the user
            if (empty($errors)) {
                // Hash the password
                $hashedPassword = password_hash($formData['password'], PASSWORD_DEFAULT);
                
                // Generate registration date
                $registrationDate = date('Y-m-d H:i:s');
                
                // Set default values
                $userType = DEFAULT_USER_TYPE;
                $blocked = DEFAULT_BLOCKED_STATUS;
                
                // Use uploaded profile picture or default
                $finalProfilePic = $profilePicturePath;
                
                // Add email verification field
                $isVerified = DEFAULT_VERIFIED_STATUS;
                
                // Insert user into database
                $stmt = $con->prepare("INSERT INTO users (name, username, email, password, phone, usertype, profile_picture, registrationdate, blocked, is_verified) 
                                      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                
                if (!$stmt) {
                    log_security_event('Database error on usersingup.php', [
                        'error' => $con->error,
                        'username' => $formData['username'],
                        'email' => $formData['email']
                    ]);
                    
                    $errors['db'] = "An error occurred. Please try again later.";
                } else {
                    $stmt->bind_param("ssssssssss", 
                        $formData['name'], 
                        $formData['username'], 
                        $formData['email'], 
                        $hashedPassword, 
                        $formData['phone'], 
                        $userType, 
                        $finalProfilePic, 
                        $registrationDate, 
                        $blocked,
                        $isVerified
                    );
                    
                    if ($stmt->execute()) {
                        // Get the newly inserted user ID
                        $userId = $stmt->insert_id;
                        
                        // Log successful registration
                        log_security_event('User registered successfully', [
                            'user_id' => $userId,
                            'username' => $formData['username'],
                            'email' => $formData['email'],
                            'ip' => $_SERVER['REMOTE_ADDR']
                        ]);
                        
                        // Send verification email
                        require_once 'function/email_verification.php';
                        $verification_token = generateVerificationToken($userId);
                        
                        if ($verification_token) {
                            $email_sent = sendVerificationEmail(
                                $formData['email'], 
                                $formData['name'], 
                                $verification_token
                            );
                            
                            if ($email_sent) {
                                // Set verification sent session variable
                                $_SESSION['verification_email_sent'] = true;
                                $_SESSION['registered_email'] = $formData['email'];
                                
                                // Redirect to verification notice page
                                header("Location: verification_notice.php");
                                exit();
                            }
                        }
                        
                        // If we're here, sending verification email failed but user was created
                        $_SESSION['unverified_user_id'] = $userId;
                        $_SESSION['unverified_email'] = $formData['email'];
                        $_SESSION['unverified_name'] = $formData['name'];
                        
                        // Redirect to resend verification page
                        header("Location: resend_verification.php");
                        exit();
                    } else {
                        // Log registration failure
                        log_security_event('User registration failed', [
                            'error' => $stmt->error,
                            'username' => $formData['username'],
                            'email' => $formData['email'],
                            'ip' => $_SERVER['REMOTE_ADDR']
                        ]);
                        
                        $errors['db'] = "Registration failed. Please try again.";
                    }
                    
                    $stmt->close();
                }
            }
        }
    }
}

// Clean sensitive data from form data before displaying
if (isset($formData['password'])) {
    unset($formData['password']);
}
if (isset($formData['confirm_password'])) {
    unset($formData['confirm_password']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Register - Khareed Becho</title>
    <?php include("template/head.php"); ?>
    <style>
        .register-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 30px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .register-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .register-logo img {
            max-width: 150px;
        }
        
        .register-form .form-control {
            height: 46px;
            border-radius: 6px;
            padding: 10px 16px;
            font-size: 16px;
            background-color: #f8f9fa;
            border: 1px solid #e4e6eb;
        }
        
        .register-form .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
            border-color: #3498db;
        }
        
        .register-form .btn-primary {
            height: 46px;
            border-radius: 6px;
            font-size: 16px;
            background-color: #3498db;
            border-color: #3498db;
        }
        
        .register-form .btn-primary:hover {
            background-color: #2980b9;
            border-color: #2980b9;
        }
        
        .register-footer {
            text-align: center;
            margin-top: 20px;
        }
        
        .register-page {
            background-color: #f8f9fa;
            min-height: 100vh;
            padding: 40px 0;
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
        
        /* Profile Picture Upload Styles */
        .profile-upload-container {
            text-align: center;
        }
        
        .profile-preview {
            position: relative;
            display: inline-block;
            margin-bottom: 15px;
        }
        
        .profile-preview-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e4e6eb;
            background-color: #f8f9fa;
        }
        
        .profile-upload-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: white;
            opacity: 0;
            transition: opacity 0.3s ease;
            cursor: pointer;
        }
        
        .profile-preview:hover .profile-upload-overlay {
            opacity: 1;
        }
        
        .profile-upload-overlay i {
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .profile-upload-overlay span {
            font-size: 12px;
            font-weight: 500;
        }
        
        .profile-upload-actions {
            margin-bottom: 10px;
        }
        
        .profile-upload-actions .btn {
            margin: 0 5px;
        }
    </style>
</head>

<body>
    <?php include("include/header.php"); ?>
    
    <div class="register-page">
        <div class="container">
            <div class="register-container">
                <div class="register-logo">
                    <img src="images/logo.svg" alt="Khareed Becho Logo">
                    <h2>Create an Account</h2>
                    <p class="text-muted">Join our community and start buying and selling!</p>
                </div>
                
                <?php if (isset($errors['csrf']) || isset($errors['db'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> 
                        <?php echo sanitize_input($errors['csrf'] ?? $errors['db']); ?>
                        </div>
                        <?php endif; ?>
                        
                <form class="register-form" action="usersingup.php" method="post" id="registerForm" enctype="multipart/form-data">
                    <?php echo csrf_token_field('register_form'); ?>
                    
                    <!-- Profile Picture Upload Section -->
                    <div class="mb-4">
                        <label class="form-label">Profile Picture</label>
                        <div class="profile-upload-container">
                            <div class="profile-preview">
                                <img id="profilePreview" src="images/default-avatar.svg" alt="Profile Preview" class="profile-preview-img">
                                <div class="profile-upload-overlay">
                                    <i class="fas fa-camera"></i>
                                    <span>Upload Photo</span>
                                </div>
                            </div>
                            <input type="file" class="form-control" id="profilePicture" name="profile_picture" 
                                   accept="image/*" style="display: none;">
                            <div class="profile-upload-actions">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="uploadBtn">
                                    <i class="fas fa-upload me-1"></i> Choose Photo
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-sm" id="removeBtn" style="display: none;">
                                    <i class="fas fa-trash me-1"></i> Remove
                                </button>
                            </div>
                            <small class="form-text text-muted">
                                Optional. Supported formats: JPG, PNG, GIF. Max size: 2MB.
                            </small>
                            <?php if (isset($errors['profile_picture'])): ?>
                                <div class="text-danger mt-1">
                                    <small><?php echo sanitize_input($errors['profile_picture']); ?></small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>" 
                                   id="name" name="name" 
                                   value="<?php echo sanitize_input($formData['name'] ?? ''); ?>" 
                                   placeholder="Enter your full name" required>
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback">
                                    <?php echo sanitize_input($errors['name']); ?>
                        </div>
                        <?php endif; ?>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control <?php echo isset($errors['username']) ? 'is-invalid' : ''; ?>" 
                                   id="username" name="username" 
                                   value="<?php echo sanitize_input($formData['username'] ?? ''); ?>" 
                                   placeholder="Choose a username" required>
                            <?php if (isset($errors['username'])): ?>
                                    <div class="invalid-feedback">
                                    <?php echo sanitize_input($errors['username']); ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                    <div class="row">
                        <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>" 
                                   id="email" name="email" 
                                   value="<?php echo sanitize_input($formData['email'] ?? ''); ?>" 
                                   placeholder="Enter your email" required>
                            <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback">
                                    <?php echo sanitize_input($errors['email']); ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                        
                        <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control <?php echo isset($errors['phone']) ? 'is-invalid' : ''; ?>" 
                                   id="phone" name="phone" 
                                   value="<?php echo sanitize_input($formData['phone'] ?? ''); ?>" 
                                   placeholder="Enter your phone number" required>
                            <?php if (isset($errors['phone'])): ?>
                                    <div class="invalid-feedback">
                                    <?php echo sanitize_input($errors['phone']); ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                    <div class="row">
                        <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control <?php echo isset($errors['password']) ? 'is-invalid' : ''; ?>" 
                                       id="password" name="password" 
                                       placeholder="Create a password" required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                    <i class="fas fa-eye" id="togglePasswordIcon"></i>
                                </button>
                                <?php if (isset($errors['password'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo sanitize_input($errors['password']); ?>
                                    </div>
                                    <?php endif; ?>
                            </div>
                            <div class="password-strength mt-2"></div>
                            <div class="password-strength-text"></div>
                            <div class="password-requirements mt-2">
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
                            
                        <div class="col-md-6 mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <div class="input-group">
                                <input type="password" class="form-control <?php echo isset($errors['confirm_password']) ? 'is-invalid' : ''; ?>" 
                                       id="confirm_password" name="confirm_password" 
                                       placeholder="Confirm your password" required>
                                <button class="btn btn-outline-secondary" type="button" id="toggleConfirmPassword">
                                    <i class="fas fa-eye" id="toggleConfirmPasswordIcon"></i>
                                </button>
                                <?php if (isset($errors['confirm_password'])): ?>
                                    <div class="invalid-feedback">
                                        <?php echo sanitize_input($errors['confirm_password']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div id="password-match-message" class="form-text mt-2"></div>
                        </div>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" name="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">Terms and Conditions</a>
                        </label>
                        <div class="invalid-feedback">
                            You must agree to the terms and conditions.
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i> Create Account
                        </button>
                    </div>
                </form>
                
                <div class="register-footer">
                    <p>
                        Already have an account? <a href="login.php">Login</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Terms and Conditions Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Terms and Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5>1. Acceptance of Terms</h5>
                    <p>By registering for an account on Khareed Becho, you agree to these Terms and Conditions.</p>
                    
                    <h5>2. User Conduct</h5>
                    <p>Users are responsible for all content posted and activities that occur under their account.</p>
                    
                    <h5>3. Prohibited Items</h5>
                    <p>The following items are prohibited from being posted or sold on Khareed Becho:</p>
                    <ul>
                        <li>Illegal items</li>
                        <li>Counterfeit goods</li>
                        <li>Weapons</li>
                        <li>Controlled substances</li>
                    </ul>
                    
                    <h5>4. Account Security</h5>
                    <p>Users are responsible for maintaining the security of their account credentials.</p>
                    
                    <h5>5. Privacy</h5>
                    <p>Information collected through the service is subject to our Privacy Policy.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Understand</button>
                </div>
            </div>
        </div>
    </div>
    
    <?php include("template/scripts.php"); ?>
    
    <script>
        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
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
        
        // Password confirmation checker
        document.getElementById('confirm_password').addEventListener('input', function() {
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
        
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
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
        
        document.getElementById('toggleConfirmPassword').addEventListener('click', function() {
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
        
        // Form validation
        (function() {
            'use strict';
            
            const forms = document.querySelectorAll('.needs-validation');
            
            Array.from(forms).forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    
                    form.classList.add('was-validated');
                }, false);
            });
        })();
        
        // Profile Picture Upload Functionality
        const profilePicture = document.getElementById('profilePicture');
        const profilePreview = document.getElementById('profilePreview');
        const uploadBtn = document.getElementById('uploadBtn');
        const removeBtn = document.getElementById('removeBtn');
        const profileUploadOverlay = document.querySelector('.profile-upload-overlay');
        
        // Click handlers
        uploadBtn.addEventListener('click', () => {
            profilePicture.click();
        });
        
        profileUploadOverlay.addEventListener('click', () => {
            profilePicture.click();
        });
        
        removeBtn.addEventListener('click', () => {
            profilePicture.value = '';
            profilePreview.src = 'images/default-avatar.svg';
            removeBtn.style.display = 'none';
            uploadBtn.innerHTML = '<i class="fas fa-upload me-1"></i> Choose Photo';
        });
        
        // File input change handler
        profilePicture.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Validate file type
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Please select a valid image file (JPG, PNG, or GIF)');
                    this.value = '';
                    return;
                }
                
                // Validate file size (2MB max)
                const maxSize = 2 * 1024 * 1024; // 2MB in bytes
                if (file.size > maxSize) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                    return;
                }
                
                // Preview the image
                const reader = new FileReader();
                reader.onload = function(e) {
                    profilePreview.src = e.target.result;
                    removeBtn.style.display = 'inline-block';
                    uploadBtn.innerHTML = '<i class="fas fa-edit me-1"></i> Change Photo';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
