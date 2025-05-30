<?php
/**
 * Signup Configuration Settings
 * Contains all configurable values for user registration
 */

// Default user settings
define('DEFAULT_PROFILE_PICTURE', 'images/default-avatar.svg');
define('DEFAULT_USER_TYPE', 'user');
define('DEFAULT_BLOCKED_STATUS', 'N');
define('DEFAULT_VERIFIED_STATUS', 'N');

// Password requirements
define('MIN_PASSWORD_LENGTH', 8);
define('REQUIRE_UPPERCASE', true);
define('REQUIRE_LOWERCASE', true);
define('REQUIRE_NUMBERS', true);
define('REQUIRE_SPECIAL_CHARS', true);

// Username requirements
define('MIN_USERNAME_LENGTH', 3);
define('MAX_USERNAME_LENGTH', 40);

// Name requirements
define('MIN_NAME_LENGTH', 3);
define('MAX_NAME_LENGTH', 40);

// Email requirements
define('MAX_EMAIL_LENGTH', 40);

// Rate limiting settings
define('RATE_LIMIT_REGISTRATION_MAX_ATTEMPTS', 5);
define('RATE_LIMIT_REGISTRATION_TIME_WINDOW', 3600); // 1 hour in seconds

// Email verification settings
define('EMAIL_VERIFICATION_TOKEN_LENGTH', 32);
define('EMAIL_VERIFICATION_EXPIRY_HOURS', 24);

// Success and error messages
$success_messages = [
    'registration_success' => 'Registration successful! Please check your email to verify your account.'
];

$error_messages = [
    'registration_failed' => 'Registration failed. Please try again.',
    'database_error' => 'A database error occurred. Please try again later.',
    'email_send_error' => 'Failed to send verification email. Please try again.',
    'rate_limit_exceeded' => 'Too many registration attempts. Please try again later.',
    'csrf_token_invalid' => 'Invalid form submission. Please try again.',
    'terms_not_accepted' => 'You must agree to the terms and conditions.'
];
?>