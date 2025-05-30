<?php
/**
 * ErrorHandler Class
 * 
 * A centralized error handling system for the application.
 * This class manages error logging, display, and custom error pages.
 */
class ErrorHandler {
    // Error levels
    const ERROR_LEVEL_DEBUG = 1;    // Detailed debug information
    const ERROR_LEVEL_INFO = 2;     // Interesting events
    const ERROR_LEVEL_WARNING = 3;  // Exceptional occurrences that are not errors
    const ERROR_LEVEL_ERROR = 4;    // Runtime errors that do not require immediate action
    const ERROR_LEVEL_CRITICAL = 5; // Critical conditions
    
    // Environment types
    const ENV_DEVELOPMENT = 'development';
    const ENV_PRODUCTION = 'production';
    
    private static $instance = null;
    private $environment;
    private $logDirectory;
    private $displayErrors;
    private $logger;
    
    /**
     * Private constructor to enforce singleton pattern
     */
    private function __construct() {
        // Determine environment from .env or default to production
        $this->environment = getenv('APP_ENV') ?: self::ENV_PRODUCTION;
        
        // Set log directory
        $this->logDirectory = dirname(__DIR__) . '/logs';
        
        // Create logs directory if it doesn't exist
        if (!file_exists($this->logDirectory)) {
            mkdir($this->logDirectory, 0755, true);
        }
        
        // Display errors in development, hide in production
        $this->displayErrors = ($this->environment === self::ENV_DEVELOPMENT);
        
        // Configure PHP error settings
        $this->configurePhpErrorSettings();
        
        // Initialize logger
        $this->logger = new Logger($this->logDirectory, $this->environment);
        
        // Register error and exception handlers
        $this->registerHandlers();
    }
    
    /**
     * Get singleton instance
     * 
     * @return ErrorHandler The error handler instance
     */
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Configure PHP error settings based on environment
     */
    private function configurePhpErrorSettings() {
        // Always log errors
        ini_set('log_errors', 1);
        ini_set('error_log', $this->logDirectory . '/php_errors.log');
        
        if ($this->displayErrors) {
            // Development: Show all errors
            ini_set('display_errors', 1);
            ini_set('display_startup_errors', 1);
            error_reporting(E_ALL);
        } else {
            // Production: Hide errors from users
            ini_set('display_errors', 0);
            ini_set('display_startup_errors', 0);
            error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
        }
    }
    
    /**
     * Register error and exception handlers
     */
    private function registerHandlers() {
        // Set error handler
        set_error_handler([$this, 'handleError']);
        
        // Set exception handler
        set_exception_handler([$this, 'handleException']);
        
        // Register shutdown function to catch fatal errors
        register_shutdown_function([$this, 'handleShutdown']);
    }
    
    /**
     * Error handler callback
     * 
     * @param int $errno Error level
     * @param string $errstr Error message
     * @param string $errfile File where error occurred
     * @param int $errline Line where error occurred
     * @return bool Whether the error was handled
     */
    public function handleError($errno, $errstr, $errfile, $errline) {
        // Don't handle errors if they're suppressed with @
        if (error_reporting() === 0) {
            return false;
        }
        
        $errorType = $this->getErrorType($errno);
        $message = "$errorType: $errstr in $errfile on line $errline";
        
        switch ($errno) {
            case E_USER_ERROR:
            case E_ERROR:
            case E_CORE_ERROR:
            case E_COMPILE_ERROR:
            case E_RECOVERABLE_ERROR:
                $this->logger->log(self::ERROR_LEVEL_ERROR, $message);
                $this->displayErrorPage(500, $message);
                break;
                
            case E_USER_WARNING:
            case E_WARNING:
            case E_CORE_WARNING:
            case E_COMPILE_WARNING:
                $this->logger->log(self::ERROR_LEVEL_WARNING, $message);
                break;
                
            case E_USER_NOTICE:
            case E_NOTICE:
            case E_STRICT:
            case E_DEPRECATED:
            case E_USER_DEPRECATED:
                $this->logger->log(self::ERROR_LEVEL_INFO, $message);
                break;
                
            default:
                $this->logger->log(self::ERROR_LEVEL_INFO, "Unknown error type [$errno]: $errstr in $errfile on line $errline");
                break;
        }
        
        // Don't execute PHP's internal error handler
        return true;
    }
    
