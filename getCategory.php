<?php
require_once __DIR__ . '/function/connection.php';

header('Content-Type: application/json; charset=utf-8');

$action = isset($_GET['action']) ? (string) $_GET['action'] : '';

try {
    if ($action === 'populate') {
        $result = $con->query("SELECT DISTINCT title AS b FROM product WHERE approve = 1 ORDER BY title ASC");
        $titles = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $titles[] = (string) $row['b'];
            }
        }
        echo json_encode($titles);
    } elseif ($action === 'showProduct') {
        $title = isset($_GET['title']) ? (string) $_GET['title'] : '';
        // Only public listing fields; never dump the whole product row.
        $stmt = $con->prepare(
            "SELECT id, title, description, price, image, categoryid, subcategoryid, adddate
             FROM product WHERE approve = 1 AND title = ?"
        );
        $stmt->bind_param('s', $title);
        $stmt->execute();
        $result = $stmt->get_result();
        $products = [];
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        $stmt->close();
        echo json_encode($products);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action.']);
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Could not load products.']);
}
