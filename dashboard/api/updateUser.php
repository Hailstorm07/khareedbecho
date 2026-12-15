<?php
require 'db_config.php';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$name     = trim($_POST['name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$phone    = trim($_POST['phone'] ?? '');
$usertype = trim($_POST['usertype'] ?? '');
// Blank password = keep the current one (hashes are never sent to the browser).
if ($password !== '') {
    kb_execute(
        $con,
        "UPDATE users SET name = ?, username = ?, email = ?, password = ?, phone = ?, usertype = ? WHERE id = ?",
        'ssssssi',
        [$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $usertype, $id]
    );
} else {
    kb_execute(
        $con,
        "UPDATE users SET name = ?, username = ?, email = ?, phone = ?, usertype = ? WHERE id = ?",
        'sssssi',
        [$name, $username, $email, $phone, $usertype, $id]
    );
}
$row = kb_fetch_one(
    $con,
    "SELECT id, name, username, email, phone, usertype, profile_picture, registrationdate, lastlogindate, blocked, is_verified FROM users WHERE id = ?",
    'i',
    [$id]
);
kb_json($row);
