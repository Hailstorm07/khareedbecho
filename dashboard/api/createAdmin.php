<?php
require 'db_config.php';
$firstname = trim($_POST['firstname'] ?? '');
$lastname  = trim($_POST['lastname'] ?? '');
$username  = trim($_POST['username'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$group     = trim($_POST['group'] ?? '');
if ($firstname === '' || $username === '' || $email === '' || $password === '' || $group === '') {
    kb_json(['status' => 'error', 'message' => 'All fields are required'], 422);
}
$existing = kb_fetch_one($con, "SELECT id FROM admin WHERE username = ? OR email = ?", 'ss', [$username, $email]);
if ($existing) {
    kb_json(['status' => 'error', 'message' => 'Username or email already exists'], 409);
}
kb_execute(
    $con,
    "INSERT INTO admin (firstname, lastname, username, email, password, `group`) VALUES (?, ?, ?, ?, ?, ?)",
    'ssssss',
    [$firstname, $lastname, $username, $email, password_hash($password, PASSWORD_DEFAULT), $group]
);
$row = kb_fetch_one($con, "SELECT id, firstname, lastname, username, email, `group` FROM admin WHERE id = ?", 'i', [(int) $con->insert_id]);
kb_json($row);
