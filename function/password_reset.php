<?php
/**
 * Password Reset Handler for KhareedBecho
 *
 * Provides secure password reset functionality
 */

// Include required files
require_once 'connection.php';
require_once 'security.php';
require_once 'error_handler.php';

/**
 * Generate a password reset token for a user
 *
 * @param int $user_id The user ID
 * @return string|bool The generated token or false on failure
 */
function generatePasswordResetToken($user_id) {
    global $con;
    
    // Generate a secure random token
    $token = bin2hex(random_bytes(32));
    $selector = bin2hex(random_bytes(16));
    
    // Set expiration (1 hour)
    $expires = date('Y-m-d H:i:s', time() + 3600);
    
    // Remove any existing tokens for this user
    $delete_stmt = $con->prepare("DELETE FROM auth_tokens WHERE user_id = ? AND token_type = 'password_reset'");
    if ($delete_stmt) {
        $delete_stmt->bind_param("i", $user_id);
        $delete_stmt->execute();
        $delete_stmt->close();
    }
    
    // Store the token in the database
    $stmt = $con->prepare("INSERT INTO auth_tokens (user_id, selector, hashed_validator, expires, token_type, user_agent, ip_address) 
                          VALUES (?, ?, ?, ?, 'password_reset', ?, ?)");
    
    if (!$stmt) {
        log_security_event('Database error when generating password reset token', [
            'error' => $con->error,
            'user_id' => $user_id
        ]);
        return false;
    }
    
    // Hash the token for storage
    $hashed_token = password_hash($token, PASSWORD_DEFAULT);
    
    // Get user agent and IP
    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : '';
    $ip_address = ($_SERVER['REMOTE_ADDR'] ?? '');
    
    $stmt->bind_param("isssss", $user_id, $selector, $hashed_token, $expires, $user_agent, $ip_address);
    $success = $stmt->execute();
    $stmt->close();
    
    if (!$success) {
        log_security_event('Failed to save password reset token', [
            'error' => $stmt->error ?? $con->error,
            'user_id' => $user_id
        ]);
        return false;
    }
    
    // Log token creation
    log_security_event('Password reset token created', [
        'user_id' => $user_id,
        'selector' => $selector,
        'expires' => $expires
    ]);
    
    // Return the combined token (selector:token)
    return $selector . ':' . $token;
}

/**
 * Process password reset request by email
 *
 * @param string $email User's email address
 * @return array Result of the process
 */
function requestPasswordReset($email) {
    global $con;
    
    // Validate email
    if (empty($email) || !validate_email($email)) {
        return [
            'success' => false,
            'message' => 'Please provide a valid email address.'
        ];
    }
    
    // Check if the user exists
    $stmt = $con->prepare("SELECT id, name, username, email, blocked FROM users WHERE email = ?");
    if (!$stmt) {
        log_security_event('Database error during password reset request', [
            'error' => $con->error,
            'email' => $email
        ]);
        return [
            'success' => false,
            'message' => 'An error occurred. Please try again later.'
        ];
    }
    
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    // For security, we always return the same message whether user exists or not
    if ($result->num_rows === 0) {
        log_security_event('Password reset requested for non-existent email', [
            'email' => $email,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        
        return [
            'success' => true,
            'message' => 'If your email is registered, you will receive password reset instructions shortly.'
        ];
    }
    
    $user = $result->fetch_assoc();
    $stmt->close();
    
    // Check if account is blocked
    if ($user['blocked'] === 'Y') {
        log_security_event('Password reset requested for blocked account', [
            'user_id' => $user['id'],
            'email' => $email,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        
        return [
            'success' => true,
            'message' => 'If your email is registered, you will receive password reset instructions shortly.'
        ];
    }
    
    // Generate password reset token
    $token = generatePasswordResetToken($user['id']);
    if (!$token) {
        return [
            'success' => false,
            'message' => 'Failed to generate reset token. Please try again later.'
        ];
    }
    
    // Send password reset email
    $email_sent = sendPasswordResetEmail($user['email'], $user['name'], $token);
    
    if ($email_sent) {
        return [
            'success' => true,
            'message' => 'Password reset instructions have been sent to your email address.'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Password reset email could not be sent on this hosting. Please contact the site admin.'
        ];
    }
}

/**
 * Send the password reset email
 *
 * @param string $email User's email address
 * @param string $name User's name
 * @param string $token Password reset token
 * @return bool Success status
 */
function sendPasswordResetEmail($email, $name, $token) {
    // Get the site URL. Never trust a malformed Host header in an emailed
    // link; if it does not look like a hostname, fail honestly instead.
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if (!preg_match('/^[A-Za-z0-9.-]+(:[0-9]+)?$/', $host)) {
        log_security_event('Password reset email not sent: invalid Host header', ['host' => $host]);
        return false;
    }
    $baseUrl = $protocol . '://' . $host;
    
    // Create reset link
    $resetLink = $baseUrl . '/reset_password.php?token=' . urlencode($token);
    
    // Email subject
    $subject = 'Password Reset - KhareedBecho';
    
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
                <h2>Password Reset</h2>
            </div>
            <div class="content">
                <p>Dear ' . htmlspecialchars($name) . ',</p>
                <p>We received a request to reset your password for your KhareedBecho account. To create a new password, click the button below:</p>
                <p style="text-align: center;">
                    <a href="' . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . '" class="button">Reset Your Password</a>
                </p>
                <p>If the button above doesn\'t work, copy and paste the following link into your browser:</p>
                <p style="word-break: break-all; font-size: 12px;">' . htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') . '</p>
                <p>This password reset link is valid for 1 hour. After that, you\'ll need to request a new password reset link.</p>
                <p>If you didn\'t request a password reset, please ignore this email or contact support if you have concerns.</p>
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
        log_security_event('Password reset email sent successfully', [
            'email' => $email
        ]);
    } else {
        log_security_event('Failed to send password reset email', [
            'email' => $email,
            'error' => error_get_last()['message'] ?? 'Unknown error'
        ]);
    }
    
    return $mail_sent;
}

/**
 * Verify a password reset token
 *
 * @param string $token The password reset token
 * @return array Result of the verification process
 */
function verifyPasswordResetToken($token) {
    global $con;
    
    // Validate token format
    $parts = explode(':', $token);
    if (count($parts) !== 2) {
        return ['success' => false, 'message' => 'Invalid password reset token.'];
    }
    
    $selector = $parts[0];
    $validator = $parts[1];
    if (!ctype_xdigit($selector) || !in_array(strlen($selector), [16, 32], true)
        || !ctype_xdigit($validator) || strlen($validator) !== 64) {
        return ['success' => false, 'message' => 'Invalid password reset token.'];
    }

    // Prepared lookup; expiry enforced in SQL (expires > NOW()) and re-checked below.
    // Check if token exists and is valid
    $stmt = $con->prepare("SELECT t.id, t.user_id, t.hashed_validator, t.expires, u.name, u.email
                          FROM auth_tokens t
                          JOIN users u ON t.user_id = u.id
                          WHERE t.selector = ? AND t.token_type = 'password_reset' AND t.expires > NOW()");
    
    if (!$stmt) {
        log_security_event('Database error when verifying password reset token', [
            'error' => $con->error,
            'selector' => $selector
        ]);
        return ['success' => false, 'message' => 'An error occurred. Please try again later.'];
    }
    
    $stmt->bind_param("s", $selector);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        log_security_event('Invalid or expired password reset token used', [
            'selector' => $selector,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        return ['success' => false, 'message' => 'Invalid or expired password reset link. Please request a new one.'];
    }
    
    $token_data = $result->fetch_assoc();
    $stmt->close();
    
    // Verify the token
    if (!password_verify($validator, $token_data['hashed_validator'])) {
        log_security_event('Invalid password reset token validator', [
            'user_id' => $token_data['user_id'],
            'selector' => $selector,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        return ['success' => false, 'message' => 'Invalid password reset token. Please request a new one.'];
    }
    
    // Check token expiration
    if (strtotime($token_data['expires']) < time()) {
        log_security_event('Expired password reset token used', [
            'user_id' => $token_data['user_id'],
            'selector' => $selector,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? ''),
            'expired_at' => $token_data['expires']
        ]);
        return ['success' => false, 'message' => 'Password reset link has expired. Please request a new one.'];
    }
    
    // Token is valid
    return [
        'success' => true,
        'user_id' => $token_data['user_id'],
        'email' => $token_data['email'],
        'name' => $token_data['name'],
        'token_id' => $token_data['id']
    ];
}

/**
 * Reset user's password
 *
 * @param int $user_id User ID
 * @param int $token_id Token ID
 * @param string $new_password New password
 * @return array Result of the process
 */
function resetPassword($user_id, $token_id, $new_password) {
    global $con;
    
    // Validate password strength
    if (!validate_password_strength($new_password)) {
        return [
            'success' => false,
            'message' => 'Password must be at least 8 characters and include uppercase, lowercase, and numbers.'
        ];
    }
    
    // Start transaction
    $con->begin_transaction();
    
    try {
        // Hash the new password
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Update the user's password
        $update_stmt = $con->prepare("UPDATE users SET password = ? WHERE id = ?");
        if (!$update_stmt) {
            throw new Exception($con->error);
        }
        
        $update_stmt->bind_param("si", $hashed_password, $user_id);
        $update_result = $update_stmt->execute();
        $update_stmt->close();
        
        if (!$update_result) {
            throw new Exception('Failed to update password.');
        }
        
        // Delete the used token
        $delete_stmt = $con->prepare("DELETE FROM auth_tokens WHERE id = ?");
        if (!$delete_stmt) {
            throw new Exception($con->error);
        }
        
        $delete_stmt->bind_param("i", $token_id);
        $delete_result = $delete_stmt->execute();
        $deleted_rows = $delete_stmt->affected_rows;
        $delete_stmt->close();

        if (!$delete_result || $deleted_rows < 1) {
            throw new Exception('Reset token was not found or already used.');
        }
        
        // Delete any other password reset tokens for this user
        $delete_all_stmt = $con->prepare("DELETE FROM auth_tokens WHERE user_id = ? AND token_type = 'password_reset'");
        if ($delete_all_stmt) {
            $delete_all_stmt->bind_param("i", $user_id);
            $delete_all_stmt->execute();
            $delete_all_stmt->close();
        }
        
        // A password reset also ends persistent "remember me" logins.
        $delete_remember_stmt = $con->prepare("DELETE FROM auth_tokens WHERE user_id = ? AND token_type = 'remember_me'");
        if ($delete_remember_stmt) {
            $delete_remember_stmt->bind_param("i", $user_id);
            $delete_remember_stmt->execute();
            $delete_remember_stmt->close();
        }

        // Commit the transaction
        $con->commit();
        
        // Log password reset
        log_security_event('Password reset successful', [
            'user_id' => $user_id,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        
        return [
            'success' => true,
            'message' => 'Your password has been successfully reset. You can now login with your new password.'
        ];
        
    } catch (Exception $e) {
        // Rollback the transaction
        $con->rollback();
        
        // Log the error
        log_security_event('Password reset failed', [
            'user_id' => $user_id,
            'error' => $e->getMessage(),
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        
        return [
            'success' => false,
            'message' => 'Failed to reset password. Please try again later.'
        ];
    }
} 