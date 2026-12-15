<?php
/**
 * Admin security check file
 * Include this at the top of all admin pages to prevent unauthorized access
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Checks if the user is logged in as an admin
 * Redirects to admin login page if not
 */
function requireAdminLogin() {
    // Check if admin session variables exist
    if (!isset($_SESSION['admin_id']) || 
        !isset($_SESSION['username']) || 
        !isset($_SESSION['admin_group'])) {
        
        // Not logged in, redirect to login page
        header("Location: /admin/index.php");
        exit;
    }
    
    // Check if IP changed since login (potential session hijacking)
    if (isset($_SESSION['admin_ip']) && $_SESSION['admin_ip'] !== ($_SERVER['REMOTE_ADDR'] ?? '')) {
        // IP mismatch, potential security issue
        // Log the attempt
        $log_message = date('Y-m-d H:i:s') . " - Potential session hijacking. Admin: " . 
                       $_SESSION['username'] . ", Original IP: " . $_SESSION['admin_ip'] . 
                       ", Current IP: " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n";
        
        // Log to file
        error_log($log_message, 3, __DIR__ . '/../logs/admin_security.log');
        
        // Destroy session and redirect
        session_destroy();
        header("Location: /admin/index.php?error=security");
        exit;
    }
    
    // Check for session timeout (2 hours)
    $session_timeout = 7200; // 2 hours in seconds
    if (isset($_SESSION['admin_login_time']) && 
        (time() - $_SESSION['admin_login_time'] > $session_timeout)) {
        // Session expired
        session_destroy();
        header("Location: /admin/index.php?error=timeout");
        exit;
    }
    
    // Update login time to extend session with each activity
    $_SESSION['admin_login_time'] = time();
}

// Define constant to prevent redirect loops when admin-header.php is included
if (!defined('SKIP_AUTH_REDIRECT')) {
    define('SKIP_AUTH_REDIRECT', true);
}

// Execute the check
requireAdminLogin(); 