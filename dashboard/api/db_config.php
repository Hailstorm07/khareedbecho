<?php
// Every dashboard API endpoint includes this file, so the admin guard
// lives here. Dashboard pages that include it (index, manageSubarea,
// manageSubcategory) already passed function/admin_auth.php first.
require_once __DIR__ . '/_guard.php';
require_once dirname(__DIR__, 2) . '/function/EnvLoader.php';
require_once dirname(__DIR__, 2) . '/function/Database.php';

$db = getDB();
$con = $db->getConnection(); // For backward compatibility

/** Fetch all rows for a prepared statement. */
function kb_fetch_all($con, $sql, $types = '', $params = []) {
    $stmt = $con->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}

/** Fetch one row (or null) for a prepared statement. */
function kb_fetch_one($con, $sql, $types = '', $params = []) {
    $rows = kb_fetch_all($con, $sql, $types, $params);
    return $rows[0] ?? null;
}

/** Run a prepared write; returns affected rows. */
function kb_execute($con, $sql, $types = '', $params = []) {
    $stmt = $con->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    return $affected;
}

function kb_json($data, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

/** Paginated list in the {data,total} shape the manage pages expect. */
function kb_paginated_list($con, $columns, $table) {
    $perPage = isset($_GET['limit']) ? max(1, min(500, (int) $_GET['limit'])) : 5;
    $page = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
    $offset = ($page - 1) * $perPage;
    $totalRow = kb_fetch_one($con, "SELECT COUNT(*) AS total FROM `$table`");
    $rows = kb_fetch_all(
        $con,
        "SELECT $columns FROM `$table` ORDER BY id DESC LIMIT ? OFFSET ?",
        'ii',
        [$perPage, $offset]
    );
    kb_json(['data' => $rows, 'total' => (int) ($totalRow['total'] ?? 0)]);
}