    /**
     * Exception handler callback
     * 
     * @param Throwable $exception The exception object
     */
    public function handleException($exception) {
        $message = 'Exception: ' . $exception->getMessage() . ' in ' . 
                  $exception->getFile() . ' on line ' . $exception->getLine();
        
        // Add stack trace to log but not to displayed message
        $logMessage = $message . "\nStack trace: " . $exception->getTraceAsString();
        
        $this->logger->log(self::ERROR_LEVEL_ERROR, $logMessage);
        
        // Display appropriate error page
        $statusCode = ($exception instanceof HttpException) ? $exception->getStatusCode() : 500;
        $this->displayErrorPage($statusCode, $message);
    }
    
    /**
     * Shutdown handler to catch fatal errors
     */
    public function handleShutdown() {
        $error = error_get_last();
        
        if ($error !== null && in_array($error['type'], [E_ERROR, E_CORE_ERROR, E_COMPILE_ERROR, E_PARSE])) {
            $message = "Fatal Error: {$error['message']} in {$error['file']} on line {$error['line']}";
            $this->logger->log(self::ERROR_LEVEL_CRITICAL, $message);
            $this->displayErrorPage(500, $message);
        }
    }
    
    /**
     * Display custom error page based on HTTP status code
     * 
     * @param int $statusCode HTTP status code
     * @param string $message Error message (only shown in development)
     */
    public function displayErrorPage($statusCode, $message = '') {
        // Clear any output that has already been generated
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
        
        // Set the HTTP response code
        http_response_code($statusCode);
        
        // Determine which error page to display
        $errorPage = dirname(__DIR__) . "/errors/{$statusCode}.php";
        
        // If specific error page doesn't exist, use generic error page
        if (!file_exists($errorPage)) {
            $errorPage = dirname(__DIR__) . '/errors/error.php';
            
            // If generic error page doesn't exist, create a basic one
            if (!file_exists($errorPage)) {
                $this->displayBasicErrorPage($statusCode, $message);
                return;
            }
        }
        
        // Include the error page with message data
        $errorData = [
            'statusCode' => $statusCode,
            'message' => $this->displayErrors ? $message : null,
            'isProduction' => ($this->environment === self::ENV_PRODUCTION)
        ];
        
        extract($errorData);
        include $errorPage;
        exit;
    }
    
    /**
     * Display a basic error page when no template is available
     * 
     * @param int $statusCode HTTP status code
     * @param string $message Error message (only shown in development)
     */
    private function displayBasicErrorPage($statusCode, $message) {
        $title = $this->getErrorTitle($statusCode);
        $displayMessage = $this->displayErrors ? $message : 'An error occurred. Please try again later.';
        
        echo "<!DOCTYPE html>\n";
        echo "<html lang='en'>\n";
        echo "<head>\n";
        echo "    <meta charset='UTF-8'>\n";
        echo "    <meta name='viewport' content='width=device-width, initial-scale=1.0'>\n";
        echo "    <title>$title</title>\n";
        echo "    <style>\n";
        echo "        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 20px; }\n";
        echo "        .error-container { max-width: 800px; margin: 40px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }\n";
        echo "        h1 { color: #d9534f; }\n";
        echo "        .error-code { font-size: 24px; font-weight: bold; margin-bottom: 20px; }\n";
        echo "        .error-message { margin-bottom: 20px; }\n";
        echo "        .home-link { display: inline-block; margin-top: 20px; color: #0275d8; text-decoration: none; }\n";
        echo "        .home-link:hover { text-decoration: underline; }\n";
        echo "    </style>\n";
        echo "</head>\n";
        echo "<body>\n";
        echo "    <div class='error-container'>\n";
        echo "        <h1>$title</h1>\n";
        echo "        <div class='error-code'>Error $statusCode</div>\n";
        echo "        <div class='error-message'>$displayMessage</div>\n";
        echo "        <a href='./index.php' class='home-link'>Return to Homepage</a>\n";
        echo "    </div>\n";
        echo "</body>\n";
        echo "</html>\n";
        exit;
    }
    
