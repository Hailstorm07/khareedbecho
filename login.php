<?php
session_start();
include('function/connection.php');
include('function/library.php');
include('function/security.php');
include('function/error_handler.php');
include('function/remember_me.php');
// Email verification functionality removed


$customCssPath = 'assets/css/auth-custom.css';

$formErrors = [];
$formData = [];

// Get redirect URL if it exists
$redirectUrl = '';
if (isset($_GET['redirect']) && !empty($_GET['redirect'])) {
    $redirectUrl = $_GET['redirect'];
} elseif (isset($_SESSION['redirect_url'])) {
    $redirectUrl = $_SESSION['redirect_url'];
    unset($_SESSION['redirect_url']);
}

$registrationSuccess = isset($_GET['registration']) && $_GET['registration'] === 'success';
$registeredUsername = '';

if (isset($_SESSION['registration_success']) && $_SESSION['registration_success'] === true) {
    $registrationSuccess = true;
    $registeredUsername = $_SESSION['registered_username'] ?? '';
    unset($_SESSION['registration_success']);
    unset($_SESSION['registered_username']);
}

// Check if auth error exists
$auth_error = isset($_SESSION['auth_error']) ? $_SESSION['auth_error'] : '';
if (!empty($auth_error)) {
    unset($_SESSION['auth_error']);
}

// Check for remember me cookie
if (!isset($_SESSION['user_id'])) {
    $remembered_user_id = validateRememberMeToken();
    if ($remembered_user_id) {
        // User was logged in via remember me token
        // No need to do anything else as validateRememberMeToken already sets session variables
        header("Location: index.php");
        exit();
    }
}

// If user is already logged in, redirect to home
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

