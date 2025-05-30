<?php
/**
 * Environment Variable Loader
 * 
 * This class loads environment variables from a .env file and makes them
 * available through the $_ENV and getenv() functions.
 */
class EnvLoader {
    /**
     * Load environment variables from .env file
     * 
     * @param string $path Path to the .env file
     * @return bool True if the file was loaded successfully, false otherwise
     */
    public static function load($path = null) {
        if ($path === null) {
            $path = dirname(__DIR__) . '/.env';
        }
        
        if (!file_exists($path)) {
            error_log("Environment file not found: {$path}");
            return false;
        }
        
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            // Skip comments
            if (strpos(trim($line), '#') === 0) {
                continue;
            }
            
            // Parse the line
            list($name, $value) = static::parseLine($line);
            
            if (!empty($name)) {
                // Set as environment variable
                $_ENV[$name] = $value;
                $_SERVER[$name] = $value;
                putenv("{$name}={$value}");
            }
        }
        
        return true;
    }
    
    /**
     * Parse a line from the .env file
     * 
     * @param string $line Line from .env file
     * @return array Array containing name and value
     */
    protected static function parseLine($line) {
        // Check if line contains an equal sign
        if (strpos($line, '=') === false) {
            return [null, null];
        }
        
        // Split the line by the first equals sign
        list($name, $value) = explode('=', $line, 2);
        
        // Trim whitespace and quotes
        $name = trim($name);
        $value = trim($value);
        
        // Remove quotes if they exist
        if (strpos($value, '"') === 0 && substr($value, -1) === '"') {
            $value = substr($value, 1, -1);
        } elseif (strpos($value, "'") === 0 && substr($value, -1) === "'") {
            $value = substr($value, 1, -1);
        }
        
        return [$name, $value];
    }
    
    /**
     * Get an environment variable
     * 
     * @param string $key Variable name
     * @param mixed $default Default value if variable is not set
     * @return mixed Variable value or default
     */
    public static function get($key, $default = null) {
        $value = getenv($key);
        
        if ($value === false) {
            return $default;
        }
        
        return $value;
    }
}

// Auto-load environment variables
EnvLoader::load();