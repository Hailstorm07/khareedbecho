<?php
require_once __DIR__ . '/function/connection.php';

// Two callers exist:
//  - Legacy adspost.php / js/form-validation.js POST category_id and
//    inject the response as <option> HTML into the subcategory select.
//  - New callers pass categoryid (GET or POST) or format=json and get JSON.
// Both paths use a prepared statement with an integer category id.
$wantsJson = isset($_REQUEST['categoryid'])
    || (isset($_REQUEST['format']) && $_REQUEST['format'] === 'json');

$rawId = $_REQUEST['categoryid'] ?? $_REQUEST['category_id'] ?? null;
$categoryId = $rawId === null ? 0 : (int) $rawId;

$subcategories = [];
$dbError = false;
if ($categoryId > 0) {
    try {
        $stmt = $con->prepare(
            "SELECT id, subcategoryname FROM subcategory
             WHERE categoryid = ? ORDER BY subcategoryname ASC"
        );
        $stmt->bind_param('i', $categoryId);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $subcategories[] = [
                    'id' => (int) $row['id'],
                    'subcategoryname' => (string) $row['subcategoryname'],
                ];
            }
        }
        $stmt->close();
    } catch (Throwable $e) {
        $dbError = true;
    }
}

if ($wantsJson) {
    header('Content-Type: application/json; charset=utf-8');
    if ($dbError) {
        http_response_code(500);
        echo json_encode(['error' => 'Could not load subcategories.']);
    } else {
        echo json_encode($subcategories);
    }
    exit;
}

// Legacy HTML-options response.
header('Content-Type: text/html; charset=utf-8');
if ($categoryId <= 0) {
    echo '<option value="">Select Subcategory</option>';
    exit;
}
if ($dbError || empty($subcategories)) {
    echo '<option value="">No subcategories available</option>';
    exit;
}
echo '<option value="">Select Subcategory</option>';
foreach ($subcategories as $subcategory) {
    echo '<option value="' . (int) $subcategory['id'] . '">'
        . htmlspecialchars($subcategory['subcategoryname'], ENT_QUOTES, 'UTF-8')
        . '</option>';
}
