<?php
/**
 * Email Verification Handler for KhareedBecho
 * 
 * Handles email verification for new accounts
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include required files
require_once 'connection.php';
require_once 'security.php';
require_once 'error_handler.php';

/**
 * Whether a stored is_verified value means "verified".
 * New accounts are auto-verified with is_verified = 1; legacy rows may
 * still hold 'Y'. Anything else (0, '0', 'N', null) is unverified.
 */
function isVerifiedValue($value) {
    return $value === 1 || $value === '1' || $value === 'Y' || $value === true;
}

/**
 * Generate a verification token for a user
 * 
 * @param int $user_id The user ID
 * @return string The generated token
 */
function generateVerificationToken($user_id) {
    global $con;
    
    // Generate a secure random token
    $token = bin2hex(random_bytes(32));
    $expires = date('Y-m-d H:i:s', strtotime('+24 hours'));
    
    // Store the token in the database
    $stmt = $con->prepare("UPDATE users SET verification_token = ?, token_expires = ? WHERE id = ?");
    if (!$stmt) {
        log_security_event('Database error when generating verification token', [
            'error' => $con->error,
            'user_id' => $user_id
        ]);
        return false;
    }
    
    // Store only a SHA-256 hash of the token (fits verification_token
    // varchar(64)); the plaintext token exists only in the emailed link.
    $hashedToken = hash('sha256', $token);
    $stmt->bind_param("ssi", $hashedToken, $expires, $user_id);
    
    if (!$stmt->execute()) {
        log_security_event('Failed to save verification token', [
            'error' => $stmt->error,
            'user_id' => $user_id
        ]);
        return false;
    }
    
    $stmt->close();
    return $token;
}

/**
 * Send verification email to user
 * 
 * @param string $email User's email address
 * @param string $name User's name
 * @param string $token Verification token
 * @return bool Success status
 */
function sendVerificationEmail($email, $name, $token) {
    // Get the site URL
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if (!preg_match('/^[A-Za-z0-9.-]+(:[0-9]+)?$/', $host)) {
        log_security_event('Verification email not sent: invalid Host header', ['host' => $host]);
        return false;
    }
    $baseUrl = $protocol . '://' . $host;
    
    // Create verification link
    $verificationLink = $baseUrl . '/verify_email.php?token=' . urlencode($token);
    
    // Email subject
    $subject = 'Verify Your Email Address - KhareedBecho';
    
    // Email headers
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= 'From: KhareedBecho <noreply@khareedbecho.com>' . "\r\n";
    
    // Email body
    $message = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 600px;
                margin: 0 auto;
            }
            .container {
                padding: 20px;
                border: 1px solid #ddd;
                border-radius: 5px;
            }
            .header {
                background-color: #5000c9;
                color: #fff;
                padding: 15px;
                text-align: center;
                border-radius: 5px 5px 0 0;
            }
            .content {
                padding: 20px;
                background-color: #f9f9f9;
            }
            .button {
                display: inline-block;
                padding: 10px 20px;
                background-color: #5000c9;
                color: #fff;
                text-decoration: none;
                border-radius: 4px;
                margin: 20px 0;
            }
            .footer {
                font-size: 12px;
                color: #777;
                text-align: center;
                margin-top: 20px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h2>Email Verification</h2>
            </div>
            <div class="content">
                <p>Dear ' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . ',</p>
                <p>Thank you for registering on KhareedBecho. To complete your registration and activate your account, please verify your email address by clicking the button below:</p>
                <p style="text-align: center;">
                    <a href="' . htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') . '" class="button">Verify Email Address</a>
                </p>
                <p>If the button above doesn\'t work, copy and paste the following link into your browser:</p>
                <p style="word-break: break-all; font-size: 12px;">' . htmlspecialchars($verificationLink, ENT_QUOTES, 'UTF-8') . '</p>
                <p>This verification link is valid for 24 hours. After that, you\'ll need to request a new verification link.</p>
                <p>If you didn\'t register for an account on KhareedBecho, please ignore this email.</p>
            </div>
            <div class="footer">
                <p>&copy; ' . date('Y') . ' KhareedBecho. All rights reserved.</p>
                <p>This is an automated email, please do not reply.</p>
            </div>
        </div>
    </body>
    </html>
    ';
    
    // Send the email
    $mail_sent = mail($email, $subject, $message, $headers);
    
    // Log the attempt
    if ($mail_sent) {
        log_security_event('Verification email sent successfully', [
            'email' => $email
        ]);
    } else {
        log_security_event('Failed to send verification email', [
            'email' => $email,
            'error' => error_get_last()['message'] ?? 'Unknown error'
        ]);
    }
    
    return $mail_sent;
}

