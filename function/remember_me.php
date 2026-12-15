<?php
/**
 * Remember Me Functionality for KhareedBecho
 * 
 * Handles persistent login with secure token storage
 */

// Include required files
require_once 'connection.php';
require_once 'security.php';
require_once 'error_handler.php';

/**
 * Create a remember me token for a user
 * 
 * @param int $user_id The user ID
 * @return array Token data or false on failure
 */
function createRememberMeToken($user_id) {
    global $con;
    
    // Generate secure tokens
    $selector = bin2hex(random_bytes(16));
    $validator = bin2hex(random_bytes(32));
    
    // Hash the validator for storage (we'll store selector in plain text for lookup)
    $hashed_validator = password_hash($validator, PASSWORD_DEFAULT);
    
    // Set expiration (30 days)
    $expires = date('Y-m-d H:i:s', time() + 30 * 24 * 60 * 60);
    
    // Remove any existing tokens for this user
    $delete_stmt = $con->prepare("DELETE FROM auth_tokens WHERE user_id = ? AND token_type = 'remember_me'");
    if ($delete_stmt) {
        $delete_stmt->bind_param("i", $user_id);
        $delete_stmt->execute();
        $delete_stmt->close();
    }
    
    // Store the new token
    $stmt = $con->prepare("INSERT INTO auth_tokens (user_id, selector, hashed_validator, expires, token_type, user_agent, ip_address) 
                          VALUES (?, ?, ?, ?, 'remember_me', ?, ?)");
    
    if (!$stmt) {
        log_security_event('Database error when creating remember me token', [
            'error' => $con->error,
            'user_id' => $user_id
        ]);
        return false;
    }
    
    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? substr($_SERVER['HTTP_USER_AGENT'], 0, 255) : '';
    $ip_address = ($_SERVER['REMOTE_ADDR'] ?? '');
    
    $stmt->bind_param("isssss", $user_id, $selector, $hashed_validator, $expires, $user_agent, $ip_address);
    $success = $stmt->execute();
    $stmt->close();
    
    if (!$success) {
        log_security_event('Failed to save remember me token', [
            'user_id' => $user_id,
            'error' => $con->error
        ]);
        return false;
    }
    
    // Log token creation
    log_security_event('Remember me token created', [
        'user_id' => $user_id,
        'selector' => substr($selector, 0, 8) . '...',
        'expires' => $expires
    ]);
    
    // Return the token data (for storing in cookie)
    return [
        'selector' => $selector,
        'validator' => $validator,
        'expires' => $expires
    ];
}

/**
 * Set a remember me cookie
 * 
 * @param array $token_data Token data from createRememberMeToken
 * @return bool Success status
 */
function setRememberMeCookie($token_data) {
    if (!is_array($token_data) || empty($token_data['selector']) || empty($token_data['validator'])) {
        return false;
    }
    
    // Combine selector and validator for cookie
    $cookie_value = $token_data['selector'] . ':' . $token_data['validator'];
    
    // Get expiration time
    $expires = strtotime($token_data['expires']);
    
    // Set secure cookie
    $secure = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $httponly = true;
    
    // Set the cookie
    return setcookie(
        'remember_me',
        $cookie_value,
        [
            'expires' => $expires,
            'path' => '/',
            'domain' => '',
            'secure' => $secure,
            'httponly' => $httponly,
            'samesite' => 'Lax'
        ]
    );
}

/**
 * Verify a remember me token and login the user
 * 
 * @return bool|int User ID if successful, false otherwise
 */
function validateRememberMeToken() {
    if (!isset($_COOKIE['remember_me'])) {
        return false;
    }
    
    global $con;
    
    // Get the cookie value
    $cookie = $_COOKIE['remember_me'];
    
    // Split selector and validator
    $parts = explode(':', $cookie);
    if (count($parts) !== 2) {
        // Invalid cookie format
        deleteRememberMeCookie();
        return false;
    }
    
    $selector = $parts[0];
    $validator = $parts[1];
    if (!ctype_xdigit($selector) || strlen($selector) !== 32
        || !ctype_xdigit($validator) || strlen($validator) !== 64) {
        deleteRememberMeCookie();
        return false;
    }

    // Look up the token by selector
    $stmt = $con->prepare("SELECT t.id, t.user_id, t.hashed_validator, t.expires, t.user_agent, t.ip_address, 
                          u.name, u.username, u.usertype, u.blocked 
                          FROM auth_tokens t 
                          JOIN users u ON t.user_id = u.id 
                          WHERE t.selector = ? AND t.token_type = 'remember_me' AND t.expires > NOW()");
    
    if (!$stmt) {
        log_security_event('Database error when validating remember me token', [
            'error' => $con->error,
            'selector' => substr($selector, 0, 8) . '...'
        ]);
        deleteRememberMeCookie();
        return false;
    }
    
    $stmt->bind_param("s", $selector);
    $stmt->execute();
    $result = $stmt->get_result();
    if (!$result) {
        $stmt->close();
        deleteRememberMeCookie();
        return false;
    }
    
    if ($result->num_rows === 0) {
        // Token not found or expired
        $stmt->close();
        deleteRememberMeCookie();
        return false;
    }
    
    $token = $result->fetch_assoc();
    $stmt->close();
    
    // Check if account is blocked
    if ($token['blocked'] === 'Y') {
        log_security_event('Blocked account tried to use remember me token', [
            'user_id' => $token['user_id'],
            'token_id' => $token['id'],
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        
        deleteRememberMeToken($token['id']);
        deleteRememberMeCookie();
        return false;
    }
    
    // Verify the validator
    if (!password_verify($validator, $token['hashed_validator'])) {
        // Invalid validator - potential security issue
        log_security_event('Invalid remember me validator - potential theft attempt', [
            'user_id' => $token['user_id'],
            'token_id' => $token['id'],
            'expected_user_agent' => $token['user_agent'],
            'actual_user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'expected_ip' => $token['ip_address'],
            'actual_ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
        ]);
        
        // Delete all remember me tokens for this user as a precaution
        $delete_stmt = $con->prepare("DELETE FROM auth_tokens WHERE user_id = ? AND token_type = 'remember_me'");
        if ($delete_stmt) {
            $delete_stmt->bind_param("i", $token['user_id']);
            $delete_stmt->execute();
            $delete_stmt->close();
        }
        
        deleteRememberMeCookie();
        return false;
    }
    
    // Token is valid; rotate the session id, then set session variables
    if (session_status() === PHP_SESSION_ACTIVE) {
        session_regenerate_id(true);
    }
    $_SESSION['user_id'] = $token['user_id'];
    $_SESSION['user_name'] = $token['name'];
    $_SESSION['user_type'] = $token['usertype'];
    
    // Generate a new token for security (token rotation)
    $new_token = createRememberMeToken($token['user_id']);
    if ($new_token) {
        setRememberMeCookie($new_token);
    }
    
    // Update last login time
    $update_stmt = $con->prepare("UPDATE users SET lastlogindate = NOW() WHERE id = ?");
    if ($update_stmt) {
        $update_stmt->bind_param("i", $token['user_id']);
        $update_stmt->execute();
        $update_stmt->close();
    }
    
    // Log successful login
    log_security_event('Successful login via remember me token', [
        'user_id' => $token['user_id'],
        'username' => $token['username'],
        'ip' => ($_SERVER['REMOTE_ADDR'] ?? '')
    ]);
    
    return $token['user_id'];
}

/**
 * Delete a specific remember me token
 * 
 * @param int $token_id The token ID
 * @return bool Success status
 */
function deleteRememberMeToken($token_id) {
    global $con;
    
    $stmt = $con->prepare("DELETE FROM auth_tokens WHERE id = ?");
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param("i", $token_id);
    $success = $stmt->execute();
    $stmt->close();
    
    return $success;
}

/**
 * Delete all remember me tokens for a user
 * 
 * @param int $user_id The user ID
 * @return bool Success status
 */
function deleteAllRememberMeTokens($user_id) {
    global $con;
    
    $stmt = $con->prepare("DELETE FROM auth_tokens WHERE user_id = ? AND token_type = 'remember_me'");
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param("i", $user_id);
    $success = $stmt->execute();
    $stmt->close();
    
    return $success;
}

/**
 * Delete the remember me cookie
 * 
 * @return bool Success status
 */
function deleteRememberMeCookie() {
    // To delete a cookie, set its expiration in the past
    return setcookie(
        'remember_me',
        '',
        [
            'expires' => time() - 3600,
            'path' => '/',
            'domain' => '',
            'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax'
        ]
    );
} 