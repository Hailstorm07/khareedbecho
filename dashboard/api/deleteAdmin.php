<?php
require 'db_config.php';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($id === (int) $_SESSION['admin_id']) {
    kb_json(['status' => 'error', 'message' => 'You cannot delete your own admin account'], 400);
}
kb_execute($con, "DELETE FROM `admin` WHERE id = ?", 'i', [$id]);
kb_json([$id]);
