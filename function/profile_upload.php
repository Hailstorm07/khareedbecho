<?php
/**
 * Profile Picture Upload Handler
 * Handles secure file upload for user profile pictures
 */

function handleProfilePictureUpload($file) {
    $result = ['success' => false, 'error' => '', 'path' => ''];
    
    // Check if file was uploaded without errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'File upload failed. Please try again.';
        return $result;
    }
    
    // Validate file size (2MB max)
    $maxSize = 2 * 1024 * 1024; // 2MB
    if ($file['size'] > $maxSize) {
        $result['error'] = 'File size must be less than 2MB.';
        return $result;
    }
    
    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        $result['error'] = 'Invalid file type. Only JPG, PNG, and GIF files are allowed.';
        return $result;
    }
    
    // Validate image dimensions (optional - prevent extremely large images)
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        $result['error'] = 'Invalid image file.';
        return $result;
    }
    
    $maxWidth = 2000;
    $maxHeight = 2000;
    if ($imageInfo[0] > $maxWidth || $imageInfo[1] > $maxHeight) {
        $result['error'] = 'Image dimensions too large. Maximum size is 2000x2000 pixels.';
        return $result;
    }
    
    // Create uploads directory if it doesn't exist
    $uploadDir = 'uploads/profiles/';
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            $result['error'] = 'Failed to create upload directory.';
            return $result;
        }
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('profile_', true) . '.' . strtolower($extension);
    $targetPath = $uploadDir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // Optimize image (resize if too large)
        $optimizedPath = optimizeProfileImage($targetPath);
        
        $result['success'] = true;
        $result['path'] = $optimizedPath ?: $targetPath;
        
        // Log successful upload
        if (function_exists('log_security_event')) {
            log_security_event('Profile picture uploaded', [
                'filename' => $filename,
                'size' => $file['size'],
                'type' => $mimeType
            ]);
        }
    } else {
        $result['error'] = 'Failed to save uploaded file.';
    }
    
    return $result;
}

function optimizeProfileImage($imagePath) {
    // Get image info
    $imageInfo = getimagesize($imagePath);
    if ($imageInfo === false) {
        return false;
    }
    
    $width = $imageInfo[0];
    $height = $imageInfo[1];
    $type = $imageInfo[2];
    
    // Only resize if image is larger than 500px
    $maxSize = 500;
    if ($width <= $maxSize && $height <= $maxSize) {
        return $imagePath; // No optimization needed
    }
    
    // Calculate new dimensions
    if ($width > $height) {
        $newWidth = $maxSize;
        $newHeight = intval($height * ($maxSize / $width));
    } else {
        $newHeight = $maxSize;
        $newWidth = intval($width * ($maxSize / $height));
    }
    
    // Create image resource based on type
    switch ($type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($imagePath);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($imagePath);
            break;
        case IMAGETYPE_GIF:
            $source = imagecreatefromgif($imagePath);
            break;
        default:
            return false;
    }
    
    if (!$source) {
        return false;
    }
    
    // Create new image
    $newImage = imagecreatetruecolor($newWidth, $newHeight);
    
    // Preserve transparency for PNG and GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);
        $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
        imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    // Resize image
    imagecopyresampled($newImage, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    // Save optimized image
    $optimizedPath = str_replace('.', '_optimized.', $imagePath);
    $saved = false;
    
    switch ($type) {
        case IMAGETYPE_JPEG:
            $saved = imagejpeg($newImage, $optimizedPath, 85);
            break;
        case IMAGETYPE_PNG:
            $saved = imagepng($newImage, $optimizedPath, 6);
            break;
        case IMAGETYPE_GIF:
            $saved = imagegif($newImage, $optimizedPath);
            break;
    }
    
    // Clean up
    imagedestroy($source);
    imagedestroy($newImage);
    
    if ($saved) {
        // Remove original file
        unlink($imagePath);
        return $optimizedPath;
    }
    
    return false;
}

function deleteProfilePicture($imagePath) {
    if ($imagePath && $imagePath !== DEFAULT_PROFILE_PICTURE && file_exists($imagePath)) {
        return unlink($imagePath);
    }
    return true;
}
?>