<?php
require "db_config.php";
if (isset($_POST['action'])) {
    $id = (int) ($_POST['id'] ?? 0);
    $name = trim($_POST['subcategoryname'] ?? '');
    $categoryid = (int) ($_POST['categoryid'] ?? 0);
    $description = trim($_POST['subcategorydescription'] ?? $_POST['description'] ?? '');
    if ($id <= 0 || $name === '' || $categoryid <= 0) {
        echo "problem updating data";
        exit;
    }
    kb_execute(
        $con,
        "UPDATE subcategory SET subcategoryname = ?, categoryid = ?, description = ? WHERE id = ?",
        'sisi',
        [$name, $categoryid, $description, $id]
    );
    echo "Data Updated";
}
