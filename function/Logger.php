<?php
/**
 * Logger Class
 * 
 * Handles logging with different severity levels and formats.
 * Supports different logging behaviors for development and production environments.
 */
class Logger {
    // Log levels
    const LEVEL_DEBUG = 1;    // Detailed debug information
    const LEVEL_INFO = 2;     // Interesting events
    const LEVEL_WARNING = 3;  // Exceptional occurrences that are not errors
    const LEVEL_ERROR = 4;    // Runtime errors that do not require immediate action
    const LEVEL_CRITICAL = 5; // Critical conditions
    
    // Environment types
    const ENV_DEVELOPMENT = 'development';
    const ENV_PRODUCTION = 'production';
    
    private $logDirectory;
    private $environment;
    private $logLevelThreshold;
    private $dateFormat;
    private $logFormat;
    private $logFileSizeLimit;
    private $maxLogFiles;
    
    /**
     * Constructor
     * 
     * @param string $logDirectory Directory to store log files
     * @param string $environment Current environment (development/production)
     */
    public function __construct($logDirectory, $environment = self::ENV_PRODUCTION) {
        $this->logDirectory = rtrim($logDirectory, '/\\') . DIRECTORY_SEPARATOR;
        $this->environment = $environment;
        
        // Set default values
        $this->dateFormat = 'Y-m-d H:i:s';
        $this->logFormat = '[%datetime%] [%level%] %message%';
        $this->logFileSizeLimit = 5 * 1024 * 1024; // 5MB
        $this->maxLogFiles = 10;
        
        // Set log level threshold based on environment
        $this->logLevelThreshold = ($environment === self::ENV_DEVELOPMENT) 
            ? self::LEVEL_DEBUG  // Log everything in development
            : self::LEVEL_INFO;  // Only log info and above in production
        
        // Create log directory if it doesn't exist
        if (!file_exists($this->logDirectory)) {
            mkdir($this->logDirectory, 0755, true);
        }
    }
    
    /**
     * Log a message with the specified level
     * 
     * @param int $level Log level
     * @param string $message Message to log
     * @param array $context Additional context data
     * @return bool Whether the message was logged
     */
    public function log($level, $message, array $context = []) {
        // Skip if level is below threshold
        if ($level < $this->logLevelThreshold) {
            return false;
        }
        
        // Format the log message
        $formattedMessage = $this->formatMessage($level, $message, $context);
        
        // Get appropriate log file based on level
        $logFile = $this->getLogFile($level);
        
        // Rotate log file if needed
        $this->rotateLogFileIfNeeded($logFile);
        
        // Write to log file
        return file_put_contents(
            $logFile,
            $formattedMessage . PHP_EOL,
            FILE_APPEND | LOCK_EX
        ) !== false;
    }
    
    /**
     * Format log message with timestamp and level
     * 
     * @param int $level Log level
     * @param string $message Log message
     * @param array $context Additional context data
     * @return string Formatted log message
     */
    private function formatMessage($level, $message, array $context = []) {
        // Replace placeholders in message with context values
        if (!empty($context)) {
            foreach ($context as $key => $value) {
                // Skip non-string values
                if (!is_string($value) && !is_numeric($value)) {
                    if (is_array($value) || is_object($value)) {
                        $value = json_encode($value);
                    } else {
                        $value = '[' . gettype($value) . ']';
                    }
                }
                $message = str_replace('{' . $key . '}', $value, $message);
            }
        }
        
        // Format the log entry
        $logEntry = str_replace(
            ['%datetime%', '%level%', '%message%'],
            [date($this->dateFormat), $this->getLevelName($level), $message],
            $this->logFormat
        );
        
        // Add request information in development mode
        if ($this->environment === self::ENV_DEVELOPMENT) {
            $requestInfo = $this->getRequestInfo();
            if (!empty($requestInfo)) {
                $logEntry .= ' ' . $requestInfo;
            }
        }
        
        return $logEntry;
    }
    
    /**
     * Get log level name from level constant
     * 
     * @param int $level Log level constant
     * @return string Human-readable log level
     */
    private function getLevelName($level) {
        switch ($level) {
            case self::LEVEL_DEBUG:
                return 'DEBUG';
            case self::LEVEL_INFO:
                return 'INFO';
            case self::LEVEL_WARNING:
                return 'WARNING';
            case self::LEVEL_ERROR:
                return 'ERROR';
            case self::LEVEL_CRITICAL:
                return 'CRITICAL';
            default:
                return 'UNKNOWN';
        }
    }
    
    /**
     * Get appropriate log file path based on level
     * 
     * @param int $level Log level
     * @return string Log file path
     */
    private function getLogFile($level) {
        $date = date('Y-m-d');
        
        switch ($level) {
            case self::LEVEL_ERROR:
            case self::LEVEL_CRITICAL:
                return $this->logDirectory . "error-{$date}.log";
                
            case self::LEVEL_WARNING:
                return $this->logDirectory . "warning-{$date}.log";
                
            case self::LEVEL_DEBUG:
                if ($this->environment === self::ENV_DEVELOPMENT) {
                    return $this->logDirectory . "debug-{$date}.log";
                }
                // In production, debug logs go to info log
                
            case self::LEVEL_INFO:
            default:
                return $this->logDirectory . "info-{$date}.log";
        }
    }
    
