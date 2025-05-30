<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include database connection
include "function/connection.php";

// Check database connection
if (!$con) {
    die("Database connection failed");
} 

echo "Database connection successful<br>";

// Use prepared statement to check if product with ID 246 exists
$productId = 246;
$query = "SELECT id, title, price, image FROM product WHERE id = ?";
$stmt = $con->prepare($query);

if (!$stmt) {
    die("Query preparation failed: " . $con->error);
}

$stmt->bind_param("i", $productId);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    echo "Product found:<br>";
    $product = $result->fetch_assoc();
    echo "ID: " . $product['id'] . "<br>";
    echo "Title: " . $product['title'] . "<br>";
    echo "Price: " . $product['price'] . "<br>";
    echo "Image: " . $product['image'] . "<br>";
} else {
    echo "Product with ID " . $productId . " not found<br>";
}

// Check for recent products
echo "<hr>Recent products:<br>";
$recentQuery = "SELECT id, title FROM product ORDER BY id DESC LIMIT 5";
$recentResult = $con->query($recentQuery);

if ($recentResult && $recentResult->num_rows > 0) {
    while ($row = $recentResult->fetch_assoc()) {
        echo "ID: " . $row['id'] . ", Title: " . $row['title'] . "<br>";
    }
} else {
    echo "No products found in database<br>";
}
?> 