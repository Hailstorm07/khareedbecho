<?php
require_once __DIR__ . '/function/connection.php';

header('Content-Type: application/json; charset=utf-8');

$action = isset($_GET['action']) ? (string) $_GET['action'] : '';

try {
    if ($action === 'populate') {
        $result = $con->query("SELECT DISTINCT areaname AS c FROM area ORDER BY areaname ASC");
        $areas = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $areas[] = (string) $row['c'];
            }
        }
        echo json_encode($areas);
    } elseif ($action === 'showArae' || $action === 'showArea') {
        // 'showArae' is the original (misspelled) action name; keep it
        // working alongside the corrected spelling.
        $areaName = isset($_GET['areaname']) ? (string) $_GET['areaname'] : '';
        $stmt = $con->prepare("SELECT * FROM area WHERE areaname = ?");
        $stmt->bind_param('s', $areaName);
        $stmt->execute();
        $result = $stmt->get_result();
        $areas = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $areas[] = $row;
            }
        }
        $stmt->close();
        echo json_encode($areas);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action.']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not load areas.']);
}
