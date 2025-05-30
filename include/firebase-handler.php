<?php
/**
 * Firebase Storage Handler
 * 
 * This file provides functions to handle Firebase Storage operations
 * including token generation, URL validation, and database integration.
 */

// Include Firebase configuration
require_once __DIR__ . '/../config/firebase-config.php';

/**
 * Generates Firebase configuration for client-side use
 * 
 * @return string JavaScript code with Firebase configuration
 */
function getFirebaseConfigScript() {
    global $firebaseConfig;
    
    // Convert PHP array to JavaScript object
    $jsConfig = json_encode($firebaseConfig);
    
    // Return JavaScript code that sets the config in the window object
    return "<script>\nwindow.firebaseConfig = {$jsConfig};\n</script>";
}

/**
 * Checks if a URL is a Firebase Storage URL
 * 
 * @param string $url The URL to check
 * @return bool True if it's a Firebase Storage URL, false otherwise
 */
function isFirebaseStorageUrl($url) {
    if (empty($url)) {
        return false;
    }
    
    // Check if the isValidFirebaseStorageUrl function exists
    if (function_exists('isValidFirebaseStorageUrl')) {
        return isValidFirebaseStorageUrl($url);
    } else {
        // Direct check as a fallback
        return (bool) preg_match('/^https:\/\/firebasestorage\.googleapis\.com\//', $url);
    }
}

/**
 * Extracts the filename from a Firebase Storage URL
 * 
 * @param string $url The Firebase Storage URL
 * @return string The filename
 */
function getFilenameFromFirebaseUrl($url) {
    // Extract filename from URL
    // Format: https://firebasestorage.googleapis.com/v0/b/[bucket]/o/[filename]?token=[token]
    $parsedUrl = parse_url($url);
    $path = isset($parsedUrl['path']) ? $parsedUrl['path'] : '';
    
    // Extract the filename from the path
    $pathParts = explode('/', $path);
    $encodedFilename = end($pathParts);
    
    // URL decode the filename
    return urldecode($encodedFilename);
}

/**
 * Determines if an image path is a local file or Firebase URL
 * 
 * @param string $imagePath The image path or URL
 * @return array Array with 'type' (local|firebase) and 'path' keys
 */
function resolveImagePath($imagePath) {
    if (isFirebaseStorageUrl($imagePath)) {
        return [
            'type' => 'firebase',
            'path' => $imagePath
        ];
    } else {
        return [
            'type' => 'local',
            'path' => $imagePath
        ];
    }
}

/**
 * Get the image path as a string, resolving local paths if needed
 * 
 * @param string $imagePath The image path or URL
 * @return string The resolved image path or default placeholder
 */
function getImagePath($imagePath) {
    $imageInfo = resolveImagePath($imagePath);
    
    if ($imageInfo['type'] === 'firebase') {
        return $imageInfo['path'];
    } else {
        $localPath = $imageInfo['path'];
        $filename = basename($localPath);
        
        // Try different paths
        if (file_exists($localPath)) {
            return $localPath;
        } elseif (file_exists('images/' . $filename)) {
            return 'images/' . $filename;
        } elseif (file_exists('uploads/' . $filename)) {
            return 'uploads/' . $filename;
        } elseif (file_exists('uploads/products/' . $filename)) {
            return 'uploads/products/' . $filename;
        } elseif (file_exists('images/placeholder.jpg')) {
            return 'images/placeholder.jpg';
        } elseif (file_exists('images/placeholder.svg')) {
            return 'images/placeholder.svg';
        } else {
            // Fallback to placeholder
            return 'images/placeholder.svg';
        }
    }
}

/**
 * Generates HTML for displaying an image that could be from Firebase or local storage
 * 
 * @param string $imagePath The image path or URL
 * @param string $altText Alternative text for the image
 * @param string $cssClass Optional CSS class for the image
 * @return string HTML for the image
 */
function generateImageHtml($imagePath, $altText = '', $cssClass = '') {
    $imageInfo = resolveImagePath($imagePath);
    $cssClass = !empty($cssClass) ? "class=\"$cssClass\"" : '';
    
    if ($imageInfo['type'] === 'firebase') {
        // For Firebase URLs, use directly
        return "<img src=\"{$imageInfo['path']}\" alt=\"$altText\" $cssClass loading=\"lazy\">";
    } else {
        // For local files, check if they exist
        $localPath = $imageInfo['path'];
        $filename = basename($localPath);
        
        // Try different paths
        if (file_exists($localPath)) {
            $path = $localPath;
        } elseif (file_exists('images/' . $filename)) {
            $path = 'images/' . $filename;
        } elseif (file_exists('uploads/' . $filename)) {
            $path = 'uploads/' . $filename;
        } elseif (file_exists('uploads/products/' . $filename)) {
            $path = 'uploads/products/' . $filename;
        } else {
            // Fallback to placeholder
            $path = 'images/placeholder.svg';
        }
        
        return "<img src=\"$path\" alt=\"$altText\" $cssClass loading=\"lazy\">";
    }
}

/**
 * Updates product image URL in the database
 * 
 * @param int $productId The product ID
 * @param string $imageUrl The Firebase Storage URL
 * @return bool True if successful, false otherwise
 */
function updateProductImageUrl($productId, $imageUrl) {
    global $con; // Assuming $con is your database connection
    
    // Validate inputs
    $productId = (int)$productId;
    if ($productId <= 0 || !isFirebaseStorageUrl($imageUrl)) {
        return false;
    }
    
    // Update the product image URL
    $stmt = $con->prepare("UPDATE product SET image = ? WHERE id = ?");
    $stmt->bind_param("si", $imageUrl, $productId);
    
    return $stmt->execute();
}

/**
 * Deletes an image from Firebase Storage using server-side code
 * This is a placeholder function that would require Firebase Admin SDK
 * 
 * @param string $imageUrl The Firebase Storage URL to delete
 * @return bool True if successful, false otherwise
 */
function deleteFirebaseImage($imageUrl) {
    // This would require Firebase Admin SDK implementation
    // For now, we'll just return true and rely on client-side deletion
    return true;
}
?>