// Initialize variables
$error = '';
$username = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!check_csrf_token('login_form')) {
        log_security_event('CSRF validation failed on login form', [
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        
        $error = "Invalid form submission. Please try again.";
    } else {
        // Validate form data
        $validation_rules = [
            'username' => 'required',
            'password' => 'required'
        ];
        
        $validation_errors = validate_input($_POST, $validation_rules);
        
        if (!empty($validation_errors)) {
            $error = reset($validation_errors); // Get the first error message
            $username = sanitize_input($_POST['username'] ?? '');
        } else {
            // Get submitted data
            $username = trim($_POST['username']);
            $password = $_POST['password'];
            $redirect = $_POST['redirect'] ?? '';
            $remember = isset($_POST['remember']) && $_POST['remember'] === 'on';
            
            // Prevent SQL injection using prepared statements
            $stmt = $con->prepare("SELECT id, name, username, email, password, usertype, blocked FROM users WHERE username = ? OR email = ?");
            
            if (!$stmt) {
                log_security_event('Database error on login.php', [
                    'error' => $con->error,
                    'username' => $username
                ]);
                
                $error = "An error occurred. Please try again later.";
                } else {
                $stmt->bind_param("ss", $username, $username);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    
                    // Check if account is blocked
                    if ($user['blocked'] === 'Y') {
                        log_security_event('Blocked account login attempt', [
                            'username' => $username,
                            'ip' => $_SERVER['REMOTE_ADDR']
                        ]);
                        
                        $error = "Your account has been blocked. Please contact the administrator.";
                    } else {
                        // Verify password
                        if (password_verify($password, $user['password'])) {
                            // Email verification check removed
                            {
                                // Track login attempts for rate limiting
                                $_SESSION['login_attempts'] = 0;
                                
                                // Set session variables
                                $_SESSION['user_id'] = $user['id'];
                                $_SESSION['user_name'] = $user['name'];
                                $_SESSION['user_type'] = $user['usertype'];
                                
                                // Update last login time
                                $update_stmt = $con->prepare("UPDATE users SET lastlogindate = NOW() WHERE id = ?");
                                $update_stmt->bind_param("i", $user['id']);
                                $update_stmt->execute();
                                $update_stmt->close();
                                
                                // Set remember me cookie if requested
                                if ($remember) {
                                    $token_data = createRememberMeToken($user['id']);
                                    if ($token_data) {
                                        setRememberMeCookie($token_data);
                                    }
                                }
                                
                                // Log successful login
                                log_security_event('Successful login', [
                                    'user_id' => $user['id'],
                                    'username' => $user['username'],
                                    'ip' => $_SERVER['REMOTE_ADDR'],
                                    'remember_me' => $remember ? 'yes' : 'no'
                                ]);
                                
                                // Redirect to appropriate page
                                if (!empty($redirect) && filter_var($redirect, FILTER_VALIDATE_URL, FILTER_FLAG_PATH_REQUIRED)) {
                                    // Only redirect to internal URLs (prevent open redirect)
                                    $parsed_url = parse_url($redirect);
                                    if (empty($parsed_url['host']) || $parsed_url['host'] === $_SERVER['HTTP_HOST']) {
                                        header("Location: " . $redirect);
                                        exit();
                                    }
                                }
                                
                                // Default redirect to homepage
                        header("Location: index.php");
                                exit();
                            }
                        } else {
                            // Track failed login attempts for rate limiting
                            $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                            
                            // Log failed login attempt
                            log_security_event('Failed login attempt - incorrect password', [
                                'username' => $username,
                                'ip' => $_SERVER['REMOTE_ADDR'],
                                'attempt_count' => $_SESSION['login_attempts']
                            ]);
                            
                            // Rate limiting: Delay response after multiple failed attempts
                            if ($_SESSION['login_attempts'] > 3) {
                                sleep(1); // Small delay to slow down brute force attacks
                            }
                            
                            $error = "Invalid username or password.";
                        }
                    }
                } else {
                    // Track failed login attempts for rate limiting
                    $_SESSION['login_attempts'] = ($_SESSION['login_attempts'] ?? 0) + 1;
                    
                    // Log failed login attempt
                    log_security_event('Failed login attempt - user not found', [
                        'username' => $username,
                        'ip' => $_SERVER['REMOTE_ADDR'],
                        'attempt_count' => $_SESSION['login_attempts']
                    ]);
                    
                    // Rate limiting: Delay response after multiple failed attempts
                    if ($_SESSION['login_attempts'] > 3) {
                        sleep(1); // Small delay to slow down brute force attacks
                    }
                    
                    $error = "Invalid username or password.";
                }
                
                $stmt->close();
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login - Khareed Becho</title>
    <?php include("template/head.php"); ?>
    <?php if (isset($customCssPath)): ?>
    <link rel="stylesheet" href="<?php echo $customCssPath; ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include ("include/header.php"); ?>

    <div class="container auth-form fade-in py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="text-center mb-4">
                    <img src="./assets/images/khareed-becho-logo.svg" alt="Khareed Becho Logo" class="img-fluid mb-3" style="max-height: 70px;">
                    <h2 class="auth-title">Welcome Back</h2>
                    <p class="auth-subtitle">Sign in to access your account</p>
                </div>
                
                <div class="card auth-card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-sign-in-alt"></i> Login</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($registrationSuccess): ?>
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i> Registration successful! You can now login with your credentials.
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($auth_error)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i> <?php echo sanitize_input($auth_error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($redirectUrl)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Please login to continue.
                            </div>
                        <?php endif; ?>
                        
                        <form method="post" action="" class="needs-validation" novalidate>
                            <?php echo csrf_token_field('login_form'); ?>
                            <input type="hidden" name="redirect" value="<?php echo sanitize_input($redirectUrl); ?>">
                            
                            <div class="form-group">
                                <label for="username" class="form-label">Username or Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control <?php echo isset($formErrors['username']) ? 'is-invalid' : ''; ?>" 
                                           id="username" name="username" placeholder="Enter Your User" 
                                           value="<?php echo sanitize_input($username); ?>" required>
                                    <?php if (isset($formErrors['username'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $formErrors['username']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control <?php echo isset($formErrors['password']) ? 'is-invalid' : ''; ?>" 
                                           id="password" name="password" placeholder="Enter Your Pass" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Toggle password visibility">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </button>
                                    <?php if (isset($formErrors['password'])): ?>
                                        <div class="invalid-feedback">
                                            <?php echo $formErrors['password']; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="form-group d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                <a href="request_reset.php" class="auth-link">Forgot Password?</a>
                            </div>
                            
                            <div class="form-group mt-4">
                                <button type="submit" name="sub" class="btn btn-primary w-100">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login
                                </button>
                            </div>
                            
                            <!-- Social Login Options -->
                            <div class="social-login-container mt-4">
                                <div class="social-login-divider d-flex align-items-center my-4">
                                    <hr class="flex-grow-1">
                                    <span class="mx-3 text-muted">or continue with</span>
                                    <hr class="flex-grow-1">
                                </div>
                                
                                <div class="row g-2">
                                    <div class="col-6">
                                        <a href="#" class="btn btn-outline-danger w-100">
                                            <i class="fab fa-google me-2"></i> Google
                                        </a>
                                    </div>
                                    <div class="col-6">
                                        <a href="#" class="btn btn-outline-primary w-100">
                                            <i class="fab fa-facebook-f me-2"></i> Facebook
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="usersingup.php" class="auth-link">Sign up now</a></p>
                </div>
            </div>
        </div>
    </div>
    <?php include("template/scripts.php"); ?>
    
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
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
