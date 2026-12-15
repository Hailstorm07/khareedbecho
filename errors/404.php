<?php
/**
 * 404 Not Found Error Page
 *
 * Variables available when included by an error handler:
 * - $statusCode: HTTP status code (404)
 * - $message: Error message
 * - $isProduction: Whether the application is in production mode
 *
 * Asset/link paths are relative to the site root (../) because this
 * file lives in errors/. If it is ever wired as an Apache ErrorDocument
 * for arbitrary URLs, switch these to root-relative paths.
 */
if (!isset($statusCode)) {
    $statusCode = 404;
}
if (!isset($message) || empty($message)) {
    $message = 'The page you are looking for could not be found.';
}
if (!isset($isProduction)) {
    $isProduction = true;
}
if (!headers_sent()) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Not Found - KhareedBecho</title>
    <link rel="icon" href="/assets/images/khareed-becho-logo-icon.svg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/modern.css">
    <style>
        .error-container { text-align: center; padding: 40px 15px; margin-top: 50px; }
        .error-code {
            font-size: 120px; font-weight: bold; color: #f8f9fa;
            text-shadow: 1px 1px 1px rgba(0,0,0,0.1); background: #dc3545;
            display: inline-block; padding: 0 30px; border-radius: 5px; margin-bottom: 20px;
        }
        .error-message { font-size: 24px; margin-bottom: 30px; }
        .error-details { margin-bottom: 30px; color: #6c757d; }
        .error-actions { margin-top: 30px; }
        .error-image { max-width: 300px; margin-bottom: 30px; }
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
                        <?php echo htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <?php if (!$isProduction && isset($_SERVER['REQUEST_URI'])) { ?>
                    <div class="alert alert-info">
                        <strong>Requested URL:</strong> <?php echo htmlspecialchars((string) $_SERVER['REQUEST_URI'], ENT_QUOTES, 'UTF-8'); ?>
                    </div>
                    <?php } ?>
                    <img src="/images/placeholder.svg" alt="" class="error-image">
                    <form action="/searchresult.php" method="get" role="search" aria-label="Product search" class="d-flex justify-content-center align-items-center gap-2 flex-wrap mb-3">
                        <label class="visually-hidden" for="kb-404-search">Search by product name or category</label>
                        <input type="search" id="kb-404-search" name="name" class="form-control" style="max-width: 420px;" placeholder="Search by product name or category" aria-label="Search by product name or category" autocomplete="off">
                        <button type="submit" class="btn btn-info" aria-label="Search"><i class="fas fa-search" aria-hidden="true"></i> Search</button>
                    </form>
                    <div class="error-actions">
                        <a href="/index.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-home" aria-hidden="true"></i> Back to Homepage
                        </a>
                        <a href="/catWiseItems.php" class="btn btn-outline-secondary btn-lg ms-2">
                            <i class="fas fa-tags" aria-hidden="true"></i> Browse All Ads
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
