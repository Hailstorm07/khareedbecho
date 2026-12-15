<?php
/**
 * Generic Error Page
 * 
 * This page is displayed for various error types when a specific error page is not available.
 * Variables available:
 * - $statusCode: HTTP status code (e.g., 500, 403, etc.)
 * - $message: Error message (only in development mode)
 * - $isProduction: Whether the application is in production mode
 */

// Ensure this file is included properly
if (!isset($statusCode)) {
    $statusCode = 500; // Default to Internal Server Error
}

// Get error title based on status code
switch ($statusCode) {
    case 400: $title = 'Bad Request'; break;
    case 401: $title = 'Unauthorized'; break;
    case 403: $title = 'Forbidden'; break;
    case 404: $title = 'Not Found'; break;
    case 500: $title = 'Internal Server Error'; break;
    case 503: $title = 'Service Unavailable'; break;
    default: $title = 'Error';
}

// Default message if none provided
if (!isset($message) || empty($message) || (isset($isProduction) && $isProduction)) {
    switch ($statusCode) {
        case 400: $message = 'The request could not be understood by the server due to malformed syntax.'; break;
        case 401: $message = 'Authentication is required and has failed or has not yet been provided.'; break;
        case 403: $message = 'You do not have permission to access this resource.'; break;
        case 404: $message = 'The page you are looking for could not be found.'; break;
        case 500: $message = 'The server encountered an unexpected condition which prevented it from fulfilling the request.'; break;
        case 503: $message = 'The server is currently unavailable. Please try again later.'; break;
        default: $message = 'An error occurred while processing your request.';
    }
}

// Production flag
if (!isset($isProduction)) {
    $isProduction = true; // Default to production mode
}

// Determine background color based on status code
if ($statusCode >= 500) {
    $bgColor = '#dc3545'; // Red for server errors
} elseif ($statusCode >= 400) {
    $bgColor = '#fd7e14'; // Orange for client errors
} else {
    $bgColor = '#6c757d'; // Gray for other errors
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?> - KhareedBecho</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/font-awesome.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <style>
        .error-container {
            text-align: center;
            padding: 40px 15px;
            margin-top: 50px;
        }
        .error-code {
            font-size: 120px;
            font-weight: bold;
            color: #f8f9fa;
            text-shadow: 1px 1px 1px rgba(0,0,0,0.1);
            background: <?php echo $bgColor; ?>;
            display: inline-block;
            padding: 0 30px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .error-message {
            font-size: 24px;
            margin-bottom: 30px;
        }
        .error-details {
            margin-bottom: 30px;
            color: #6c757d;
        }
        .error-actions {
            margin-top: 30px;
        }
        .error-image {
            max-width: 300px;
            margin-bottom: 30px;
        }
        .technical-details {
            margin-top: 30px;
            text-align: left;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="error-container">
                    <div class="error-code"><?php echo $statusCode; ?></div>
                    <h1 class="error-message"><?php echo htmlspecialchars($title); ?></h1>
                    <div class="error-details">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                    
                    <?php if (!$isProduction && isset($_SERVER['REQUEST_URI'])): ?>
                    <div class="technical-details">
                        <h4>Technical Details</h4>
                        <p><strong>Requested URL:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?></p>
                        <?php if (isset($_SERVER['HTTP_REFERER'])): ?>
                        <p><strong>Referrer:</strong> <?php echo htmlspecialchars($_SERVER['HTTP_REFERER']); ?></p>
                        <?php endif; ?>
                        <?php if ($statusCode >= 500 && !empty($message)): ?>
                        <p><strong>Error:</strong> <?php echo htmlspecialchars($message); ?></p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="error-actions">
                        <a href="/index.php" class="btn btn-primary btn-lg">
                            <i class="fa fa-home"></i> Back to Homepage
                        </a>
                        <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg ms-2">
                            <i class="fa fa-arrow-left"></i> Go Back
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>