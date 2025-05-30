<?php

/**
 * Sanitize a string input.
 *
 * @param string $input The string to sanitize.
 * @return string The sanitized string.
 */
function sanitizeString($input) {
    return filter_var(trim($input), FILTER_SANITIZE_STRING, FILTER_FLAG_NO_ENCODE_QUOTES);
}

/**
 * Sanitize an email input.
 *
 * @param string $input The email to sanitize.
 * @return string The sanitized email.
 */
function sanitizeEmail($input) {
    return filter_var(trim($input), FILTER_SANITIZE_EMAIL);
}

/**
 * Sanitize an integer input.
 *
 * @param string $input The integer to sanitize.
 * @return int The sanitized integer.
 */
function sanitizeInt($input) {
    return filter_var(trim($input), FILTER_SANITIZE_NUMBER_INT);
}

/**
 * Sanitize a URL input.
 *
 * @param string $input The URL to sanitize.
 * @return string The sanitized URL.
 */
function sanitizeUrl($input) {
    return filter_var(trim($input), FILTER_SANITIZE_URL);
}

/**
 * Validate text input (checks for length).
 *
 * @param string $input The text to validate.
 * @param int $minLength The minimum length of the text.
 * @param int $maxLength The maximum length of the text.
 * @return bool True if valid, false otherwise.
 */
function validateText($input, $minLength = 1, $maxLength = 1000) {
    $input = trim($input);
    $length = mb_strlen($input);
    return ($length >= $minLength && $length <= $maxLength);
}

/**
 * Validate a string input.
 *
 * @param string $input The string to validate.
 * @param int $minLength The minimum length of the string.
 * @param int $maxLength The maximum length of the string.
 * @return bool True if valid, false otherwise.
 */
function validateString($input, $minLength = 1, $maxLength = 255) {
    $sanitizedInput = sanitizeString($input);
    $length = mb_strlen($sanitizedInput);
    return ($length >= $minLength && $length <= $maxLength);
}

/**
 * Validate an email input.
 *
 * @param string $input The email to validate.
 * @return bool True if valid, false otherwise.
 */
function validateEmail($input) {
    $sanitizedInput = sanitizeEmail($input);
    return filter_var($sanitizedInput, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate an integer input.
 *
 * @param string $input The integer to validate.
 * @param int|null $minRange The minimum value of the integer (optional).
 * @param int|null $maxRange The maximum value of the integer (optional).
 * @return bool True if valid, false otherwise.
 */
function validateInt($input, $minRange = null, $maxRange = null) {
    $sanitizedInput = sanitizeInt($input);
    if (filter_var($sanitizedInput, FILTER_VALIDATE_INT) === false && $sanitizedInput !== '0') { // Allow '0' as valid int
        return false;
    }
    $intValue = (int)$sanitizedInput;
    if ($minRange !== null && $intValue < $minRange) {
        return false;
    }
    if ($maxRange !== null && $intValue > $maxRange) {
        return false;
    }
    return true;
}

/**
 * Validate a phone number.
 * Allows digits, +, -, spaces, parentheses. Adjust regex as needed.
 *
 * @param string $input The phone number to validate.
 * @return bool True if valid, false otherwise.
 */
function validatePhone($input) {
    $sanitizedInput = preg_replace('/[^0-9\+\-\s\(\)]/', '', trim($input));

    if (preg_match('/^(\+?\d{1,3}[- ]?)?\d{3,14}$/', $sanitizedInput) && strlen($sanitizedInput) >= 7 && strlen($sanitizedInput) <= 20) {
        return true;
    }
    return false;
}

/**
 * Validate if a required field is not empty.
 *
 * @param mixed $input The input to check.
 * @return bool True if not empty, false otherwise.
 */
function validateRequired($input) {
    if (is_array($input)) {
        return !empty($input);
    }
    return !empty(trim((string)$input));
}

/**
 * Validate if two passwords match.
 *
 * @param string $password The first password.
 * @param string $confirmPassword The second password (confirmation).
 * @return bool True if passwords match, false otherwise.
 */
function validatePasswordMatch($password, $confirmPassword) {
    return $password === $confirmPassword;
}

/**
 * Validate password strength.
 * Enforces a strong password policy:
 * - At least 10 characters long
 * - At least one uppercase letter
 * - At least one lowercase letter
 * - At least one number
 * - At least one special character
 * - No common patterns or dictionary words
 *
 * @param string $password The password to validate.
 * @param array &$errors Optional array to store specific error messages.
 * @return bool True if strong enough, false otherwise.
 */
function validatePasswordStrength($password, &$errors = []) {
    $isValid = true;
    
    // Check minimum length
    if (mb_strlen($password) < 10) {
        $errors[] = "Password must be at least 10 characters long";
        $isValid = false;
    }
    
    // Check for uppercase letters
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain at least one uppercase letter";
        $isValid = false;
    }
    
    // Check for lowercase letters
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = "Password must contain at least one lowercase letter";
        $isValid = false;
    }
    
    // Check for numbers
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain at least one number";
        $isValid = false;
    }
    
    // Check for special characters
    if (!preg_match('/[^A-Za-z0-9]/', $password)) {
        $errors[] = "Password must contain at least one special character";
        $isValid = false;
    }
    
    // Check for common patterns
    if (preg_match('/123456|password|qwerty|admin|welcome|123123|abc123/i', $password)) {
        $errors[] = "Password contains a common pattern that is easily guessable";
        $isValid = false;
    }
    
    // Check for sequential characters
    if (preg_match('/(?:abc|bcd|cde|def|efg|fgh|ghi|hij|ijk|jkl|klm|lmn|mno|nop|opq|pqr|qrs|rst|stu|tuv|uvw|vwx|wxy|xyz|012|123|234|345|456|567|678|789|987|876|765|654|543|432|321|210)/i', $password)) {
        $errors[] = "Password contains sequential characters that are easily guessable";
        $isValid = false;
    }
    
    return $isValid;
}

