<?php
require "db_config.php";
if (isset($_POST['action'])) {
    $subareaid   = (int) ($_POST['subareaid'] ?? 0);
    $subareaname = trim($_POST['subareaname'] ?? '');
    $areaid      = (int) ($_POST['areaid'] ?? 0);
    if ($subareaid <= 0 || $subareaname === '' || $areaid <= 0) {
        echo "problem updating data";
        exit;
    }
    kb_execute($con, "UPDATE subarea SET subareaname = ?, areaid = ? WHERE id = ?", 'sii', [$subareaname, $areaid, $subareaid]);
    echo "Data Updated";
}
