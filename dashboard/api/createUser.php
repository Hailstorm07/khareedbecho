<?php
require 'db_config.php';

$name     = trim($_POST['user_name'] ?? $_POST['name'] ?? '');
$email    = trim($_POST['user_email'] ?? $_POST['email'] ?? '');
$password = $_POST['user_password'] ?? $_POST['password'] ?? '';
$phone    = trim($_POST['user_phone'] ?? $_POST['phone'] ?? '');
$usertype = trim($_POST['user_role'] ?? $_POST['usertype'] ?? 'buyer');
$username = trim($_POST['username'] ?? '');
$status   = trim($_POST['user_status'] ?? 'active');
$blocked  = in_array(strtolower($status), ['blocked', 'suspended', 'inactive'], true) ? 'Y' : 'N';

if ($name === '' || $email === '' || $password === '') {
    kb_json(['status' => 'error', 'message' => 'Required fields are missing'], 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    kb_json(['status' => 'error', 'message' => 'Invalid email address'], 422);
}
if (kb_fetch_one($con, "SELECT id FROM users WHERE email = ?", 's', [$email])) {
    kb_json(['status' => 'error', 'message' => 'Email address already exists'], 409);
}
if ($username === '') {
    $base = preg_replace('/[^a-z0-9_]/', '', strtolower(explode('@', $email)[0])) ?: 'user';
    $username = $base;
    $suffix = 1;
    while (kb_fetch_one($con, "SELECT id FROM users WHERE username = ?", 's', [$username])) {
        $username = $base . $suffix++;
    }
} elseif (kb_fetch_one($con, "SELECT id FROM users WHERE username = ?", 's', [$username])) {
    kb_json(['status' => 'error', 'message' => 'Username already exists'], 409);
}

kb_execute(
    $con,
    "INSERT INTO users (name, username, email, password, phone, usertype, registrationdate, blocked)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
    'ssssssss',
    [$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), $phone, $usertype, date('Y-m-d H:i:s'), $blocked]
);
$row = kb_fetch_one(
    $con,
    "SELECT id, name, username, email, phone, usertype, profile_picture, registrationdate, lastlogindate, blocked, is_verified FROM users WHERE id = ?",
    'i',
    [(int) $con->insert_id]
);
kb_json(['status' => 'success', 'message' => 'User created successfully', 'data' => $row]);
