<?php
require 'db_config.php';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$name = trim($_POST['areaname'] ?? '');
kb_execute($con, "UPDATE area SET areaname = ? WHERE id = ?", 'si', [$name, $id]);
$row = kb_fetch_one($con, "SELECT id, areaname FROM area WHERE id = ?", 'i', [$id]);
kb_json($row);
