<?php
/**
 * 404 Not Found Error Page
 * 
 * This page is displayed when a requested resource cannot be found.
 * Variables available:
 * - $statusCode: HTTP status code (404)
 * - $message: Error message (only in development mode)
 * - $isProduction: Whether the application is in production mode
 */

// Ensure this file is included properly
if (!isset($statusCode)) {
    $statusCode = 404;
}

// Default message if none provided
if (!isset($message) || empty($message)) {
    $message = 'The page you are looking for could not be found.';
}

// Production flag
if (!isset($isProduction)) {
    $isProduction = true; // Default to production mode
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - KhareedBecho</title>
    <link rel="stylesheet" href="./css/bootstrap5.min.css">
    <link rel="stylesheet" href="./css/font-awesome.min.css">
    <link rel="stylesheet" href="./css/style.css">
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
            background: #dc3545;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="error-container">
                    <div class="error-code">404</div>
                    <h1 class="error-message">Page Not Found</h1>
                    <div class="error-details">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                    
                    <?php if (!$isProduction && isset($_SERVER['REQUEST_URI'])): ?>
                    <div class="alert alert-info">
                        <strong>Requested URL:</strong> <?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>
                    </div>
                    <?php endif; ?>
                    
                    <img src="./images/placeholder.svg" alt="Not Found" class="error-image">
                    
                    <div class="error-actions">
                        <a href="./index.php" class="btn btn-primary btn-lg">
                            <i class="fa fa-home"></i> Back to Homepage
                        </a>
                        <a href="./search.php" class="btn btn-outline-secondary btn-lg ms-2">
                            <i class="fa fa-search"></i> Search
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="./js/jquery.min.js"></script>
    <script src="./js/bootstrap.bundle.min.js"></script>
</body>
</html>