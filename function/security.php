<?php
/**
 * Security functions for KhareedBecho
 * Handles CSRF protection, input validation, error handling, and security utilities
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate a CSRF token
 * 
 * @param string $form_name Name of the form (to support multiple forms on same page)
 * @return string Generated CSRF token
 */
function generate_csrf_token($form_name = 'default') {
    // Generate a unique token if it doesn't exist yet
    if (!isset($_SESSION['csrf_tokens']) || !is_array($_SESSION['csrf_tokens'])) {
        $_SESSION['csrf_tokens'] = [];
    }
    
    // Generate a new token
    $token = bin2hex(random_bytes(32));
    
    // Store the token in the session with the form name as key
    $_SESSION['csrf_tokens'][$form_name] = [
        'token' => $token,
        'time' => time()
    ];
    
    return $token;
}

/**
 * Verify a CSRF token
 * 
 * @param string $token Token to verify
 * @param string $form_name Name of the form
 * @return bool True if token is valid, false otherwise
 */
function verify_csrf_token($token, $form_name = 'default') {
    // Check if the token exists in session
    if (
        !isset($_SESSION['csrf_tokens']) || 
        !isset($_SESSION['csrf_tokens'][$form_name]) || 
        !isset($_SESSION['csrf_tokens'][$form_name]['token']) ||
        !isset($_SESSION['csrf_tokens'][$form_name]['time'])
    ) {
        return false;
    }
    
    $stored_token = $_SESSION['csrf_tokens'][$form_name]['token'];
    $token_time = $_SESSION['csrf_tokens'][$form_name]['time'];
    
    // Check if token is expired (tokens valid for 2 hours)
    $token_lifetime = 7200; // 2 hours in seconds
    if (time() - $token_time > $token_lifetime) {
        // Remove expired token
        unset($_SESSION['csrf_tokens'][$form_name]);
        return false;
    }
    
    // Check if the submitted token matches the stored token
    if (hash_equals($stored_token, $token)) {
        // Token used, remove it to prevent replay attacks
        unset($_SESSION['csrf_tokens'][$form_name]);
        return true;
    }
    
    return false;
}

/**
 * Output a CSRF token field for a form
 * 
 * @param string $form_name Name of the form
 * @return string HTML input field with CSRF token
 */
function csrf_token_field($form_name = 'default') {
    $token = generate_csrf_token($form_name);
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token, ENT_QUOTES, 'UTF-8') . '">';
}

/**
 * Check if CSRF token is valid for a form submission
 * 
 * @param string $form_name Name of the form
 * @return bool True if valid, false otherwise
 */
function check_csrf_token($form_name = 'default') {
    // Check if token was submitted
    if (!isset($_POST['csrf_token'])) {
        log_security_event('CSRF token missing in form submission', [
            'form' => $form_name,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? ''),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
        ]);
        return false;
    }
    
    // Verify the token (must be a string; an array value would TypeError)
    $token = $_POST['csrf_token'];
    if (!is_string($token)) {
        return false;
    }
    $result = verify_csrf_token($token, $form_name);
    
    // Log failed CSRF validation
    if (!$result) {
        log_security_event('CSRF token validation failed', [
            'form' => $form_name,
            'ip' => ($_SERVER['REMOTE_ADDR'] ?? ''),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
            'submitted_token' => $token
        ]);
    }
    
    return $result;
}

/**
 * Log security event to security log file
 * 
 * @param string $message Event message
 * @param array $data Additional data about the event
 * @return void
 */
function log_security_event($message, $data = []) {
    $log_dir = dirname(__DIR__) . '/logs';
    
    // Create logs directory if it doesn't exist
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $log_file = $log_dir . '/security.log';
    
    // Format the log entry
    $timestamp = date('Y-m-d H:i:s');
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'Not logged in';
    $ip = ($_SERVER['REMOTE_ADDR'] ?? '');
    
    $log_entry = "[{$timestamp}] [{$ip}] [User: {$user_id}] {$message}";
    
    // Add additional data if provided
    if (!empty($data)) {
        $log_entry .= ' | Data: ' . json_encode($data);
    }
    
    // Write to log file
    file_put_contents($log_file, $log_entry . PHP_EOL, FILE_APPEND);
}

/**
 * Sanitize input data to prevent XSS attacks
 * 
 * @param mixed $input Input to sanitize
 * @return mixed Sanitized input
 */