/**
 * Validate a date string.
 *
 * @param string $date The date string to validate.
 * @param string $format The expected date format (e.g., 'Y-m-d').
 * @return bool True if valid, false otherwise.
 */
function validateDate($date, $format = 'Y-m-d') {
    $d = DateTime::createFromFormat($format, $date);
    return $d && $d->format($format) === $date;
}

/**
 * Validate a URL.
 *
 * @param string $url The URL to validate.
 * @return bool True if valid, false otherwise.
 */
function validateUrl($url) {
    $sanitizedUrl = sanitizeUrl($url);
    return filter_var($sanitizedUrl, FILTER_VALIDATE_URL) !== false;
}

/**
 * General purpose validation function.
 *
 * @param array $data The data to validate (e.g., $_POST).
 * @param array $rules Associative array of field names and validation rules.
 *              Example: ['username' => 'required|string|min:3|max:50',
 *                        'email' => 'required|email',
 *                        'age' => 'required|integer|min_val:18']
 * @return array An array of error messages. Empty if no errors.
 */
function validate(array $data, array $rules): array {
    $errors = [];

    foreach ($rules as $field => $ruleString) {
        $value = $data[$field] ?? null;
        $ruleSet = explode('|', $ruleString);

        foreach ($ruleSet as $rule) {
            $params = [];
            if (strpos($rule, ':') !== false) {
                list($rule, $paramString) = explode(':', $rule, 2);
                $params = explode(',', $paramString);
            }

            switch ($rule) {
                case 'required':
                    if (!validateRequired($value)) {
                        $errors[$field][] = "The $field field is required.";
                    }
                    break;
                case 'string':
                    if (isset($value) && !is_string($value)) {
                         $errors[$field][] = "The $field must be a string.";
                    } elseif (isset($value)) {
                        $minLength = $params[0] ?? 1;
                        $maxLength = $params[1] ?? 255;
                        if (!validateString($value, (int)$minLength, (int)$maxLength)) {
                            $errors[$field][] = "The $field must be between $minLength and $maxLength characters.";
                        }
                    }
                    break;
                case 'email':
                    if (isset($value) && !validateEmail($value)) {
                        $errors[$field][] = "The $field must be a valid email address.";
                    }
                    break;
                case 'integer':
                    if (isset($value) && !validateInt($value)) {
                        $errors[$field][] = "The $field must be an integer.";
                    } elseif (isset($value)) {
                        $min = isset($params[0]) ? (int)$params[0] : null;
                        $max = isset($params[1]) ? (int)$params[1] : null;
                        if (!validateInt($value, $min, $max)) {
                             $errors[$field][] = "The $field must be an integer" . ($min !== null ? " greater than or equal to $min" : "") . ($max !== null ? " less than or equal to $max" : "") . ".";
                        }
                    }
                    break;
                case 'phone':
                    if (isset($value) && !validatePhone($value)) {
                        $errors[$field][] = "The $field must be a valid phone number.";
                    }
                    break;
                case 'password_match':
                    $confirmField = $params[0] ?? '';
                    if (isset($value) && isset($data[$confirmField]) && !validatePasswordMatch($value, $data[$confirmField])) {
                        $errors[$field][] = "The $field confirmation does not match.";
                    }
                    break;
                case 'password_strength':
                    if (isset($value)) {
                        $passwordErrors = [];
                        if (!validatePasswordStrength($value, $passwordErrors)) {
                            foreach ($passwordErrors as $error) {
                                $errors[$field][] = $error;
                            }
                        }
                    }
                    break;
                case 'date':
                    $format = $params[0] ?? 'Y-m-d';
                    if (isset($value) && !validateDate($value, $format)) {
                        $errors[$field][] = "The $field must be a valid date in the format $format.";
                    }
                    break;
                case 'url':
                    if (isset($value) && !validateUrl($value)) {
                        $errors[$field][] = "The $field must be a valid URL.";
                    }
                    break;
                 case 'min': // General min length for strings or min value for numbers
                    if (isset($value)) {
                        if (is_numeric($value)) {
                            if ((float)$value < (float)$params[0]) {
                                $errors[$field][] = "The $field must be at least {$params[0]}.";
                            }
                        } elseif (is_string($value)) {
                            if (mb_strlen($value) < (int)$params[0]) {
                                $errors[$field][] = "The $field must be at least {$params[0]} characters.";
                            }
                        }
                    }
                    break;
                case 'max': // General max length for strings or max value for numbers
                     if (isset($value)) {
                        if (is_numeric($value)) {
                            if ((float)$value > (float)$params[0]) {
                                $errors[$field][] = "The $field may not be greater than {$params[0]}.";
                            }
                        } elseif (is_string($value)) {
                            if (mb_strlen($value) > (int)$params[0]) {
                                $errors[$field][] = "The $field may not be greater than {$params[0]} characters.";
                            }
                        }
                    }
                    break;
                // Add more validation rules as needed
            }
            // If a field has an error for a rule, no need to check other rules for this field
            if (isset($errors[$field])) {
                break;
            }
        }
    }
    return $errors;
}

?>