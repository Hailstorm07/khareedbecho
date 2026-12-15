<?php
require 'db_config.php';
$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
kb_execute($con, "DELETE FROM `area` WHERE id = ?", 'i', [$id]);
kb_json([$id]);
