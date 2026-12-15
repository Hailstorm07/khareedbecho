<?php
require 'db_config.php';
$name = trim($_POST['categoryname'] ?? '');
$desc = trim($_POST['categorydescription'] ?? '');
if ($name === '') {
    kb_json(['status' => 'error', 'message' => 'Category name is required'], 422);
}
kb_execute($con, "INSERT INTO category (categoryname, categorydescription) VALUES (?, ?)", 'ss', [$name, $desc]);
$row = kb_fetch_one($con, "SELECT id, categoryname, categorydescription FROM category WHERE id = ?", 'i', [(int) $con->insert_id]);
kb_json($row);
