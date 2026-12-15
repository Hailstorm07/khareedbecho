<?php
require "db_config.php";
if (isset($_POST['action'])) {
    $saname = trim($_POST['subareaname'] ?? '');
    $areaid = (int) ($_POST['areaid'] ?? 0);
    if ($saname === '' || $areaid <= 0) {
        echo "error";
        exit;
    }
    kb_execute($con, "INSERT INTO subarea (subareaname, areaid, createdate) VALUES (?, ?, ?)", 'sis', [$saname, $areaid, date('Y-m-d')]);
    echo "data inserted";
}
