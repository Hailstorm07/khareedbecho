<?php
require 'db_config.php';
require_once '../../function/Database.php';

$id = $_POST["id"];
$post = $_POST;
$db = getDB();

// Use prepared statements to prevent SQL injection
$data = [
    'name' => $post['name'],
    'username' => $post['username'],
    'email' => $post['email'],
    'password' => $post['password'],
    'phone' => $post['phone'],
    'usertype' => $post['usertype']
];

// Update user data using the Database class
$db->update('users', $data, 'id', $id);

// Get the updated user record
$data = $db->selectOne('users', [], 'id', $id);

echo json_encode($data);
?>