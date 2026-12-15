<?php
require 'db_config.php';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
kb_execute(
    $con,
    "UPDATE product SET title = ?, description = ?, user_id = ?, areaid = ?, categoryid = ?, subcategoryid = ? WHERE id = ?",
    'ssiiiii',
    [
        trim($_POST['title'] ?? ''),
        trim($_POST['description'] ?? ''),
        (int) ($_POST['user_id'] ?? 0),
        (int) ($_POST['areaid'] ?? 0),
        (int) ($_POST['categoryid'] ?? 0),
        (int) ($_POST['subcategoryid'] ?? 0),
        $id,
    ]
);
$row = kb_fetch_one(
    $con,
    "SELECT id, title, description, user_id, areaid, categoryid, subcategoryid, price, `condition`, adtype, image, adddate, phone, email FROM product WHERE id = ?",
    'i',
    [$id]
);
kb_json($row);