    /**
     * Rotate log file if it exceeds size limit
     * 
     * @param string $logFile Log file path
     */
    private function rotateLogFileIfNeeded($logFile) {
        if (!file_exists($logFile)) {
            return;
        }
        
        if (filesize($logFile) < $this->logFileSizeLimit) {
            return;
        }
        
        // Get base name and directory
        $pathInfo = pathinfo($logFile);
        $baseName = $pathInfo['filename'];
        $extension = isset($pathInfo['extension']) ? '.' . $pathInfo['extension'] : '';
        
        // Find existing rotated logs
        $pattern = $this->logDirectory . $baseName . '.*' . $extension;
        $rotatedLogs = glob($pattern);
        
        // Sort by rotation number
        usort($rotatedLogs, function($a, $b) use ($baseName, $extension) {
            $patternA = '/' . preg_quote($baseName, '/') . '\.(\d+)' . preg_quote($extension, '/') . '/';
            $patternB = '/' . preg_quote($baseName, '/') . '\.(\d+)' . preg_quote($extension, '/') . '/';
            
            preg_match($patternA, $a, $matchesA);
            preg_match($patternB, $b, $matchesB);
            
            $numA = isset($matchesA[1]) ? (int)$matchesA[1] : 0;
            $numB = isset($matchesB[1]) ? (int)$matchesB[1] : 0;
            
            return $numB - $numA; // Descending order
        });
        
        // Remove oldest logs if we have too many
        while (count($rotatedLogs) >= $this->maxLogFiles - 1) {
            $oldestLog = array_pop($rotatedLogs);
            @unlink($oldestLog);
        }
        
        // Rotate existing logs
        foreach ($rotatedLogs as $rotatedLog) {
            $patternA = '/' . preg_quote($baseName, '/') . '\.(\d+)' . preg_quote($extension, '/') . '/';
            preg_match($patternA, $rotatedLog, $matches);
            
            if (isset($matches[1])) {
                $newNumber = (int)$matches[1] + 1;
                $newName = $this->logDirectory . $baseName . '.' . $newNumber . $extension;
                @rename($rotatedLog, $newName);
            }
        }
        
        // Rename current log
        $newName = $this->logDirectory . $baseName . '.1' . $extension;
        @rename($logFile, $newName);
    }
    
    /**
     * Get request information for debugging
     * 
     * @return string Request information
     */
    private function getRequestInfo() {
        if (!isset($_SERVER['REQUEST_URI'])) {
            return '';
        }
        
        $info = [];
        
        // Add request method and URI
        if (isset($_SERVER['REQUEST_METHOD'])) {
            $info[] = $_SERVER['REQUEST_METHOD'];
        }
        
        $info[] = $_SERVER['REQUEST_URI'];
        
        // Add client IP
        if (isset($_SERVER['REMOTE_ADDR'])) {
            $info[] = 'IP: ' . $_SERVER['REMOTE_ADDR'];
        }
        
        // Add user agent
        if (isset($_SERVER['HTTP_USER_AGENT'])) {
            $info[] = 'UA: ' . $_SERVER['HTTP_USER_AGENT'];
        }
        
        return '[' . implode('] [', $info) . ']';
    }
    
    /**
     * Set minimum log level threshold
     * 
     * @param int $level Minimum log level to record
     * @return Logger This instance for method chaining
     */
    public function setLogLevelThreshold($level) {
        $this->logLevelThreshold = $level;
        return $this;
    }
    
    /**
     * Set date format for log entries
     * 
     * @param string $format Date format (using PHP date format)
     * @return Logger This instance for method chaining
     */
    public function setDateFormat($format) {
        $this->dateFormat = $format;
        return $this;
    }
    
    /**
     * Set log message format
     * 
     * @param string $format Log format with placeholders
     * @return Logger This instance for method chaining
     */
    public function setLogFormat($format) {
        $this->logFormat = $format;
        return $this;
    }
    
    /**
     * Set log file size limit for rotation
     * 
     * @param int $bytes Maximum file size in bytes
     * @return Logger This instance for method chaining
     */
    public function setLogFileSizeLimit($bytes) {
        $this->logFileSizeLimit = $bytes;
        return $this;
    }
    
    /**
     * Set maximum number of rotated log files to keep
     * 
     * @param int $count Maximum number of files
     * @return Logger This instance for method chaining
     */
    public function setMaxLogFiles($count) {
        $this->maxLogFiles = $count;
        return $this;
    }
    
    /**
     * Debug level log
     * 
     * @param string $message Log message
     * @param array $context Additional context data
     * @return bool Whether the message was logged
     */
    public function debug($message, array $context = []) {
        return $this->log(self::LEVEL_DEBUG, $message, $context);
    }
    
    /**
     * Info level log
     * 
     * @param string $message Log message
     * @param array $context Additional context data
     * @return bool Whether the message was logged
     */
    public function info($message, array $context = []) {
        return $this->log(self::LEVEL_INFO, $message, $context);
    }
    
    /**
     * Warning level log
     * 
     * @param string $message Log message
     * @param array $context Additional context data
     * @return bool Whether the message was logged
     */
    public function warning($message, array $context = []) {
        return $this->log(self::LEVEL_WARNING, $message, $context);
    }
    
    /**
     * Error level log
     * 
     * @param string $message Log message
     * @param array $context Additional context data
     * @return bool Whether the message was logged
     */
    public function error($message, array $context = []) {
        return $this->log(self::LEVEL_ERROR, $message, $context);
    }
    
    /**
     * Critical level log
     * 
     * @param string $message Log message
     * @param array $context Additional context data
     * @return bool Whether the message was logged
     */
    public function critical($message, array $context = []) {
        return $this->log(self::LEVEL_CRITICAL, $message, $context);
    }
}
?>