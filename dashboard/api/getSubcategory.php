<?php
require 'db_config.php';
// JSON array for add-product.php: [{id, name, subcategoryname, categoryid}]
$categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;
if ($categoryId > 0) {
    $rows = kb_fetch_all(
        $con,
        "SELECT id, subcategoryname AS name, subcategoryname, categoryid FROM subcategory WHERE categoryid = ? ORDER BY subcategoryname ASC",
        'i',
        [$categoryId]
    );
} else {
    $rows = kb_fetch_all(
        $con,
        "SELECT id, subcategoryname AS name, subcategoryname, categoryid FROM subcategory ORDER BY subcategoryname ASC"
    );
}
kb_json($rows);
