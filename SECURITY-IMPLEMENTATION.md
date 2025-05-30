# Security Implementation for KhareedBecho

This document outlines the security measures implemented to protect against unauthorized posting.

## Overview

A security system has been implemented to prevent users who aren't logged in from posting ads or making changes to the application. The implementation includes:

1. A reusable authentication function in the library.php file
2. Authentication checks added to critical posting endpoints
3. Login redirect mechanism that returns users to the page they were trying to access

## Implementation Details

### Reusable Authentication Function

The authentication function `checkUserLogin()` has been added to `function/library.php`. This function:

- Checks if a user is logged in by verifying the presence of `$_SESSION['user_id']`
- Optionally redirects the user to the login page with a return URL
- Returns a boolean indicating authentication status

Usage:
```php
// Simple check with redirect
checkUserLogin();

// Check without redirect
if (!checkUserLogin(false)) {
    // Handle unauthenticated user
}

// Check with custom redirect URL
checkUserLogin(true, 'custom-page.php');
```

### Protected Endpoints

The following endpoints now require authentication:

1. **adspost.php** - The main ad posting page 
2. **adspost-firebase.php** - The Firebase-enabled ad posting page (already had protection)
3. **profile.php** - User profile page (already had protection)

### Login Redirect Mechanism

The login page now:
- Accepts a `redirect` parameter in the URL
- Shows a notification when a user is redirected due to authentication requirements
- Sends users back to the original page after successful login

## Security Recommendations

For continued security enhancement:

1. **Protect All Form Submissions**: Any page that allows data submission should check for user authentication.

2. **API Endpoints**: Ensure all API endpoints that modify data require authentication.

3. **CSRF Protection**: Consider implementing CSRF tokens for all forms to prevent cross-site request forgery.

4. **Rate Limiting**: Implement rate limiting to prevent brute force attacks.

5. **Input Validation**: Continue to validate all inputs server-side even after client-side validation.

6. **File Upload Security**: Ensure all file uploads are properly validated for both type and content.

7. **Regular Security Audits**: Periodically review code for security vulnerabilities.

## How to Use

When developing new features that modify data:

1. At the beginning of the PHP file, add the authentication check:
   ```php
   checkUserLogin();
   ```

2. For AJAX endpoints or API calls, consider using:
   ```php
   if (!checkUserLogin(false)) {
       header('HTTP/1.1 401 Unauthorized');
       echo json_encode(['error' => 'Authentication required']);
       exit();
   }
   ```

3. For pages with different access levels (e.g., admin vs. regular user), check the user type:
   ```php
   checkUserLogin();
   if ($_SESSION['user_type'] !== 'admin') {
       header('Location: index.php');
       exit();
   }
   ``` 