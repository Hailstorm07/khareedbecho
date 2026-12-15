<?php
require "db_config.php";
if (isset($_POST['recordId'])) {
    $id = (int) $_POST['recordId'];
    $affected = kb_execute($con, "DELETE FROM subcategory WHERE id = ?", 'i', [$id]);
    echo $affected === 1 ? "success" : "error";
}
