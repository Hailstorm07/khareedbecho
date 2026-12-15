<?php
/**
 * Safe image upload handling for KhareedBecho.
 *
 * The client-supplied $_FILES[...]['type'] and original filename are never
 * trusted: the MIME type is sniffed with finfo, cross-checked against
 * getimagesize(), and the stored extension is derived from that validated
 * MIME type. Files are stored under a random name.
 */

/**
 * Validate and store one uploaded image.
 *
 * @param array  $file      Single $_FILES entry (name/tmp_name/error/size).
 * @param string $uploadDir Directory (relative to site root) to store in.
 * @param string $prefix    Filename prefix, e.g. 'profile_' or 'product_'.
 * @param int    $maxSize   Maximum size in bytes (default 5MB).
 * @return array{success:bool,error:string,path:string}
 */
function handleSafeImageUpload($file, $uploadDir, $prefix = 'img_', $maxSize = 5242880) {
    $result = ['success' => false, 'error' => '', 'path' => ''];

    if (!is_array($file) || !isset($file['error']) || is_array($file['error'])) {
        $result['error'] = 'Invalid file upload.';
        return $result;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE)
            ? 'Image size should not exceed ' . round($maxSize / 1048576, 1) . 'MB.'
            : 'File upload failed. Please try again.';
        return $result;
    }
    if (empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        $result['error'] = 'Invalid file upload.';
        return $result;
    }

    $size = isset($file['size']) ? (int)$file['size'] : 0;
    if ($size <= 0 || $size > $maxSize) {
        $result['error'] = 'Image size should not exceed ' . round($maxSize / 1048576, 1) . 'MB.';
        return $result;
    }

    // Extension is derived from the validated MIME type, never the filename.
    $mimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
    if ($finfo) {
        finfo_close($finfo);
    }
    if (!is_string($mimeType) || !isset($mimeToExt[$mimeType])) {
        $result['error'] = 'Invalid file type. Only JPG, PNG, GIF and WebP images are allowed.';
        return $result;
    }

    // Cross-check: the file must really decode as an image of the same type.
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false || !isset($imageInfo['mime']) || $imageInfo['mime'] !== $mimeType) {
        $result['error'] = 'Invalid image file.';
        return $result;
    }
    if ($imageInfo[0] > 6000 || $imageInfo[1] > 6000) {
        $result['error'] = 'Image dimensions too large. Maximum size is 6000x6000 pixels.';
        return $result;
    }

    $uploadDir = rtrim($uploadDir, '/') . '/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        $result['error'] = 'Failed to create upload directory.';
        return $result;
    }

    $filename = $prefix . bin2hex(random_bytes(16)) . '.' . $mimeToExt[$mimeType];
    $targetPath = $uploadDir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        $result['error'] = 'Failed to save uploaded file.';
        return $result;
    }
    chmod($targetPath, 0644);

    $result['success'] = true;
    $result['path'] = $targetPath;
    return $result;
}

/**
 * Handle a profile picture upload (stored in uploads/profiles/).
 *
 * @param array $file    Single $_FILES entry.
 * @param int   $maxSize Maximum size in bytes (default 2MB, as signup states).
 * @return array{success:bool,error:string,path:string}
 */
function handleProfilePictureUpload($file, $maxSize = 2097152) {
    $result = handleSafeImageUpload($file, 'uploads/profiles/', 'profile_', $maxSize);
    if (!$result['success']) {
        return $result;
    }

    $optimizedPath = optimizeProfileImage($result['path']);
    if ($optimizedPath) {
        $result['path'] = $optimizedPath;
    }

    if (function_exists('log_security_event')) {
        log_security_event('Profile picture uploaded', [
            'filename' => basename($result['path']),
            'size' => isset($file['size']) ? (int)$file['size'] : 0,
        ]);
    }
    return $result;
}

function optimizeProfileImage($imagePath) {
    $imageInfo = getimagesize($imagePath);
    if ($imageInfo === false) {
        return false;
    }

    $width = $imageInfo[0];
    $height = $imageInfo[1];
    $type = $imageInfo[2];

    // Only resize if image is larger than 500px; WebP is left as-is.
    $maxSize = 500;
    if ($width <= $maxSize && $height <= $maxSize) {
        return $imagePath;
    }
    if (!in_array($type, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF], true)) {
        return $imagePath;
    }

    if ($width > $height) {
        $newWidth = $maxSize;
        $newHeight = max(1, intval($height * ($maxSize / $width)));
    } else {
        $newHeight = $maxSize;
        $newWidth = max(1, intval($width * ($maxSize / $height)));
    }

    switch ($type) {
        case IMAGETYPE_JPEG:
            $source = imagecreatefromjpeg($imagePath);
            break;
        case IMAGETYPE_PNG:
            $source = imagecreatefrompng($imagePath);
            break;
        default:
            $source = imagecreatefromgif($imagePath);
            break;
    }
    if (!$source) {
        return false;
    }

    $newImage = imagecreatetruecolor($newWidth, $newHeight);
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($newImage, false);
        imagesavealpha($newImage, true);
        $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
        imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
    }
    imagecopyresampled($newImage, $source, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

    $dir = dirname($imagePath);
    $base = pathinfo($imagePath, PATHINFO_FILENAME);
    $ext = pathinfo($imagePath, PATHINFO_EXTENSION);
    $optimizedPath = $dir . '/' . $base . '_optimized.' . $ext;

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
    imagedestroy($source);
    imagedestroy($newImage);

    if ($saved) {
        chmod($optimizedPath, 0644);
        unlink($imagePath);
        return $optimizedPath;
    }
    return false;
}

function deleteProfilePicture($imagePath) {
    if (!$imagePath || !is_string($imagePath)) {
        return true;
    }
    // Never delete the shared default avatar (either extension).
    $base = basename($imagePath);
    if ($base === 'default-avatar.png' || $base === 'default-avatar.svg') {
        return true;
    }
    // Only delete files inside our own upload/image directories.
    $normalized = ltrim(str_replace('\\', '/', $imagePath), '/');
    if (strpos($normalized, 'uploads/') !== 0 && strpos($normalized, 'images/') !== 0) {
        return true;
    }
    if (strpos($normalized, '..') !== false) {
        return true;
    }
    return !file_exists($normalized) || unlink($normalized);
}
