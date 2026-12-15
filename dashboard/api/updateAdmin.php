<?php
require 'db_config.php';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$firstname = trim($_POST['firstname'] ?? '');
$lastname  = trim($_POST['lastname'] ?? '');
$username  = trim($_POST['username'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$group     = trim($_POST['group'] ?? '');
// Blank password = keep the current one (hashes are never sent to the browser).
if ($password !== '') {
    kb_execute(
        $con,
        "UPDATE admin SET firstname = ?, lastname = ?, username = ?, email = ?, password = ?, `group` = ? WHERE id = ?",
        'ssssssi',
        [$firstname, $lastname, $username, $email, password_hash($password, PASSWORD_DEFAULT), $group, $id]
    );
} else {
    kb_execute(
        $con,
        "UPDATE admin SET firstname = ?, lastname = ?, username = ?, email = ?, `group` = ? WHERE id = ?",
        'sssssi',
        [$firstname, $lastname, $username, $email, $group, $id]
    );
}
$row = kb_fetch_one($con, "SELECT id, firstname, lastname, username, email, `group` FROM admin WHERE id = ?", 'i', [$id]);
kb_json($row);
