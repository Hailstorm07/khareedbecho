<?php
require_once dirname(__DIR__, 2) . '/function/EnvLoader.php';
require_once dirname(__DIR__, 2) . '/function/Database.php';

// Get database connection using the Database class
$db = getDB();
$con = $db->getConnection(); // For backward compatibility
?>
