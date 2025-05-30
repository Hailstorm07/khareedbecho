<?php
require 'db_config.php';
require_once '../../function/Database.php';

$post = $_POST;
$db = getDB();

// Use prepared statements to prevent SQL injection
$data = [
    'title' => $post['title'],
    'description' => $post['description'],
    'user_id' => $post['user_id'],
    'areaid' => $post['areaid'],
    'categoryid' => $post['categoryid'],
    'subcategoryid' => $post['subcategoryid']
];

// Insert product data using the Database class
$insertId = $db->insert('product', $data);

if ($insertId) {
    // Get the newly created product record
    $data = $db->selectOne('product', [], 'id', $insertId);
}

//echo json_encode($data);
header('Location: ../index.php');
?>