<?php
/**
 * Social Authentication Callback Handler
 * 
 * Processes callbacks from social providers (Google, Facebook)
 */

// Include required files
require_once 'function/connection.php';
require_once 'function/security.php';
require_once 'function/error_handler.php';
require_once 'function/social_auth.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get the provider from request
$provider = isset($_GET['provider']) ? $_GET['provider'] : '';

// Validate provider
if (!in_array($provider, ['google', 'facebook'])) {
    log_security_event('Invalid social auth provider', [
        'provider' => $provider,
        'ip' => $_SERVER['REMOTE_ADDR']
    ]);
    
    security_error("Error", "Invalid authentication provider.");
    exit();
}

// Process based on provider
$result = [];

try {
    switch ($provider) {
        case 'google':
            // Check for authorization code
            if (!isset($_GET['code'])) {
                if (isset($_GET['error'])) {
                    log_security_event('Google auth error', [
                        'error' => $_GET['error'],
                        'error_description' => $_GET['error_description'] ?? 'No description'
                    ]);
                    
                    security_error("Authentication Error", "Google authentication failed: " . $_GET['error']);
                    exit();
                }
                
                security_error("Authentication Error", "Invalid Google authentication response.");
                exit();
            }
            
            // Process Google authentication
            $result = processGoogleCallback($_GET['code']);
            break;
            
        case 'facebook':
            // Process Facebook authentication
            $result = processFacebookCallback();
            break;
    }
    
    // Handle authentication result
    if ($result['success']) {
        // Save any important data in session
        if (isset($result['linked']) && $result['linked']) {
            $_SESSION['social_account_linked'] = true;
            $_SESSION['social_provider'] = $provider;
        }
        
        if (isset($result['new_account']) && $result['new_account']) {
            $_SESSION['social_registration'] = true;
            $_SESSION['social_provider'] = $provider;
        }
        
        // Redirect to dashboard or home page
        $redirect_url = isset($_SESSION['redirect_url']) ? $_SESSION['redirect_url'] : 'index.php';
        unset($_SESSION['redirect_url']);
        
        header("Location: $redirect_url");
        exit();
    } else {
        // Authentication failed
        log_security_event('Social authentication failed', [
            'provider' => $provider,
            'error' => $result['message'] ?? 'Unknown error',
            'ip' => $_SERVER['REMOTE_ADDR']
        ]);
        
        $_SESSION['auth_error'] = $result['message'] ?? 'Authentication failed';
        header("Location: login.php");
        exit();
    }
    
} catch (Exception $e) {
    // Log the exception
    log_security_event('Exception during social authentication', [
        'provider' => $provider,
        'error' => $e->getMessage(),
        'ip' => $_SERVER['REMOTE_ADDR']
    ]);
    
    security_error("Authentication Error", "An error occurred during authentication. Please try again.");
    exit();
} 