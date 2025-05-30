<?php
require 'db_config.php';
require_once '../../function/Database.php';

$id = $_POST["id"];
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

// Update admin data using the Database class
$db->update('admin', $data, 'id', $id);

// Get the updated admin record
$data = $db->selectOne('admin', [], 'id', $id);

echo json_encode($data);
?>