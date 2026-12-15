<?php
require 'db_config.php';
$name = trim($_POST['areaname'] ?? '');
if ($name === '') {
    kb_json(['status' => 'error', 'message' => 'Area name is required'], 422);
}
kb_execute($con, "INSERT INTO area (areaname) VALUES (?)", 's', [$name]);
$row = kb_fetch_one($con, "SELECT id, areaname FROM area WHERE id = ?", 'i', [(int) $con->insert_id]);
kb_json($row);
