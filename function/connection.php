<?php
require_once __DIR__ . '/Database.php';

// Get database connection using the Database class
$db = getDB();
$con = $db->getConnection(); // For backward compatibility

// Create users table with correct structure if it doesn't exist
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(7) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(40) NOT NULL,
    username VARCHAR(40) NOT NULL UNIQUE,
    email VARCHAR(40) NOT NULL,
    password VARCHAR(200) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    usertype VARCHAR(15) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT 'images/default-avatar.png',
    registrationdate DATETIME NOT NULL,
    lastlogindate DATETIME,
    blocked VARCHAR(1) NOT NULL DEFAULT 'N',
    is_verified TINYINT(1) NOT NULL DEFAULT 0,
    verification_token VARCHAR(64) DEFAULT NULL,
    token_expires DATETIME DEFAULT NULL
)";

// Execute the query using the Database class
$db->query($sql);

// Create admin table with correct structure if it doesn't exist
$adminSql = "CREATE TABLE IF NOT EXISTS admin (
    id INT(7) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(20) NOT NULL,
    lastname VARCHAR(20) NOT NULL,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(40) NOT NULL UNIQUE,
    password VARCHAR(200) NOT NULL,
    `group` VARCHAR(20) NOT NULL
)";

// Execute the query to create admin table
$db->query($adminSql);
?>