    /**
     * Get error type string from PHP error constant
     * 
     * @param int $errno PHP error constant
     * @return string Human-readable error type
     */
    private function getErrorType($errno) {
        switch ($errno) {
            case E_ERROR: return 'Fatal Error';
            case E_WARNING: return 'Warning';
            case E_PARSE: return 'Parse Error';
            case E_NOTICE: return 'Notice';
            case E_CORE_ERROR: return 'Core Error';
            case E_CORE_WARNING: return 'Core Warning';
            case E_COMPILE_ERROR: return 'Compile Error';
            case E_COMPILE_WARNING: return 'Compile Warning';
            case E_USER_ERROR: return 'User Error';
            case E_USER_WARNING: return 'User Warning';
            case E_USER_NOTICE: return 'User Notice';
            case E_STRICT: return 'Strict Standards';
            case E_RECOVERABLE_ERROR: return 'Recoverable Error';
            case E_DEPRECATED: return 'Deprecated';
            case E_USER_DEPRECATED: return 'User Deprecated';
            default: return 'Unknown Error';
        }
    }
    
    /**
     * Get error title based on HTTP status code
     * 
     * @param int $statusCode HTTP status code
     * @return string Error title
     */
    private function getErrorTitle($statusCode) {
        switch ($statusCode) {
            case 400: return 'Bad Request';
            case 401: return 'Unauthorized';
            case 403: return 'Forbidden';
            case 404: return 'Page Not Found';
            case 500: return 'Internal Server Error';
            case 503: return 'Service Unavailable';
            default: return 'Error';
        }
    }
    
    /**
     * Log a message with specified level
     * 
     * @param int $level Error level constant
     * @param string $message Message to log
     * @param array $context Additional context data
     */
    public function log($level, $message, array $context = []) {
        $this->logger->log($level, $message, $context);
    }
}

/**
 * HttpException Class
 * 
 * Custom exception class for HTTP errors with status codes
 */
class HttpException extends Exception {
    protected $statusCode;
    
    /**
     * Constructor
     * 
     * @param int $statusCode HTTP status code
     * @param string $message Error message
     * @param int $code Exception code
     * @param Throwable $previous Previous exception
     */
    public function __construct($statusCode = 500, $message = '', $code = 0, Throwable $previous = null) {
        $this->statusCode = $statusCode;
        
        if (empty($message)) {
            $message = $this->getDefaultMessageForStatusCode($statusCode);
        }
        
        parent::__construct($message, $code, $previous);
    }
    
    /**
     * Get HTTP status code
     * 
     * @return int HTTP status code
     */
    public function getStatusCode() {
        return $this->statusCode;
    }
    
    /**
     * Get default message for HTTP status code
     * 
     * @param int $statusCode HTTP status code
     * @return string Default message
     */
    private function getDefaultMessageForStatusCode($statusCode) {
        switch ($statusCode) {
            case 400: return 'Bad Request';
            case 401: return 'Unauthorized';
            case 403: return 'Forbidden';
            case 404: return 'Not Found';
            case 500: return 'Internal Server Error';
            case 503: return 'Service Unavailable';
            default: return 'HTTP Error';
        }
    }
}

// Initialize error handler
$errorHandler = ErrorHandler::getInstance();
?>