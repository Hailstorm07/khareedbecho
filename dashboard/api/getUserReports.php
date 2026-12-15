<?php
require 'db_config.php';

/**
 * User reports. Joins use the real users schema
 * (id, name, username, email, profile_picture, usertype,
 *  registrationdate, blocked) - there is no users.status column.
 * If the user_reports table does not exist yet, returns an honest
 * empty result (with the real blocked-user count) instead of erroring.
 */
$page       = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$limit      = isset($_GET['limit']) ? max(1, min(100, (int) $_GET['limit'])) : 10;
$status     = $_GET['status'] ?? 'all';
$reportType = $_GET['report_type'] ?? 'all';
$search     = trim($_GET['search'] ?? '');
$offset     = ($page - 1) * $limit;

$blockedRow = kb_fetch_one($con, "SELECT COUNT(*) AS blocked FROM users WHERE blocked = 'Y'");
$blockedCount = (int) ($blockedRow['blocked'] ?? 0);
$emptyStats = ['total' => 0, 'pending' => 0, 'investigating' => 0, 'resolved' => 0, 'dismissed' => 0, 'blocked' => $blockedCount];

$tableRow = kb_fetch_one(
    $con,
    "SELECT COUNT(*) AS c FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'user_reports'"
);
if (!$tableRow || (int) $tableRow['c'] === 0) {
    kb_json([
        'status' => 'success',
        'message' => 'No user_reports table exists yet; no reports to show.',
        'data' => [],
        'pagination' => ['current_page' => $page, 'total_pages' => 0, 'total_records' => 0, 'records_per_page' => $limit],
        'stats' => $emptyStats,
    ]);
}

$where = [];
$types = '';
$params = [];
if ($status !== 'all') {
    $where[] = 'ur.status = ?';
    $types .= 's';
    $params[] = $status;
}
if ($reportType !== 'all') {
    $where[] = 'ur.report_type = ?';
    $types .= 's';
    $params[] = $reportType;
}
if ($search !== '') {
    $where[] = '(u1.name LIKE ? OR u1.username LIKE ? OR u1.email LIKE ? OR u2.name LIKE ? OR u2.username LIKE ? OR u2.email LIKE ?)';
    $like = '%' . $search . '%';
    $types .= 'ssssss';
    array_push($params, $like, $like, $like, $like, $like, $like);
}
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$joins = 'FROM user_reports ur
          LEFT JOIN users u1 ON ur.reported_user_id = u1.id
          LEFT JOIN users u2 ON ur.reporter_id = u2.id';

try {
    $totalRow = kb_fetch_one($con, "SELECT COUNT(*) AS total $joins$whereSql", $types, $params);
    $rows = kb_fetch_all(
        $con,
        "SELECT ur.report_id, ur.reported_user_id, ur.reporter_id, ur.report_type, ur.description,
                ur.report_date, ur.status, ur.evidence, ur.admin_notes,
                u1.name AS reported_name, u1.username AS reported_username, u1.email AS reported_email,
                u1.profile_picture AS reported_image, u1.usertype AS reported_user_type,
                u1.registrationdate AS reported_reg_date, u1.blocked AS reported_blocked,
                u2.name AS reporter_name, u2.username AS reporter_username, u2.email AS reporter_email,
                u2.profile_picture AS reporter_image
         $joins$whereSql
         ORDER BY ur.report_date DESC LIMIT ? OFFSET ?",
        $types . 'ii',
        array_merge($params, [$limit, $offset])
    );
    $stats = kb_fetch_one(
        $con,
        "SELECT COUNT(*) AS total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status = 'investigating' THEN 1 ELSE 0 END) AS investigating,
                SUM(CASE WHEN status = 'resolved' THEN 1 ELSE 0 END) AS resolved,
                SUM(CASE WHEN status = 'dismissed' THEN 1 ELSE 0 END) AS dismissed
         FROM user_reports"
    );
} catch (mysqli_sql_exception $e) {
    kb_json(['status' => 'error', 'message' => 'Reports data unavailable', 'data' => []], 500);
}

$data = array_map(function ($row) {
    return [
        'id' => $row['report_id'],
        'reported_user_id' => $row['reported_user_id'],
        'user_name' => $row['reported_name'] ?? $row['reported_username'],
        'user_email' => $row['reported_email'],
        'user_avatar' => $row['reported_image'],
        'user_type' => $row['reported_user_type'],
        'user_reg_date' => $row['reported_reg_date'],
        'user_blocked' => $row['reported_blocked'],
        'reporter_id' => $row['reporter_id'],
        'reporter_name' => $row['reporter_name'] ?? $row['reporter_username'],
        'reporter_email' => $row['reporter_email'],
        'reporter_avatar' => $row['reporter_image'],
        'reason' => $row['report_type'],
        'description' => $row['description'],
        'date' => $row['report_date'] ? date('Y-m-d', strtotime($row['report_date'])) : null,
        'status' => $row['status'],
        'evidence' => json_decode($row['evidence'] ?? '', true) ?: [],
        'admin_notes' => $row['admin_notes'],
    ];
}, $rows);

$total = (int) ($totalRow['total'] ?? 0);
kb_json([
    'status' => 'success',
    'message' => 'Reports retrieved successfully',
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
        'investigating' => (int) ($stats['investigating'] ?? 0),
        'resolved' => (int) ($stats['resolved'] ?? 0),
        'dismissed' => (int) ($stats['dismissed'] ?? 0),
        'blocked' => $blockedCount,
    ],
]);
