<?php
require 'db_config.php';

$title         = trim($_POST['title'] ?? $_POST['product_title'] ?? '');
$description   = trim($_POST['description'] ?? $_POST['product_description'] ?? '');
$userId        = (int) ($_POST['user_id'] ?? $_POST['seller_id'] ?? 0);
$areaId        = (int) ($_POST['areaid'] ?? $_POST['product_area'] ?? 0);
$categoryId    = (int) ($_POST['categoryid'] ?? $_POST['product_category'] ?? 0);
$subcategoryId = (int) ($_POST['subcategoryid'] ?? $_POST['product_subcategory'] ?? 0);
$price         = $_POST['price'] ?? $_POST['product_price'] ?? null;
$condition     = trim($_POST['condition'] ?? $_POST['product_condition'] ?? '');
$phone         = trim($_POST['phone'] ?? $_POST['contact_phone'] ?? '');

if ($title === '' || $userId <= 0) {
    kb_json(['status' => 'error', 'message' => 'Title and seller are required'], 422);
}

$columns = ['title', 'description', 'user_id', 'areaid', 'categoryid', 'subcategoryid', 'adddate'];
$types   = 'ssiiiis';
$params  = [$title, $description, $userId, $areaId, $categoryId, $subcategoryId, date('Y-m-d H:i:s')];
if ($price !== null && $price !== '') {
    $columns[] = 'price'; $types .= 'd'; $params[] = (float) $price;
}
if ($condition !== '') {
    $columns[] = '`condition`'; $types .= 's'; $params[] = $condition;
}
if ($phone !== '') {
    $columns[] = 'phone'; $types .= 's'; $params[] = $phone;
}
$placeholders = implode(', ', array_fill(0, count($params), '?'));
kb_execute($con, "INSERT INTO product (" . implode(', ', $columns) . ") VALUES ($placeholders)", $types, $params);

$row = kb_fetch_one(
    $con,
    "SELECT id, title, description, user_id, areaid, categoryid, subcategoryid, price, `condition`, adtype, image, adddate, phone, email FROM product WHERE id = ?",
    'i',
    [(int) $con->insert_id]
);
kb_json(['status' => 'success', 'message' => 'Product created successfully', 'data' => $row]);
