<?php
require "db_config.php";
if (isset($_POST['action'])) {
    $name = trim($_POST['subcategoryname'] ?? '');
    $categoryid = (int) ($_POST['categoryid'] ?? 0);
    $description = trim($_POST['description'] ?? $_POST['subcategorydescription'] ?? '');
    if ($name === '' || $categoryid <= 0) {
        echo "error";
        exit;
    }
    kb_execute(
        $con,
        "INSERT INTO subcategory (subcategoryname, categoryid, description, createdate) VALUES (?, ?, ?, ?)",
        'siss',
        [$name, $categoryid, $description, date('Y-m-d')]
    );
    echo "data inserted";
}
