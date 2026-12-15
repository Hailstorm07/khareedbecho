<?php
require 'db_config.php';
// JSON array for add-product.php / add-user.php: [{id, name, subareaname, areaid}]
// (subareaSelect.php stays the HTML fragment manageSubarea.php expects.)
$areaId = isset($_GET['area_id']) ? (int) $_GET['area_id'] : 0;
if ($areaId > 0) {
    $rows = kb_fetch_all(
        $con,
        "SELECT id, subareaname AS name, subareaname, areaid FROM subarea WHERE areaid = ? ORDER BY subareaname ASC",
        'i',
        [$areaId]
    );
} else {
    $rows = kb_fetch_all(
        $con,
        "SELECT id, subareaname AS name, subareaname, areaid FROM subarea ORDER BY subareaname ASC"
    );
}
kb_json($rows);
