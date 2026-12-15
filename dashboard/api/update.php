<?php
require 'db_config.php';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$name = trim($_POST['categoryname'] ?? '');
$desc = trim($_POST['categorydescription'] ?? '');
kb_execute($con, "UPDATE category SET categoryname = ?, categorydescription = ? WHERE id = ?", 'ssi', [$name, $desc, $id]);
$row = kb_fetch_one($con, "SELECT id, categoryname, categorydescription FROM category WHERE id = ?", 'i', [$id]);
kb_json($row);
