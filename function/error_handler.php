<?php
/**
 * Error Handler for KhareedBecho
 * 
 * Handles PHP errors and exceptions in a secure way
 * Prevents information leakage in production
 */

// Determine if we're in development or production mode
function is_development_mode() {
    // Use APP_ENV from environment variable if available
    if (getenv('APP_ENV')) {
        return strtolower(getenv('APP_ENV')) === 'development';
    }
    
    // Check for known development hosts
    $dev_hosts = ['localhost', '127.0.0.1', '::1'];
    $current_host = $_SERVER['HTTP_HOST'] ?? '';
    
    return in_array($current_host, $dev_hosts);
}

// Custom error handler
function custom_error_handler($errno, $errstr, $errfile, $errline) {
    // Don't handle errors that are below the error_reporting level
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    // Log the error
    log_error($errno, $errstr, $errfile, $errline);
    
    // In development mode, we can display detailed errors
    if (is_development_mode()) {
        // For development: display detailed error information
        $error_type = get_error_type($errno);
        echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; border: 1px solid #f5c6cb; border-radius: 4px;'>";
        echo "<strong>$error_type:</strong> $errstr<br>";
        echo "File: $errfile, Line: $errline";
        echo "</div>";
    } else {
        // For production: display a user-friendly error message
        // Only display for fatal errors, continue script execution for warnings and notices
        if ($errno == E_ERROR || $errno == E_CORE_ERROR || $errno == E_COMPILE_ERROR || $errno == E_USER_ERROR) {
            display_error_page("An error occurred", "We apologize for the inconvenience. Please try again later.");
            exit;
        }
    }
    
    // Return true to indicate the error has been handled
    return true;
}

// Custom exception handler
function custom_exception_handler($exception) {
    // Log the exception
    log_exception($exception);
    
    // In development mode, we can display detailed exception info
    if (is_development_mode()) {
        // For development: display detailed exception information
        echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; margin: 10px 0; border: 1px solid #f5c6cb; border-radius: 4px;'>";
        echo "<strong>Uncaught Exception:</strong> " . get_class($exception) . "<br>";
        echo "Message: " . $exception->getMessage() . "<br>";
        echo "File: " . $exception->getFile() . ", Line: " . $exception->getLine() . "<br><br>";
        echo "Stack Trace:<br>";
        echo "<pre>" . $exception->getTraceAsString() . "</pre>";
        echo "</div>";
    } else {
        // For production: display a user-friendly error message
        display_error_page("An error occurred", "We apologize for the inconvenience. Please try again later.");
    }
    
    exit;
}

// Shutdown function to catch fatal errors
function shutdown_function() {
    $error = error_get_last();
    
    // Check if a fatal error occurred
    if ($error && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR])) {
        // Log the error
        log_error($error['type'], $error['message'], $error['file'], $error['line']);
        
        // Display error page (only in production)
        if (!is_development_mode()) {
            display_error_page("An error occurred", "We apologize for the inconvenience. Please try again later.");
        }
    }
}

// Log an error to file
function log_error($errno, $errstr, $errfile, $errline) {
    $log_dir = dirname(__DIR__) . '/logs';
    
    // Create logs directory if it doesn't exist
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $log_file = $log_dir . '/error.log';
    
    // Format the log entry
    $error_type = get_error_type($errno);
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $url = $_SERVER['REQUEST_URI'] ?? 'Unknown';
    
    $log_entry = "[{$timestamp}] [{$ip}] [{$url}] [{$error_type}] {$errstr} in {$errfile} on line {$errline}" . PHP_EOL;
    
    // Write to log file
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

// Log an exception to file
function log_exception($exception) {
    $log_dir = dirname(__DIR__) . '/logs';
    
    // Create logs directory if it doesn't exist
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $log_file = $log_dir . '/error.log';
    
    // Format the log entry
    $timestamp = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
    $url = $_SERVER['REQUEST_URI'] ?? 'Unknown';
    
    $log_entry = "[{$timestamp}] [{$ip}] [{$url}] [Exception: " . get_class($exception) . "] ";
    $log_entry .= $exception->getMessage() . " in " . $exception->getFile() . " on line " . $exception->getLine() . PHP_EOL;
    $log_entry .= "Stack Trace: " . $exception->getTraceAsString() . PHP_EOL;
    
    // Write to log file
    file_put_contents($log_file, $log_entry, FILE_APPEND);
}

// Get the error type as a string
function get_error_type($errno) {
    switch ($errno) {
        case E_ERROR:
            return 'E_ERROR';
        case E_WARNING:
            return 'E_WARNING';
        case E_PARSE:
            return 'E_PARSE';
        case E_NOTICE:
            return 'E_NOTICE';
        case E_CORE_ERROR:
            return 'E_CORE_ERROR';
        case E_CORE_WARNING:
            return 'E_CORE_WARNING';
        case E_COMPILE_ERROR:
            return 'E_COMPILE_ERROR';
        case E_COMPILE_WARNING:
            return 'E_COMPILE_WARNING';
        case E_USER_ERROR:
            return 'E_USER_ERROR';
        case E_USER_WARNING:
            return 'E_USER_WARNING';
        case E_USER_NOTICE:
            return 'E_USER_NOTICE';
        case E_STRICT:
            return 'E_STRICT';
        case E_RECOVERABLE_ERROR:
            return 'E_RECOVERABLE_ERROR';
        case E_DEPRECATED:
            return 'E_DEPRECATED';
        case E_USER_DEPRECATED:
            return 'E_USER_DEPRECATED';
        default:
            return 'UNKNOWN_ERROR';
    }
}

// Display a user-friendly error page
function display_error_page($title, $message) {
    // Set the HTTP status code
    http_response_code(500);
    
    // Clear any output that has already been generated
    if (ob_get_level() > 0) {
        ob_clean();
    }
    
    // Display a simple error page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo htmlspecialchars($title); ?></title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
                text-align: center;
            }
            .error-container {
                background-color: #f8f8f8;
                border-radius: 4px;
                padding: 40px 20px;
                margin: 50px auto;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #e74c3c;
                margin-top: 0;
            }
            a {
                color: #3498db;
                text-decoration: none;
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background-color: #f8f9fa;
                border-radius: 4px;
                transition: background-color 0.3s;
            }
            a:hover {
                background-color: #e9ecef;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <h1><?php echo htmlspecialchars($title); ?></h1>
            <p><?php echo htmlspecialchars($message); ?></p>
            <a href="/">&larr; Return to Homepage</a>
        </div>
    </body>
    </html>
    <?php
}

// Remove debug comments from HTML output
function remove_debug_comments($buffer) {
    // Only process HTML content
    if (!is_development_mode() && strpos($buffer, '<!DOCTYPE html>') !== false) {
        // Remove HTML comments that look like debug comments
        $buffer = preg_replace('/<!--\s*Debug:.*?-->/s', '', $buffer);
    }
    return $buffer;
}

// Set up error handling
set_error_handler('custom_error_handler');
set_exception_handler('custom_exception_handler');
register_shutdown_function('shutdown_function');

// Turn off displaying errors in production
if (!is_development_mode()) {
    ini_set('display_errors', 0);
    ini_set('display_startup_errors', 0);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

// Use output buffering to remove debug comments
ob_start('remove_debug_comments'); 