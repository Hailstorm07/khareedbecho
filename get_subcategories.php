<?php
require "function/connection.php";

// Check if category_id is set in the POST request
if(isset($_POST['category_id'])) {
    $category_id = intval($_POST['category_id']); // Convert to integer for security
    
    // Query to get subcategories for the selected category
    $query = "SELECT * FROM subcategory WHERE categoryid = '$category_id' ORDER BY subcategoryname ASC";
    $result = $con->query($query);
    
    // Default option
    echo '<option value="">Select Subcategory</option>';
    
    // Check if any subcategories were found
    if($result && $result->num_rows > 0) {
        // Loop through each subcategory and create an option element
        while($row = $result->fetch_assoc()) {
            echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['subcategoryname']) . '</option>';
        }
    } else {
        // No subcategories found for this category
        echo '<option value="">No subcategories available</option>';
    }
} else {
    // If category_id is not set, return an error message
    echo '<option value="">Error: Category not specified</option>';
}
?>