/**
 * Verify a user's email using the verification token
 * 
 * @param string $token The verification token
 * @return array Result of the verification process
 */
function verifyEmail($token) {
    global $con;
    
    // Validate input
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
        return ['success' => false, 'message' => 'Invalid verification token.'];
    }
    $hashedToken = hash('sha256', $token);
    
    // Check if token exists and is valid
    $stmt = $con->prepare("SELECT id, name, email, verification_token, token_expires FROM users WHERE verification_token = ?");
    if (!$stmt) {
        log_security_event('Database error during email verification', [
            'error' => $con->error,
            'token' => substr($token, 0, 8) . '...' // Log only part of the token for security
        ]);
        return ['success' => false, 'message' => 'An error occurred. Please try again later.'];
    }
    
    $stmt->bind_param("s", $hashedToken);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        log_security_event('Invalid verification token used', [
            'token' => substr($token, 0, 8) . '...'
        ]);
        return ['success' => false, 'message' => 'Invalid or expired verification link.'];
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Check if token is expired
    $token_expires = !empty($user['token_expires']) ? strtotime($user['token_expires']) : 0;
    if ($token_expires < time()) {
        log_security_event('Expired verification token used', [
            'user_id' => $user['id'],
            'email' => $user['email'],
            'token_expired_at' => $user['token_expires']
        ]);
        return [
            'success' => false, 
            'message' => 'Verification link has expired. Please request a new one.',
            'expired' => true,
            'user_id' => $user['id']
        ];
    }
    
    // Update user as verified
    $update_stmt = $con->prepare("UPDATE users SET is_verified = 1, verification_token = NULL, token_expires = NULL WHERE id = ?");
    if (!$update_stmt) {
        log_security_event('Database error when updating user verification status', [
            'error' => $con->error,
            'user_id' => $user['id']
        ]);
        return ['success' => false, 'message' => 'An error occurred. Please try again later.'];
    }
    
    $update_stmt->bind_param("i", $user['id']);
    
    if (!$update_stmt->execute()) {
        log_security_event('Failed to update user verification status', [
            'error' => $update_stmt->error,
            'user_id' => $user['id']
        ]);
        return ['success' => false, 'message' => 'Failed to verify email. Please try again.'];
    }
    
    $update_stmt->close();
    
    // Log successful verification
    log_security_event('Email successfully verified', [
        'user_id' => $user['id'],
        'email' => $user['email']
    ]);
    
    return [
        'success' => true, 
        'message' => 'Your email has been verified successfully!',
        'user' => [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email']
        ]
    ];
}

/**
 * Send a new verification email to a user
 * 
 * @param int $user_id The user ID
 * @return array Result of the process
 */
function resendVerificationEmail($user_id) {
    global $con;
    
    // Get user info
    $stmt = $con->prepare("SELECT name, email, is_verified FROM users WHERE id = ?");
    if (!$stmt) {
        log_security_event('Database error when getting user for verification', [
            'error' => $con->error,
            'user_id' => $user_id
        ]);
        return ['success' => false, 'message' => 'An error occurred. Please try again later.'];
    }
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        log_security_event('Attempt to resend verification for non-existent user', [
            'user_id' => $user_id
        ]);
        return ['success' => false, 'message' => 'User not found.'];
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Check if already verified
    if (isVerifiedValue($user['is_verified'])) {
        return ['success' => false, 'message' => 'Your email is already verified.'];
    }
    
    // Generate new token
    $token = generateVerificationToken($user_id);
    if (!$token) {
        return ['success' => false, 'message' => 'Failed to generate verification token.'];
    }
    
    // Send verification email
    $email_sent = sendVerificationEmail($user['email'], $user['name'], $token);
    
    if ($email_sent) {
        return [
            'success' => true, 
            'message' => 'Verification email has been sent to ' . $user['email']
        ];
    } else {
        return [
            'success' => false, 
            'message' => 'Verification email could not be sent on this hosting. Please contact the site admin.'
        ];
    }
}

/**
 * Check if user's email is verified
 * 
 * @param int $user_id The user ID
 * @return bool True if verified, false otherwise
 */
function isEmailVerified($user_id) {
    global $con;
    
    $stmt = $con->prepare("SELECT is_verified FROM users WHERE id = ?");
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        return false;
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return isVerifiedValue($user['is_verified']);
}