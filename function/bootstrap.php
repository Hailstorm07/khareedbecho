<?php
/**
 * Application Bootstrap File
 * 
 * This file initializes the application environment, loads configuration,
 * sets up error handling, and prepares the application to run.
 * 
 * Include this file at the beginning of entry point scripts.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default timezone
date_default_timezone_set('Asia/Kolkata'); // Adjust to your timezone

// Load environment variables
require_once __DIR__ . '/EnvLoader.php';

// Include error handling system
require_once __DIR__ . '/Logger.php';
require_once __DIR__ . '/ErrorHandler.php';

// Include database connection
require_once __DIR__ . '/Database.php';

// Include utility functions
require_once __DIR__ . '/library.php';

// Create logs directory if it doesn't exist
$logsDir = dirname(__DIR__) . '/logs';
if (!file_exists($logsDir)) {
    mkdir($logsDir, 0755, true);
}

// Initialize error handler (already done in ErrorHandler.php)
$errorHandler = ErrorHandler::getInstance();

// Get database connection
$db = getDB();
$con = $db->getConnection(); // For backward compatibility

/**
 * Helper function to throw a 404 error
 */
function throw404() {
    throw new HttpException(404);
}

/**
 * Helper function to throw a custom HTTP error
 * 
 * @param int $statusCode HTTP status code
 * @param string $message Error message
 */
function throwHttpError($statusCode, $message = '') {
    throw new HttpException($statusCode, $message);
}

/**
 * Helper function to log application events
 * 
 * @param string $message Log message
 * @param int $level Log level (use ErrorHandler constants)
 * @param array $context Additional context data
 */
function appLog($message, $level = ErrorHandler::ERROR_LEVEL_INFO, array $context = []) {
    $errorHandler = ErrorHandler::getInstance();
    $errorHandler->log($level, $message, $context);
}

/**
 * Helper function to safely redirect with proper headers
 * 
 * @param string $url URL to redirect to
 * @param int $statusCode HTTP status code for redirect
 */
function safeRedirect($url, $statusCode = 302) {
    // Validate URL to prevent header injection
    if (!filter_var($url, FILTER_VALIDATE_URL) && strpos($url, '/') !== 0) {
        $url = './index.php'; // Default to home page if invalid URL
    }
    
    // Clear any output buffers
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    
    // Set status code and redirect
    http_response_code($statusCode);
    header("Location: $url");
    exit;
}

/**
 * Helper function to safely output JSON response
 * 
 * @param mixed $data Data to encode as JSON
 * @param int $statusCode HTTP status code
 * @param array $headers Additional headers to send
 */
function jsonResponse($data, $statusCode = 200, array $headers = []) {
    // Clear any output buffers
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    
    // Set status code
    http_response_code($statusCode);
    
    // Set JSON content type
    header('Content-Type: application/json; charset=utf-8');
    
    // Set additional headers
    foreach ($headers as $name => $value) {
        header("$name: $value");
    }
    
    // Output JSON data
    echo json_encode($data);
    exit;
}
?>