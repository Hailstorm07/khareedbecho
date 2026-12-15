<?php
require 'db_config.php';

/**
 * Email-verification state from the real users table:
 *   pending  = is_verified not in (1,'Y')
 *   approved = is_verified in (1,'Y')  (signup writes 1; legacy rows may hold 'Y')
 * There is no "rejected" state in the schema, so that filter returns none.
 */
$page   = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit  = isset($_GET['limit']) ? max(1, min(100, (int) $_GET['limit'])) : 10;
$status = $_GET['status'] ?? 'all';
$search = trim($_GET['search'] ?? '');
$offset = ($page - 1) * $limit;

$where = [];
$types = '';
$params = [];
if ($status === 'pending') {
    $where[] = "(is_verified IS NULL OR CAST(is_verified AS CHAR) NOT IN ('1','Y'))";
} elseif ($status === 'approved') {
    $where[] = "CAST(is_verified AS CHAR) IN ('1','Y')";
} elseif ($status === 'rejected') {
    $where[] = "1 = 0";
}
if ($search !== '') {
    $where[] = "(name LIKE ? OR email LIKE ? OR username LIKE ? OR CAST(id AS CHAR) LIKE ?)";
    $like = '%' . $search . '%';
    $types .= 'ssss';
    array_push($params, $like, $like, $like, $like);
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

try {
    $totalRow = kb_fetch_one($con, "SELECT COUNT(*) AS total FROM users$whereSql", $types, $params);
    $rows = kb_fetch_all(
        $con,
        "SELECT id, name, username, email, phone, usertype, profile_picture, registrationdate, blocked, is_verified
         FROM users$whereSql ORDER BY id DESC LIMIT ? OFFSET ?",
        $types . 'ii',
        array_merge($params, [$limit, $offset])
    );
    $stats = kb_fetch_one(
        $con,
        "SELECT COUNT(*) AS total,
                SUM(CASE WHEN CAST(is_verified AS CHAR) IN ('1','Y') THEN 1 ELSE 0 END) AS approved,
                SUM(CASE WHEN is_verified IS NULL OR CAST(is_verified AS CHAR) NOT IN ('1','Y') THEN 1 ELSE 0 END) AS pending
         FROM users"
    );
} catch (mysqli_sql_exception $e) {
    kb_json(['status' => 'error', 'message' => 'Verification data unavailable', 'data' => []], 500);
}

$data = array_map(function ($row) {
    return [
        'id' => (int) $row['id'],
        'user_name' => $row['name'],
        'username' => $row['username'],
        'user_email' => $row['email'],
        'phone' => $row['phone'],
        'user_type' => $row['usertype'],
        'profile_picture' => $row['profile_picture'],
        'registration_date' => $row['registrationdate'],
        'blocked' => $row['blocked'],
        'verification_status' => (in_array((string) $row['is_verified'], ['1','Y'], true)) ? 'approved' : 'pending',
    ];
}, $rows);

$total = (int) ($totalRow['total'] ?? 0);
kb_json([
    'status' => 'success',
    'message' => 'Verification requests retrieved successfully',
    'data' => $data,
    'pagination' => [
        'current_page' => $page,
        'total_pages' => $limit > 0 ? (int) ceil($total / $limit) : 0,
        'total_records' => $total,
        'records_per_page' => $limit,
    ],
    'stats' => [
        'total' => (int) ($stats['total'] ?? 0),
        'pending' => (int) ($stats['pending'] ?? 0),
        'approved' => (int) ($stats['approved'] ?? 0),
    ],
]);
