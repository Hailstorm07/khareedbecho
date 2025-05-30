<?php
/**
 * Firebase Configuration
 * 
 * This file contains the configuration settings for Firebase services
 * used in the Khareed Becho application.
 */

// Firebase project configuration
$firebaseConfig = [
    'apiKey' => 'AIzaSyCQVYRZ1i789Ig34kbHFE4nZ26PLXN6WYk', // Replace with your actual Firebase API key
    'authDomain' => 'khareed-becho.firebaseapp.com', // Replace with your Firebase auth domain
    'projectId' => 'khareed-becho', // Replace with your Firebase project ID
    'storageBucket' => 'khareed-becho.firebasestorage.app', // Replace with your Firebase storage bucket
    'messagingSenderId' => '1009706143731	', // Replace with your Firebase messaging sender ID
    'appId' => '1:1009706143731:web:92c2e0dc09a3a14c1f8c86' // Replace with your Firebase app ID
];

// Firebase Storage folder structure
$firebaseStorageFolders = [
    'products' => 'products/', // Product images folder
    'profiles' => 'profile_pictures/', // User profile pictures folder
    'categories' => 'categories/' // Category images folder
];

/**
 * Generates a secure filename for Firebase Storage
 * 
 * @param string $originalFilename The original filename
 * @param string $prefix Optional prefix to add to the filename
 * @return string The secure filename for Firebase Storage
 */
function generateSecureFirebaseFilename($originalFilename, $prefix = '') {
    // Get file extension
    $extension = pathinfo($originalFilename, PATHINFO_EXTENSION);
    
    // Generate a unique name using timestamp and random string
    $uniqueName = time() . '_' . bin2hex(random_bytes(8));
    
    // Return the secure filename
    return $prefix . $uniqueName . '.' . $extension;
}

/**
 * Validates if a URL is a valid Firebase Storage URL
 * 
 * @param string $url The URL to validate
 * @return bool True if valid Firebase Storage URL, false otherwise
 */
function isValidFirebaseStorageUrl($url) {
    // Basic validation for Firebase Storage URLs
    return (bool) preg_match('/^https:\/\/firebasestorage\.googleapis\.com\//', $url);
}
?>