function sanitize_input($input) {
    if (is_array($input)) {
        foreach ($input as $key => $value) {
            $input[$key] = sanitize_input($value);
        }
        return $input;
    }
    
    // Convert special characters to HTML entities
    return htmlspecialchars((string)($input ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate an email address
 * 
 * @param string $email Email to validate
 * @return bool True if valid, false otherwise
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate a username
 * 
 * @param string $username Username to validate
 * @param int $min_length Minimum length
 * @param int $max_length Maximum length
 * @return bool True if valid, false otherwise
 */
function validate_username($username, $min_length = 3, $max_length = 40) {
    $length = strlen($username);
    
    // Check length
    if ($length < $min_length || $length > $max_length) {
        return false;
    }
    
    // Check if username contains only allowed characters
    return preg_match('/^[a-zA-Z0-9_]+$/', $username) === 1;
}

/**
 * Validate a password strength
 * 
 * @param string $password Password to validate
 * @param int $min_length Minimum length
 * @return bool True if valid, false otherwise
 */
function validate_password_strength($password, $min_length = 8) {
    // Check length
    if (strlen($password) < $min_length) {
        return false;
    }
    
    // Check if password contains at least one of each:
    // - Uppercase letter
    // - Lowercase letter
    // - Number
    $has_uppercase = preg_match('/[A-Z]/', $password) === 1;
    $has_lowercase = preg_match('/[a-z]/', $password) === 1;
    $has_number = preg_match('/[0-9]/', $password) === 1;
    
    return $has_uppercase && $has_lowercase && $has_number;
}

/**
 * Validate a phone number
 * 
 * @param string $phone Phone number to validate
 * @return bool True if valid, false otherwise
 */
function validate_phone($phone) {
    // Remove common formatting characters
    $cleaned_phone = preg_replace('/[^0-9+]/', '', $phone);
    
    // Check if phone has at least 10 digits (excluding the '+' if present)
    $digits_only = preg_replace('/[^0-9]/', '', $cleaned_phone);
    
    return strlen($digits_only) >= 10 && strlen($digits_only) <= 15;
}

/**
 * Validate a URL
 * 
 * @param string $url URL to validate
 * @return bool True if valid, false otherwise
 */
function validate_url($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

/**
 * Validate a file upload for security
 * 
 * @param array $file File upload data ($_FILES element)
 * @param array $allowed_types Array of allowed MIME types
 * @param int $max_size Maximum file size in bytes
 * @return array|bool Array with error message or true if valid
 */
function validate_file_upload($file, $allowed_types, $max_size = 5242880) { // Default 5MB
    // Check if file was uploaded without errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['error' => 'File size exceeds the maximum allowed size.'];
            case UPLOAD_ERR_PARTIAL:
                return ['error' => 'The file was only partially uploaded.'];
            case UPLOAD_ERR_NO_FILE:
                return ['error' => 'No file was uploaded.'];
            case UPLOAD_ERR_NO_TMP_DIR:
                return ['error' => 'Missing temporary folder.'];
            case UPLOAD_ERR_CANT_WRITE:
                return ['error' => 'Failed to write file to disk.'];
            case UPLOAD_ERR_EXTENSION:
                return ['error' => 'A PHP extension stopped the file upload.'];
            default:
                return ['error' => 'Unknown upload error.'];
        }
    }
    
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return ['error' => 'Invalid file upload.'];
    }

    // Check file size
    if (!isset($file['size']) || $file['size'] <= 0 || $file['size'] > $max_size) {
        return ['error' => 'File size exceeds the maximum allowed size of ' . formatBytes($max_size) . '.'];
    }
    
    // Check MIME type using finfo
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime_type = $finfo->file($file['tmp_name']);
    
    if (!is_string($mime_type) || !in_array($mime_type, $allowed_types, true)) {
        return ['error' => 'File type not allowed.'];
    }

    // The original filename/extension is never trusted; callers must derive
    // the stored extension from this validated MIME type (see
    // handleSafeImageUpload in profile_upload.php). SVG is not accepted as
    // an image upload because it can carry script.
    if (strpos($mime_type, 'image/') === 0) {
        $image_info = getimagesize($file['tmp_name']);
        if ($image_info === false || ($image_info['mime'] ?? '') !== $mime_type) {
            return ['error' => 'Invalid image file.'];
        }
    }
    
    return true;
}

/**
 * Get valid file extensions for a MIME type
 * 
 * @param string $mime_type MIME type
 * @return array Array of valid extensions
 */
function get_extensions_for_mime_type($mime_type) {
    $mime_map = [
        'image/jpeg' => ['jpg', 'jpeg'],
        'image/png' => ['png'],
        'image/gif' => ['gif'],
        'image/webp' => ['webp'],
        'application/pdf' => ['pdf'],
        'application/msword' => ['doc'],
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => ['docx'],
        'application/vnd.ms-excel' => ['xls'],
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => ['xlsx'],
        'application/zip' => ['zip'],
        'text/plain' => ['txt'],
        'text/csv' => ['csv']
    ];
    
    return $mime_map[$mime_type] ?? [];
}

/**
 * Format bytes to human-readable format
 * 
 * @param int $bytes Bytes to format
 * @param int $precision Decimal precision
 * @return string Formatted size
 */
function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    $bytes = max($bytes, 0);
    $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
    $pow = min($pow, count($units) - 1);
    
    $bytes /= (1 << (10 * $pow));
    
    return round($bytes, $precision) . ' ' . $units[$pow];
}

