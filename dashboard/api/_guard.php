<?php
/**
 * Shared admin-session guard for dashboard API endpoints.
 * Session vars are set by admin/index.php on login:
 *   $_SESSION['admin_id'], $_SESSION['username'], $_SESSION['admin_group']
 *   (plus admin_ip / admin_login_time used for hijack + timeout checks,
 *    mirroring function/admin_auth.php).
 * Returns 401 JSON instead of redirecting, since callers are AJAX.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function kb_api_unauthorized($message = 'Unauthorized') {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => $message]);
    exit;
}

if (!isset($_SESSION['admin_id'], $_SESSION['username'], $_SESSION['admin_group'])) {
    kb_api_unauthorized();
}
if (isset($_SESSION['admin_ip']) && $_SESSION['admin_ip'] !== ($_SERVER['REMOTE_ADDR'] ?? '')) {
    session_destroy();
    kb_api_unauthorized('Session invalid');
}
if (isset($_SESSION['admin_login_time']) && (time() - $_SESSION['admin_login_time'] > 7200)) {
    session_destroy();
    kb_api_unauthorized('Session expired');
}
$_SESSION['admin_login_time'] = time();

// CSRF: every mutation (non-GET) must carry the session token, either as
// X-CSRF-Token header (dashboard AJAX sets it via ajaxSetup) or csrf_token field.
if (empty($_SESSION['admin_csrf_token'])) {
    $_SESSION['admin_csrf_token'] = bin2hex(random_bytes(32));
}
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    $kbToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    if (!is_string($kbToken) || !hash_equals($_SESSION['admin_csrf_token'], $kbToken)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Invalid CSRF token']);
        exit;
    }
}
