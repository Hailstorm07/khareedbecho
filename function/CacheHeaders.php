<?php
/**
 * Cache Headers Helper for Khareed Becho
 * 
 * This class provides methods to set appropriate cache headers for different types of content.
 * It can be used in PHP scripts to control caching behavior for dynamic content and assets.
 */

class CacheHeaders {
    /**
     * Set cache headers for static assets
     * 
     * @param string $contentType MIME type of the content
     * @param int $maxAge Cache duration in seconds
     * @param bool $public Whether the content can be cached by proxies
     */
    public static function setAssetHeaders($contentType = null, $maxAge = 604800, $public = true) {
        // Set content type if provided
        if ($contentType) {
            header("Content-Type: $contentType");
        }
        
        // Set cache control headers
        $cacheControl = $public ? 'public' : 'private';
        header("Cache-Control: $cacheControl, max-age=$maxAge");
        
        // Set expires header
        $expiresTime = gmdate('D, d M Y H:i:s', time() + $maxAge) . ' GMT';
        header("Expires: $expiresTime");
        
        // Set last modified header (current time)
        $lastModified = gmdate('D, d M Y H:i:s') . ' GMT';
        header("Last-Modified: $lastModified");
    }
    
    /**
     * Set no-cache headers for dynamic content
     */
    public static function setNoCacheHeaders() {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: Sat, 01 Jan 2000 00:00:00 GMT");
    }
    
    /**
     * Set cache headers for HTML content
     * 
     * @param int $maxAge Cache duration in seconds (default: 1 day)
     */
    public static function setHtmlHeaders($maxAge = 86400) {
        self::setAssetHeaders('text/html', $maxAge, true);
    }
    
    /**
     * Set cache headers for CSS content
     * 
     * @param int $maxAge Cache duration in seconds (default: 1 week)
     */
    public static function setCssHeaders($maxAge = 604800) {
        self::setAssetHeaders('text/css', $maxAge, true);
    }
    
    /**
     * Set cache headers for JavaScript content
     * 
     * @param int $maxAge Cache duration in seconds (default: 1 week)
     */
    public static function setJsHeaders($maxAge = 604800) {
        self::setAssetHeaders('application/javascript', $maxAge, true);
    }
    
    /**
     * Set cache headers for JSON content
     * 
     * @param int $maxAge Cache duration in seconds (default: 1 hour)
     */
    public static function setJsonHeaders($maxAge = 3600) {
        self::setAssetHeaders('application/json', $maxAge, true);
    }
    
    /**
     * Set cache headers for image content
     * 
     * @param string $imageType Image MIME type (e.g., 'image/jpeg', 'image/png')
     * @param int $maxAge Cache duration in seconds (default: 1 month)
     */
    public static function setImageHeaders($imageType, $maxAge = 2592000) {
        self::setAssetHeaders($imageType, $maxAge, true);
    }
    
    /**
     * Set cache headers with ETag for conditional requests
     * 
     * @param string $content Content to generate ETag from
     * @param string $contentType MIME type of the content
     * @param int $maxAge Cache duration in seconds
     */
    public static function setETagHeaders($content, $contentType = null, $maxAge = 604800) {
        // Generate ETag from content
        $etag = '"' . md5($content) . '"';
        header("ETag: $etag");
        
        // Check if client has a valid cached copy
        if (isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] === $etag) {
            // Client has a valid cached copy, send 304 Not Modified
            header("HTTP/1.1 304 Not Modified");
            exit;
        }
        
        // Set regular cache headers
        self::setAssetHeaders($contentType, $maxAge, true);
    }
    
    /**
     * Set cache headers based on file extension
     * 
     * @param string $filePath Path to the file
     */
    public static function setHeadersByFileType($filePath) {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        switch ($extension) {
            case 'css':
                self::setCssHeaders();
                break;
            case 'js':
                self::setJsHeaders();
                break;
            case 'json':
                self::setJsonHeaders();
                break;
            case 'html':
            case 'htm':
                self::setHtmlHeaders();
                break;
            case 'jpg':
            case 'jpeg':
                self::setImageHeaders('image/jpeg', 2592000);
                break;
            case 'png':
                self::setImageHeaders('image/png', 2592000);
                break;
            case 'gif':
                self::setImageHeaders('image/gif', 2592000);
                break;
            case 'svg':
                self::setImageHeaders('image/svg+xml', 2592000);
                break;
            case 'ico':
                self::setImageHeaders('image/x-icon', 2592000);
                break;
            case 'ttf':
            case 'otf':
            case 'woff':
            case 'woff2':
            case 'eot':
                self::setAssetHeaders(null, 2592000, true); // 1 month for fonts
                break;
            case 'php':
                self::setNoCacheHeaders();
                break;
            default:
                // Default: no specific cache headers
                break;
        }
    }
    
    /**
     * Set cache headers for a file with ETag support
     * 
     * @param string $filePath Path to the file
     */
    public static function setCacheHeadersForFile($filePath) {
        if (file_exists($filePath)) {
            // Get file information
            $lastModified = filemtime($filePath);
            $fileSize = filesize($filePath);
            $etag = '"' . md5($lastModified . $fileSize) . '"';
            
            // Set ETag header
            header("ETag: $etag");
            
            // Set Last-Modified header
            $lastModifiedDate = gmdate('D, d M Y H:i:s', $lastModified) . ' GMT';
            header("Last-Modified: $lastModifiedDate");
            
            // Check if client has a valid cached copy
            $ifNoneMatch = isset($_SERVER['HTTP_IF_NONE_MATCH']) ? $_SERVER['HTTP_IF_NONE_MATCH'] : false;
            $ifModifiedSince = isset($_SERVER['HTTP_IF_MODIFIED_SINCE']) ? $_SERVER['HTTP_IF_MODIFIED_SINCE'] : false;
            
            if (($ifNoneMatch && $ifNoneMatch === $etag) || 
                ($ifModifiedSince && strtotime($ifModifiedSince) >= $lastModified)) {
                // Client has a valid cached copy, send 304 Not Modified
                header("HTTP/1.1 304 Not Modified");
                exit;
            }
            
            // Set cache headers based on file type
            self::setHeadersByFileType($filePath);
        } else {
            // File not found
            header("HTTP/1.1 404 Not Found");
            exit;
        }
    }
}