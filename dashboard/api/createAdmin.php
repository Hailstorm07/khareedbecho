<?php
require 'db_config.php';
require_once '../../function/Database.php';

$post = $_POST;
$db = getDB();

// Use prepared statements to prevent SQL injection
$data = [
    'firstname' => $post['firstname'],
    'lastname' => $post['lastname'],
    'username' => $post['username'],
    'email' => $post['email'],
    'password' => $post['password'],
    'group' => $post['group']
];

// Insert admin data using the Database class
$insertId = $db->insert('admin', $data);

if ($insertId) {
    // Get the newly created admin record
    $data = $db->selectOne('admin', [], 'id', $insertId);
}

//echo json_encode($data);
header('Location: ../index.php');
?>