/**
 * Display a security error page with limited information
 * 
 * @param string $title Error title
 * @param string $message Error message (limited info for public)
 * @param int $status_code HTTP status code
 * @param string $detailed_error Detailed error (logged, not displayed)
 * @return void
 */
function security_error($title, $message, $status_code = 403, $detailed_error = '') {
    // Log the detailed error if provided
    if (!empty($detailed_error)) {
        log_security_event($title, ['error' => $detailed_error]);
    }
    
    // Set the HTTP status code
    http_response_code($status_code);
    
    // Output an error page with minimal information
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo sanitize_input($title); ?></title>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 800px;
                margin: 0 auto;
                padding: 20px;
            }
            .error-container {
                background-color: #f8f8f8;
                border-left: 4px solid #e74c3c;
                padding: 20px;
                border-radius: 4px;
                margin: 20px 0;
            }
            h1 {
                color: #e74c3c;
                margin-top: 0;
            }
            a {
                color: #5000c9;
                text-decoration: none;
            }
            a:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class="error-container">
            <h1><?php echo sanitize_input($title); ?></h1>
            <p><?php echo sanitize_input($message); ?></p>
            <p><a href="/">&larr; Return to Homepage</a></p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

/**
 * Validate input against a set of rules
 * 
 * @param array $data Input data
 * @param array $rules Validation rules
 * @return array Array of errors (empty if all valid)
 */
function validate_input($data, $rules) {
    $errors = [];
    
    foreach ($rules as $field => $rule_string) {
        $rules_array = explode('|', $rule_string);
        $value = $data[$field] ?? null;
        if (!is_scalar($value) && $value !== null) { $value = null; }
        if ($value !== null) { $value = (string)$value; }
        
        foreach ($rules_array as $rule) {
            // Check if rule has parameters
            if (strpos($rule, ':') !== false) {
                list($rule_name, $rule_params) = explode(':', $rule, 2);
                $params = explode(',', $rule_params);
            } else {
                $rule_name = $rule;
                $params = [];
            }
            
            // Apply the rule
            switch ($rule_name) {
                case 'required':
                    if ($value === null || $value === '') {
                        $errors[$field] = ucfirst($field) . ' is required';
                    }
                    break;
                    
                case 'email':
                    if ($value !== '' && !validate_email($value)) {
                        $errors[$field] = ucfirst($field) . ' must be a valid email address';
                    }
                    break;
                    
                case 'min':
                    $min = intval($params[0]);
                    if ($value !== '' && strlen($value) < $min) {
                        $errors[$field] = ucfirst($field) . ' must be at least ' . $min . ' characters';
                    }
                    break;
                    
                case 'max':
                    $max = intval($params[0]);
                    if ($value !== '' && strlen($value) > $max) {
                        $errors[$field] = ucfirst($field) . ' must not exceed ' . $max . ' characters';
                    }
                    break;
                    
                case 'numeric':
                    if ($value !== '' && !is_numeric($value)) {
                        $errors[$field] = ucfirst($field) . ' must be numeric';
                    }
                    break;
                    
                case 'alpha':
                    if ($value !== '' && !ctype_alpha($value)) {
                        $errors[$field] = ucfirst($field) . ' must contain only letters';
                    }
                    break;
                    
                case 'alphanumeric':
                    if ($value !== '' && !ctype_alnum($value)) {
                        $errors[$field] = ucfirst($field) . ' must contain only letters and numbers';
                    }
                    break;
                    
                case 'url':
                    if ($value !== '' && !validate_url($value)) {
                        $errors[$field] = ucfirst($field) . ' must be a valid URL';
                    }
                    break;
                    
                case 'phone':
                    if ($value !== '' && !validate_phone($value)) {
                        $errors[$field] = ucfirst($field) . ' must be a valid phone number';
                    }
                    break;
                    
                case 'strong_password':
                    if ($value !== '' && !validate_password_strength($value)) {
                        $errors[$field] = ucfirst($field) . ' must contain at least 8 characters including uppercase, lowercase, and numbers';
                    }
                    break;
                    
                case 'matches':
                    $match_field = $params[0];
                    if ($value !== ($data[$match_field] ?? null)) {
                        $errors[$field] = ucfirst($field) . ' must match ' . $match_field;
                    }
                    break;
                    
                case 'in':
                    $allowed_values = $params;
                    if ($value !== '' && !in_array($value, $allowed_values)) {
                        $errors[$field] = ucfirst($field) . ' must be one of: ' . implode(', ', $allowed_values);
                    }
                    break;
            }
            
            // Stop validation for this field after first error
            if (isset($errors[$field])) {
                break;
            }
        }
    }
    
    return $errors;
} 